<x-layouts.app title="Input Order">
    @php
        $isEdit = isset($order);
        $orderFeatureIds = $isEdit ? $order->features->pluck('id')->all() : [];
        $featureScope = $isEdit ? ($order->feature_scope_details ?? []) : [];
        $bootstrapData = $isEdit ? [
            'client_name' => $order->client_name,
            'contact_whatsapp' => $order->contact_whatsapp,
            'client_type' => $order->client_type,
            'app_title' => $order->app_title,
            'database_type' => $order->database_type,
            'framework_preference' => $order->framework_preference,
            'main_problem' => $order->main_problem,
            'target_users' => $order->target_users,
            'deployment_type' => $order->deployment_type,
            'hosting_package' => $order->hosting_package,
            'server_setup_fee' => (float) $order->server_setup_fee,
            'deadline' => optional($order->deadline)->format('Y-m-d'),
            'down_payment' => (float) $order->down_payment,
            'estimated_finish_date' => optional($order->estimated_finish_date)->format('Y-m-d'),
            'app_flow_brief' => $order->app_flow_brief,
            'existing_system' => $order->existing_system,
            'core_modules' => $order->core_modules,
            'integrations' => $order->integrations,
            'reference_examples' => $order->reference_examples,
            'technical_notes' => $order->technical_notes,
            'additional_notes' => $order->additional_notes,
        ] : null;
        $hasOldInput = session()->getOldInput() !== [];
    @endphp
    <div class="rounded border bg-white p-6">
        <h1 class="mb-1 text-xl font-semibold">{{ $isEdit ? 'Edit Order (Step)' : 'Input Order Baru (Step)' }}</h1>
        <p class="mb-6 text-sm text-slate-500">Lengkapi step secara berurutan agar brief developer lebih akurat.</p>

        <div class="mb-6 grid gap-2 text-xs sm:grid-cols-4">
            <div class="step-indicator rounded border px-3 py-2 font-medium" data-step-indicator="1">Step 1: Identitas</div>
            <div class="step-indicator rounded border px-3 py-2 font-medium" data-step-indicator="2">Step 2: Spesifikasi</div>
            <div class="step-indicator rounded border px-3 py-2 font-medium" data-step-indicator="3">Step 3: Deploy</div>
            <div class="step-indicator rounded border px-3 py-2 font-medium" data-step-indicator="4">Step 4: Teknis</div>
        </div>

        <form action="{{ $isEdit ? route('orders.update', $order) : route('orders.store') }}" method="POST" class="space-y-6" id="orderWizardForm">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <section class="wizard-step space-y-4" data-step="1">
                <h2 class="font-semibold">A. Identitas</h2>
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-medium">Nama Klien</label>
                        <input type="text" name="client_name" value="{{ old('client_name') }}" class="w-full rounded border px-3 py-2" required>
                        @error('client_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium">Kontak WhatsApp</label>
                        <input type="text" name="contact_whatsapp" value="{{ old('contact_whatsapp') }}" class="w-full rounded border px-3 py-2" required>
                        @error('contact_whatsapp')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium">Jenis Klien</label>
                        <select name="client_type" class="w-full rounded border px-3 py-2" required>
                            <option value="">Pilih</option>
                            <option value="pribadi" @selected(old('client_type') === 'pribadi')>Pribadi</option>
                            <option value="sekolah" @selected(old('client_type') === 'sekolah')>Sekolah</option>
                            <option value="umkm" @selected(old('client_type') === 'umkm')>UMKM</option>
                            <option value="lembaga-instansi" @selected(old('client_type') === 'lembaga-instansi')>Lembaga/Instansi</option>
                        </select>
                        @error('client_type')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </section>

            <section class="wizard-step hidden space-y-4" data-step="2">
                <h2 class="font-semibold">B. Spesifikasi Aplikasi</h2>
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-medium">Judul Aplikasi</label>
                        <input type="text" name="app_title" value="{{ old('app_title') }}" class="w-full rounded border px-3 py-2" required>
                        @error('app_title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium">Database</label>
                        <select name="database_type" class="w-full rounded border px-3 py-2" required>
                            <option value="mysql" @selected(old('database_type') === 'mysql')>MySQL</option>
                            <option value="postgresql" @selected(old('database_type') === 'postgresql')>PostgreSQL</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium">Framework</label>
                        <select name="framework_preference" class="w-full rounded border px-3 py-2" required>
                            <option value="no-framework" @selected(old('framework_preference') === 'no-framework')>PHP Native (MVC)</option>
                            <option value="laravel" @selected(old('framework_preference') === 'laravel')>Laravel</option>
                            <option value="ci" @selected(old('framework_preference') === 'ci')>CodeIgniter</option>
                            <option value="nextjs" @selected(old('framework_preference') === 'nextjs')>Next.js</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Tujuan/Masalah Utama</label>
                    <textarea name="main_problem" rows="3" class="w-full rounded border px-3 py-2" required>{{ old('main_problem') }}</textarea>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Target Pengguna</label>
                    <textarea name="target_users" rows="2" class="w-full rounded border px-3 py-2" required>{{ old('target_users') }}</textarea>
                </div>

                <div class="rounded border p-4">
                    <p class="mb-2 text-sm font-semibold">Checklist Fitur (kalkulasi paket)</p>
                    <div class="grid gap-2 md:grid-cols-2">
                        @foreach ($features as $feature)
                            <label class="flex items-center gap-2 text-sm">
                                <input
                                    type="checkbox"
                                    name="features[]"
                                    value="{{ $feature->id }}"
                                    data-feature-key="{{ $feature->feature_key }}"
                                    @checked(collect(old('features', $orderFeatureIds))->contains($feature->id))
                                >
                                <span>{{ $feature->feature_name }} (+{{ $feature->points }})</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div id="feature-detail-container" class="space-y-3">
                    <div class="feature-detail hidden rounded border p-3" data-for-feature="multi_role">
                        <p class="mb-2 text-sm font-semibold">Detail Multi Role</p>
                        <div class="grid gap-3 md:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-sm">Jumlah User</label>
                                <input type="number" min="1" name="detail_multi_role_total_users" value="{{ old('detail_multi_role_total_users', $featureScope['multi_role_total_users'] ?? null) }}" data-feature-required="multi_role" class="w-full rounded border px-3 py-2">
                                @error('detail_multi_role_total_users')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="mb-1 block text-sm">User/Role</label>
                                <input type="text" name="detail_multi_role_role_list" value="{{ old('detail_multi_role_role_list', $featureScope['multi_role_role_list'] ?? null) }}" data-feature-required="multi_role" placeholder="Contoh: Admin, Operator, Manager" class="w-full rounded border px-3 py-2">
                                @error('detail_multi_role_role_list')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="feature-detail hidden rounded border p-3" data-for-feature="api_integration">
                        <label class="mb-1 block text-sm font-semibold">Detail Integrasi API</label>
                        <textarea name="detail_api_integration_list" rows="2" data-feature-required="api_integration" class="w-full rounded border px-3 py-2" placeholder="Sebutkan API yang akan dipakai">{{ old('detail_api_integration_list', $featureScope['api_integration_list'] ?? null) }}</textarea>
                        @error('detail_api_integration_list')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="feature-detail hidden rounded border p-3" data-for-feature="payment_gateway">
                        <label class="mb-1 block text-sm font-semibold">Provider Payment Gateway</label>
                        <input type="text" name="detail_payment_gateway_provider" value="{{ old('detail_payment_gateway_provider', $featureScope['payment_gateway_provider'] ?? null) }}" data-feature-required="payment_gateway" class="w-full rounded border px-3 py-2" placeholder="Contoh: Midtrans / Xendit">
                        @error('detail_payment_gateway_provider')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="feature-detail hidden rounded border p-3" data-for-feature="notification_whatsapp">
                        <label class="mb-1 block text-sm font-semibold">Skenario Notifikasi WhatsApp</label>
                        <textarea name="detail_notification_whatsapp_template" rows="2" data-feature-required="notification_whatsapp" class="w-full rounded border px-3 py-2" placeholder="Contoh: Notif order masuk, notif status selesai">{{ old('detail_notification_whatsapp_template', $featureScope['notification_whatsapp_template'] ?? null) }}</textarea>
                        @error('detail_notification_whatsapp_template')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="feature-detail hidden rounded border p-3" data-for-feature="import_excel">
                        <label class="mb-1 block text-sm font-semibold">Template Import Excel</label>
                        <textarea name="detail_import_excel_template" rows="2" data-feature-required="import_excel" class="w-full rounded border px-3 py-2" placeholder="Jelaskan kolom wajib pada file Excel">{{ old('detail_import_excel_template', $featureScope['import_excel_template'] ?? null) }}</textarea>
                        @error('detail_import_excel_template')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </section>

            <section class="wizard-step hidden space-y-4" data-step="3">
                <h2 class="font-semibold">C. Deploy</h2>
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-medium">Mode Deploy</label>
                        <select name="deployment_type" class="w-full rounded border px-3 py-2" required>
                            <option value="lokal" @selected(old('deployment_type') === 'lokal')>Lokal</option>
                            <option value="online" @selected(old('deployment_type') === 'online')>Online (biaya setup server client)</option>
                            <option value="online-domain" @selected(old('deployment_type') === 'online-domain')>Online + Domain (biaya setup server client)</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium">Hosting</label>
                        <select name="hosting_package" class="w-full rounded border px-3 py-2" required>
                            <option value="none" @selected(old('hosting_package', 'none') === 'none')>Tanpa hosting</option>
                            <option value="server-only" @selected(old('hosting_package') === 'server-only')>Paket server</option>
                            <option value="server-domain-package" @selected(old('hosting_package') === 'server-domain-package')>Paket server + domain</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium">Biaya Setup Server (Opsional)</label>
                        <input type="number" min="0" name="server_setup_fee" value="{{ old('server_setup_fee') }}" class="w-full rounded border px-3 py-2">
                        <p class="mt-1 text-xs text-slate-500">Untuk deploy online, jika kosong akan diisi otomatis Rp 350.000.</p>
                    </div>
                </div>
            </section>

            <section class="wizard-step hidden space-y-4" data-step="4">
                <h2 class="font-semibold">D. Catatan Teknis Developer</h2>
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-medium">Deadline Klien</label>
                        <input type="date" name="deadline" value="{{ old('deadline') }}" class="w-full rounded border px-3 py-2" required>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium">Down Payment (Opsional)</label>
                        <input type="number" min="0" name="down_payment" value="{{ old('down_payment') }}" class="w-full rounded border px-3 py-2">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium">Estimasi Selesai</label>
                        <input type="date" name="estimated_finish_date" value="{{ old('estimated_finish_date') }}" class="w-full rounded border px-3 py-2">
                    </div>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Alur Aplikasi dari Brief Klien</label>
                    <textarea name="app_flow_brief" rows="4" class="w-full rounded border px-3 py-2" placeholder="Contoh alur: User login > input data > verifikasi > approve > generate laporan" required>{{ old('app_flow_brief') }}</textarea>
                </div>

                <div class="grid gap-4">
                    <div>
                        <label class="mb-1 block text-sm font-medium">Sistem Lama yang Sudah Ada</label>
                        <textarea name="existing_system" rows="2" class="w-full rounded border px-3 py-2">{{ old('existing_system') }}</textarea>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium">Modul Inti Wajib</label>
                        <textarea name="core_modules" rows="2" class="w-full rounded border px-3 py-2">{{ old('core_modules') }}</textarea>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium">Integrasi Tambahan</label>
                        <textarea name="integrations" rows="2" class="w-full rounded border px-3 py-2">{{ old('integrations') }}</textarea>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium">Referensi Aplikasi</label>
                        <textarea name="reference_examples" rows="2" class="w-full rounded border px-3 py-2">{{ old('reference_examples') }}</textarea>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium">Catatan Teknis Tambahan</label>
                        <textarea name="technical_notes" rows="2" class="w-full rounded border px-3 py-2">{{ old('technical_notes') }}</textarea>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium">Catatan Internal CS</label>
                        <textarea name="additional_notes" rows="2" class="w-full rounded border px-3 py-2">{{ old('additional_notes') }}</textarea>
                    </div>
                </div>
            </section>

            <div class="flex items-center justify-between">
                <button type="button" id="prevStepBtn" class="rounded border px-4 py-2 text-sm">Kembali</button>
                <div class="flex items-center gap-2">
                    <button type="button" id="nextStepBtn" class="rounded bg-slate-700 px-4 py-2 text-sm text-white">Lanjut</button>
                    <button type="submit" id="submitBtn" class="hidden rounded bg-slate-900 px-4 py-2 text-sm font-medium text-white">{{ $isEdit ? 'Simpan Perubahan Order' : 'Simpan Order & Hitung Paket' }}</button>
                </div>
            </div>
        </form>
    </div>

    <script>
        (() => {
            const steps = Array.from(document.querySelectorAll('.wizard-step'));
            const indicators = Array.from(document.querySelectorAll('.step-indicator'));
            const prevBtn = document.getElementById('prevStepBtn');
            const nextBtn = document.getElementById('nextStepBtn');
            const submitBtn = document.getElementById('submitBtn');
            let currentStep = 1;

            const renderStep = () => {
                steps.forEach((el) => el.classList.add('hidden'));
                const active = steps.find((el) => Number(el.dataset.step) === currentStep);
                if (active) active.classList.remove('hidden');

                indicators.forEach((el) => {
                    const stepNo = Number(el.dataset.stepIndicator);
                    el.classList.remove('bg-slate-900', 'text-white', 'border-slate-900');
                    if (stepNo === currentStep) {
                        el.classList.add('bg-slate-900', 'text-white', 'border-slate-900');
                    }
                });

                prevBtn.disabled = currentStep === 1;
                prevBtn.classList.toggle('opacity-50', currentStep === 1);
                const onLastStep = currentStep === steps.length;
                nextBtn.classList.toggle('hidden', onLastStep);
                submitBtn.classList.toggle('hidden', !onLastStep);
            };

            prevBtn.addEventListener('click', () => {
                if (currentStep > 1) {
                    currentStep -= 1;
                    renderStep();
                }
            });
            const validateCurrentStep = () => {
                const activeStep = steps.find((el) => Number(el.dataset.step) === currentStep);
                if (!activeStep) return true;
                const controls = Array.from(activeStep.querySelectorAll('input, select, textarea'));
                for (const control of controls) {
                    if (!control.checkValidity()) {
                        control.reportValidity();
                        return false;
                    }
                }
                return true;
            };

            nextBtn.addEventListener('click', () => {
                if (!validateCurrentStep()) return;
                if (currentStep < steps.length) {
                    currentStep += 1;
                    renderStep();
                }
            });

            const toggleFeatureDetails = () => {
                const checkedKeys = Array.from(document.querySelectorAll('input[name="features[]"]:checked'))
                    .map((input) => input.dataset.featureKey);
                document.querySelectorAll('.feature-detail').forEach((box) => {
                    const key = box.dataset.forFeature;
                    const active = checkedKeys.includes(key);
                    box.classList.toggle('hidden', !active);
                });
                document.querySelectorAll('[data-feature-required]').forEach((input) => {
                    const featureKey = input.dataset.featureRequired;
                    input.required = checkedKeys.includes(featureKey);
                });
            };

            document.querySelectorAll('input[name="features[]"]').forEach((input) => {
                input.addEventListener('change', toggleFeatureDetails);
            });

            document.getElementById('orderWizardForm').addEventListener('submit', (event) => {
                const invalidField = event.target.querySelector(':invalid');
                if (invalidField) {
                    event.preventDefault();
                    invalidField.reportValidity();
                }
            });

            const bootstrapData = @json($bootstrapData);
            const hasOldInput = @json($hasOldInput);
            if (bootstrapData && !hasOldInput) {
                Object.entries(bootstrapData).forEach(([name, value]) => {
                    const input = document.querySelector(`[name="${name}"]`);
                    if (!input || value === null) return;
                    input.value = value;
                });
            }

            renderStep();
            toggleFeatureDetails();
        })();
    </script>
</x-layouts.app>
