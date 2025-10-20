<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quotation;
use App\Models\DeliveryChallan;
use App\Models\Invoice;

class DashboardController extends Controller
{
    // QUOTATIONS
    public function quotations()
    {
        $quotations = Quotation::latest()->get();
        $nextQuotationNo = Quotation::generateQuotationNo();
        return view('quotations', compact('quotations', 'nextQuotationNo'));
    }

    public function createQuotation(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_address' => 'required|string',
            'quotation_no' => 'required|string|unique:quotations,quotation_no',
            'date' => 'required|date',
            'pr_number' => 'nullable|string',
            'pr_date' => 'nullable|date',
            'due_date' => 'nullable|date',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit' => 'required|string',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        // Calculate grand total
        $grandTotal = 0;
        foreach ($request->items as $item) {
            $grandTotal += $item['quantity'] * $item['unit_price'];
        }

        // Create quotation
        Quotation::create([
            'quotation_no' => $request->quotation_no,
            'customer_name' => $request->customer_name,
            'customer_address' => $request->customer_address,
            'date' => $request->date,
            'pr_number' => $request->pr_number,
            'pr_date' => $request->pr_date,
            'due_date' => $request->due_date,
            'grand_total' => $grandTotal,
        ]);

        return redirect()->route('quotations')->with('success', 'Quotation created successfully!');
    }

    // DELIVERY CHALLANS
    public function deliveryChallans()
    {
        $challans = DeliveryChallan::latest()->get();
        $nextChallanNo = DeliveryChallan::generateChallanNo();
        return view('delivery-challans', compact('challans', 'nextChallanNo'));
    }

    public function createDeliveryChallan(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_address' => 'required|string',
            'po_number' => 'required|string',
            'po_date' => 'required|date',
            'pr_number' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.unit' => 'required|string',
        ]);

        try {
            // Create delivery challan with items as JSON
            DeliveryChallan::create([
                'customer_name' => $request->customer_name,
                'customer_address' => $request->customer_address,
                'date' => now()->format('Y-m-d'), // Auto current date
                'po_number' => $request->po_number,
                'po_date' => $request->po_date,
                'pr_number' => $request->pr_number,
                'items' => $request->items, // Store as JSON
                'status' => 'pending'
            ]);

            return redirect()->route('delivery.challans')->with('success', 'Delivery Challan created successfully!');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error creating delivery challan: ' . $e->getMessage());
        }
    }

    // INVOICES
    public function invoices()
    {
        $invoices = Invoice::with('deliveryChallan')->latest()->get();
        // Only show pending delivery challans (not yet invoiced)
        $deliveryChallans = DeliveryChallan::where('status', 'pending')->get();
        $nextInvoiceNo = Invoice::generateInvoiceNo();

        return view('invoices', compact('invoices', 'deliveryChallans', 'nextInvoiceNo'));
    }

    public function createInvoice(Request $request)
    {
        $request->validate([
            'delivery_challan_id' => 'required|exists:delivery_challans,id',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit' => 'required|string',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        try {
            // Create invoice from delivery challan
            $invoice = Invoice::createFromChallan($request->delivery_challan_id, $request->items);

            return response()->json([
                'success' => true,
                'message' => 'Invoice created successfully!',
                'invoice_id' => $invoice->id
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating invoice: ' . $e->getMessage()
            ], 500);
        }
    }

    // AJAX: Get delivery challan data for invoice form - FIXED VERSION
    public function getChallanData($challanId)
    {
        try {
            $challan = DeliveryChallan::findOrFail($challanId);
            
            return response()->json([
                'success' => true,
                'challan' => [
                    'id' => $challan->id,
                    'challan_no' => $challan->challan_no,
                    'customer_name' => $challan->customer_name,
                    'customer_address' => $challan->customer_address,
                    'date' => $challan->date,
                    'po_number' => $challan->po_number,
                    'po_date' => $challan->po_date,
                    'pr_number' => $challan->pr_number,
                    'pr_date' => $challan->pr_date,
                ],
                'items' => $challan->items // This will be the JSON items array
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Delivery challan not found'
            ], 404);
        }
    }

    // REPORTS
    public function reports()
    {
        $invoices = Invoice::with(['deliveryChallan', 'items'])->latest()->get();

        $summary = [
            'total_invoices' => $invoices->count(),
            'total_amount' => $invoices->sum('grand_total'),
            'pending_amount' => $invoices->where('status', 'pending')->sum('grand_total'),
            'paid_amount' => $invoices->where('status', 'paid')->sum('grand_total'),
        ];

        return view('reports', compact('invoices', 'summary'));
    }
}