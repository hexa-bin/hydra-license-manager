<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('license_id')->constrained()->onDelete('cascade');
            $table->string('domain')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('machine_id')->nullable();
            $table->string('user_agent')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('activated_at');
            $table->timestamp('deactivated_at')->nullable();
            $table->timestamps();
            
            $table->index(['license_id', 'is_active']);
            $table->index('domain');
            $table->index('machine_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activations');
    }
};
