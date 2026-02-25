<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderFeature;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_cs_can_create_order_and_package_is_calculated(): void
    {
        Carbon::setTestNow('2026-02-21 09:00:00');

        $this->seed();

        $user = User::where('email', 'cs@apporder.local')->firstOrFail();
        $loginFeature = OrderFeature::where('feature_key', 'login')->firstOrFail();
        $multiRoleFeature = OrderFeature::where('feature_key', 'multi_role')->firstOrFail();

        $response = $this->actingAs($user)->post(route('orders.store'), [
            'client_name' => 'PT Maju',
            'contact_whatsapp' => '081234567890',
            'client_type' => 'umkm',
            'app_title' => 'Sistem Pendataan UMKM',
            'main_problem' => 'Pendataan masih manual',
            'target_users' => 'Admin internal',
            'database_type' => 'mysql',
            'framework_preference' => 'laravel',
            'deployment_type' => 'online',
            'hosting_package' => 'server-domain-package',
            'app_flow_brief' => 'Admin login, input transaksi, approval manager, generate laporan.',
            'existing_system' => 'Belum ada',
            'core_modules' => 'Master data, transaksi, laporan',
            'integrations' => 'WhatsApp API',
            'reference_examples' => 'Aplikasi A',
            'technical_notes' => 'Audit trail wajib',
            'deadline' => Carbon::today()->toDateString(),
            'features' => [$loginFeature->id, $multiRoleFeature->id],
            'detail_multi_role_total_users' => 3,
            'detail_multi_role_role_list' => 'Admin, Operator, Manager',
            'additional_notes' => 'Prioritas cepat',
            'down_payment' => 500000,
            'estimated_finish_date' => Carbon::today()->addDays(7)->toDateString(),
        ]);

        $response->assertRedirect();
        $this->assertDatabaseCount('orders', 1);

        $order = Order::with('package')->firstOrFail();
        $this->assertSame('Paket Harian', $order->package->name);
        $this->assertSame(8, $order->total_points);
    }
}
