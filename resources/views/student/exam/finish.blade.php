@extends('layouts.student')

@section('title', 'Bukti Pengumpulan Ujian - ' . $attempt->exam->title)

@section('content')
<div class="max-w-2xl mx-auto space-y-6 py-6">
    <!-- Status Banner -->
    @if($attempt->status === 'terminated')
        <div class="card bg-rose-50/80 border border-rose-200 rounded-xl p-5 sm:p-6 text-center space-y-2.5 shadow-2xs">
            <div class="inline-flex items-center justify-center size-14 rounded-xl bg-rose-100 text-rose-600 mb-1 shadow-xs">
                <i data-lucide="shield-alert" class="size-7"></i>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold text-default-900 tracking-tight">Percobaan Ujian Dihentikan oleh Pengawas</h1>
            <p class="text-xs sm:text-sm text-default-600 max-w-md mx-auto leading-relaxed">
                Sesi pengerjaan ujian Anda telah diakhiri secara resmi oleh Pengawas Ruang. Jawaban yang telah masuk sebelum penghentian tetap tercatat di server {{ $branding['system_label'] ?? 'Ujian' }}.
            </p>
        </div>
    @else
        <div class="card bg-emerald-50/70 border border-emerald-200 rounded-xl p-5 sm:p-6 text-center space-y-2.5 shadow-2xs">
            <div class="inline-flex items-center justify-center size-14 rounded-xl bg-emerald-100 text-emerald-600 mb-1 shadow-xs">
                <i data-lucide="check" class="size-7"></i>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold text-default-900 tracking-tight">Ujian Berhasil Dikumpulkan</h1>
            <p class="text-xs sm:text-sm text-default-600 max-w-md mx-auto leading-relaxed">
                Jawaban Anda telah tersimpan secara permanen dan sah di server {{ $branding['system_label'] ?? 'Ujian' }}.
            </p>
        </div>
    @endif

    <!-- Official Receipt Card -->
    <div class="card bg-white border border-default-200/90 rounded-xl shadow-2xs overflow-hidden print:border-none print:shadow-none">
        <div class="bg-secondary text-white p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-secondary-800">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-teal-400">Tanda Terima Resmi Ujian</span>
                <h2 class="text-base sm:text-lg font-bold tracking-tight text-white mt-0.5">BUKTI PENGUMPULAN UJIAN</h2>
            </div>
            <div class="bg-secondary-800/80 border border-secondary-700 px-3.5 py-2 rounded-lg text-left sm:text-right shadow-inner">
                <span class="block text-[10px] text-default-400 uppercase tracking-wider font-semibold">Nomor Resi / Receipt Token</span>
                <span class="font-mono text-sm sm:text-base font-bold text-emerald-400 select-all">{{ $attempt->submission_receipt ?? '-' }}</span>
            </div>
        </div>

        <div class="p-6 sm:p-7 space-y-6">
            <!-- Student & Exam Details -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm pb-6 border-b border-default-100">
                <div>
                    <span class="text-xs text-default-400 font-bold block mb-1 uppercase tracking-wider">Nama Peserta:</span>
                    <strong class="text-default-900 text-base font-bold">{{ Auth::guard('student')->user()->name }}</strong>
                    <span class="text-xs text-default-500 block font-mono mt-0.5">NIS/NISN: {{ Auth::guard('student')->user()->identity_number ?? Auth::guard('student')->user()->username }}</span>
                </div>
                <div>
                    <span class="text-xs text-default-400 font-bold block mb-1 uppercase tracking-wider">Mata Pelajaran &amp; Ujian:</span>
                    <strong class="text-default-900 text-base font-bold">{{ $attempt->exam->title }}</strong>
                    <span class="text-xs text-default-500 block mt-0.5">{{ $attempt->exam->subject->name ?? 'Umum' }} ({{ strtoupper($attempt->exam->exam_type) }})</span>
                </div>
                <div>
                    <span class="text-xs text-default-400 font-bold block mb-1 uppercase tracking-wider">Waktu Mulai:</span>
                    <span class="text-default-700 font-mono text-xs font-semibold">{{ $attempt->started_at ? $attempt->started_at->format('d/m/Y H:i:s T') : '-' }}</span>
                </div>
                <div>
                    <span class="text-xs text-default-400 font-bold block mb-1 uppercase tracking-wider">Waktu Pengumpulan (Server):</span>
                    <span class="text-default-700 font-mono text-xs font-semibold">{{ $attempt->submitted_at ? $attempt->submitted_at->format('d/m/Y H:i:s T') : '-' }}</span>
                </div>
            </div>

            <!-- Statistics Breakdown -->
            <div>
                <h3 class="text-xs font-bold text-default-400 uppercase tracking-wider mb-3">Ringkasan Pengerjaan</h3>
                <div class="grid grid-cols-3 gap-3 text-center">
                    <div class="p-4 bg-default-50 border border-default-200/80 rounded-xl shadow-2xs">
                        <span class="text-2xl sm:text-3xl font-black text-default-900">{{ $totalQuestions }}</span>
                        <span class="text-xs text-default-500 font-semibold block mt-1">Total Soal</span>
                    </div>
                    <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl shadow-2xs">
                        <span class="text-2xl sm:text-3xl font-black text-emerald-600">{{ $answeredQuestions }}</span>
                        <span class="text-xs text-emerald-800 font-bold block mt-1">Dijawab</span>
                    </div>
                    <div class="p-4 bg-default-50 border border-default-200/80 rounded-xl shadow-2xs">
                        <span class="text-2xl sm:text-3xl font-black text-amber-600">{{ $unansweredQuestions }}</span>
                        <span class="text-xs text-amber-800 font-bold block mt-1">Kosong</span>
                    </div>
                </div>
            </div>

            <!-- Optional Instant Score -->
            @if($attempt->exam->show_result_on_finish)
                <div class="p-4 sm:p-5 bg-primary-50 border border-primary-200 rounded-xl flex items-center justify-between shadow-2xs">
                    <div>
                        <span class="text-xs font-bold text-primary-900 uppercase tracking-wider block">Nilai Perolehan Awal</span>
                        <p class="text-xs text-primary-700 mt-0.5">Hasil penilaian otomatis butir soal pilihan ganda.</p>
                    </div>
                    <div class="text-right">
                        <span class="text-3xl sm:text-4xl font-black text-primary font-mono">{{ number_format($attempt->total_score ?? 0, 1) }}</span>
                    </div>
                </div>
            @else
                <div class="p-4 rounded-xl bg-default-50 border border-default-200 text-xs text-default-600 flex items-center gap-3">
                    <i data-lucide="info" class="size-5 text-default-400 shrink-0"></i>
                    <span>Hasil nilai dan perankingan akan diumumkan secara resmi oleh pihak sekolah/madrasah setelah seluruh sesi selesai.</span>
                </div>
            @endif

            <!-- Integrity Watermark & Notice -->
            <div class="text-[11px] text-default-400 border-t border-default-100 pt-4 flex flex-col sm:flex-row justify-between items-center gap-2">
                <span>Bukti ini diterbitkan secara sah oleh mesin penguji {{ $branding['system_label'] ?? 'Ujian' }}.</span>
                <span class="font-mono font-semibold">ID Percobaan: #{{ $attempt->id }}</span>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="bg-default-50/70 p-4 sm:p-5 border-t border-default-100 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 print:hidden">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full sm:w-auto">
                <button type="button" onclick="window.print()" class="btn btn-sm bg-white hover:bg-default-50 text-default-700 border border-default-200 font-semibold shadow-2xs inline-flex items-center justify-center gap-1.5 cursor-pointer w-full sm:w-auto">
                    <i data-lucide="printer" class="size-4 text-default-500"></i>
                    <span>Cetak Bukti Resi</span>
                </button>
                <a href="{{ route('student.exam.transcript', $attempt) }}" class="btn btn-sm bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 font-semibold shadow-2xs inline-flex items-center justify-center gap-1.5 w-full sm:w-auto">
                    <i data-lucide="file-text" class="size-4 text-indigo-600"></i>
                    <span>Cetak SKHU / Transkrip</span>
                </a>
                @if($attempt->isPassed())
                    <a href="{{ route('student.exam.certificate', $attempt) }}" class="btn btn-sm bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 font-semibold shadow-2xs inline-flex items-center justify-center gap-1.5 w-full sm:w-auto">
                        <i data-lucide="award" class="size-4 text-emerald-600"></i>
                        <span>Sertifikat</span>
                    </a>
                @endif
            </div>
            <a href="{{ route('student.dashboard') }}" class="btn btn-sm bg-primary hover:bg-primary-hover text-white font-semibold shadow-xs text-center w-full sm:w-auto">
                Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection

