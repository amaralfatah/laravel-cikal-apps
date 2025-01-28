<?php

namespace Modules\EnrollmentManagements\Entities;

use App\BusinessLocationSite;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Accounting\Entities\Contact;
use Modules\Accounting\Entities\Product;

class EnrollmentDetails extends Model
{
    use HasFactory;

    protected $guarded = ['id'];


    public function contact():BelongsTo
    {
        return $this->belongsTo(Contact::class, 'contact_id');
    }

    public function product():BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function enrollmentManagement()
    {
        return $this->hasOne(EnrollmentManagements::class, 'enrollment_detail_id');
    }

    public function enrolmentStudentRegistration():BelongsTo
    {
        return $this->belongsTo(EnrollmentStudentRegistrations::class, 'registration_student_id');
    }

    public function businessLocationSite():BelongsTo
    {
        return $this->belongsTo(BusinessLocationSite::class, 'business_locations_sites_id');
    }

    protected static function newFactory()
    {
        return \Modules\EnrollmentManagements\Database\factories\EnrollmentDetailsFactory::new();
    }
}
