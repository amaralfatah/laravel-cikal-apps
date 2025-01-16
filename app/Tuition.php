<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Tuition extends Model
{
    protected $table = 'tuitions';

    protected $fillable = [
        'business_location_id',
        'business_locations_sites_id',
        'business_units_id',
        'business_id',
        'student_id',
        'student_name',
        'academic_year',
        'school_location',
        'alias_school',
        'bu',
        'grade',
        'payment_term',
        'discounts_ctm',
        'discounts_siblings',
        'discounts_marketing',
        'discounts_annual',
        'discounts_others',
        'invoice_date',
        'invoice_number',
        'due_date',
        'invoice_amount',
        'invoice_type',
        'period'
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'due_date' => 'date',
        'discounts_ctm' => 'decimal:2',
        'discounts_siblings' => 'decimal:2',
        'discounts_marketing' => 'decimal:2',
        'discounts_annual' => 'decimal:2',
        'discounts_others' => 'decimal:2',
        'invoice_amount' => 'decimal:2'
    ];

    protected $dates = [
        'invoice_date',
        'due_date'
    ];

    // Jika ada relasi dengan tabel student
//    public function student()
//    {
//        return $this->belongsTo(Student::class, 'student_id', 'student_id');
//    }

    // Method untuk menghitung total diskon
    public function getTotalDiscountAttribute()
    {
        return $this->discounts_ctm +
            $this->discounts_siblings +
            $this->discounts_marketing +
            $this->discounts_annual +
            $this->discounts_others;
    }

    // Scope untuk filter berdasarkan tahun akademik
    public function scopeAcademicYear($query, $year)
    {
        return $query->where('academic_year', $year);
    }

    // Scope untuk filter berdasarkan tipe invoice
    public function scopeInvoiceType($query, $type)
    {
        return $query->where('invoice_type', $type);
    }
}
