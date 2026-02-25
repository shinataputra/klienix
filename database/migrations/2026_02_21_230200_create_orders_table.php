<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('package_id')->constrained()->restrictOnDelete();
            $table->string('client_name');
            $table->string('contact_whatsapp', 30);
            $table->enum('client_type', ['pribadi', 'sekolah', 'umkm']);
            $table->text('main_problem');
            $table->text('target_users');
            $table->date('deadline');
            $table->boolean('hosting_required')->default(false);
            $table->text('additional_notes')->nullable();
            $table->unsignedInteger('total_points');
            $table->decimal('package_price', 12, 2);
            $table->decimal('down_payment', 12, 2)->default(0);
            $table->date('estimated_finish_date')->nullable();
            $table->date('order_date');
            $table->string('status', 40)->default('baru');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
