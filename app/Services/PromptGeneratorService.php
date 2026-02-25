<?php

namespace App\Services;

use App\Models\Order;

class PromptGeneratorService
{
    public function generate(Order $order): string
    {
        $featureList = $order->features->map(
            fn ($feature) => '- '.$feature->pivot->feature_name_snapshot
        )->implode("\n");

        $frameworkMap = [
            'no-framework' => 'PHP Native (MVC)',
            'laravel' => 'Laravel',
            'ci' => 'CodeIgniter',
            'nextjs' => 'Next.js',
        ];

        $deployMap = [
            'lokal' => 'Lokal',
            'online' => 'Online',
            'online-domain' => 'Online + Domain',
        ];

        $featureScope = $order->feature_scope_details ?? [];

        return implode("\n", [
            'PROMPT VIBE CODING (TEKNIS SAJA)',
            '',
            'Buat aplikasi berdasarkan spesifikasi berikut.',
            '',
            'KONTEKS PRODUK',
            '- Nama aplikasi: '.$order->app_title,
            '- Tujuan utama: '.$order->main_problem,
            '- Target pengguna: '.$order->target_users,
            '- Deadline implementasi: '.$order->deadline->format('d-m-Y'),
            '',
            'SPESIFIKASI TEKNIS',
            '- Framework: '.($frameworkMap[$order->framework_preference] ?? ($order->framework_preference ?: '-')),
            '- Database: '.strtoupper($order->database_type ?? '-'),
            '- Deploy target: '.($deployMap[$order->deployment_type] ?? ($order->deployment_type ?: '-')),
            '- Kebutuhan hosting: '.str_replace('-', ' ', (string) ($order->hosting_package ?? '-')),
            '',
            'FITUR WAJIB',
            $featureList !== '' ? $featureList : '- Tidak ada fitur checklist.',
            '',
            'DETAIL FITUR KRITIS',
            '- Multi role jumlah user: '.($featureScope['multi_role_total_users'] ?? '-'),
            '- Multi role daftar role/user: '.($featureScope['multi_role_role_list'] ?? '-'),
            '- API integrasi: '.($featureScope['api_integration_list'] ?? '-'),
            '- Payment gateway provider: '.($featureScope['payment_gateway_provider'] ?? '-'),
            '- Skenario notifikasi WhatsApp: '.($featureScope['notification_whatsapp_template'] ?? '-'),
            '- Template import Excel: '.($featureScope['import_excel_template'] ?? '-'),
            '',
            'DESKRIPSI PROSES BISNIS',
            '- Alur aplikasi dari hasil brief: '.($order->app_flow_brief ?: 'Tidak ada'),
            '- Modul inti: '.($order->core_modules ?: 'Tidak diisi'),
            '- Sistem existing: '.($order->existing_system ?: 'Tidak ada'),
            '- Integrasi tambahan: '.($order->integrations ?: 'Tidak ada'),
            '- Referensi aplikasi: '.($order->reference_examples ?: 'Tidak ada'),
            '- Catatan teknis tambahan: '.($order->technical_notes ?: 'Tidak ada'),
            '',
            'OUTPUT YANG WAJIB DIHASILKAN',
            '- Struktur migration dan relasi tabel yang rapi.',
            '- Implementasi backend + validasi request.',
            '- Halaman UI data-first yang cepat dipakai.',
            '- Alur CRUD/modul sesuai fitur wajib.',
            '- Test ringan untuk jalur utama.',
            '',
            'BATASAN SCOPE',
            '- Jangan menambah fitur di luar daftar wajib.',
            '- Jangan ubah stack teknologi tanpa instruksi.',
            '- Utamakan kode yang maintainable dan production-ready.',
        ]);
    }
}
