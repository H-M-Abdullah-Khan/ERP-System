<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    protected $fillable = [
        'quotation_no',
        'customer_name',
        'customer_address',
        'date',
        'pr_number',
        'pr_date',
        'due_date',
        'grand_total',
        'status'
    ];

    protected $attributes = [
        'grand_total' => 0,
        'status' => 'pending'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->quotation_no)) {
                $model->quotation_no = static::generateQuotationNo();
            }
        });
    }

    public static function generateQuotationNo()
    {
        $lastQuotation = static::latest()->first();
        if ($lastQuotation) {
            $lastNumber = (int) str_replace('Q-', '', $lastQuotation->quotation_no);
            return 'Q-' . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        }
        return 'Q-0001';
    }
}