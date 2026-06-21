@if (session('success'))
    <div class="admin-alert admin-alert-success" role="status" data-auto-dismiss>
        <div>
            <p class="font-semibold">Berhasil</p>
            <p class="mt-1 text-sm">{{ session('success') }}</p>
        </div>
        <button type="button" data-dismiss-alert aria-label="Tutup notifikasi">×</button>
    </div>
@endif

@if (session('error'))
    <div class="admin-alert admin-alert-error" role="alert">
        <div>
            <p class="font-semibold">Data belum dapat diproses</p>
            <p class="mt-1 text-sm">{{ session('error') }}</p>
        </div>
        <button type="button" data-dismiss-alert aria-label="Tutup notifikasi">×</button>
    </div>
@endif

@if (session('warning'))
    <div class="admin-alert admin-alert-warning" role="alert">
        <div>
            <p class="font-semibold">Perhatian</p>
            <p class="mt-1 text-sm">{{ session('warning') }}</p>
        </div>
        <button type="button" data-dismiss-alert aria-label="Tutup notifikasi">×</button>
    </div>
@endif

@if ($errors->any())
    <div class="admin-alert admin-alert-error" role="alert" id="validation-summary" tabindex="-1">
        <div>
            <p class="font-semibold">Periksa kembali data berikut:</p>
            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" data-dismiss-alert aria-label="Tutup notifikasi">×</button>
    </div>
@endif
