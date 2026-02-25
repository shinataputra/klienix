<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('spec_adjustment_fee', 12, 2)->default(0)->after('package_price');
            $table->decimal('feature_addon_fee', 12, 2)->default(0)->after('spec_adjustment_fee');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'spec_adjustment_fee',
                'feature_addon_fee',
            ]);
        });
    }
};
