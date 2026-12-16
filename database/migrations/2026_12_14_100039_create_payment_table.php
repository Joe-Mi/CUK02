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

            $table->foreignId('customer_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('ticket_type_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('ticket_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('checkout_request_id')->unique();
            $table->string('merchant_request_id');

            $table->decimal('amount', 10, 2);

            $table->enum('status', [
                'pending',
                'paid',
                'failed'
            ])->default('pending');

            $table->string('result_code')->nullable();

            $table->text('result_description')->nullable();

            $table->string('mpesa_receipt_number')
                ->nullable()
                ->unique();

            $table->timestamp('paid_at')->nullable();

            $table->index('status');

            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment');
    }
};
