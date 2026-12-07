<x-filament-panels::page>
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-semibold text-gray-950 dark:text-white">Ringkasan layanan</h2>
            <p class="text-sm text-gray-500">Agregat tanpa data pribadi. Pilih rentang periode.</p>
        </div>
        <label class="flex items-center gap-2 text-sm">
            <span>Periode</span>
            <select wire:model.live="days" class="rounded-lg border-gray-300 text-sm dark:border-white/10 dark:bg-gray-900">
                <option value="7">7 hari</option>
                <option value="30">30 hari</option>
                <option value="90">90 hari</option>
            </select>
        </label>
    </div>

    @php($metrics = $this->getMetrics())

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ([
            'inquiries_received' => ['Inquiry masuk', 'sejak '.$days.' hari'],
            'inquiries_open' => ['Inquiry terbuka', 'status baru'],
            'complaints_received' => ['Pengaduan masuk', 'sejak '.$days.' hari'],
            'complaints_open' => ['Pengaduan aktif', 'belum selesai'],
            'complaints_overdue' => ['Pengaduan terlambat', 'melewati SLA'],
            'applications_received' => ['Lamaran masuk', 'sejak '.$days.' hari'],
            'applications_new' => ['Lamaran baru', 'status diterima'],
            'documents_published' => ['Dokumen terbit', 'pusat unduhan'],
            'revisions_pending' => ['Revisi menunggu', 'perlu tinjauan'],
        ] as $key => [$label, $hint])
            <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-white/10 dark:bg-gray-900">
                <p class="text-sm text-gray-500">{{ $label }}</p>
                <p class="mt-2 text-3xl font-semibold text-gray-950 dark:text-white">{{ $metrics[$key] }}</p>
                <p class="mt-1 text-xs text-gray-400">{{ $hint }}</p>
            </div>
        @endforeach
    </div>
</x-filament-panels::page>
