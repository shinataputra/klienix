<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('app_title')->nullable()->after('client_type');
            $table->string('database_type', 30)->nullable()->after('target_users');
            $table->string('framework_preference', 30)->nullable()->after('database_type');
            $table->string('deployment_type', 30)->nullable()->after('framework_preference');
            $table->text('existing_system')->nullable()->after('deployment_type');
            $table->text('core_modules')->nullable()->after('existing_system');
            $table->text('integrations')->nullable()->after('core_modules');
            $table->text('reference_examples')->nullable()->after('integrations');
            $table->text('technical_notes')->nullable()->after('reference_examples');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'app_title',
                'database_type',
                'framework_preference',
                'deployment_type',
                'existing_system',
                'core_modules',
                'integrations',
                'reference_examples',
                'technical_notes',
            ]);
        });
    }
};
