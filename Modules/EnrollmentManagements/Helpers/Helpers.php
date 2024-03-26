<?php

use PhpOffice\PhpSpreadsheet\Shared\Date;

if (!function_exists('convert_date_excel')) {
    /**
     * Convert date from excel to database format
     *
     * @param  int|string  $value
     * @return string
     */
    function convert_date_excel(int|string $value): string
    {
        return Date::excelToDateTimeObject($value)->format('Y-m-d');
    }
}

if (!function_exists('short_year')) {
    /**
     * Convert date example from 2024/2025 to 24/25
     *
     * @param string  $value
     * @return string
     */
    function short_year(string $value): string
    {
        $yearString = $value;
        $parts = explode('/', $yearString);
        $firstPart = substr($parts[0], -2);
        $secondPart = substr($parts[1], -2);
        return $firstPart . '/' . $secondPart;
    }
}

if (!function_exists('instruction_import')) {
    /**
     * Instruction for importing data enrollment
     * @return array[]
     */
    function instruction_import(): array
    {
        return [
            'academic_year'   => ['label' => __('enrollmentmanagements::lang.academic_year')],
            'school_location' => ['label'       => __('enrollmentmanagements::lang.school_location'),
                                  'instruction' => __('enrollmentmanagements::lang.ins_school_location')
            ],
            'alias_school'    => ['label'       => __('enrollmentmanagements::lang.alias_school'),
                                  'instruction' => __('enrollmentmanagements::lang.ins_alias_school')
            ],
            'apply_for_grade' => ['label' => __('enrollmentmanagements::lang.apply_for_grade')],
            'parent_name'     => ['label'       => __('enrollmentmanagements::lang.parent_name'),
                                  'instruction' => __('enrollmentmanagements::lang.parent_name')
            ],
            'student_name'    => ['label'       => __('enrollmentmanagements::lang.student_name'),
                                  'instruction' => __('enrollmentmanagements::lang.student_name')
            ],
            'progress'        => ['label'       => __('enrollmentmanagements::lang.progress'),
                                  'instruction' => __('enrollmentmanagements::lang.progress')
            ],
            'accept'          => ['label'       => __('enrollmentmanagements::lang.accepted'),
                                  'instruction' => __('enrollmentmanagements::lang.ins_accepted')
            ],
            'parent_email'    => ['label'       => __('accounting::lang.email'),
                                  'instruction' => __('enrollmentmanagements::lang.ins_email_parent')
            ],
            'phone_number'    => ['label'       => __('enrollmentmanagements::lang.phone_number'),
                                  'instruction' => __('enrollmentmanagements::lang.ins_mobile_parent')
            ],
            'database'        => ['label' => __('enrollmentmanagements::lang.database')],
            'reg_date'        => ['label' => __('enrollmentmanagements::lang.reg_date')],
            'validated_date'  => ['label' => __('enrollmentmanagements::lang.validate_date')],
            'student_status'  => ['label' => __('enrollmentmanagements::lang.student_status')],
            'pic_membership'  => ['label' => __('enrollmentmanagements::lang.pic_membership')],
        ];
    }
}

if (!function_exists('convert_date')) {
    /**
     * Converting date
     * @param $date
     * @return string
     */
    function convert_date($date): string
    {
        return Carbon::createFromFormat('y/m/d', $date)->format('Y-m-d');
    }
}