<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('licenses', function (Blueprint $table) {
            $table->id();
            $table->string('license_key', 64)->unique();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['standard', 'extended', 'lifetime'])->default('standard');
            $table->enum('status', ['active', 'expired', 'suspended', 'revoked'])->default('active');
            $table->integer('max_activations')->default(1);
            $table->integer('activations_count')->default(0);
            $table->timestamp('purchased_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->string('purchase_code')->nullable();
            $table->string('order_id')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['license_key', 'status']);
            $table->index('purchase_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('licenses');
    }
};
