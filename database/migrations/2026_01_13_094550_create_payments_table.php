<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            
            // Foreign key to expense_splits
            $table->foreignId('expense_split_id')
                  ->constrained('expense_splits')
                  ->cascadeOnDelete();
            
            // Foreign key to user (who is making the payment)
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();
            
            // Payment amount
            $table->decimal('amount', 10, 2);
            
            // Currency (default INR for Razorpay)
            $table->string('currency', 3)->default('INR');
            
            // Payment method (razorpay, cash, upi, bank_transfer, etc.)
            $table->string('payment_method', 50)->default('razorpay');
            
            // Payment status (pending, authorized, captured, failed, refunded)
            $table->enum('status', [
                'pending',
                'authorized',
                'captured',
                'failed',
                'refunded',
                'partially_refunded'
            ])->default('pending');
            
            // Razorpay specific fields
            $table->string('razorpay_payment_id')->nullable()->unique();
            $table->string('razorpay_order_id')->nullable();
            $table->string('razorpay_signature')->nullable();
            
            // Razorpay response data (store full response as JSON)
            $table->json('razorpay_response')->nullable();
            
            // Additional metadata
            $table->text('notes')->nullable();
            $table->string('failure_reason')->nullable();
            
            // Timestamps
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            
            // Indexes for better query performance
            $table->index('expense_split_id');
            $table->index('user_id');
            $table->index('status');
            $table->index('razorpay_payment_id');
            $table->index('razorpay_order_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
