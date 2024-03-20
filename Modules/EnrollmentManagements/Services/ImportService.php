<?php

namespace Modules\EnrollmentManagements\Services;


use App\BusinessEntities;
use App\BusinessUnits;
use App\Contact;
use App\Utils\TransactionUtil;
use App\Utils\Util;
use DB;
use Doctrine\DBAL\Exception;
use Modules\EnrollmentManagements\Entities\EnrollmentDetails;
use Modules\EnrollmentManagements\Entities\EnrollmentManagements;
use Modules\EnrollmentManagements\Entities\EnrollmentStudentGrades;
use Modules\EnrollmentManagements\Entities\EnrollmentStudentRegistrations;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class ImportService
{
    protected TransactionUtil $transactionUtil;
    protected Util            $commonUtil;

    public function __construct()
    {
        $this->transactionUtil = (new TransactionUtil());
        $this->commonUtil      = (new Util());
    }

    /**
     * @param  int  $min
     * @param  int  $max
     * @param  int  $length
     * @return string
     */
    public function generateRegistrationId(int $min = 100000000000, int $max = 999999999999, int $length = 12): string
    {
        $usedNumbers = [];
        do {
            $number = random_int($min, $max);
            $number = str_pad($number, $length, '0', STR_PAD_LEFT);
        } while (in_array($number, $usedNumbers));
        $usedNumbers[] = $number;
        return $number;
    }

    /**
     * @param $alias
     * @return int|mixed|null
     */
    public function getUnitsId($alias): mixed
    {
        return BusinessEntities::where('name', 'LIKE', '%' . $alias . '%')->first()?->id;
    }

    /**
     * @param $name
     * @return int|mixed|null
     */
    public function getGradeId($name): mixed
    {
        return EnrollmentStudentGrades::where('name', 'LIKE', '%' . $name . '%')->first()?->id;
    }

    /**
     * @param $importedData
     * @return void
     */
    public function enrollmentData($importedData): void
    {
        $is_valid  = true;
        $error_msg = '';

        $totalRows      = count($importedData);
        $enrollmentData = [];
        $businessId     = request()->session()->get('user.business_id');
        $userId         = request()->session()->get('user.id');

        foreach ($importedData as $key => $value) {
            // -- Contact data
            $contactData['type']         = 'customer';
            $contactData['first_name']   = $value[5];
            $contactData['name']         = $contactData['first_name'];
            $contactData['email']        = $value[8];
            $contactData['mobile']       = $value[9];
            $contactData['business_id']  = $businessId;
            $contactData['parent_name']  = $value[4];
            $contactData['parent_email'] = $value[8];
            $contactData['unit_id']      = $this->getUnitsId($value[1]);
            $contactData['created_by']   = $userId;

            if (empty($contactData['contact_id'])) {
                $refCount                  = $this->transactionUtil->setAndGetReferenceCount('contacts');
                $contactData['contact_id'] = $this->commonUtil->generateReferenceNumber('contacts', $refCount);
            }
            // --  Enrollment main data
            $isAccepted                            = $value[7];
            $acceptanceMapping                     = [
                'No'      => 0,
                'Not Yet' => 1,
                'Yes'     => 2
            ];
            $enrollmentMainData['is_accept']       = $acceptanceMapping[$isAccepted] ?? null;
            $enrollmentMainData['grade_id']        = $this->getGradeId($value[3]);
            $enrollmentMainData['registration_no'] = $this->generateRegistrationId();
            $enrollmentMainData['progress']        = $value[6];

            // -- Enrollment detail data
            // -- TODO: product_id is not completed task
            // -- FIXME
            $enrollmentDetails['academic_year']           = $value[0];
            $enrollmentDetails['registration_student_id'] = $this->generateRegistrationId();

            // -- Enrollment Student Registration
            // -- TODO: transaction_id, first_start_year, first_end_year, term is not completed task
            // -- FIXME
            $enrollmentStudentRegister['database']        = $value[10];
            $enrollmentStudentRegister['req_date']        = ExcelDate::excelToDateTimeObject($value[11])->format('Y-m-d');
            $enrollmentStudentRegister['validation_date'] = ExcelDate::excelToDateTimeObject($value[12])->format('Y-m-d');
            $enrollmentStudentRegister['student_status']  = $value[13];
            $enrollmentStudentRegister['pic_membership']  = $value[14];

            // -- Final process of data
            $enrollmentData[] = [
                'contact'                     => $contactData,
                'enrollment_main'             => $enrollmentMainData,
                'enrollment_detail'           => $enrollmentDetails,
                'enrollment_student_register' => $enrollmentStudentRegister
            ];
            // var_dump(Date::excelToDateTimeObject($value[11])->format('Y-m-d'));
        }

        $this->saveBulkContactWithTransactions($enrollmentData);
    }

    /**
     * @param $data
     * @return void
     */
    public function saveBulkContactWithTransactions($data): void
    {
        foreach ($data as $item) {
            $contact         = Contact::create($item['contact']);
            $opening_balance = 0;
            if (!empty($opening_balance)) {
                $this->transactionUtil->createOpeningBalanceTransaction(auth()->user()->business_id, $contact->id,
                    $opening_balance, auth()->user()->id, false);
            }
            $this->transactionUtil->activityLog($contact, 'imported contact ' . $contact->first_name);
            $this->saveEnrollmentDetailsBulk(
                $contact, $item['enrollment_detail'],
                $item['enrollment_main'],
                $item['enrollment_student_register']);
        }
    }

    /**
     * @param $data
     * @param $masterData
     * @return void
     */
    public function saveEnrollmentMain($data, $masterData): void
    {
        try {
            $mainData = [
                'enrollment_detail_id' => $data->id,
                'is_accept'            => $masterData['is_accept'],
                'grade_id'             => $masterData['grade_id'],
                'registration_no'      => $masterData['registration_no'],
                'progress'             => $masterData['progress'],
            ];
            EnrollmentManagements::create($mainData);
        } catch (Exception $e) {

        }
    }

    /**
     * @param $contact
     * @param $enrollmentDetail
     * @param $masterData
     * @param $registerData
     * @return void
     */
    public function saveEnrollmentDetailsBulk($contact, $enrollmentDetail, $masterData, $registerData): void
    {
        try {
            // -- Enrollment master data detail
            $detailRegisters = $this->saveStudentRegister($registerData);
            $detail          = [
                'academic_year'           => $enrollmentDetail['academic_year'],
                'registration_student_id' => $detailRegisters->id,
                'contact_id'              => $contact->id,
            ];
            $details         = EnrollmentDetails::create($detail);
            $this->saveEnrollmentMain($details, $masterData);

        } catch (\Exception $e) {
            //dd($e->getMessage());
        }
    }

    /**
     * @param $registerData
     * @return EnrollmentStudentRegistrations
     */
    public function saveStudentRegister($registerData): EnrollmentStudentRegistrations
    {
        try {
            $register = [
                'database'        => $registerData['database'],
                'req_date'        => $registerData['req_date'],
                'validation_date' => $registerData['validation_date'],
                'student_status'  => $registerData['student_status'],
                'pic_membership'  => $registerData['pic_membership'],
            ];
        } catch (\Exception $e) {
            // handle me
        }
        return EnrollmentStudentRegistrations::create($register);
    }
}
