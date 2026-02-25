<?php

namespace Database\Seeders;

use App\Models\OrderFeature;
use Illuminate\Database\Seeder;

class OrderFeatureSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'feature_key' => 'login',
                'feature_name' => 'Login',
                'points' => 2,
                'is_auto' => false,
            ],
            [
                'feature_key' => 'multi_role',
                'feature_name' => 'Multi role',
                'points' => 3,
                'is_auto' => false,
            ],
            [
                'feature_key' => 'export_pdf',
                'feature_name' => 'Export PDF',
                'points' => 1,
                'is_auto' => false,
            ],
            [
                'feature_key' => 'import_excel',
                'feature_name' => 'Import Excel',
                'points' => 2,
                'is_auto' => false,
            ],
            [
                'feature_key' => 'dashboard_admin',
                'feature_name' => 'Dashboard Admin',
                'points' => 2,
                'is_auto' => false,
            ],
            [
                'feature_key' => 'api_integration',
                'feature_name' => 'Integrasi API Pihak Ketiga',
                'points' => 3,
                'is_auto' => false,
            ],
            [
                'feature_key' => 'notification_whatsapp',
                'feature_name' => 'Notifikasi WhatsApp',
                'points' => 2,
                'is_auto' => false,
            ],
            [
                'feature_key' => 'report_excel',
                'feature_name' => 'Laporan Excel',
                'points' => 1,
                'is_auto' => false,
            ],
            [
                'feature_key' => 'approval_flow',
                'feature_name' => 'Approval Workflow',
                'points' => 2,
                'is_auto' => false,
            ],
            [
                'feature_key' => 'payment_gateway',
                'feature_name' => 'Payment Gateway',
                'points' => 3,
                'is_auto' => false,
            ],
            [
                'feature_key' => 'hosting',
                'feature_name' => 'Hosting',
                'points' => 1,
                'is_auto' => true,
            ],
            [
                'feature_key' => 'deadline_today',
                'feature_name' => 'Deadline hari ini',
                'points' => 2,
                'is_auto' => true,
            ],
        ];

        foreach ($items as $item) {
            OrderFeature::updateOrCreate(
                ['feature_key' => $item['feature_key']],
                [
                    'feature_name' => $item['feature_name'],
                    'points' => $item['points'],
                    'description' => null,
                    'is_auto' => $item['is_auto'],
                    'is_active' => true,
                ]
            );
        }
    }
}
