<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_order_feature', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_feature_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('points_snapshot');
            $table->string('feature_name_snapshot');
            $table->timestamps();
            $table->unique(['order_id', 'order_feature_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_order_feature');
    }
};
