<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'invoice_no',
        'delivery_challan_id',
        'customer_name',
        'customer_address',
        'date',
        'due_date',
        'po_number',
        'po_date',
        'pr_number',
        'pr_date',
        'items', // ✅ Make sure this is included
        'subtotal',
        'tax_amount',
        'grand_total',
        'status'
    ];

    protected $attributes = [
        'status' => 'pending',
        'subtotal' => 0,
        'tax_amount' => 0,
        'grand_total' => 0,
        'items' => '[]'
    ];

    protected $casts = [
        'items' => 'array', // ✅ Make sure this cast is present
        'date' => 'date',
        'due_date' => 'date',
        'po_date' => 'date',
        'pr_date' => 'date',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'grand_total' => 'decimal:2'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->invoice_no)) {
                $model->invoice_no = static::generateInvoiceNo();
            }
        });

        // Update delivery challan status when invoice is created
        static::created(function ($model) {
            if ($model->delivery_challan) {
                $model->delivery_challan->update(['status' => 'invoiced']);
            }
        });
    }

    public static function generateInvoiceNo()
    {
        $lastInvoice = static::latest()->first();
        if ($lastInvoice) {
            $lastNumber = (int) str_replace('INV-', '', $lastInvoice->invoice_no);
            return 'INV-' . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        }
        return 'INV-0001';
    }

    public function deliveryChallan()
    {
        return $this->belongsTo(DeliveryChallan::class);
    }

    public static function createFromChallan($challanId, array $itemsWithPrices)
    {
        $challan = DeliveryChallan::findOrFail($challanId);

        // Calculate totals from user input prices
        $subtotal = 0;
        $invoiceItems = [];

        foreach ($itemsWithPrices as $itemData) {
            $total = $itemData['quantity'] * $itemData['unit_price'];
            $subtotal += $total;

            $invoiceItems[] = [
                'description' => $itemData['description'],
                'quantity' => $itemData['quantity'],
                'unit' => $itemData['unit'],
                'unit_price' => $itemData['unit_price'],
                'total' => $total
            ];
        }

        $taxAmount = 0; // You can add tax calculation logic here
        $grandTotal = $subtotal + $taxAmount;

        // Create invoice
        $invoice = static::create([
            'delivery_challan_id' => $challanId,
            'customer_name' => $challan->customer_name,
            'customer_address' => $challan->customer_address,
            'date' => now()->format('Y-m-d'),
            'due_date' => now()->addDays(30)->format('Y-m-d'),
            'po_number' => $challan->po_number,
            'po_date' => $challan->po_date,
            'pr_number' => $challan->pr_number,
            'pr_date' => $challan->pr_date,
            'items' => $invoiceItems, // ✅ Store items with prices as JSON
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'grand_total' => $grandTotal,
            'status' => 'pending'
        ]);

        return $invoice;
    }
}