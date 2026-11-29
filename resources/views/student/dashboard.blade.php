@extends('layouts.student')

@section('title', 'Lobi Ujian Peserta')

@section('content')
<div class="space-y-6">
    <!-- Student Greeting Banner -->
    <div class="card bg-white border border-default-200/90 rounded-xl p-5 sm:p-6 shadow-2xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <div class="text-xs font-semibold text-primary uppercase tracking-wider">Selamat Datang di Portal Ujian</div>
            <h1 class="text-xl sm:text-2xl font-bold text-default-900 mt-1 tracking-tight">{{ $user->name }}</h1>
            <p class="text-xs text-default-500 mt-1">
                NIM / ID: <span class="font-mono font-bold text-default-700">{{ $user->identity_number ?? $user->username }}</span>
                @if ($enrollments->isNotEmpty())
                    &bull; Kelas: <span class="font-semibold text-default-700">{{ $enrollments->first()->name }}</span>
                @endif
            </p>
        </div>

        @if (! $isProfileComplete)
            <div class="p-3 bg-amber-50 border border-amber-200 rounded-lg text-amber-900 text-xs flex items-center gap-3 shadow-2xs">
                <i data-lucide="alert-triangle" class="size-4.5 text-amber-600 shrink-0"></i>
                <div>
                    <div class="font-bold">Profil Belum Lengkap!</div>
                    <a href="{{ route('student.profile.complete') }}" class="text-primary font-semibold underline">Lengkapi sekarang &rarr;</a>
                </div>
            </div>
        @else
            <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-lg text-emerald-900 text-xs flex items-center gap-2.5 shadow-2xs">
                <i data-lucide="check-circle" class="size-4.5 text-emerald-600 shrink-0"></i>
                <span class="font-semibold">Profil Lengkap &amp; Siap Ujian</span>
            </div>
        @endif
    </div>

    <!-- Sesi Ujian Terbuka untuk Pendaftaran Mandiri (Tampil Paling Atas dengan Penanda Khusus) -->
    @if(isset($availableSessions) && $availableSessions->isNotEmpty())
        <section aria-labelledby="open-sessions-heading" class="rounded-xl border-2 border-primary/40 bg-primary/[0.03] p-4 sm:p-5 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                            <span class="size-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span>Sesi Pendaftaran Sedang Dibuka</span>
                        </span>
                        <span class="text-xs font-semibold text-primary">{{ $availableSessions->count() }} Sesi Tersedia</span>
                    </div>
                    <h2 id="open-sessions-heading" class="text-base font-bold text-default-900 tracking-tight">
                        Sesi Ujian Tersedia untuk Pendaftaran Mandiri
                    </h2>
                    <p class="text-xs text-default-600">
                        Pilih sesi ujian yang masih memiliki kuota kursi di bawah ini. Sesi berbayar mewajibkan unggah bukti pembayaran dalam {{ $paymentDeadlineMinutes ?? 60 }} menit.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($availableSessions as $openSession)
                    @php
                        $cap = $openSession->effectiveCapacity();
                        $filled = (int) ($openSession->participants_count ?? 0);
                        $isFull = $cap !== null && $filled >= $cap;
                        $remainingSeats = $cap !== null ? max(0, $cap - $filled) : null;
                        $sessionRequiresPay = $openSession->exam->requiresPayment();
                        $sessionFee = $openSession->exam->effectivePaymentAmount();
                        $openMode = $openSession->exam->getDeliveryMode($openSession);
                        $openModeMeta = app(\App\Services\ExamRulesService::class)->deliveryModeMeta($openMode);
                    @endphp
                    <div class="card bg-white border border-primary/25 rounded-xl p-5 shadow-2xs flex flex-col justify-between gap-4">
                        <div class="space-y-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <span class="px-2 py-0.5 rounded bg-default-100 text-default-700 font-mono text-[10px] font-bold">{{ $openSession->session_code }}</span>
                                        <x-cbt.badge color="{{ $openModeMeta['badge_color'] }}">{{ $openModeMeta['short_label'] }}</x-cbt.badge>
                                        @if($sessionRequiresPay)
                                            <x-cbt.badge color="warning">Berbayar: Rp {{ number_format($sessionFee, 0, ',', '.') }}</x-cbt.badge>
                                        @else
                                            <x-cbt.badge color="success">Gratis</x-cbt.badge>
                                        @endif
                                        @if($isFull)
                                            <x-cbt.badge color="danger">Kuota Penuh</x-cbt.badge>
                                        @endif
                                    </div>
                                    <h3 class="text-base font-bold text-default-900 mt-2 truncate">{{ $openSession->exam->title }}</h3>
                                    <p class="text-xs text-default-500">{{ $openSession->name }} &bull; {{ $openSession->exam->subject->name ?? '-' }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2 text-xs bg-default-50/80 p-3 rounded-lg border border-default-200/70">
                                <div>
                                    <span class="text-default-400 block text-[10px] uppercase font-semibold">Jadwal Sesi:</span>
                                    <strong class="text-default-800">{{ $openSession->start_time?->translatedFormat('d M Y, H:i') ?? 'Terbuka' }} WIB</strong>
                                </div>
                                <div>
                                    <span class="text-default-400 block text-[10px] uppercase font-semibold">Kapasitas Kuota:</span>
                                    @if($cap !== null)
                                        <strong class="{{ $isFull ? 'text-rose-700' : 'text-emerald-700' }}">
                                            {{ $filled }} / {{ $cap }} Terisi ({{ $remainingSeats }} Sisa)
                                        </strong>
                                    @else
                                        <strong class="text-emerald-700">{{ $filled }} Terdaftar (Terbuka)</strong>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('student.sessions.register', $openSession) }}" method="POST" class="mt-auto">
                            @csrf
                            <button type="submit" @disabled($isFull) class="btn btn-sm w-full h-9 font-bold text-xs rounded-lg inline-flex items-center justify-center gap-1.5 transition {{ $isFull ? 'bg-default-200 text-default-500 cursor-not-allowed' : 'bg-primary hover:bg-primary-hover text-white cursor-pointer' }}">
                                <i data-lucide="{{ $isFull ? 'lock' : 'user-plus' }}" class="size-3.5"></i>
                                <span>{{ $isFull ? 'Kuota Sesi Penuh' : 'Daftar Sesi Ujian' }}</span>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Exam Schedule & Assigned Exams -->
    <div class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-sm font-bold text-default-900 tracking-tight">Daftar Jadwal Ujian Resmi Anda</h2>
            <a href="{{ route('student.exam.index') }}" class="text-xs font-semibold text-primary hover:underline shrink-0">
                Lihat Semua Ujian &rarr;
            </a>
        </div>

        @if($assignedParticipants->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($assignedParticipants as $p)
                    @php
                        $needsPay = $p->exam->requiresPayment();
                        $payRecord = isset($paymentsByExam) ? $paymentsByExam->get($p->exam_id) : null;
                        $isPaid = !$needsPay || ($payRecord && $payRecord->isApproved());
                        $pMode = $p->exam->getDeliveryMode($p->session);
                        $pModeMeta = app(\App\Services\ExamRulesService::class)->deliveryModeMeta($pMode);
                    @endphp
                    <div class="card bg-white border border-default-200/90 rounded-xl p-5 sm:p-6 shadow-2xs flex flex-col justify-between gap-4 hover:border-primary/50 hover:shadow-xs transition">
                        <div class="space-y-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <x-cbt.badge color="primary">
                                            {{ $p->exam->exam_type }}
                                        </x-cbt.badge>
                                        <x-cbt.badge color="{{ $pModeMeta['badge_color'] }}">
                                            {{ $pModeMeta['short_label'] }}
                                        </x-cbt.badge>
                                        @if($needsPay)
                                            <x-cbt.badge color="{{ $isPaid ? 'success' : ($payRecord && $payRecord->isRejected() ? 'danger' : 'warning') }}">
                                                {{ $isPaid ? 'Lunas' : ($payRecord ? $payRecord->getStatusLabel() : 'Wajib Bayar') }}
                                            </x-cbt.badge>
                                        @endif
                                    </div>
                                    <h3 class="text-base font-bold text-default-900 mt-2 truncate">{{ $p->exam->title }}</h3>
                                    <p class="text-xs text-default-500 mt-0.5">{{ $p->exam->subject->name ?? '-' }} &bull; <span class="font-mono">{{ $p->exam->code }}</span></p>
                                </div>
                                <span class="text-xs font-mono font-bold text-primary px-3 py-1 bg-primary/5 border border-primary/20 rounded-lg shrink-0">
                                    {{ __('Kursi:') }} {{ $p->seat_number ?? '-' }}
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-2 text-xs text-default-700 bg-default-50/80 p-3.5 rounded-lg border border-default-200/70">
                                <div>
                                    <span class="text-default-400 block text-[10px] uppercase font-semibold">{{ __('Sesi & Ruang:') }}</span>
                                    <strong class="text-default-900">{{ $p->session->name ?? __('Sesi Ujian') }}</strong> ({{ $p->session->room->name ?? ($pMode === 'online' ? 'Daring' : '-') }})
                                </div>
                                <div>
                                    <span class="text-default-400 block text-[10px] uppercase font-semibold">{{ __('Durasi Ujian:') }}</span>
                                    <strong class="text-default-900">{{ $p->exam->duration_minutes }} {{ __('Menit') }}</strong>
                                </div>
                            </div>

                            @if($needsPay && ! $isPaid)
                                <div class="p-3 rounded-lg text-xs border {{ $payRecord && $payRecord->isRejected() ? 'bg-rose-50 border-rose-200 text-rose-900' : ($payRecord && $payRecord->isPending() ? 'bg-amber-50 border-amber-200 text-amber-900' : 'bg-sky-50 border-sky-200 text-sky-900') }}">
                                    @if($payRecord && $payRecord->isRejected())
                                        <strong class="block font-bold">Bukti Pembayaran Ditolak Admin</strong>
                                        <span class="block mt-0.5">Alasan: {{ $payRecord->rejection_reason }}</span>
                                    @elseif($payRecord && $payRecord->isPending())
                                        <strong class="block font-bold">Menunggu Verifikasi Pembayaran</strong>
                                        <span class="block mt-0.5">Bukti transfer sebesar Rp {{ number_format((float) $payRecord->amount, 0, ',', '.') }} sedang diperiksa Administrator.</span>
                                    @else
                                        <strong class="block font-bold">Biaya Ujian: Rp {{ number_format($p->exam->effectivePaymentAmount(), 0, ',', '.') }}</strong>
                                        <span class="block mt-0.5">Silakan transfer dan unggah bukti pembayaran agar dapat memulai ujian.</span>
                                    @endif

                                    @if($p->payment_expires_at && (! $payRecord || $payRecord->isRejected()))
                                        <div class="mt-2 pt-2 border-t border-current/15 flex items-center justify-between gap-2 font-mono text-[11px]">
                                            <span class="font-semibold">Batas Waktu Bayar:</span>
                                            <span class="font-bold js-payment-countdown" data-expires-at="{{ $p->payment_expires_at->toIso8601String() }}">
                                                {{ $p->payment_expires_at->format('H:i') }} WIB
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-2 pt-1 mt-auto">
                            <a href="{{ route('student.exam.card', $p->exam) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm flex-1 bg-default-100 hover:bg-default-200 text-default-700 font-semibold text-xs rounded-lg inline-flex items-center justify-center gap-1.5 transition">
                                <i data-lucide="printer" class="size-3.5 text-default-500"></i>
                                <span>{{ __('Kartu Ujian') }}</span>
                            </a>
                            @if($needsPay && ! $isPaid)
                                <a href="{{ route('student.exam.payment', $p->exam) }}" class="btn btn-sm flex-1 bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs rounded-lg inline-flex items-center justify-center gap-1.5 shadow-xs transition active:scale-[0.98]">
                                    <i data-lucide="credit-card" class="size-3.5"></i>
                                    <span>{{ $payRecord && $payRecord->isPending() ? 'Status Pembayaran' : 'Bayar & Upload Bukti' }}</span>
                                </a>
                                @if($p->enrolled_via === 'self_registration' && (! $payRecord || $payRecord->isRejected()))
                                    <form action="{{ route('student.sessions.cancel', $p->exam_session_id) }}" method="POST" onsubmit="return confirm('Batalkan pendaftaran sesi ini?')" class="w-full sm:w-auto">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm w-full bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-semibold text-xs rounded-lg cursor-pointer">
                                            Batalkan
                                        </button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('student.exam.instructions', $p->exam) }}" class="btn btn-sm flex-1 bg-primary hover:bg-primary-hover text-white font-bold text-xs rounded-lg inline-flex items-center justify-center gap-1.5 shadow-xs transition active:scale-[0.98]">
                                    <i data-lucide="arrow-right-circle" class="size-3.5"></i>
                                    <span>{{ __('Buka Petunjuk') }}</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="card bg-white border border-default-200/90 rounded-xl p-10 text-center space-y-3 shadow-2xs">
                <div class="size-14 rounded-full bg-default-100 text-default-400 flex items-center justify-center mx-auto">
                    <i data-lucide="calendar" class="size-7 text-default-400"></i>
                </div>
                <div class="text-base font-bold text-default-800">{{ __('Belum Ada Sesi Ujian Aktif Saat Ini') }}</div>
                <p class="text-xs text-default-500 max-w-sm mx-auto leading-relaxed">
                    {{ __('Belum ada jadwal ujian yang Anda ikuti saat ini. Apabila Administrator membuka sesi pendaftaran mandiri, daftar sesi yang tersedia tampil di bagian paling atas halaman ini.') }}
                </p>
            </div>
        @endif
    </div>

    @if($recentAttempts->isNotEmpty())
        <!-- Riwayat Pengerjaan Ujian (Format Tabel Terstandar) -->
        <x-cbt.card flush title="Riwayat Pengerjaan Ujian" subtitle="Daftar ujian yang pernah Anda ikuti beserta tautan tanda terima resi, SKHU, dan sertifikat kelulusan.">
            <div class="overflow-x-auto -mx-3.5 sm:mx-0">
                <table class="w-full min-w-[760px] divide-y divide-default-200 text-left text-xs">
                    <thead class="bg-default-100 border-b border-default-200 font-semibold text-default-700">
                        <tr>
                            <th class="px-4 py-3 whitespace-nowrap">Ujian &amp; Mata Pelajaran</th>
                            <th class="px-3 py-3 whitespace-nowrap">Waktu Selesai</th>
                            <th class="px-3 py-3 text-center whitespace-nowrap">Status / Nilai</th>
                            <th class="px-4 py-3 text-right whitespace-nowrap">Dokumen &amp; Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-default-200/70">
                        @foreach($recentAttempts as $att)
                            <tr class="hover:bg-default-50/80">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <strong class="block text-default-900 font-semibold">{{ $att->exam->title }}</strong>
                                    <span class="text-[11px] text-default-500">{{ $att->exam->subject->name ?? '-' }}</span>
                                </td>
                                <td class="px-3 py-3 whitespace-nowrap text-default-600 tabular-nums">
                                    {{ $att->submitted_at?->translatedFormat('d M Y, H:i') ?? 'Belum selesai' }}
                                </td>
                                <td class="px-3 py-3 text-center whitespace-nowrap">
                                    @if($att->exam->show_score_after_submit)
                                        <span class="text-sm font-bold text-primary tabular-nums">{{ number_format($att->total_score, 1) }}</span>
                                    @else
                                        <x-cbt.badge color="{{ $att->status === 'submitted' ? 'success' : ($att->status === 'in_progress' ? 'info' : 'slate') }}">
                                            {{ match($att->status) {
                                                'in_progress' => 'Sedang Ujian',
                                                'submitted' => 'Selesai Dikirim',
                                                'graded' => 'Selesai Dinilai',
                                                default => ucfirst(str_replace('_', ' ', (string) $att->status))
                                            } }}
                                        </x-cbt.badge>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <a href="{{ route('student.exam.finish', $att) }}" class="px-2.5 py-1 bg-default-100 hover:bg-slate-200 text-default-700 font-semibold rounded-md transition text-[11px]" title="Lihat Tanda Terima Resi">
                                            Resi
                                        </a>
                                        <a href="{{ route('student.exam.transcript', $att) }}" target="_blank" rel="noopener noreferrer" class="px-2.5 py-1 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-semibold rounded-md border border-indigo-200 transition text-[11px]" title="Cetak Surat Keterangan Hasil Ujian">
                                            SKHU
                                        </a>
                                        @if($att->isPassed())
                                            <a href="{{ route('student.exam.certificate', $att) }}" target="_blank" rel="noopener noreferrer" class="px-2.5 py-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-semibold rounded-md border border-emerald-200 transition text-[11px]" title="Unduh Sertifikat Kelulusan">
                                                Sertifikat
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-cbt.card>
    @endif

    <!-- Petunjuk Teknis & Tata Tertib Sesuai Mode Pelaksanaan -->
    <div class="card bg-default-100/70 border border-default-200 rounded-xl p-5 text-xs text-default-600 space-y-2.5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div class="font-bold text-default-800 text-sm">{{ __('Tata Tertib & Ketentuan Ujian:') }}</div>
            @if(isset($dashboardDeliveryMeta))
                <x-cbt.badge color="{{ $dashboardDeliveryMeta['badge_color'] }}">
                    {{ $dashboardDeliveryMeta['label'] }}
                </x-cbt.badge>
            @endif
        </div>
        <ul class="list-disc list-inside space-y-1.5 text-default-600 leading-relaxed">
            @foreach(($dashboardRules ?? []) as $ruleItem)
                <li><strong>{{ $ruleItem['title'] }}:</strong> {{ $ruleItem['body'] }}</li>
            @endforeach
        </ul>
    </div>
</div>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const countdownEls = document.querySelectorAll('.js-payment-countdown[data-expires-at]');
        if (countdownEls.length === 0) return;

        function tick() {
            let expiredFound = false;
            countdownEls.forEach(el => {
                const target = new Date(el.dataset.expiresAt).getTime();
                const diff = Math.floor((target - Date.now()) / 1000);
                if (diff <= 0) {
                    el.textContent = '00:00:00 (Kedaluwarsa)';
                    expiredFound = true;
                    return;
                }
                const hrs = String(Math.floor(diff / 3600)).padStart(2, '0');
                const mins = String(Math.floor((diff % 3600) / 60)).padStart(2, '0');
                const secs = String(diff % 60).padStart(2, '0');
                el.textContent = `${hrs}:${mins}:${secs}`;
            });
            if (expiredFound && !window.__expiryReloadQueued) {
                window.__expiryReloadQueued = true;
                setTimeout(() => window.location.reload(), 1500);
            }
        }
        tick();
        setInterval(tick, 1000);
    });
</script>
@endpush
@endsection
