<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('hosting_package', 40)->nullable()->after('hosting_required');
            $table->decimal('server_setup_fee', 12, 2)->default(0)->after('package_price');
            $table->decimal('total_payment', 12, 2)->default(0)->after('server_setup_fee');
            $table->longText('app_flow_brief')->nullable()->after('technical_notes');
            $table->json('feature_scope_details')->nullable()->after('app_flow_brief');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'hosting_package',
                'server_setup_fee',
                'total_payment',
                'app_flow_brief',
                'feature_scope_details',
            ]);
        });
    }
};
