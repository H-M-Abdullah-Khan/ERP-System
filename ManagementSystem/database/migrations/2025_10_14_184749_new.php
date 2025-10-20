<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotations', function (Blueprint $table) {
            $table->id();
            $table->string('quotation_no')->unique();
            $table->string('customer_name');
            $table->text('customer_address');
            $table->date('date');
            $table->string('pr_number')->nullable(); 
            $table->date('pr_date')->nullable(); 
            $table->date('due_date')->nullable(); 
            $table->decimal('grand_total', 10, 2)->default(0);
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        Schema::create('delivery_challans', function (Blueprint $table) {
            $table->id();
            $table->string('challan_no')->unique();
            $table->string('customer_name');
            $table->text('customer_address');
            $table->date('date');
            $table->string('po_number');
            $table->date('po_date');
            $table->string('pr_number')->nullable();
            $table->date('pr_date')->nullable(); 
            $table->date('due_date')->nullable(); 
            $table->json('items')->nullable(); // ✅ ADDED: JSON field for storing items
            $table->string('status')->default('pending');
            $table->timestamps();
        });
        
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no')->unique();
            $table->foreignId('delivery_challan_id')->constrained()->onDelete('cascade');
            $table->string('customer_name');
            $table->text('customer_address');
            $table->date('date');
            $table->date('due_date');
            $table->string('po_number');
            $table->date('po_date');
            $table->string('pr_number')->nullable();
            $table->date('pr_date')->nullable(); 
            $table->decimal('subtotal', 10, 2);
            $table->decimal('tax_amount', 10, 2);
            $table->decimal('grand_total', 10, 2);
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('delivery_challans');
        Schema::dropIfExists('quotations');
    }
};