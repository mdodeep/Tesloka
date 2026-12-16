<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    @php
        $branding = $branding ?? app(\App\Services\BrandingService::class)->getBranding();
        $institution = $institution ?? \App\Models\Institution::first();
        $logoUrl = $institution?->logo_url ?? $branding['logo_url'];
        $faviconUrl = $institution?->favicon_url ?? $branding['favicon_url'];
        $instName = $institution?->name ?? $branding['institution_name'];
    @endphp
    <title>Pencarian & Verifikasi Sertifikat Resmi : {{ $branding['app_name'] }}</title>
    <link rel="icon" type="image/x-icon" href="{{ $faviconUrl }}">
    <style>
        @font-face {
            font-family: 'Sora';
            src: url('{{ asset('assets/fonts/sora.ttf') }}') format('truetype');
            font-display: swap;
        }
        body {
            font-family: 'Sora', sans-serif;
            background-color: #f8fafc;
            color: #14213d;
        }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-cbt.branding-styles />
</head>
<body class="min-h-screen bg-default-50 flex flex-col justify-between p-4 sm:p-6 antialiased">
    <!-- Top Header Brand -->
    <header class="w-full max-w-4xl mx-auto py-4 flex items-center justify-between border-b border-default-200 mb-8">
        <a href="{{ route('certificate.search') }}" class="flex items-center">
            @if(! empty($logoUrl))
                <img src="{{ $logoUrl }}" alt="{{ $instName }}" class="h-auto w-auto max-h-11 sm:max-h-12 max-w-[200px] sm:max-w-[290px] object-contain">
            @else
                <span class="text-sm font-bold text-default-800 uppercase tracking-tight">{{ $instName }}</span>
            @endif
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ route('student.login') }}" class="px-3 py-1.5 text-xs font-semibold rounded bg-default-100 hover:bg-default-200 text-default-700 transition">
                Portal Siswa
            </a>
        </div>
    </header>

    <!-- Main Container -->
    <main class="w-full max-w-2xl mx-auto flex-1 flex flex-col justify-center py-6">
        <div class="bg-white border border-default-200/90 rounded-2xl shadow-xl p-6 sm:p-10 space-y-6">
            <div class="text-center space-y-2">
                <div class="size-16 rounded-2xl bg-primary/10 text-primary mx-auto flex items-center justify-center shadow-xs">
                    <i data-lucide="award" class="size-8"></i>
                </div>
                <h1 class="text-2xl font-black text-default-900 tracking-tight">Verifikasi Keaslian Sertifikat</h1>
                <p class="text-xs text-default-500 max-w-md mx-auto leading-relaxed">
                    Periksa keabsahan sertifikat kelulusan, surat keterangan hasil ujian (SKHU), dan integritas data penilaian institusi tanpa perlu login ke sistem.
                </p>
            </div>

            <!-- Form Pencarian Publik -->
            <form action="{{ route('certificate.search.post') }}" method="POST" class="space-y-4" onsubmit="this.querySelector('button[type=submit]').disabled=true; this.querySelector('button[type=submit] span').innerText='Memverifikasi...'; this.querySelector('#btn-spinner').classList.remove('hidden'); this.querySelector('#btn-icon').classList.add('hidden');">
                @csrf
                <div class="space-y-1.5">
                    <label for="token" class="block text-xs font-bold text-default-700 uppercase tracking-wider">
                        Nomor Sertifikat / Nomor Resi / ID Hasil Ujian
                    </label>
                    <div class="relative">
                        <input
                            type="text"
                            id="token"
                            name="token"
                            value="{{ old('token') }}"
                            placeholder="Contoh: CERT/CBT/EXAM-01/000001 atau RCP-XXXX-XXXX-XXXX"
                            required
                            autofocus
                            class="w-full px-4 py-3 rounded-xl border border-default-300 focus:border-primary focus:ring-2 focus:ring-primary/20 text-sm font-mono text-default-900 shadow-2xs transition"
                        >
                    </div>
                    @error('token')
                        <p class="text-xs text-danger font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <x-cbt.captcha action="certificate_search" />

                <button type="submit" class="w-full py-3.5 px-4 bg-primary hover:bg-primary-hover text-white rounded-xl font-bold text-sm shadow-xs transition flex items-center justify-center gap-2 cursor-pointer active:scale-[0.99]">
                    <div id="btn-spinner" class="hidden border-2 rounded-full size-4 animate-spin border-s-transparent border-white"></div>
                    <i id="btn-icon" data-lucide="search" class="size-4"></i>
                    <span>Cari &amp; Verifikasi Sertifikat Sekarang</span>
                </button>
            </form>

            <!-- Panduan Format Pencarian -->
            <div class="pt-4 border-t border-default-200 text-xs text-default-500 space-y-1">
                <span class="font-bold text-default-700 block">Kunci pencarian yang didukung:</span>
                <ul class="list-disc list-inside space-y-0.5 text-[11px]">
                    <li><strong>Nomor Resi Resmi:</strong> Dicetak saat peserta mengumpulkan ujian (contoh: <code class="text-primary font-mono font-bold">RCP-A82F-B931-10C4</code>)</li>
                    <li><strong>Nomor Sertifikat:</strong> Format resmi <code class="text-primary font-mono font-bold">CERT/CBT/KODE-UJIAN/NOMOR</code></li>
                    <li><strong>ID Sesi Ujian:</strong> Nomor indeks pengerjaan ujian siswa</li>
                </ul>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full max-w-4xl mx-auto py-6 text-center text-xs text-default-400">
        @if($branding['is_white_label'])
            &copy; {{ date('Y') }} {{ $instName }}
        @else
            &copy; {{ date('Y') }} {{ $instName }} &bull; Sistem Evaluasi Berbasis Komputer TESLOKA CBT On-Premise
        @endif
    </footer>
</body>
</html>

