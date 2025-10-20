<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryChallan extends Model
{
    protected $fillable = [
        'challan_no',
        'customer_name',
        'customer_address',
        'date',
        'po_number',
        'po_date',
        'pr_number',
        'pr_date',
        'due_date',
        'items', // JSON field for storing items
        'status'
    ];

    protected $attributes = [
        'status' => 'pending',
        'items' => '[]' // Empty JSON array as default
    ];

    protected $casts = [
        'items' => 'array',
        'date' => 'date',
        'po_date' => 'date',
        'pr_date' => 'date',
        'due_date' => 'date'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->challan_no)) {
                $model->challan_no = static::generateChallanNo();
            }
        });
    }

    public static function generateChallanNo()
    {
        $lastChallan = static::latest()->first();
        if ($lastChallan) {
            $lastNumber = (int) str_replace('DC-', '', $lastChallan->challan_no);
            return 'DC-' . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        }
        return 'DC-0001';
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}