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
        Schema::create('withdrawal_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->string('code');
            $table->decimal('amount', 10, 2);
            $table->tinyInteger('status')->default(0);
            $table->json('bank_details_snapshot')->comment('Snapshot of bank details at time of request');
            $table->text('admin_note')->nullable();
            $table->string('transaction_reference')->nullable()->comment('Bank transfer reference');
            $table->timestamp('processed_at')->nullable();
            $table->foreignId('processed_by')->nullable()
                ->constrained('admins')
                ->nullOnDelete();
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('withdrawal_requests');
    }
};
