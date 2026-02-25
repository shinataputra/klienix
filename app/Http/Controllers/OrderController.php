<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderFeature;
use App\Models\Prompt;
use App\Services\PackageEngineService;
use App\Services\PromptGeneratorService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly PackageEngineService $packageEngineService,
        private readonly PromptGeneratorService $promptGeneratorService
    ) {
    }

    public function create(): View
    {
        $features = $this->packageEngineService->checklistFeatures();

        return view('orders.create', compact('features'));
    }

    public function edit(Order $order): View
    {
        $order->load('features');
        $features = $this->packageEngineService->checklistFeatures();

        return view('orders.create', compact('features', 'order'));
    }

    public function store(Request $request): RedirectResponse
    {
        return $this->saveOrder($request);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        return $this->saveOrder($request, $order);
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return redirect()->route('dashboard')->with('success', 'Order berhasil dihapus.');
    }

    public function show(Order $order): View
    {
        $order->load(['package', 'features', 'prompt', 'creator']);

        return view('orders.show', compact('order'));
    }

    public function nota(Order $order)
    {
        $order->load(['package', 'features']);

        $pdf = Pdf::loadView('orders.nota_pdf', [
            'order' => $order,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('nota-'.$order->order_number.'.pdf');
    }

    public function regeneratePrompt(Order $order): RedirectResponse
    {
        $order->load(['package', 'features']);
        $promptContent = $this->promptGeneratorService->generate($order);

        Prompt::updateOrCreate(
            ['order_id' => $order->id],
            ['content' => $promptContent, 'generated_at' => now()]
        );

        return back()->with('success', 'Prompt developer berhasil di-generate ulang.');
    }

    private function generateOrderNumber(): string
    {
        $prefix = 'AOS-'.now()->format('Ymd');
        $latestCount = Order::query()
            ->whereDate('created_at', now()->toDateString())
            ->count() + 1;

        return sprintf('%s-%04d', $prefix, $latestCount);
    }

    private function saveOrder(Request $request, ?Order $order = null): RedirectResponse
    {
        $isEdit = $order !== null;
        $validated = $request->validate($this->rules());

        $selectedFeatureIds = $validated['features'] ?? [];
        $selectedFeatureMap = OrderFeature::query()
            ->whereIn('id', $selectedFeatureIds)
            ->pluck('feature_key')
            ->all();

        $dynamicErrors = $this->dynamicValidationErrors($validated, $selectedFeatureMap);
        if ($dynamicErrors !== []) {
            return back()->withErrors($dynamicErrors)->withInput();
        }

        $serverSetupFee = (float) ($validated['server_setup_fee'] ?? 0);
        if ($serverSetupFee <= 0) {
            if ($validated['deployment_type'] === 'online') {
                $serverSetupFee = 200000;
            }
            if ($validated['deployment_type'] === 'online-domain') {
                $serverSetupFee = 350000;
            }
        }

        $featureScopeDetails = [
            'multi_role_total_users' => $validated['detail_multi_role_total_users'] ?? null,
            'multi_role_role_list' => $validated['detail_multi_role_role_list'] ?? null,
            'api_integration_list' => $validated['detail_api_integration_list'] ?? null,
            'payment_gateway_provider' => $validated['detail_payment_gateway_provider'] ?? null,
            'notification_whatsapp_template' => $validated['detail_notification_whatsapp_template'] ?? null,
            'import_excel_template' => $validated['detail_import_excel_template'] ?? null,
        ];

        $calculation = $this->packageEngineService->resolve(
            $validated['features'] ?? [],
            $validated['hosting_package'] !== 'none',
            Carbon::parse($validated['deadline'])
        );

        $frameworkFeeMap = [
            'no-framework' => 0,
            'ci' => 100000,
            'laravel' => 200000,
            'nextjs' => 300000,
        ];
        $databaseFeeMap = [
            'mysql' => 0,
            'postgresql' => 100000,
        ];
        $featureAddonMap = [
            'multi_role' => 100000,
            'api_integration' => 200000,
            'payment_gateway' => 250000,
        ];

        $specAdjustmentFee = (float) (($frameworkFeeMap[$validated['framework_preference']] ?? 0) + ($databaseFeeMap[$validated['database_type']] ?? 0));
        $featureAddonFee = 0.0;
        foreach ($selectedFeatureMap as $featureKey) {
            $featureAddonFee += (float) ($featureAddonMap[$featureKey] ?? 0);
        }

        $totalPayment = (float) $calculation['package']->price + $specAdjustmentFee + $featureAddonFee + $serverSetupFee;

        $payload = [
            'package_id' => $calculation['package']->id,
            'client_name' => $validated['client_name'],
            'contact_whatsapp' => $validated['contact_whatsapp'],
            'client_type' => $validated['client_type'],
            'app_title' => $validated['app_title'],
            'main_problem' => $validated['main_problem'],
            'target_users' => $validated['target_users'],
            'database_type' => $validated['database_type'],
            'framework_preference' => $validated['framework_preference'],
            'deployment_type' => $validated['deployment_type'],
            'existing_system' => $validated['existing_system'] ?? null,
            'core_modules' => $validated['core_modules'] ?? null,
            'integrations' => $validated['integrations'] ?? null,
            'reference_examples' => $validated['reference_examples'] ?? null,
            'technical_notes' => $validated['technical_notes'] ?? null,
            'app_flow_brief' => $validated['app_flow_brief'],
            'feature_scope_details' => $featureScopeDetails,
            'deadline' => $validated['deadline'],
            'hosting_required' => $validated['hosting_package'] !== 'none',
            'hosting_package' => $validated['hosting_package'],
            'additional_notes' => $validated['additional_notes'] ?? null,
            'total_points' => $calculation['total_points'],
            'package_price' => $calculation['package']->price,
            'spec_adjustment_fee' => $specAdjustmentFee,
            'feature_addon_fee' => $featureAddonFee,
            'server_setup_fee' => $serverSetupFee,
            'total_payment' => $totalPayment,
            'down_payment' => $validated['down_payment'] ?? 0,
            'estimated_finish_date' => $validated['estimated_finish_date'] ?? null,
        ];

        if (! $isEdit) {
            $payload['order_number'] = $this->generateOrderNumber();
            $payload['user_id'] = $request->user()->id;
            $payload['order_date'] = now()->toDateString();
            $payload['status'] = 'baru';
            $order = Order::create($payload);
        } else {
            $order->update($payload);
        }

        $syncData = [];
        foreach ($calculation['features'] as $feature) {
            $syncData[$feature->id] = [
                'points_snapshot' => $feature->points,
                'feature_name_snapshot' => $feature->feature_name,
            ];
        }
        $order->features()->sync($syncData);

        $promptContent = $this->promptGeneratorService->generate($order->fresh(['package', 'features']));
        Prompt::updateOrCreate(
            ['order_id' => $order->id],
            ['content' => $promptContent, 'generated_at' => now()]
        );

        return redirect()->route('orders.show', $order)->with(
            'success',
            $isEdit ? 'Order berhasil diperbarui.' : 'Order berhasil disimpan, paket dan prompt sudah dibuat otomatis.'
        );
    }

    private function rules(): array
    {
        return [
            'client_name' => ['required', 'string', 'max:120'],
            'contact_whatsapp' => ['required', 'string', 'max:30'],
            'client_type' => ['required', 'in:pribadi,sekolah,umkm,lembaga-instansi'],
            'app_title' => ['required', 'string', 'max:150'],
            'main_problem' => ['required', 'string'],
            'target_users' => ['required', 'string'],
            'database_type' => ['required', 'in:mysql,postgresql'],
            'framework_preference' => ['required', 'in:no-framework,laravel,ci,nextjs'],
            'deployment_type' => ['required', 'in:lokal,online,online-domain'],
            'existing_system' => ['nullable', 'string'],
            'core_modules' => ['nullable', 'string'],
            'integrations' => ['nullable', 'string'],
            'reference_examples' => ['nullable', 'string'],
            'technical_notes' => ['nullable', 'string'],
            'app_flow_brief' => ['required', 'string'],
            'features' => ['nullable', 'array'],
            'features.*' => ['integer', 'exists:order_features,id'],
            'detail_multi_role_total_users' => ['nullable', 'integer', 'min:1'],
            'detail_multi_role_role_list' => ['nullable', 'string'],
            'detail_api_integration_list' => ['nullable', 'string'],
            'detail_payment_gateway_provider' => ['nullable', 'string'],
            'detail_notification_whatsapp_template' => ['nullable', 'string'],
            'detail_import_excel_template' => ['nullable', 'string'],
            'hosting_package' => ['required', 'in:none,server-only,server-domain-package'],
            'server_setup_fee' => ['nullable', 'numeric', 'min:0'],
            'deadline' => ['required', 'date'],
            'additional_notes' => ['nullable', 'string'],
            'down_payment' => ['nullable', 'numeric', 'min:0'],
            'estimated_finish_date' => ['nullable', 'date'],
        ];
    }

    private function dynamicValidationErrors(array $validated, array $selectedFeatureMap): array
    {
        $dynamicErrors = [];
        if (in_array('multi_role', $selectedFeatureMap, true)) {
            if (empty($validated['detail_multi_role_total_users'])) {
                $dynamicErrors['detail_multi_role_total_users'] = 'Isi jumlah user untuk fitur Multi role.';
            }
            if (empty(trim((string) ($validated['detail_multi_role_role_list'] ?? '')))) {
                $dynamicErrors['detail_multi_role_role_list'] = 'Isi daftar user/role untuk fitur Multi role.';
            }
        }
        if (in_array('api_integration', $selectedFeatureMap, true) && empty(trim((string) ($validated['detail_api_integration_list'] ?? '')))) {
            $dynamicErrors['detail_api_integration_list'] = 'Isi detail API integrasi yang dibutuhkan.';
        }
        if (in_array('payment_gateway', $selectedFeatureMap, true) && empty(trim((string) ($validated['detail_payment_gateway_provider'] ?? '')))) {
            $dynamicErrors['detail_payment_gateway_provider'] = 'Isi provider payment gateway.';
        }
        if (in_array('notification_whatsapp', $selectedFeatureMap, true) && empty(trim((string) ($validated['detail_notification_whatsapp_template'] ?? '')))) {
            $dynamicErrors['detail_notification_whatsapp_template'] = 'Isi skenario notifikasi WhatsApp.';
        }
        if (in_array('import_excel', $selectedFeatureMap, true) && empty(trim((string) ($validated['detail_import_excel_template'] ?? '')))) {
            $dynamicErrors['detail_import_excel_template'] = 'Isi format/template import Excel.';
        }

        return $dynamicErrors;
    }
}
