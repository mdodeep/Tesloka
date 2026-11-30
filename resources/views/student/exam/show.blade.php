<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $attempt->exam->title }} - {{ $branding['app_name'] }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/proctoring.js'])
    <x-cbt.branding-styles />
    <style>
        [v-cloak] { display: none; }
        .no-select {
            user-select: none;
            -webkit-user-select: none;
            -webkit-touch-callout: none;
        }
        input, textarea, .allow-select {
            user-select: text !important;
            -webkit-user-select: text !important;
        }
        #cbtForensicWatermark {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 35;
            opacity: 0.065;
            background-repeat: repeat;
        }
        body.privacy-obscured header,
        body.privacy-obscured main,
        body.privacy-obscured #paletteSidebar {
            filter: blur(22px) brightness(0.25) !important;
            transition: filter 0.04s linear;
        }
        @media print {
            body * {
                display: none !important;
                visibility: hidden !important;
            }
            body::after {
                content: "Pencetakan atau pengambilan salinan halaman ujian dilarang oleh kebijakan keamanan CBT.";
                display: block !important;
                visibility: visible !important;
                padding: 40px;
                text-align: center;
                font-size: 16pt;
                font-weight: bold;
                color: #991b1b;
            }
        }
        @media (min-width: 1024px) {
            #paletteSidebar { display: block !important; }
        }
    </style>
</head>
<body class="bg-default-100 text-default-800 font-sans min-h-screen flex flex-col no-select">
    <!-- Forensik Watermark & Lapisan Proteksi Anti-Tangkapan Layar -->
    <div id="cbtForensicWatermark" aria-hidden="true"></div>
    <div id="privacySecurityCurtain" role="dialog" aria-modal="true" aria-labelledby="privacyCurtainTitle" class="fixed inset-0 z-[9999] hidden bg-slate-950/95 backdrop-blur-2xl flex items-center justify-center p-6 text-white text-center select-none">
        <div class="max-w-md w-full bg-slate-900 border border-slate-700 rounded-2xl p-6 sm:p-7 shadow-2xl space-y-4">
            <div class="size-14 rounded-2xl bg-amber-500/20 border border-amber-400/40 text-amber-300 flex items-center justify-center mx-auto">
                <i data-lucide="shield-alert" class="size-7"></i>
            </div>
            <h2 id="privacyCurtainTitle" class="text-base sm:text-lg font-extrabold tracking-tight text-white">Layar Ujian Diamankan</h2>
            <p id="privacyCurtainReason" class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                Sistem mendeteksi jendela ujian kehilangan fokus atau indikasi percobaan tangkapan layar. Konten soal disembunyikan untuk menjaga integritas ujian.
            </p>
            <p class="text-[11px] font-mono text-amber-300/90 bg-slate-950/70 border border-slate-800 rounded-lg px-3 py-2">
                Peserta: {{ $attempt->student->name }} ({{ $attempt->student->identity_number ?? $attempt->student->username }}) &bull; Sesi #{{ $attempt->id }}
            </p>
            <button type="button" onclick="dismissPrivacyShield()" class="w-full btn btn-sm bg-primary hover:bg-primary-hover text-white font-bold text-xs rounded-xl py-2.5 cursor-pointer transition">
                Lanjutkan Mengerjakan Ujian
            </button>
        </div>
    </div>
    <!-- Top Bar Navigation (Fixed) -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-default-200/90 shadow-2xs">
        <div class="w-full px-3.5 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-2 sm:gap-4">
            <!-- Left: Exam & Student Meta -->
            <div class="flex items-center gap-2 sm:gap-3 min-w-0 flex-1">
                <span class="size-8 sm:size-9 rounded-xl bg-primary text-white font-black flex items-center justify-center text-xs sm:text-sm shadow-xs shrink-0">
                    T
                </span>
                <div class="min-w-0 flex-1">
                    <h1 class="text-xs sm:text-sm font-bold text-default-900 leading-tight truncate">
                        {{ $attempt->exam->title }}
                    </h1>
                    <div class="text-[10px] sm:text-[11px] text-default-500 font-mono truncate">
                        {{ $attempt->student->name }} &bull; Kursi: <strong class="text-default-800">{{ $attempt->participant->seat_number ?? '-' }}</strong>
                    </div>
                </div>
            </div>

            <!-- Center: Real-time Autosave Sync Status -->
            <div class="hidden md:flex items-center gap-2 text-xs shrink-0">
                <span id="saveStatusIndicator" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 font-bold border border-emerald-200 shadow-2xs">
                    <i data-lucide="check-circle" class="size-4 text-emerald-600"></i>
                    <span id="saveStatusText">Tersimpan di Server</span>
                </span>
            </div>

            <!-- Right: Server Timer & Palette Trigger -->
            <div class="flex items-center gap-1.5 sm:gap-3 shrink-0">
                <div class="bg-slate-900 text-amber-400 px-3 sm:px-3.5 py-1.5 rounded-xl font-mono text-xs sm:text-sm font-bold tracking-wider flex items-center gap-1.5 sm:gap-2 shadow-inner shrink-0 border border-slate-800">
                    <i data-lucide="clock" class="size-3.5 sm:size-4 text-amber-400"></i>
                    <span id="cbtTimerDisplay">00:00:00</span>
                </div>

                <!-- Accessibility Toolbar -->
                <div class="hidden sm:flex items-center gap-1 bg-default-100 p-1 rounded-xl text-xs font-semibold">
                    <button type="button" onclick="toggleDyslexicFont()" class="px-2.5 py-1 rounded-lg hover:bg-white text-default-700 transition cursor-pointer" title="Toggle Font Ramah Disleksia (OpenDyslexic)">
                        Dyslexic
                    </button>
                    <button type="button" onclick="cycleFontSize()" class="px-2.5 py-1 rounded-lg hover:bg-white text-default-700 font-mono transition cursor-pointer" title="Ubah Ukuran Teks">
                        <span id="fontSizeLabel">A</span>
                    </button>
                    <button type="button" onclick="toggleHighContrast()" class="px-2.5 py-1 rounded-lg hover:bg-white text-default-700 transition cursor-pointer" title="Mode Kontras Tinggi">
                        Kontras
                    </button>
                </div>

                <button type="button" onclick="toggleFullscreen()" class="btn btn-sm btn-icon bg-default-100 hover:bg-default-200 text-default-600 hidden sm:inline-flex rounded-xl" title="Layar Penuh">
                    <i data-lucide="maximize" class="size-4"></i>
                </button>

                <button type="button" id="btnToggleMobilePalette" onclick="toggleMobilePalette()" aria-controls="paletteSidebar" aria-expanded="false" aria-label="Buka daftar nomor soal" class="btn btn-sm btn-icon bg-default-100 hover:bg-default-200 text-default-700 lg:hidden shrink-0 rounded-xl" title="Daftar Soal">
                    <i data-lucide="layout-grid" class="size-4"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Main Workspace -->
    <main class="flex-1 w-full px-3.5 sm:px-6 lg:px-8 py-4 sm:py-6">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 items-start">
            <!-- Kolom Utama: Lembar Pertanyaan (3 Kolom) -->
            <div class="lg:col-span-3 space-y-4">
                <!-- Offline Network Warning Banner -->
                <div id="offlineBanner" class="hidden p-4 bg-rose-50 border-2 border-rose-300 rounded-md shadow-sm space-y-1 text-rose-900">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-rose-600 animate-ping"></span>
                        <strong class="text-sm font-bold">Koneksi Terputus (Mode Offline Aktif)</strong>
                    </div>
                    <p class="text-xs text-rose-700 leading-relaxed">
                        Anda sedang bekerja secara offline. Lembar jawaban Anda tetap tersimpan aman di peramban ini dan akan otomatis disinkronkan ke server saat jaringan pulih kembali.
                    </p>
                </div>

                <!-- Announcement Broadcast Banner -->
                <div id="announcementBanner" class="hidden p-4 bg-amber-50 border-2 border-amber-300 rounded-md shadow-sm space-y-2">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                            <strong id="announcementTitle" class="text-sm font-bold text-amber-900"></strong>
                        </div>
                        <button type="button" onclick="acknowledgeCurrentAnnouncement()" class="px-3 py-1 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-lg shadow-xs transition">
                            Saya Mengerti
                        </button>
                    </div>
                    <p id="announcementMessage" class="text-xs text-amber-800 leading-relaxed"></p>
                </div>

                <!-- Camera Denied / Warning Banner -->
                <div id="cameraDeniedBanner" class="hidden p-4 bg-rose-50 border-2 border-rose-300 rounded-md shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-start gap-2.5 text-rose-900">
                        <i data-lucide="camera-off" class="size-5 text-rose-600 shrink-0 mt-0.5"></i>
                        <div class="text-xs leading-relaxed">
                            <strong class="font-bold block">Akses Kamera Pengawas Diperlukan</strong>
                            <span>Izin kamera perangkat Anda tidak aktif atau ditolak. Status ini tercatat pada dashboard Pengawas Ruang. Harap izinkan akses kamera pada pengaturan browser Anda.</span>
                        </div>
                    </div>
                    <button type="button" onclick="initCameraProctoring(true)" class="btn btn-sm bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-lg shrink-0 cursor-pointer">
                        Aktifkan Kamera Sekarang
                    </button>
                </div>

                @if(($navigationMode ?? 'free') !== 'free')
                    <div class="p-3 bg-primary-50/70 border border-primary-200 rounded-xl text-xs text-primary-900 flex flex-wrap items-center justify-between gap-2">
                        <span class="font-bold inline-flex items-center gap-1.5">
                            <i data-lucide="compass" class="size-4 text-primary shrink-0"></i>
                            <span>Mode Navigasi: {{ $attempt->exam->getNavigationModeLabel() }}</span>
                        </span>
                        <span class="text-[11px] text-primary-700">
                            @if($navigationMode === 'sequential_strict')
                                Jawab soal secara berurutan. Nomor yang sudah dilewati tidak dapat dibuka kembali.
                            @elseif($navigationMode === 'sequential_backtrack')
                                Jawab soal secara berurutan. Anda dapat meninjau ulang soal yang sudah dibuka, tetapi tidak dapat melompat maju.
                            @elseif($navigationMode === 'all_in_one')
                                Seluruh butir soal ditampilkan dalam satu halaman. Gulir untuk menjawab soal apa saja.
                            @endif
                        </span>
                    </div>
                @endif

                <div id="allQuestionsContainer" class="hidden space-y-5"></div>

                <div id="singleQuestionCard" class="bg-white border border-default-200/90 rounded-2xl p-5 sm:p-7 lg:p-8 shadow-2xs min-h-[520px] flex flex-col justify-between">
                    <!-- Top Question Meta -->
                    <div>
                        <div class="flex items-center justify-between pb-4 border-b border-default-100 mb-6">
                            <div class="flex items-center gap-2">
                                <span class="px-3 py-1 bg-primary-50 text-primary-700 font-bold text-xs rounded-xl uppercase tracking-wider border border-primary-200/50">
                                    Soal Nomor <span id="currentQuestionNum">1</span>
                                </span>
                                <span class="text-xs text-default-500 font-medium">dari {{ count($orderedQuestions) }} Soal</span>
                            </div>
                            <div>
                                <span id="questionTypeBadge" class="px-3 py-1 bg-default-100 text-default-700 font-mono text-[11px] font-bold rounded-lg uppercase border border-default-200/80">
                                    Pilihan Ganda
                                </span>
                            </div>
                        </div>

                        <!-- Stimulus Wacana Bacaan (Jika ada) -->
                        <div id="stimulusContainer" class="hidden p-4 sm:p-5 bg-default-50/80 border border-default-200 rounded-xl mb-6 shadow-2xs">
                            <div class="text-xs font-bold text-default-600 uppercase tracking-wider mb-1.5 flex items-center gap-2">
                                <i data-lucide="file-text" class="size-4 text-primary"></i>
                                <span id="stimulusTitle">Stimulus</span>
                            </div>
                            <div id="stimulusContent" class="text-sm text-default-800 leading-relaxed prose prose-sm max-w-none"></div>
                        </div>

                        <!-- Teks Pokok Soal -->
                        <div class="mb-8">
                            <div id="questionContent" class="text-base sm:text-lg text-default-900 leading-relaxed font-sans font-medium">
                                <!-- Konten pertanyaan dimuat via JS -->
                            </div>
                        </div>

                        <!-- Wadah Pilihan / Input Jawaban -->
                        <div id="optionsContainer" class="space-y-3 mb-8">
                            <!-- Opsi jawaban dimuat dinamis via JS -->
                        </div>
                    </div>

                    <!-- Bottom Navigation Buttons -->
                    <div class="pt-6 border-t border-default-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                        <button type="button" id="btnPrev" onclick="navigateQuestion(-1)" class="w-full sm:w-auto btn btn-sm bg-default-100 hover:bg-default-200 text-default-700 font-bold text-xs rounded-xl inline-flex items-center justify-center gap-2 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer px-4 py-2.5 transition">
                            <i data-lucide="chevron-left" class="size-4"></i>
                            <span>Soal Sebelumnya</span>
                        </button>

                        <button type="button" id="btnFlag" onclick="toggleCurrentFlag()" class="w-full sm:w-auto btn btn-sm bg-amber-50 hover:bg-amber-100 text-amber-800 font-bold text-xs rounded-xl border border-amber-200 inline-flex items-center justify-center gap-2 cursor-pointer px-4 py-2.5 transition">
                            <i data-lucide="flag" class="size-4 text-amber-600"></i>
                            <span id="btnFlagText">Ragu-ragu</span>
                        </button>

                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <button type="button" id="btnNext" onclick="navigateQuestion(1)" class="flex-1 sm:flex-none btn btn-sm bg-primary hover:bg-primary-hover text-white font-bold text-xs rounded-xl shadow-xs inline-flex items-center justify-center gap-2 cursor-pointer px-4 py-2.5 transition active:scale-[0.98]">
                                <span id="btnNextText">Soal Berikutnya</span>
                                <i data-lucide="chevron-right" class="size-4"></i>
                            </button>
                            <button type="button" id="btnFinishTop" onclick="openFinishModal()" disabled aria-disabled="true" title="Tersedia setelah membuka soal nomor terakhir" class="btn btn-sm bg-default-300 text-default-500 font-bold text-xs rounded-xl shadow-xs inline-flex items-center justify-center gap-2 cursor-not-allowed opacity-75 px-4 py-2.5 transition">
                                <i data-lucide="lock" id="btnFinishTopIcon" class="size-4"></i>
                                <span id="btnFinishTopText">Selesai</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Palet Nomor Soal & Ringkasan (1 Kolom) -->
            <div id="paletteSidebar" aria-label="Navigasi Daftar Soal" onclick="if (event.target === this && window.innerWidth < 1024) closeMobilePalette()" class="hidden lg:block fixed inset-0 lg:static z-50 lg:z-auto bg-black/40 lg:bg-transparent backdrop-blur-xs lg:backdrop-blur-none flex items-center justify-center lg:items-stretch lg:justify-start p-3 sm:p-4 lg:p-0">
                <div class="bg-white border border-default-200/90 rounded-2xl p-5 shadow-2xl lg:shadow-2xs space-y-4 sm:space-y-5 w-full max-w-sm lg:max-w-none max-h-[90vh] lg:max-h-none overflow-y-auto">

                    @if($attempt->exam->isCameraProctoringEnabled())
                        <!-- Widget Kamera Pengawas Peserta (Live Proctoring & Anti-Cheat) -->
                        <div id="cbtWebcamWidget" class="bg-slate-900 border border-slate-800 rounded-md p-3 text-white space-y-2.5 shadow-sm">
                            <div class="flex items-center justify-between text-xs pb-1.5 border-b border-slate-800">
                                <div class="flex items-center gap-1.5 font-bold text-slate-200">
                                    <span id="cbtCamIndicator" class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                                    <span>Kamera Pengawas</span>
                                </div>
                                <span id="cbtCamBadge" class="text-[10px] font-mono px-2 py-0.5 rounded bg-slate-800 text-amber-300">
                                    Meminta Izin...
                                </span>
                            </div>

                            <div class="aspect-video bg-black rounded overflow-hidden relative flex items-center justify-center border border-slate-800">
                                <video id="cbtWebcamVideo" autoplay playsinline muted class="w-full h-full object-cover -scale-x-100"></video>
                                <canvas id="cbtSnapshotCanvas" class="hidden" width="640" height="480"></canvas>
                                <div id="cbtWebcamFallback" class="absolute inset-0 flex flex-col items-center justify-center text-center p-3 bg-slate-950/95 text-slate-400 z-10">
                                    <i data-lucide="camera-off" class="size-6 text-rose-400 mb-1"></i>
                                    <span id="cbtWebcamFallbackText" class="text-[11px] font-medium text-slate-300">Menghubungkan kamera...</span>
                                    <button type="button" onclick="initCameraProctoring(true)" class="mt-2 px-2.5 py-1 bg-primary hover:bg-primary-hover text-white text-[11px] font-semibold rounded shadow-xs transition cursor-pointer">
                                        Aktifkan Kamera
                                    </button>
                                </div>
                            </div>

                            <div class="flex items-center justify-between text-[10px] text-slate-400">
                                <span>Status: <strong id="cbtCamStatusText" class="text-slate-200">Menyiapkan</strong></span>
                                <span id="cbtSnapCounter" class="font-mono text-slate-400">0 Snapshot</span>
                            </div>
                        </div>
                    @endif

                    <div class="flex items-center justify-between pb-3 border-b border-default-100">
                        <h3 class="text-xs font-bold text-default-800 uppercase tracking-wide">Navigasi Soal</h3>
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-default-400 font-mono">{{ count($orderedQuestions) }} Butir</span>
                            <button type="button" onclick="closeMobilePalette()" aria-label="Tutup Palet Soal" class="lg:hidden p-1 rounded-md hover:bg-default-100 text-default-500 transition cursor-pointer" title="Tutup Palet Soal">
                                <i data-lucide="x" class="size-4"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Grid Palet Nomor Soal -->
                    <div class="grid grid-cols-5 gap-2 max-h-80 overflow-y-auto p-1" id="paletteGrid">
                        <!-- Tombol palet digenerate secara dinamis -->
                    </div>

                    <!-- Ringkasan Status Soal -->
                    <div class="pt-3 border-t border-default-100 space-y-2 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="flex items-center gap-1.5 text-default-600">
                                <span class="w-3 h-3 rounded-full bg-emerald-600"></span> Sudah Dijawab:
                            </span>
                            <strong class="text-default-800" id="summaryAnswered">0</strong>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="flex items-center gap-1.5 text-default-600">
                                <span class="w-3 h-3 rounded-full bg-amber-500"></span> Ragu-ragu:
                            </span>
                            <strong class="text-default-800" id="summaryFlagged">0</strong>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="flex items-center gap-1.5 text-default-600">
                                <span class="w-3 h-3 rounded-full bg-slate-200 border border-default-200"></span> Belum Dijawab:
                            </span>
                            <strong class="text-default-800" id="summaryUnanswered">{{ count($orderedQuestions) }}</strong>
                        </div>
                    </div>

                    <div class="pt-2 space-y-1.5">
                        <button type="button" id="btnFinishSidebar" onclick="openFinishModal()" disabled aria-disabled="true" title="Tersedia setelah membuka soal nomor terakhir" class="w-full btn btn-sm bg-default-300 text-default-500 font-bold text-xs rounded shadow-xs inline-flex items-center justify-center gap-2 cursor-not-allowed opacity-75 transition">
                            <i data-lucide="lock" id="btnFinishSidebarIcon" class="size-4"></i>
                            <span>Kumpulkan Ujian</span>
                        </button>
                        <p id="finishLockHint" class="text-[11px] text-amber-800 bg-amber-50 border border-amber-200/80 rounded px-2.5 py-1.5 text-center leading-snug">
                            Tombol selesai aktif otomatis saat Anda membuka soal terakhir.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Peringatan Khusus Pengawas (Urgent Proctor Warning - FULL-FEATURE 20.8, 22) -->
    <div id="urgentWarningModal" role="dialog" aria-modal="true" aria-labelledby="urgentWarningTitle" class="fixed inset-0 z-50 flex items-center justify-center bg-default-900/50 backdrop-blur-xs hidden p-3 sm:p-4">
        <div class="card max-w-md w-full p-6 text-center shadow-2xl border-2 border-rose-500 space-y-4 max-h-[90vh] flex flex-col">
            <div class="size-14 rounded-full bg-rose-100 text-rose-600 mx-auto flex items-center justify-center shrink-0">
                <i data-lucide="alert-triangle" class="size-8"></i>
            </div>
            <div class="shrink-0">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-rose-100 text-rose-800 border border-rose-200">
                    Pemberitahuan Khusus Pengawas
                </span>
                <h3 id="urgentWarningTitle" class="text-base font-bold text-default-900 mt-2">PERINGATAN PENGAWAS</h3>
            </div>
            <div class="overflow-y-auto p-4 bg-rose-50/60 rounded-lg border border-rose-200 text-xs text-rose-950 font-medium leading-relaxed text-left">
                <p id="urgentWarningMessage" class="whitespace-pre-wrap"></p>
            </div>
            <div class="pt-2 shrink-0">
                <button type="button" onclick="acknowledgeUrgentWarning()" class="w-full btn btn-sm bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-lg shadow-xs transition cursor-pointer">
                    Saya Mengerti &amp; Siap Melanjutkan Ujian
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Pengumpulan Ujian -->
    <div id="finishModal" role="dialog" aria-modal="true" aria-labelledby="finishModalTitle" onclick="if (event.target === this) closeFinishModal()" class="fixed inset-0 z-50 flex items-center justify-center bg-default-900/60 backdrop-blur-xs hidden p-3 sm:p-4 transition-opacity">
        <div class="card max-w-md w-full p-5 sm:p-7 shadow-2xl rounded-2xl border border-default-200/90 space-y-4 max-h-[90vh] flex flex-col bg-white animate-in fade-in zoom-in-95 duration-150">
            <div class="text-center space-y-2 shrink-0">
                <div class="size-14 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200 flex items-center justify-center mx-auto text-2xl font-bold shadow-xs">
                    <i data-lucide="check-circle" class="size-7"></i>
                </div>
                <h3 id="finishModalTitle" class="text-lg font-black text-default-900 tracking-tight">Konfirmasi Selesai Ujian</h3>
                <p class="text-xs text-default-500 max-w-xs mx-auto leading-relaxed">Apakah Anda yakin ingin mengumpulkan seluruh lembar jawaban ujian sekarang?</p>
            </div>

            <div class="overflow-y-auto space-y-3 pr-1">
                <div class="p-4 bg-default-50 rounded-xl space-y-2.5 border border-default-200 text-xs shadow-2xs">
                    <div class="flex justify-between py-1 border-b border-default-200/70">
                        <span class="text-default-500 font-medium">Total Butir Soal:</span>
                        <strong class="text-default-900">{{ count($orderedQuestions) }} Soal</strong>
                    </div>
                    <div class="flex justify-between py-1 border-b border-default-200/70">
                        <span class="text-default-500 font-medium">Sudah Dijawab:</span>
                        <strong class="text-emerald-700 font-bold" id="modalAnsweredCount">0</strong>
                    </div>
                    <div class="flex justify-between py-1">
                        <span class="text-default-500 font-medium">Belum Dijawab:</span>
                        <strong class="text-rose-600 font-bold" id="modalUnansweredCount">0</strong>
                    </div>
                </div>

                <div id="unansweredWarning" class="hidden p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-800 flex items-start gap-2.5 shadow-2xs">
                    <i data-lucide="alert-triangle" class="size-4.5 text-rose-600 shrink-0 mt-0.5"></i>
                    <span class="leading-relaxed"><strong>Peringatan:</strong> Masih ada butir soal yang belum Anda jawab. Jawaban kosong bernilai 0.</span>
                </div>
            </div>

            <form action="{{ route('student.exam.submit', $attempt) }}" method="POST" id="submitExamForm" class="pt-2 flex flex-col-reverse sm:flex-row gap-2 justify-end shrink-0">
                @csrf
                <button type="button" onclick="closeFinishModal()" class="btn btn-sm bg-default-100 hover:bg-default-200 text-default-700 font-bold text-xs rounded-xl cursor-pointer text-center justify-center w-full sm:w-auto px-4 py-2.5 transition">
                    Periksa Kembali
                </button>
                <button type="submit" class="btn btn-sm bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-xs inline-flex items-center justify-center gap-1.5 cursor-pointer w-full sm:w-auto px-4 py-2.5 transition active:scale-[0.98]">
                    <i data-lucide="check" class="size-4"></i>
                    <span>Ya, Kumpulkan Sekarang</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Data Injection for Client Engine -->
    @php
        $examMediaConfig = $attempt->exam->getMediaAndDisplayConfig();
    @endphp
    <script>
        window.CBT_REALTIME = @json($realtimeConfig ?? ['enabled' => false]);
        window.CBT_PROCTORING = @json($proctoringConfig ?? ['livekit_configured' => false, 'snapshot_interval_seconds' => 30, 'zoom_snapshot_interval_seconds' => 3]);
        window.CBT_DATA = {
            attemptId: {{ $attempt->id }},
            navigationMode: "{{ $navigationMode ?? 'free' }}",
            initialIndex: {{ (int) ($initialIndex ?? 0) }},
            highestVisitedIndex: {{ (int) ($highestVisitedIndex ?? 0) }},
            remainingSeconds: {{ $attempt->getRemainingSeconds() }},
            advanceUrl: "{{ route('student.exam.advance-question', $attempt) }}",
            saveUrl: "{{ route('student.exam.save-answer', $attempt) }}",
            flagUrl: "{{ route('student.exam.toggle-flag', $attempt) }}",
            timeUrl: "{{ route('student.exam.time', $attempt) }}",
            heartbeatUrl: "{{ route('student.exam.heartbeat', $attempt) }}",
            announcementsUrl: "{{ route('student.exam.announcements', $attempt) }}",
            snapshotUrl: "{{ route('student.exam.incident-snapshot', $attempt) }}",
            livekitTokenUrl: "{{ route('student.exam.livekit-token', $attempt) }}",
            liveFrameUrl: "{{ route('student.exam.live-frame', $attempt) }}",
            cameraProctoring: {{ $attempt->exam->isCameraProctoringEnabled() ? 'true' : 'false' }},
            fullscreenLockEnabled: {{ $attempt->exam->fullscreen_lock_enabled ? 'true' : 'false' }},
            submitUrl: "{{ route('student.exam.submit', $attempt) }}",
            finishUrl: "{{ route('student.exam.finish', $attempt) }}",
            loginUrl: "{{ route('student.login') }}",
            csrfToken: document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            mediaConfig: {
                audioMaxPlays: {{ (int) $examMediaConfig['audio_max_plays'] }},
                audioAllowSeek: {{ $examMediaConfig['audio_allow_seek'] ? 'true' : 'false' }},
                imageZoomEnabled: {{ $examMediaConfig['image_zoom_enabled'] ? 'true' : 'false' }},
                rtlOptionStyle: "{{ $examMediaConfig['rtl_option_style'] }}",
                rtlAlignOptionsRight: {{ $examMediaConfig['rtl_align_options_right'] ? 'true' : 'false' }}
            },
            questions: [
                @foreach($orderedQuestions as $idx => $pq)
                    @php
                        $snap = $pq->question_snapshot;
                        $ans = $answersMap->get($pq->id);
                        $snapMeta = is_array($snap['metadata'] ?? null) ? $snap['metadata'] : [];
                        $qType = (string) ($snap['type'] ?? 'multiple_choice');
                        $resolvedQMediaUrl = \App\Services\MediaStorageService::resolveMediaUrl($snap['media_path'] ?? $snap['media_url'] ?? null);
                        $resolvedQMediaType = $snap['media_type'] ?? \App\Services\MediaStorageService::inferMediaType($snap['media_path'] ?? $snap['media_url'] ?? null);
                        $snapStimulus = $snap['stimulus'] ?? null;
                        if (is_array($snapStimulus)) {
                            $snapStimulus['media_url'] = \App\Services\MediaStorageService::resolveMediaUrl($snapStimulus['media_path'] ?? $snapStimulus['media_url'] ?? null);
                            $snapStimulus['media_type'] = $snapStimulus['media_type'] ?? \App\Services\MediaStorageService::inferMediaType($snapStimulus['media_path'] ?? $snapStimulus['media_url'] ?? null);
                            $snapStimulus['content'] = \App\Services\HtmlSanitizerService::clean((string) ($snapStimulus['content'] ?? ''));
                        }
                        $sanitizedContent = \App\Services\HtmlSanitizerService::clean((string) ($snap['content'] ?? ''));
                        $rawOptions = is_array($snap['options'] ?? null) ? $snap['options'] : [];
                        $matchingChoices = [];
                        $clientOptions = [];
                        foreach ($rawOptions as $optItem) {
                            if ($qType === 'matching' && ! empty($optItem['pair_match'])) {
                                $matchingChoices[] = (string) $optItem['pair_match'];
                            }
                            $clientOptions[] = [
                                'id' => $optItem['id'] ?? null,
                                'key' => $optItem['key'] ?? ($optItem['option_key'] ?? ''),
                                'display_key' => $optItem['display_key'] ?? ($optItem['key'] ?? ($optItem['option_key'] ?? '')),
                                'content' => \App\Services\HtmlSanitizerService::clean((string) ($optItem['content'] ?? '')),
                                'order_position' => $optItem['order_position'] ?? null,
                            ];
                        }
                        if ($qType === 'matching' && count($matchingChoices) > 1) {
                            $matchingChoices = array_values(array_unique($matchingChoices));
                            usort($matchingChoices, fn ($a, $b) => crc32($attempt->id.'-'.$pq->id.'-'.$a) <=> crc32($attempt->id.'-'.$pq->id.'-'.$b));
                        }
                    @endphp
                    {
                        packageQuestionId: {{ $pq->id }},
                        number: {{ $idx + 1 }},
                        type: "{{ $qType }}",
                        content: {!! json_encode($sanitizedContent, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!},
                        media_type: "{{ $resolvedQMediaType ?? '' }}",
                        media_path: {!! json_encode($snap['media_path'] ?? '', JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!},
                        media_url: {!! json_encode($resolvedQMediaUrl ?? '', JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!},
                        difficulty: "{{ $snap['difficulty'] ?? 'medium' }}",
                        weight: {{ $snap['weight'] ?? 1.0 }},
                        isRtl: {{ !empty($snap['is_rtl']) ? 'true' : 'false' }},
                        audioMaxPlays: {!! isset($snapMeta['audio_max_plays']) && $snapMeta['audio_max_plays'] !== '' ? (int) $snapMeta['audio_max_plays'] : 'null' !!},
                        rtlOptionStyle: {!! json_encode($snapMeta['rtl_option_style'] ?? null, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!},
                        stimulus: {!! json_encode($snapStimulus, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!},
                        options: {!! json_encode($clientOptions, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!},
                        matchingChoices: {!! json_encode($matchingChoices, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!},
                        currentAnswer: {!! json_encode($ans?->answer_payload ?? null, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!},
                        isFlagged: {{ !empty($ans?->is_flagged) ? 'true' : 'false' }},
                        isAnswered: {{ !empty($ans?->is_answered) ? 'true' : 'false' }},
                        revisionSequence: {{ $ans?->revision_sequence ?? 0 }}
                    },
                @endforeach
            ]
        };
    </script>

    <!-- CBT Core Engine Script (Timer, Navigation, Real-time Autosave) -->
    <script>
        const navigationMode = window.CBT_DATA.navigationMode || 'free';
        let currentIndex = Number(window.CBT_DATA.initialIndex || 0);
        let highestVisitedIndex = Number(window.CBT_DATA.highestVisitedIndex || currentIndex || 0);
        const total = window.CBT_DATA.questions.length;
        let remainingSeconds = window.CBT_DATA.remainingSeconds;

        document.addEventListener('DOMContentLoaded', function() {
            renderPalette();
            if (navigationMode === 'all_in_one') {
                renderAllQuestionsMode();
            } else {
                renderQuestion(currentIndex);
            }
            startTimer();
            startServerSyncHeartbeat();
        });

        function isAudioMedia(type, url, path) {
            if (type === 'audio') return true;
            const target = (path || url || '').toLowerCase();
            return /\.(mp3|wav|ogg|m4a|aac|webm|flac)(\?.*)?$/.test(target);
        }

        function isImageMedia(type, url, path) {
            if (type === 'image') return true;
            const target = (path || url || '').toLowerCase();
            return /\.(jpg|jpeg|png|webp|gif|svg)(\?.*)?$/.test(target);
        }

        function formatOptionLabel(rawKey, isRtl, questionStyle) {
            const key = String(rawKey || '').trim().toUpperCase();
            const examCfg = window.CBT_DATA.mediaConfig || {};
            const style = (questionStyle && ['arabic_hijaiyah', 'arabic_abjadiyah', 'latin'].includes(questionStyle))
                ? questionStyle
                : (examCfg.rtlOptionStyle || 'arabic_hijaiyah');

            if (!isRtl || style === 'latin') {
                return key;
            }

            const maps = {
                arabic_hijaiyah: { A: 'أ', B: 'ب', C: 'ت', D: 'ث', E: 'ج', F: 'ح', G: 'خ', H: 'د' },
                arabic_abjadiyah: { A: 'أ', B: 'ب', C: 'ج', D: 'د', E: 'هـ', F: 'و', G: 'ز', H: 'ح' },
            };
            const map = maps[style] || maps.arabic_hijaiyah;
            return map[key] || key;
        }

        let lastRenderedIndex = -1;
        let lastZoomTriggerEl = null;

        function escapeCbtHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
        }

        function escapeCbtAttr(value) {
            return escapeCbtHtml(value)
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function buildAudioPlayerHtml(src, label, q) {
            const safeSrc = escapeCbtAttr(src || '');
            const safeLabel = escapeCbtHtml(label || '');
            const examCfg = window.CBT_DATA.mediaConfig || {};
            const maxPlays = (q && q.audioMaxPlays !== null && q.audioMaxPlays !== undefined)
                ? parseInt(q.audioMaxPlays, 10)
                : (typeof examCfg.audioMaxPlays === 'number' ? examCfg.audioMaxPlays : 2);
            const allowSeek = examCfg.audioAllowSeek === false ? '0' : '1';
            return `<div class="cbt-audio-container mb-3.5 p-3 rounded-lg bg-slate-50 border border-default-200 space-y-2">
                <audio controls preload="metadata" controlsList="nodownload noplaybackrate" src="${safeSrc}" data-src="${safeSrc}" data-max-plays="${maxPlays}" data-allow-seek="${allowSeek}" class="w-full block" oncontextmenu="return false;" onerror="window.handleCbtAudioError(this)">
                    Browser Anda tidak mendukung pemutar audio HTML5.
                </audio>
                <div class="cbt-audio-error hidden p-2.5 rounded bg-rose-50 border border-rose-200 text-xs text-rose-800 flex items-center justify-between gap-2">
                    <span>Berkas audio ${safeLabel} gagal dimuat atau tidak tersedia. Hubungi pengawas ruang jika berlanjut.</span>
                    <button type="button" data-src="${safeSrc}" onclick="window.retryCbtAudio(this, this.dataset.src)" class="px-2.5 py-1 rounded bg-white border border-rose-300 text-rose-800 font-semibold text-[11px] hover:bg-rose-100 shrink-0 cursor-pointer">Muat Ulang</button>
                </div>
            </div>`;
        }

        function buildImageHtml(src, altText) {
            const safeSrc = escapeCbtAttr(src || '');
            const safeAlt = escapeCbtAttr(altText || '');
            const zoomEnabled = !window.CBT_DATA.mediaConfig || window.CBT_DATA.mediaConfig.imageZoomEnabled !== false;
            if (!zoomEnabled) {
                return `<div class="cbt-image-container mb-3.5"><img src="${safeSrc}" alt="${safeAlt}" class="max-h-72 rounded border border-default-200"></div>`;
            }
            return `<div class="cbt-image-container mb-3.5">
                <button type="button" data-src="${safeSrc}" onclick="window.openCbtImageZoom(this.dataset.src, this)" class="inline-block text-left cursor-zoom-in group" title="Klik untuk memperbesar gambar">
                    <img src="${safeSrc}" alt="${safeAlt}" class="max-h-72 rounded border border-default-200 group-hover:opacity-95 transition">
                    <span class="mt-1 inline-flex items-center gap-1 text-[11px] font-semibold text-primary group-hover:underline">
                        <i data-lucide="zoom-in" class="size-3.5"></i>
                        <span>Klik gambar untuk memperbesar</span>
                    </span>
                </button>
            </div>`;
        }

        window.openCbtImageZoom = function(src, triggerEl) {
            const modal = document.getElementById('imageZoomModal');
            const img = document.getElementById('imageZoomTarget');
            if (modal && img && src) {
                lastZoomTriggerEl = triggerEl || document.activeElement;
                img.src = src;
                modal.classList.remove('hidden');
            }
        };

        window.closeCbtImageZoom = function(event) {
            const modal = document.getElementById('imageZoomModal');
            if (!modal || modal.classList.contains('hidden')) return;
            if (!event || event.target === modal) {
                modal.classList.add('hidden');
                const img = document.getElementById('imageZoomTarget');
                if (img) img.src = '';
                if (lastZoomTriggerEl && typeof lastZoomTriggerEl.focus === 'function') {
                    lastZoomTriggerEl.focus();
                }
                lastZoomTriggerEl = null;
            }
        };

        window.handleCbtAudioError = function(audioEl) {
            const box = audioEl && audioEl.parentElement ? audioEl.parentElement.querySelector('.cbt-audio-error') : null;
            if (box) box.classList.remove('hidden');
        };

        window.retryCbtAudio = function(btn, src) {
            const container = btn.closest('.cbt-audio-container');
            const audioEl = container ? container.querySelector('audio') : null;
            const errBox = container ? container.querySelector('.cbt-audio-error') : null;
            if (errBox) errBox.classList.add('hidden');
            if (audioEl) {
                audioEl.src = src + (src.includes('?') ? '&' : '?') + '_r=' + Date.now();
                audioEl.load();
            }
        };

        function buildStimulusInnerHtml(q) {
            if (!q.stimulus || (!q.stimulus.content && !q.stimulus.media_url)) {
                return '';
            }
            let stimHtml = '';
            if (isAudioMedia(q.stimulus.media_type, q.stimulus.media_url, q.stimulus.media_path) && q.stimulus.media_url) {
                stimHtml += buildAudioPlayerHtml(q.stimulus.media_url, 'stimulus', q);
                stimHtml += `<div class="p-2.5 rounded bg-primary-50/70 border border-primary-200/60 text-xs text-primary-900 flex items-center gap-2"><i data-lucide="headphones" class="size-4 text-primary shrink-0"></i><span><strong>Petunjuk Mendengarkan:</strong> Dengarkan rekaman audio di atas untuk menjawab butir soal terkait. Transkrip teks tidak ditampilkan pada sesi ujian.</span></div>`;
            } else if (isImageMedia(q.stimulus.media_type, q.stimulus.media_url, q.stimulus.media_path) && q.stimulus.media_url) {
                stimHtml += buildImageHtml(q.stimulus.media_url, q.stimulus.title || '');
                if (q.stimulus.content) {
                    stimHtml += `<div class="${q.isRtl ? 'text-right font-serif text-base leading-relaxed' : ''}" ${q.isRtl ? 'dir="rtl"' : ''}>${q.stimulus.content.replace(/\n/g, '<br>')}</div>`;
                }
            } else if (q.stimulus.content) {
                stimHtml += `<div class="${q.isRtl ? 'text-right font-serif text-base leading-relaxed' : ''}" ${q.isRtl ? 'dir="rtl"' : ''}>${q.stimulus.content.replace(/\n/g, '<br>')}</div>`;
            }

            return stimHtml;
        }

        function buildQuestionBodyHtml(q) {
            let qMediaHtml = '';
            if (q.media_url) {
                if (isAudioMedia(q.media_type, q.media_url, q.media_path)) {
                    qMediaHtml = buildAudioPlayerHtml(q.media_url, 'soal', q);
                } else if (isImageMedia(q.media_type, q.media_url, q.media_path)) {
                    qMediaHtml = buildImageHtml(q.media_url, 'Lampiran Soal');
                }
            }

            return qMediaHtml + q.content.replace(/\n/g, '<br>');
        }

        function renderQuestion(idx) {
            // Hanya hentikan pemutar audio ketika benar-benar berpindah nomor soal
            if (lastRenderedIndex !== -1 && lastRenderedIndex !== idx) {
                document.querySelectorAll('.cbt-audio-container audio').forEach(a => {
                    try { a.pause(); a.currentTime = 0; } catch (e) {}
                });
            }
            lastRenderedIndex = idx;
            currentIndex = idx;
            const q = window.CBT_DATA.questions[idx];

            document.getElementById('currentQuestionNum').innerText = q.number;
            document.getElementById('questionTypeBadge').innerText = q.type.replace('_', ' ').toUpperCase();

            // Stimulus
            const stimBox = document.getElementById('stimulusContainer');
            const stimHtml = buildStimulusInnerHtml(q);
            if (stimHtml) {
                stimBox.classList.remove('hidden');
                document.getElementById('stimulusTitle').innerText = q.stimulus.title || 'Wacana Stimulus';
                document.getElementById('stimulusContent').innerHTML = stimHtml;
            } else {
                stimBox.classList.add('hidden');
            }

            // Question Content (Arabic RTL Harakat Support & Media Audio/Image)
            const qContentEl = document.getElementById('questionContent');
            qContentEl.innerHTML = buildQuestionBodyHtml(q);
            if (q.isRtl) {
                qContentEl.setAttribute('dir', 'rtl');
                qContentEl.classList.add('text-right', 'font-serif', 'text-xl');
            } else {
                qContentEl.removeAttribute('dir');
                qContentEl.classList.remove('text-right', 'font-serif', 'text-xl');
            }

            renderOptionsPanel(q);
            if (typeof lucide !== 'undefined' && lucide.createIcons) {
                lucide.createIcons();
            }
            updateFlagButtonState(q);
            updateNavigationAndFinishButtons(idx);
            initAudioListeningLimiter();
            updatePaletteCurrent();
        }

        function renderAllQuestionsMode() {
            const singleCard = document.getElementById('singleQuestionCard');
            const allContainer = document.getElementById('allQuestionsContainer');
            if (!allContainer) return;

            if (singleCard) singleCard.classList.add('hidden');
            allContainer.classList.remove('hidden');
            allContainer.innerHTML = '';

            window.CBT_DATA.questions.forEach((q, idx) => {
                const card = document.createElement('div');
                card.id = 'question-card-' + idx;
                card.className = 'bg-white border border-default-200/90 rounded-2xl p-5 sm:p-7 shadow-2xs space-y-5 scroll-mt-20';

                const stimHtml = buildStimulusInnerHtml(q);
                const stimSection = stimHtml
                    ? `<div class="p-4 bg-default-50/80 border border-default-200 rounded-xl"><div class="text-xs font-bold text-default-600 uppercase tracking-wider mb-1.5 flex items-center gap-2"><i data-lucide="file-text" class="size-4 text-primary"></i><span>${escapeCbtHtml(q.stimulus.title || 'Wacana Stimulus')}</span></div><div class="text-sm text-default-800 leading-relaxed">${stimHtml}</div></div>`
                    : '';

                const flagBtnClass = q.isFlagged
                    ? 'px-3 py-1.5 bg-amber-500 text-white font-bold text-xs rounded-xl shadow-xs inline-flex items-center gap-1.5 cursor-pointer transition'
                    : 'px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-800 font-bold text-xs rounded-xl border border-amber-200 inline-flex items-center gap-1.5 cursor-pointer transition';

                card.innerHTML = `
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-default-100">
                        <div class="flex items-center gap-2">
                            <span class="px-3 py-1 bg-primary-50 text-primary-700 font-bold text-xs rounded-xl uppercase tracking-wider border border-primary-200/50">Soal Nomor ${q.number}</span>
                            <span class="px-2.5 py-0.5 bg-default-100 text-default-700 font-mono text-[11px] font-bold rounded-lg uppercase border border-default-200/80">${escapeCbtHtml(q.type.replace('_', ' '))}</span>
                        </div>
                        <button type="button" id="all-flag-btn-${idx}" onclick="toggleFlagFor(${idx})" class="${flagBtnClass}">
                            <i data-lucide="flag" class="size-3.5"></i>
                            <span>${q.isFlagged ? 'Ragu-ragu (Ditandai)' : 'Ragu-ragu'}</span>
                        </button>
                    </div>
                    ${stimSection}
                    <div class="text-base sm:text-lg text-default-900 leading-relaxed font-medium ${q.isRtl ? 'text-right font-serif text-xl' : ''}" ${q.isRtl ? 'dir="rtl"' : ''}>
                        ${buildQuestionBodyHtml(q)}
                    </div>
                    <div id="all-options-${idx}" class="space-y-3"></div>
                `;
                allContainer.appendChild(card);
                const optBox = document.getElementById('all-options-' + idx);
                renderOptionsPanelInto(q, optBox, idx);
            });

            // Footer kumpulkan ujian di akhir daftar soal
            const footerCard = document.createElement('div');
            footerCard.className = 'bg-white border border-default-200 rounded-2xl p-5 flex flex-col sm:flex-row items-center justify-between gap-3 shadow-2xs';
            footerCard.innerHTML = `
                <div class="text-xs text-default-600">Semua <strong>${total} butir soal</strong> ditampilkan pada halaman ini dan jawaban tersimpan otomatis.</div>
                <button type="button" onclick="openFinishModal()" class="w-full sm:w-auto btn btn-sm bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-xs inline-flex items-center justify-center gap-2 cursor-pointer px-5 py-2.5 transition">
                    <i data-lucide="check-circle" class="size-4"></i>
                    <span>Kumpulkan Ujian Sekarang</span>
                </button>
            `;
            allContainer.appendChild(footerCard);

            if (typeof lucide !== 'undefined' && lucide.createIcons) {
                lucide.createIcons();
            }
            unlockFinishButtons();
            initAudioListeningLimiter();
            updatePaletteCurrent();
        }

        function renderOptionsPanel(q) {
            const optBox = document.getElementById('optionsContainer');
            renderOptionsPanelInto(q, optBox, currentIndex);
        }

        function renderOptionsPanelInto(q, optBox, qIdx) {
            if (!optBox) return;
            optBox.innerHTML = '';
            const examMediaCfg = window.CBT_DATA.mediaConfig || {};
            const alignOptionsRight = Boolean(q.isRtl && examMediaCfg.rtlAlignOptionsRight !== false);

            if (q.type === 'multiple_choice' || q.type === 'true_false') {
                optBox.setAttribute('role', 'radiogroup');
                optBox.setAttribute('aria-label', 'Pilihan jawaban');
                q.options.forEach(opt => {
                    const isChecked = q.currentAnswer === opt.key;
                    const displayLabel = formatOptionLabel(opt.display_key || opt.key, q.isRtl, q.rtlOptionStyle);
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.setAttribute('role', 'radio');
                    btn.setAttribute('aria-checked', isChecked ? 'true' : 'false');
                    btn.className = `w-full text-left p-4 rounded-xl border-2 transition-all duration-150 cursor-pointer flex items-start sm:items-center gap-3.5 ${alignOptionsRight ? 'text-right' : ''} ${isChecked ? 'bg-primary-50/40 border-primary ring-2 ring-primary/20 shadow-xs' : 'bg-white border-default-200/90 hover:border-primary/40 hover:bg-default-50/60'}`;
                    if (alignOptionsRight) {
                        btn.setAttribute('dir', 'rtl');
                    }
                    btn.onclick = () => selectSingleOptionFor(qIdx, opt.key);
                    btn.innerHTML = `
                        <span class="size-8 rounded-lg flex items-center justify-center font-bold shrink-0 transition-colors ${q.isRtl ? 'font-serif text-sm' : 'text-xs'} ${isChecked ? 'bg-primary text-white shadow-xs' : 'bg-default-100 text-default-700'}">
                            ${displayLabel}
                        </span>
                        <span class="text-sm sm:text-base text-default-900 leading-snug font-medium flex-1 ${q.isRtl ? 'text-right font-serif text-lg' : ''}">${opt.content}</span>
                    `;
                    optBox.appendChild(btn);
                });
            } else if (q.type === 'multiple_choice_complex') {
                optBox.setAttribute('role', 'group');
                optBox.setAttribute('aria-label', 'Pilihan jawaban kompleks');
                const currentArr = Array.isArray(q.currentAnswer) ? q.currentAnswer : [];
                q.options.forEach(opt => {
                    const isChecked = currentArr.includes(opt.key);
                    const displayLabel = formatOptionLabel(opt.display_key || opt.key, q.isRtl, q.rtlOptionStyle);
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.setAttribute('role', 'checkbox');
                    btn.setAttribute('aria-checked', isChecked ? 'true' : 'false');
                    btn.className = `w-full text-left p-4 rounded-xl border-2 transition-all duration-150 cursor-pointer flex items-start sm:items-center gap-3.5 ${alignOptionsRight ? 'text-right' : ''} ${isChecked ? 'bg-primary-50/40 border-primary ring-2 ring-primary/20 shadow-xs' : 'bg-white border-default-200/90 hover:border-primary/40 hover:bg-default-50/60'}`;
                    if (alignOptionsRight) {
                        btn.setAttribute('dir', 'rtl');
                    }
                    btn.onclick = () => toggleComplexOptionFor(qIdx, opt.key);
                    btn.innerHTML = `
                        <span aria-hidden="true" class="size-4.5 rounded border flex items-center justify-center shrink-0 mt-1 sm:mt-0 text-[11px] font-bold ${isChecked ? 'bg-primary border-primary text-white' : 'bg-white border-default-300 text-transparent'}">&#10003;</span>
                        <span class="size-7 rounded-lg flex items-center justify-center font-bold shrink-0 transition-colors ${q.isRtl ? 'font-serif text-sm' : 'text-xs'} ${isChecked ? 'bg-primary text-white shadow-xs' : 'bg-default-100 text-default-700'}">
                            ${displayLabel}
                        </span>
                        <span class="text-sm sm:text-base text-default-900 leading-snug font-medium flex-1 ${q.isRtl ? 'text-right font-serif text-lg' : ''}">${opt.content}</span>
                    `;
                    optBox.appendChild(btn);
                });
            } else if (q.type === 'short_answer' || q.type === 'numeric') {
                optBox.removeAttribute('role');
                optBox.removeAttribute('aria-label');
                const val = escapeCbtAttr(q.currentAnswer || '');
                const inputId = navigationMode === 'all_in_one' ? `shortAnswerInput_${qIdx}` : 'shortAnswerInput';
                optBox.innerHTML = `
                    <div class="space-y-2">
                        <label for="${inputId}" class="block text-xs font-semibold text-default-600 uppercase">Ketikkan Jawaban Anda:</label>
                        <input type="text" id="${inputId}" value="${val}" ${q.isRtl ? 'dir="rtl"' : ''} oninput="scheduleTextAutosaveFor(${qIdx}, this.value)" onblur="saveTextAnswerFor(${qIdx}, this.value)" placeholder="Ketik jawaban di sini..." class="form-input w-full text-base border-default-200 rounded p-3 focus:ring-2 focus:ring-primary/20 focus:border-primary font-medium bg-white ${q.isRtl ? 'text-right font-serif' : ''}">
                        <p class="text-xs text-default-500">Jawaban otomatis tersimpan saat mengetik atau berpindah soal.</p>
                    </div>
                `;
            } else if (q.type === 'essay') {
                optBox.removeAttribute('role');
                optBox.removeAttribute('aria-label');
                const val = escapeCbtHtml(q.currentAnswer || '');
                const textareaId = navigationMode === 'all_in_one' ? `essayInput_${qIdx}` : 'essayInput';
                optBox.innerHTML = `
                    <div class="space-y-2">
                        <label for="${textareaId}" class="block text-xs font-semibold text-default-600 uppercase">Tuliskan Uraian / Jawaban Esai:</label>
                        <textarea id="${textareaId}" rows="6" ${q.isRtl ? 'dir="rtl"' : ''} oninput="scheduleTextAutosaveFor(${qIdx}, this.value)" onblur="saveTextAnswerFor(${qIdx}, this.value)" placeholder="Tuliskan uraian lengkap di sini..." class="form-textarea w-full text-base border-default-200 rounded p-3 focus:ring-2 focus:ring-primary/20 focus:border-primary leading-relaxed bg-white ${q.isRtl ? 'text-right font-serif' : ''}">${val}</textarea>
                        <p class="text-xs text-default-500">Jawaban tersimpan otomatis saat mengetik atau berpindah soal.</p>
                    </div>
                `;
            } else if (q.type === 'matching') {
                optBox.removeAttribute('role');
                optBox.removeAttribute('aria-label');
                const currentMap = (q.currentAnswer && typeof q.currentAnswer === 'object' && !Array.isArray(q.currentAnswer)) ? q.currentAnswer : {};
                const choices = Array.isArray(q.matchingChoices) ? q.matchingChoices : [];
                let rowsHtml = '<div class="space-y-3">';
                q.options.forEach(opt => {
                    const selectedVal = currentMap[opt.key] || '';
                    const displayLabel = formatOptionLabel(opt.display_key || opt.key, q.isRtl, q.rtlOptionStyle);
                    let optionsHtml = '<option value="">-- Pilih pasangan yang tepat --</option>';
                    choices.forEach(choice => {
                        const safeChoiceAttr = escapeCbtAttr(choice);
                        const safeChoiceText = escapeCbtHtml(choice);
                        const selAttr = selectedVal === choice ? 'selected' : '';
                        optionsHtml += `<option value="${safeChoiceAttr}" ${selAttr}>${safeChoiceText}</option>`;
                    });
                    rowsHtml += `
                        <div class="p-3.5 rounded-xl border border-default-200 bg-white flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-start sm:items-center gap-3 flex-1">
                                <span class="size-7 rounded-lg bg-default-100 text-default-700 flex items-center justify-center font-bold text-xs shrink-0">${escapeCbtHtml(displayLabel)}</span>
                                <span class="text-sm sm:text-base text-default-900 font-medium leading-snug ${q.isRtl ? 'text-right font-serif text-lg' : ''}" ${q.isRtl ? 'dir="rtl"' : ''}>${opt.content}</span>
                            </div>
                            <div class="w-full sm:w-64 shrink-0">
                                <select onchange="selectMatchingPairFor(${qIdx}, '${escapeCbtAttr(opt.key)}', this.value)" class="form-select w-full h-10 text-sm border-default-200 rounded-lg bg-slate-50 focus:ring-2 focus:ring-primary/20 focus:border-primary">
                                    ${optionsHtml}
                                </select>
                            </div>
                        </div>
                    `;
                });
                rowsHtml += '</div>';
                optBox.innerHTML = rowsHtml;
            } else {
                optBox.removeAttribute('role');
                optBox.removeAttribute('aria-label');
            }
        }

        function updateFlagButtonState(q) {
            const btnFlag = document.getElementById('btnFlag');
            const btnFlagText = document.getElementById('btnFlagText');
            if (!btnFlag || !btnFlagText) return;
            if (navigationMode === 'sequential_strict') {
                btnFlag.classList.add('hidden');
                return;
            }
            btnFlag.classList.remove('hidden');
            if (q.isFlagged) {
                btnFlag.className = 'w-full sm:w-auto px-4 py-2.5 bg-amber-500 text-white font-bold text-xs rounded-xl shadow-xs inline-flex items-center justify-center gap-1.5 cursor-pointer transition';
                btnFlagText.innerText = 'Ragu-ragu (Ditandai)';
            } else {
                btnFlag.className = 'w-full sm:w-auto px-4 py-2.5 bg-amber-50 hover:bg-amber-100 text-amber-800 font-bold text-xs rounded-xl border border-amber-200 inline-flex items-center justify-center gap-1.5 cursor-pointer transition';
                btnFlagText.innerText = 'Ragu-ragu';
            }
        }

        function unlockFinishButtons() {
            const btnFinishTop = document.getElementById('btnFinishTop');
            const btnFinishSidebar = document.getElementById('btnFinishSidebar');
            const finishLockHint = document.getElementById('finishLockHint');
            [btnFinishTop, btnFinishSidebar].forEach(btn => {
                if (!btn) return;
                btn.disabled = false;
                btn.setAttribute('aria-disabled', 'false');
                btn.title = 'Kumpulkan lembar jawaban ujian sekarang';
                btn.classList.remove('bg-default-300', 'text-default-500', 'cursor-not-allowed', 'opacity-75');
                btn.classList.add('bg-emerald-600', 'hover:bg-emerald-700', 'text-white', 'cursor-pointer', 'active:scale-[0.98]');
            });
            if (finishLockHint) finishLockHint.classList.add('hidden');
        }

        function updateNavigationAndFinishButtons(idx) {
            const isFirst = idx <= 0;
            const isLast = idx >= total - 1;
            const btnPrev = document.getElementById('btnPrev');
            const btnNext = document.getElementById('btnNext');
            const btnNextText = document.getElementById('btnNextText');
            if (btnPrev) {
                if (navigationMode === 'sequential_strict') {
                    btnPrev.classList.add('hidden');
                    btnPrev.disabled = true;
                } else {
                    btnPrev.classList.remove('hidden');
                    btnPrev.disabled = isFirst;
                }
            }
            if (btnNext) {
                btnNext.disabled = isLast;
                btnNext.classList.toggle('opacity-50', isLast);
                btnNext.classList.toggle('cursor-not-allowed', isLast);
            }
            if (btnNextText) {
                btnNextText.innerText = isLast ? 'Soal Terakhir' : 'Soal Berikutnya';
            }

            if (isLast) {
                unlockFinishButtons();
                return;
            }

            const btnFinishTop = document.getElementById('btnFinishTop');
            const btnFinishSidebar = document.getElementById('btnFinishSidebar');
            const finishLockHint = document.getElementById('finishLockHint');

            [btnFinishTop, btnFinishSidebar].forEach(btn => {
                if (!btn) return;
                btn.disabled = true;
                btn.setAttribute('aria-disabled', 'true');
                btn.title = 'Tersedia setelah membuka soal nomor terakhir';
                btn.classList.add('bg-default-300', 'text-default-500', 'cursor-not-allowed', 'opacity-75');
                btn.classList.remove('bg-emerald-600', 'hover:bg-emerald-700', 'text-white', 'cursor-pointer', 'active:scale-[0.98]');
            });

            if (finishLockHint) {
                finishLockHint.classList.remove('hidden');
            }
        }

        let textAutosaveTimers = {};

        function scheduleTextAutosave(val) {
            scheduleTextAutosaveFor(currentIndex, val);
        }

        function scheduleTextAutosaveFor(qIdx, val) {
            if (textAutosaveTimers[qIdx]) clearTimeout(textAutosaveTimers[qIdx]);
            textAutosaveTimers[qIdx] = setTimeout(() => {
                textAutosaveTimers[qIdx] = null;
                saveTextAnswerFor(qIdx, val);
            }, 350);
        }

        let pendingAutosaveRequests = [];

        function flushActiveTextAnswer() {
            Object.keys(textAutosaveTimers).forEach(key => {
                if (textAutosaveTimers[key]) {
                    clearTimeout(textAutosaveTimers[key]);
                    textAutosaveTimers[key] = null;
                }
            });
            const promises = [...pendingAutosaveRequests];
            if (navigationMode === 'all_in_one') {
                window.CBT_DATA.questions.forEach((q, idx) => {
                    const inputEl = document.getElementById(`shortAnswerInput_${idx}`) || document.getElementById(`essayInput_${idx}`);
                    if (inputEl) {
                        const p = saveTextAnswerFor(idx, inputEl.value);
                        if (p) promises.push(p);
                    }
                });
                return Promise.allSettled(promises);
            }
            const activeInput = document.getElementById('shortAnswerInput') || document.getElementById('essayInput');
            if (activeInput) {
                const p = saveTextAnswerFor(currentIndex, activeInput.value);
                if (p) promises.push(p);
            }
            return Promise.allSettled(promises);
        }

        async function syncSequentialProgress(targetIdx) {
            if (!['sequential_strict', 'sequential_backtrack'].includes(navigationMode)) {
                return true;
            }
            try {
                const res = await fetch(window.CBT_DATA.advanceUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': window.CBT_DATA.csrfToken
                    },
                    body: JSON.stringify({ current_index: targetIdx })
                });
                const data = await res.json();
                if (!res.ok) {
                    alert(data.message || 'Perpindahan soal tidak diizinkan.');
                    return false;
                }
                if (typeof data.highest_question_index === 'number') {
                    highestVisitedIndex = Math.max(highestVisitedIndex, data.highest_question_index);
                }
                return true;
            } catch (e) {
                return true;
            }
        }

        async function navigateQuestion(offset) {
            flushActiveTextAnswer();
            if (navigationMode === 'sequential_strict' && offset < 0) {
                return;
            }
            const nextIdx = currentIndex + offset;
            if (nextIdx < 0 || nextIdx >= total) {
                return;
            }
            if (navigationMode === 'sequential_strict' && offset > 0) {
                const curQ = window.CBT_DATA.questions[currentIndex];
                if (!curQ.isAnswered) {
                    const okConfirm = confirm(`Soal nomor ${curQ.number} belum dijawab dan Anda tidak dapat kembali lagi setelah lanjut. Tetap lanjutkan ke soal berikutnya?`);
                    if (!okConfirm) return;
                }
                const allowed = await syncSequentialProgress(nextIdx);
                if (!allowed) return;
            } else if (navigationMode === 'sequential_backtrack') {
                if (nextIdx > highestVisitedIndex) {
                    const allowed = await syncSequentialProgress(nextIdx);
                    if (!allowed) return;
                    highestVisitedIndex = Math.max(highestVisitedIndex, nextIdx);
                } else {
                    await syncSequentialProgress(nextIdx);
                }
            }
            renderQuestion(nextIdx);
        }

        async function jumpToQuestion(idx) {
            if (navigationMode === 'all_in_one') {
                const card = document.getElementById('question-card-' + idx);
                if (card) {
                    card.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
                if (window.innerWidth < 1024) closeMobilePalette();
                return;
            }
            if (navigationMode === 'sequential_strict') {
                return;
            }
            if (navigationMode === 'sequential_backtrack' && idx > highestVisitedIndex) {
                return;
            }
            flushActiveTextAnswer();
            if (navigationMode === 'sequential_backtrack') {
                await syncSequentialProgress(idx);
            }
            renderQuestion(idx);
            if (window.innerWidth < 1024) {
                closeMobilePalette();
            }
        }

        function selectSingleOption(key) {
            selectSingleOptionFor(currentIndex, key);
        }

        function selectSingleOptionFor(qIdx, key) {
            const q = window.CBT_DATA.questions[qIdx];
            q.currentAnswer = key;
            q.isAnswered = true;
            q.revisionSequence++;
            if (navigationMode === 'all_in_one') {
                renderOptionsPanelInto(q, document.getElementById('all-options-' + qIdx), qIdx);
            } else {
                renderOptionsPanel(q);
            }
            updatePaletteCurrent();
            triggerAutosave(q);
        }

        function toggleComplexOption(key) {
            toggleComplexOptionFor(currentIndex, key);
        }

        function toggleComplexOptionFor(qIdx, key) {
            const q = window.CBT_DATA.questions[qIdx];
            let arr = Array.isArray(q.currentAnswer) ? [...q.currentAnswer] : [];
            if (arr.includes(key)) {
                arr = arr.filter(k => k !== key);
            } else {
                arr.push(key);
            }
            q.currentAnswer = arr;
            q.isAnswered = (arr.length > 0);
            q.revisionSequence++;
            if (navigationMode === 'all_in_one') {
                renderOptionsPanelInto(q, document.getElementById('all-options-' + qIdx), qIdx);
            } else {
                renderOptionsPanel(q);
            }
            updatePaletteCurrent();
            triggerAutosave(q);
        }

        function saveTextAnswer(val) {
            return saveTextAnswerFor(currentIndex, val);
        }

        function saveTextAnswerFor(qIdx, val) {
            const q = window.CBT_DATA.questions[qIdx];
            if (q.currentAnswer !== val) {
                q.currentAnswer = val;
                q.isAnswered = (val.trim().length > 0);
                q.revisionSequence++;
                updatePaletteCurrent();
                return triggerAutosave(q);
            }
            return null;
        }

        function selectMatchingPairFor(qIdx, optionKey, selectedValue) {
            const q = window.CBT_DATA.questions[qIdx];
            const nextMap = (q.currentAnswer && typeof q.currentAnswer === 'object' && !Array.isArray(q.currentAnswer))
                ? { ...q.currentAnswer }
                : {};
            if (selectedValue === '') {
                delete nextMap[optionKey];
            } else {
                nextMap[optionKey] = selectedValue;
            }
            q.currentAnswer = nextMap;
            q.isAnswered = Object.keys(nextMap).length > 0;
            q.revisionSequence++;
            updatePaletteCurrent();
            triggerAutosave(q);
        }

        function toggleCurrentFlag() {
            toggleFlagFor(currentIndex);
        }

        function toggleFlagFor(qIdx) {
            if (navigationMode === 'sequential_strict') return;
            const q = window.CBT_DATA.questions[qIdx];
            q.isFlagged = !q.isFlagged;
            if (navigationMode === 'all_in_one') {
                const btn = document.getElementById('all-flag-btn-' + qIdx);
                if (btn) {
                    btn.className = q.isFlagged
                        ? 'px-3 py-1.5 bg-amber-500 text-white font-bold text-xs rounded-xl shadow-xs inline-flex items-center gap-1.5 cursor-pointer transition'
                        : 'px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-800 font-bold text-xs rounded-xl border border-amber-200 inline-flex items-center gap-1.5 cursor-pointer transition';
                    btn.querySelector('span').innerText = q.isFlagged ? 'Ragu-ragu (Ditandai)' : 'Ragu-ragu';
                }
            } else {
                updateFlagButtonState(q);
            }
            updatePaletteCurrent();

            fetch(window.CBT_DATA.flagUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.CBT_DATA.csrfToken
                },
                body: JSON.stringify({
                    exam_package_question_id: q.packageQuestionId,
                    is_flagged: q.isFlagged
                })
            }).catch(console.error);
        }

        function triggerAutosave(q) {
            const indicator = document.getElementById('saveStatusIndicator');
            const statusText = document.getElementById('saveStatusText');
            statusText.innerText = 'Menyimpan...';
            indicator.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 font-medium border border-amber-200';

            const reqPromise = fetch(window.CBT_DATA.saveUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': window.CBT_DATA.csrfToken
                },
                body: JSON.stringify({
                    exam_package_question_id: q.packageQuestionId,
                    answer_payload: q.currentAnswer,
                    revision_sequence: q.revisionSequence,
                    is_flagged: q.isFlagged,
                    client_timestamp: new Date().toISOString()
                })
            })
            .then(async res => {
                if (!res.ok) {
                    throw new Error(`HTTP ${res.status}`);
                }
                return res.json();
            })
            .then(data => {
                if (data.status === 'saved' || data.status === 'ignored_stale') {
                    statusText.innerText = 'Tersimpan di Server';
                    indicator.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-medium border border-emerald-200';
                } else {
                    statusText.innerText = 'Menunggu Sinkronisasi...';
                    indicator.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 font-medium border border-rose-200';
                }
            })
            .catch(() => {
                statusText.innerText = 'Menunggu Koneksi...';
                indicator.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 font-medium border border-rose-200';
            })
            .finally(() => {
                pendingAutosaveRequests = pendingAutosaveRequests.filter(p => p !== reqPromise);
            });

            pendingAutosaveRequests.push(reqPromise);
            return reqPromise;
        }

        function isPaletteLocked(idx) {
            if (navigationMode === 'sequential_strict') {
                return idx !== currentIndex;
            }
            if (navigationMode === 'sequential_backtrack') {
                return idx > highestVisitedIndex;
            }
            return false;
        }

        function renderPalette() {
            const grid = document.getElementById('paletteGrid');
            grid.innerHTML = '';
            window.CBT_DATA.questions.forEach((q, idx) => {
                const btn = document.createElement('button');
                btn.id = 'palette-btn-' + idx;
                btn.type = 'button';
                const locked = isPaletteLocked(idx);
                btn.disabled = locked;
                btn.onclick = () => jumpToQuestion(idx);
                btn.className = getPaletteClass(q, idx === currentIndex && navigationMode !== 'all_in_one', locked);
                btn.innerText = q.number;
                grid.appendChild(btn);
            });
            updateSummaryCounts();
        }

        function updatePaletteCurrent() {
            window.CBT_DATA.questions.forEach((q, idx) => {
                const btn = document.getElementById('palette-btn-' + idx);
                if (btn) {
                    const locked = isPaletteLocked(idx);
                    btn.disabled = locked;
                    btn.className = getPaletteClass(q, idx === currentIndex && navigationMode !== 'all_in_one', locked);
                }
            });
            updateSummaryCounts();
        }

        function getPaletteClass(q, isCurrent, isLocked = false) {
            let base = 'h-9 w-full rounded-lg font-bold text-xs flex items-center justify-center transition-all ';
            base += isLocked ? 'opacity-45 cursor-not-allowed ' : 'cursor-pointer ';
            if (isCurrent) {
                base += 'ring-2 ring-primary ring-offset-1 ';
            }
            if (q.isFlagged) {
                return base + 'bg-amber-500 text-white';
            } else if (q.isAnswered) {
                return base + 'bg-emerald-600 text-white';
            } else {
                return base + 'bg-default-100 ' + (isLocked ? '' : 'hover:bg-slate-200 ') + 'text-default-700 border border-default-200';
            }
        }

        function updateSummaryCounts() {
            const answered = window.CBT_DATA.questions.filter(q => q.isAnswered).length;
            const flagged = window.CBT_DATA.questions.filter(q => q.isFlagged).length;
            const unanswered = total - answered;

            document.getElementById('summaryAnswered').innerText = answered;
            document.getElementById('summaryFlagged').innerText = flagged;
            document.getElementById('summaryUnanswered').innerText = unanswered;

            document.getElementById('modalAnsweredCount').innerText = answered;
            document.getElementById('modalUnansweredCount').innerText = unanswered;

            const warnBox = document.getElementById('unansweredWarning');
            if (unanswered > 0) {
                warnBox.classList.remove('hidden');
            } else {
                warnBox.classList.add('hidden');
            }
        }

        let cbtTimerInterval = null;
        let timerExpiredHandled = false;

        function startTimer() {
            function updateTimerDisplay() {
                if (remainingSeconds <= 0) {
                    if (cbtTimerInterval) {
                        clearInterval(cbtTimerInterval);
                        cbtTimerInterval = null;
                    }
                    document.getElementById('cbtTimerDisplay').innerText = '00:00:00';
                    if (timerExpiredHandled) return;
                    timerExpiredHandled = true;
                    isRedirectingOut = true;
                    stopCameraAndStreams();
                    Promise.resolve(flushActiveTextAnswer()).finally(() => {
                        alert('Waktu ujian telah habis! Sistem akan mengumpulkan lembar jawaban secara otomatis.');
                        document.getElementById('submitExamForm').submit();
                    });
                    return;
                }

                const hrs = Math.floor(remainingSeconds / 3600);
                const mins = Math.floor((remainingSeconds % 3600) / 60);
                const secs = remainingSeconds % 60;

                const str = `${String(hrs).padStart(2, '0')}:${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
                document.getElementById('cbtTimerDisplay').innerText = str;

                remainingSeconds--;
            }

            updateTimerDisplay();
            cbtTimerInterval = setInterval(updateTimerDisplay, 1000);
        }

        // ==========================================
        // WEBCAM, LIVEKIT SFU & REAL-TIME ENGINE
        // ==========================================
        let webcamStream = null;
        let isCameraActive = false;
        let cameraState = window.CBT_DATA.cameraProctoring ? 'inactive' : 'inactive';
        let snapshotCount = 0;
        let zoomWatchTimer = null;
        let zoomWatchStopTimeout = null;
        let isRedirectingOut = false;

        function stopCameraAndStreams() {
            if (zoomWatchTimer) { clearInterval(zoomWatchTimer); zoomWatchTimer = null; }
            if (zoomWatchStopTimeout) { clearTimeout(zoomWatchStopTimeout); zoomWatchStopTimeout = null; }
            if (window.TeslokaStudentLiveKit) {
                window.TeslokaStudentLiveKit.disconnect();
            }
            if (webcamStream) {
                webcamStream.getTracks().forEach(t => { try { t.stop(); } catch (e) {} });
                webcamStream = null;
            }
            isCameraActive = false;
        }

        function handleProctorInstruction(instruction, payload = {}) {
            if (!instruction || isRedirectingOut) return;

            if (instruction === 'force_stop') {
                isRedirectingOut = true;
                isSystemDialogOpen = true;
                stopCameraAndStreams();
                alert('Percobaan ujian Anda telah dihentikan secara resmi oleh Pengawas Ujian.');
                window.location.href = payload.redirect_url || window.CBT_DATA.finishUrl;
                return;
            }

            if (instruction === 'force_logout') {
                isRedirectingOut = true;
                isSystemDialogOpen = true;
                stopCameraAndStreams();
                alert('Sesi perangkat Anda telah di-reset / di-logout paksa oleh Pengawas Ujian. Jawaban Anda tersimpan aman di server. Silakan hubungi pengawas atau login kembali.');
                window.location.href = payload.redirect_url || window.CBT_DATA.loginUrl;
                return;
            }

            if (instruction === 'force_refresh') {
                window.location.reload();
                return;
            }

            if (instruction === 'take_snapshot') {
                takeAndUploadSnapshot('proctor_requested');
                return;
            }

            if (instruction === 'add_time' && payload.remaining_seconds !== undefined) {
                remainingSeconds = Number(payload.remaining_seconds);
                return;
            }

            if (instruction === 'zoom_watch_start') {
                startZoomWatchFrames(payload.interval_seconds, payload.duration_seconds);
                return;
            }

            if (instruction === 'zoom_watch_stop') {
                stopZoomWatchFrames();
            }
        }

        function startZoomWatchFrames(intervalSec, durationSec) {
            if (!window.CBT_DATA.cameraProctoring || !isCameraActive) return;
            if (cameraState === 'livekit_streaming') return;

            const intervalMs = Math.max(2000, Number(intervalSec || window.CBT_PROCTORING?.zoom_snapshot_interval_seconds || 3) * 1000);
            const durationMs = Math.min(45000, Math.max(10000, Number(durationSec || 30) * 1000));

            stopZoomWatchFrames();
            uploadLiveFrame();
            zoomWatchTimer = setInterval(uploadLiveFrame, intervalMs);
            zoomWatchStopTimeout = setTimeout(stopZoomWatchFrames, durationMs);
        }

        function stopZoomWatchFrames() {
            if (zoomWatchTimer) { clearInterval(zoomWatchTimer); zoomWatchTimer = null; }
            if (zoomWatchStopTimeout) { clearTimeout(zoomWatchStopTimeout); zoomWatchStopTimeout = null; }
        }

        function uploadLiveFrame() {
            if (!isCameraActive || !window.CBT_DATA.liveFrameUrl) return;
            const base64 = captureFrameBase64(0.55);
            if (!base64) return;

            fetch(window.CBT_DATA.liveFrameUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': window.CBT_DATA.csrfToken
                },
                body: JSON.stringify({ image_base64: base64 })
            }).catch(() => {});
        }

        async function connectStudentLiveKit(stream) {
            if (!window.CBT_PROCTORING?.livekit_configured || !window.TeslokaStudentLiveKit) return;

            const badgeEl = document.getElementById('cbtCamBadge');
            const statusTextEl = document.getElementById('cbtCamStatusText');

            try {
                const res = await fetch(window.CBT_DATA.livekitTokenUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': window.CBT_DATA.csrfToken
                    }
                });
                const cfg = await res.json();
                if (!cfg.enabled || !cfg.url || !cfg.token) return;

                await window.TeslokaStudentLiveKit.connect({
                    url: cfg.url,
                    token: cfg.token,
                    stream: stream,
                    videoProfile: cfg.video_profile || window.CBT_PROCTORING.video_profile || {},
                    onStateChange: (state) => {
                        if (state === 'streaming') {
                            cameraState = 'livekit_streaming';
                            if (badgeEl) {
                                badgeEl.innerText = 'Live Video Aktif';
                                badgeEl.className = 'text-[10px] font-mono px-2 py-0.5 rounded bg-emerald-950 text-emerald-300 border border-emerald-800';
                            }
                            if (statusTextEl) statusTextEl.innerText = 'Kamera Pengawas Aktif';
                            sendHeartbeat({ camera_status: 'livekit_streaming' });
                        } else if (state === 'disconnected' || state === 'failed') {
                            if (isCameraActive) {
                                cameraState = 'active';
                                if (badgeEl) badgeEl.innerText = 'Snapshot Aktif';
                                if (statusTextEl) statusTextEl.innerText = 'Mode Snapshot Cadangan';
                            }
                        }
                    }
                });
            } catch (e) {
                console.warn('LiveKit student init fallback to snapshot:', e);
            }
        }

        async function initCameraProctoring(isUserClick = false) {
            if (!window.CBT_DATA.cameraProctoring) return;

            const fallbackEl = document.getElementById('cbtWebcamFallback');
            const fallbackText = document.getElementById('cbtWebcamFallbackText');
            const deniedBanner = document.getElementById('cameraDeniedBanner');
            const badgeEl = document.getElementById('cbtCamBadge');
            const indicatorEl = document.getElementById('cbtCamIndicator');
            const statusTextEl = document.getElementById('cbtCamStatusText');
            const videoEl = document.getElementById('cbtWebcamVideo');

            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                cameraState = 'unsupported';
                if (fallbackText) fallbackText.innerText = 'Peramban tidak mendukung akses kamera.';
                if (badgeEl) {
                    badgeEl.innerText = 'Tidak Didukung';
                    badgeEl.className = 'text-[10px] font-mono px-2 py-0.5 rounded bg-rose-950 text-rose-300';
                }
                sendHeartbeat({ camera_status: 'unsupported' });
                return;
            }

            try {
                if (fallbackText) fallbackText.innerText = 'Meminta izin kamera...';
                const profile = window.CBT_PROCTORING?.video_profile || {};
                const stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        width: { ideal: Number(profile.width || 640) },
                        height: { ideal: Number(profile.height || 360) },
                        frameRate: { ideal: Number(profile.frame_rate || 12), max: 20 },
                        facingMode: 'user'
                    },
                    audio: false
                });

                webcamStream = stream;
                if (videoEl) {
                    videoEl.srcObject = stream;
                    await videoEl.play();
                }

                isCameraActive = true;
                cameraState = 'active';
                if (deniedBanner) deniedBanner.classList.add('hidden');
                if (fallbackEl) fallbackEl.classList.add('hidden');
                if (badgeEl) {
                    badgeEl.innerText = 'Snapshot Aktif';
                    badgeEl.className = 'text-[10px] font-mono px-2 py-0.5 rounded bg-sky-950 text-sky-300 border border-sky-800';
                }
                if (indicatorEl) {
                    indicatorEl.className = 'w-2 h-2 rounded-full bg-emerald-500 animate-pulse';
                }
                if (statusTextEl) statusTextEl.innerText = 'Aktif & Terhubung';

                setTimeout(() => takeAndUploadSnapshot('exam_start'), 2000);
                sendHeartbeat({ camera_status: 'active' });
                connectStudentLiveKit(stream);

            } catch (err) {
                console.warn('Akses kamera tidak diizinkan atau gagal:', err);
                isCameraActive = false;
                cameraState = 'denied';
                if (deniedBanner) deniedBanner.classList.remove('hidden');
                if (fallbackEl) fallbackEl.classList.remove('hidden');
                if (fallbackText) fallbackText.innerText = 'Izin kamera belum diberikan.';
                if (badgeEl) {
                    badgeEl.innerText = 'Kamera Mati';
                    badgeEl.className = 'text-[10px] font-mono px-2 py-0.5 rounded bg-rose-950 text-rose-300 border border-rose-800';
                }
                if (indicatorEl) {
                    indicatorEl.className = 'w-2 h-2 rounded-full bg-rose-500';
                }
                if (statusTextEl) statusTextEl.innerText = 'Izin Ditolak';
                sendHeartbeat({ camera_status: 'denied' });
            }
        }

        function captureFrameBase64(quality = 0.65) {
            const video = document.getElementById('cbtWebcamVideo');
            const canvas = document.getElementById('cbtSnapshotCanvas');
            if (!video || !canvas || !isCameraActive || video.videoWidth === 0) return null;

            canvas.width = video.videoWidth || 640;
            canvas.height = video.videoHeight || 360;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            return canvas.toDataURL('image/jpeg', quality);
        }

        function takeAndUploadSnapshot(reason = 'periodic_check') {
            if (!window.CBT_DATA.cameraProctoring) return;
            const base64 = captureFrameBase64(0.65);
            if (!base64) return;

            fetch(window.CBT_DATA.snapshotUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': window.CBT_DATA.csrfToken
                },
                body: JSON.stringify({
                    image_base64: base64,
                    trigger_reason: reason,
                    metadata: {
                        timestamp: new Date().toISOString(),
                        current_question: (currentIndex + 1),
                        is_tab_focused: document.hasFocus(),
                        is_fullscreen: !(!document.fullscreenElement)
                    }
                })
            })
            .then(r => r.json())
            .then(data => {
                if (data.status === 'uploaded') {
                    snapshotCount++;
                    const counterEl = document.getElementById('cbtSnapCounter');
                    if (counterEl) counterEl.innerText = `${snapshotCount} Snapshot`;
                }
            })
            .catch(e => console.warn('Gagal upload snapshot:', e));
        }

        let cachedDeviceTelemetry = null;
        if (typeof window.collectDeviceTelemetry === 'function') {
            window.collectDeviceTelemetry().then((t) => { cachedDeviceTelemetry = t; }).catch(() => {});
        }

        function sendHeartbeat(options = {}) {
            if (isRedirectingOut) return;

            const payload = {
                is_fullscreen: !(!document.fullscreenElement),
                is_tab_focused: document.hasFocus(),
                battery_level: cachedDeviceTelemetry && typeof cachedDeviceTelemetry.battery_level === 'number' ? cachedDeviceTelemetry.battery_level : null,
                camera_status: isCameraActive ? cameraState : (['denied', 'unsupported'].includes(cameraState) ? cameraState : 'inactive'),
                ...(cachedDeviceTelemetry ? { device_telemetry: cachedDeviceTelemetry } : {}),
                ...options
            };

            fetch(window.CBT_DATA.heartbeatUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': window.CBT_DATA.csrfToken
                },
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'terminated' || data.instruction === 'force_stop') {
                    handleProctorInstruction('force_stop', { redirect_url: data.redirect_url });
                    return;
                }

                if (data.status === 'logged_out' || data.instruction === 'force_logout') {
                    handleProctorInstruction('force_logout', { redirect_url: data.redirect_url });
                    return;
                }

                if (data.is_expired || data.status === 'expired' || data.status === 'submitted') {
                    isRedirectingOut = true;
                    stopCameraAndStreams();
                    if (data.redirect_url) {
                        window.location.href = data.redirect_url;
                    } else {
                        document.getElementById('submitExamForm').submit();
                    }
                    return;
                }

                if (Array.isArray(data.instructions) && data.instructions.length > 0) {
                    data.instructions.forEach(item => handleProctorInstruction(item.type, item.payload || {}));
                } else if (data.instruction) {
                    handleProctorInstruction(data.instruction);
                }

                if (data.remaining_seconds !== undefined) {
                    if (Math.abs(remainingSeconds - data.remaining_seconds) > 3) {
                        remainingSeconds = data.remaining_seconds;
                    }
                }

                if (data.unread_announcements_count > 0) {
                    fetchAnnouncements();
                }
            })
            .catch(console.error);
        }

        function fetchAnnouncements() {
            fetch(window.CBT_DATA.announcementsUrl, { headers: { 'Accept': 'application/json' } })
                .then(r => r.json())
                .then(data => {
                    if (!data.announcements || data.announcements.length === 0) return;
                    const unread = data.announcements.filter(a => !a.is_read);
                    if (unread.length > 0) {
                        displayAnnouncement(unread[0]);
                    }
                })
                .catch(console.error);
        }

        function displayAnnouncement(ann) {
            const isUrgent = (ann.priority === 'urgent' || ann.priority === 'emergency' || ann.requires_acknowledgement);
            if (isUrgent) {
                const urgentModal = document.getElementById('urgentWarningModal');
                const urgentTitle = document.getElementById('urgentWarningTitle');
                const urgentMsg = document.getElementById('urgentWarningMessage');
                if (urgentModal && urgentTitle && urgentMsg) {
                    urgentTitle.textContent = ann.title || 'PERINGATAN PENGAWAS';
                    urgentMsg.textContent = ann.message;
                    urgentModal.dataset.announcementId = ann.id;
                    urgentModal.classList.remove('hidden');
                    return;
                }
            }

            const banner = document.getElementById('announcementBanner');
            const titleEl = document.getElementById('announcementTitle');
            const msgEl = document.getElementById('announcementMessage');
            if (banner && titleEl && msgEl) {
                titleEl.textContent = `[${ann.priority.toUpperCase()}] ${ann.title}`;
                msgEl.textContent = ann.message;
                banner.dataset.announcementId = ann.id;
                banner.classList.remove('hidden');
            }
        }

        function acknowledgeUrgentWarning() {
            const urgentModal = document.getElementById('urgentWarningModal');
            const annId = urgentModal ? urgentModal.dataset.announcementId : null;
            if (!annId) {
                if (urgentModal) urgentModal.classList.add('hidden');
                return;
            }

            fetch(`/ujian/attempts/${window.CBT_DATA.attemptId}/announcements/${annId}/acknowledge`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': window.CBT_DATA.csrfToken
                }
            }).then(() => {
                if (urgentModal) urgentModal.classList.add('hidden');
            }).catch(console.error);
        }

        function acknowledgeCurrentAnnouncement() {
            const banner = document.getElementById('announcementBanner');
            const annId = banner.dataset.announcementId;
            if (!annId) return;

            fetch(`/ujian/attempts/${window.CBT_DATA.attemptId}/announcements/${annId}/acknowledge`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': window.CBT_DATA.csrfToken
                }
            }).then(() => {
                banner.classList.add('hidden');
            }).catch(console.error);
        }

        /**
         * Pengontrol Batas Pemutaran & Kebijakan Seek Audio Listening Comprehension.
         * Mengikuti rules_config ujian (0 = bebas tak terbatas) serta override per butir soal.
         */
        function initAudioListeningLimiter() {
            const containers = [
                document.getElementById('stimulusContent'),
                document.getElementById('questionContent'),
                document.getElementById('allQuestionsContainer')
            ];
            const defaultPlays = window.CBT_DATA.mediaConfig ? window.CBT_DATA.mediaConfig.audioMaxPlays : 2;
            const defaultAllowSeek = !window.CBT_DATA.mediaConfig || window.CBT_DATA.mediaConfig.audioAllowSeek !== false;

            containers.forEach(container => {
                if (!container) return;
                const audios = container.querySelectorAll('audio');
                audios.forEach((audio, aIdx) => {
                    if (audio.dataset.limiterBound === '1') return;
                    audio.dataset.limiterBound = '1';
                    const audioSrc = audio.currentSrc || audio.src || audio.querySelector('source')?.src || `audio_${currentIndex}_${aIdx}`;
                    const storageKey = `audio_play_count_${window.CBT_DATA.attemptId}_${btoa(audioSrc).slice(0, 24)}`;
                    const maxPlays = parseInt(audio.dataset.maxPlays ?? String(defaultPlays), 10);
                    const allowSeek = (audio.dataset.allowSeek ?? (defaultAllowSeek ? '1' : '0')) !== '0';
                    const isUnlimited = maxPlays === 0;
                    let playedCount = parseInt(sessionStorage.getItem(storageKey) || '0', 10);

                    let wrapper = audio.closest('.cbt-audio-wrapper');
                    if (!wrapper) {
                        wrapper = document.createElement('div');
                        wrapper.className = 'cbt-audio-wrapper my-3 p-3.5 bg-slate-50 border border-default-200 rounded-lg space-y-2';
                        audio.parentNode.insertBefore(wrapper, audio);

                        const header = document.createElement('div');
                        header.className = 'flex flex-wrap items-center justify-between gap-2 text-xs font-semibold';
                        const badgeClass = isUnlimited
                            ? 'bg-emerald-100 text-emerald-800'
                            : (playedCount >= maxPlays ? 'bg-rose-100 text-rose-800' : 'bg-primary/10 text-primary');
                        const badgeText = isUnlimited
                            ? 'Putar Bebas (Tanpa Batas)'
                            : `Sisa Putar: ${Math.max(0, maxPlays - playedCount)}x (Maks. ${maxPlays}x)`;
                        const seekBadge = !allowSeek
                            ? '<span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-semibold">Putar Berurutan</span>'
                            : '';

                        header.innerHTML = `
                            <span class="flex items-center gap-1.5 text-primary">
                                <i data-lucide="volume-2" class="size-4"></i>
                                <span>Audio Listening Comprehension</span>
                            </span>
                            <div class="flex items-center gap-1.5">
                                ${seekBadge}
                                <span class="audio-play-counter px-2 py-0.5 rounded font-mono text-[11px] ${badgeClass}">
                                    ${badgeText}
                                </span>
                            </div>
                        `;
                        wrapper.appendChild(header);
                        wrapper.appendChild(audio);
                        if (window.lucide && window.lucide.createIcons) {
                            window.lucide.createIcons();
                        }
                    }

                    if (!allowSeek && audio.dataset.seekBound !== '1') {
                        audio.dataset.seekBound = '1';
                        let lastAllowedTime = 0;
                        audio.addEventListener('timeupdate', () => {
                            if (!audio.seeking && audio.currentTime > lastAllowedTime) {
                                lastAllowedTime = audio.currentTime;
                            }
                        });
                        audio.addEventListener('seeking', () => {
                            if (Math.abs(audio.currentTime - lastAllowedTime) > 1.0) {
                                audio.currentTime = lastAllowedTime;
                            }
                        });
                    }

                    if (isUnlimited) {
                        return;
                    }

                    const setAudioExhaustedState = (showBanner) => {
                        audio.pause();
                        // Tetap tampilkan controls agar elemen <audio> tidak hilang di browser Chromium
                        audio.classList.add('opacity-60');
                        if (counterEl) {
                            counterEl.className = 'audio-play-counter px-2 py-0.5 rounded font-mono text-[11px] bg-rose-100 text-rose-800 font-bold';
                            counterEl.textContent = 'Batas Putar Habis (0x)';
                        }
                        if (showBanner && !wrapper.querySelector('.cbt-audio-exhausted-note')) {
                            const note = document.createElement('div');
                            note.className = 'cbt-audio-exhausted-note px-2.5 py-1.5 rounded bg-rose-50 border border-rose-200 text-[11px] text-rose-800 font-semibold';
                            note.textContent = `Batas pemutaran audio (${maxPlays}x) untuk soal ini telah selesai.`;
                            wrapper.appendChild(note);
                        }
                    };

                    const counterEl = wrapper.querySelector('.audio-play-counter');
                    if (playedCount >= maxPlays && audio.dataset.sessionActive !== '1') {
                        setAudioExhaustedState(true);
                        return;
                    }

                    audio.onplay = () => {
                        playedCount = parseInt(sessionStorage.getItem(storageKey) || '0', 10);
                        // Pause & resume selama siklus pemutaran yang sama tidak mengurangi kuota tambahan
                        if (audio.dataset.sessionActive === '1') {
                            return;
                        }
                        if (playedCount >= maxPlays) {
                            audio.currentTime = 0;
                            setAudioExhaustedState(true);
                            return;
                        }
                        audio.dataset.sessionActive = '1';
                        playedCount++;
                        sessionStorage.setItem(storageKey, playedCount);
                        if (counterEl) {
                            const remaining = Math.max(0, maxPlays - playedCount);
                            counterEl.textContent = remaining === 0
                                ? 'Pemutaran Terakhir Berjalan...'
                                : `Sisa Putar: ${remaining}x (Maks. ${maxPlays}x)`;
                            if (remaining === 0) {
                                counterEl.className = 'audio-play-counter px-2 py-0.5 rounded font-mono text-[11px] bg-amber-100 text-amber-800 font-bold';
                            }
                        }
                    };

                    audio.onended = () => {
                        audio.dataset.sessionActive = '0';
                        playedCount = parseInt(sessionStorage.getItem(storageKey) || '0', 10);
                        if (playedCount >= maxPlays) {
                            setAudioExhaustedState(true);
                        }
                    };
                });
            });
        }

        let isSystemDialogOpen = false;
        let lastSecurityEventTs = 0;

        function updateForensicWatermark() {
            const wmEl = document.getElementById('cbtForensicWatermark');
            if (!wmEl) return;
            const nowText = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            const textLine = `${@json($attempt->student->name)} | ${@json($attempt->student->identity_number ?? $attempt->student->username)} | ${@json($attempt->exam->code)} #{{ $attempt->id }} | {{ request()->ip() }} | ${nowText}`;
            const safeSvgText = textLine.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
            const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="380" height="210" viewBox="0 0 380 210"><text x="15" y="105" transform="rotate(-24 190 105)" fill="#0f172a" font-family="sans-serif" font-size="11" font-weight="700">${safeSvgText}</text></svg>`;
            wmEl.style.backgroundImage = `url("data:image/svg+xml;charset=utf-8,${encodeURIComponent(svg)}")`;
        }

        function activatePrivacyShield(reason, eventTrigger = null, details = '') {
            if (isRedirectingOut || isSystemDialogOpen) return;
            document.body.classList.add('privacy-obscured');
            const curtain = document.getElementById('privacySecurityCurtain');
            const reasonEl = document.getElementById('privacyCurtainReason');
            if (reasonEl && reason) {
                reasonEl.textContent = reason;
            }
            if (curtain) {
                curtain.classList.remove('hidden');
            }
            const now = Date.now();
            if (eventTrigger && now - lastSecurityEventTs > 2500) {
                lastSecurityEventTs = now;
                sendHeartbeat({ is_tab_focused: false, event_trigger: eventTrigger, details });
                takeAndUploadSnapshot(eventTrigger);
            }
        }

        window.dismissPrivacyShield = function() {
            document.body.classList.remove('privacy-obscured');
            const curtain = document.getElementById('privacySecurityCurtain');
            if (curtain) {
                curtain.classList.add('hidden');
            }
        };

        function startServerSyncHeartbeat() {
            updateForensicWatermark();
            setInterval(updateForensicWatermark, 30000);

            // Inisialisasi Kamera Pengawas & LiveKit
            if (window.CBT_DATA.cameraProctoring) {
                initCameraProctoring();
                const snapIntervalMs = Math.max(15000, Number(window.CBT_PROCTORING?.snapshot_interval_seconds || 30) * 1000);
                setInterval(() => {
                    if (isCameraActive) {
                        takeAndUploadSnapshot('periodic_check');
                    }
                }, snapIntervalMs);
            }

            // Hubungkan WebSocket Reverb (instan < 1 detik untuk pengumuman, force_stop, force_logout, request_snapshot, zoom_watch)
            if (typeof window.createTeslokaEcho === 'function') {
                const echo = window.createTeslokaEcho(window.CBT_REALTIME);
                if (echo) {
                    echo.private(`exam.attempt.${window.CBT_DATA.attemptId}`)
                        .listen('.intervention.issued', (e) => {
                            if (e && e.instruction) {
                                handleProctorInstruction(e.instruction, e.payload || {});
                            }
                        })
                        .listen('.announcement.broadcasted', (e) => {
                            if (e && e.announcement) {
                                displayAnnouncement(e.announcement);
                            }
                        });
                }
            }

            // Heartbeat live telemetri setiap 15 detik
            sendHeartbeat();
            setInterval(sendHeartbeat, 15000);

            // Deteksi seketika saat window blur, tab hidden, screenshot shortcut, devtools, atau fullscreen exit
            window.addEventListener('blur', () => {
                activatePrivacyShield('Jendela ujian kehilangan fokus (kemungkinan perpindahan aplikasi atau alat tangkap layar).', 'tab_blur');
            });
            document.addEventListener('visibilitychange', () => {
                if (document.hidden) {
                    activatePrivacyShield('Tab peramban disembunyikan atau diminimalkan saat ujian berlangsung.', 'tab_blur');
                }
            });
            window.addEventListener('focus', () => sendHeartbeat({ is_tab_focused: true }));

            window.addEventListener('keydown', (e) => {
                const key = (e.key || '').toLowerCase();
                const isScreenshotKey = (e.key === 'PrintScreen' || e.code === 'PrintScreen')
                    || ((e.ctrlKey || e.metaKey) && e.shiftKey && ['s', '3', '4', '5'].includes(key));
                const isPrintOrSave = (e.ctrlKey || e.metaKey) && ['p', 's', 'u'].includes(key);
                const isDevtools = e.key === 'F12' || ((e.ctrlKey || e.metaKey) && e.shiftKey && ['i', 'j', 'c'].includes(key));

                if (isScreenshotKey || isPrintOrSave || isDevtools) {
                    e.preventDefault();
                    e.stopPropagation();
                    if (isScreenshotKey && navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText('').catch(() => {});
                    }
                    activatePrivacyShield(
                        isDevtools
                            ? 'Akses Developer Tools tidak diizinkan selama sesi ujian aktif.'
                            : 'Percobaan tangkapan layar, cetak halaman, atau penyalinan konten soal terdeteksi dan dicatat ke Pengawas.',
                        isDevtools ? 'devtools_attempt' : 'screenshot_attempt',
                        `Tombol terlarang: ${e.key || e.code}`
                    );
                }
            }, true);

            ['contextmenu', 'copy', 'cut', 'dragstart'].forEach(evtName => {
                document.addEventListener(evtName, (e) => {
                    const tag = (e.target && e.target.tagName) ? e.target.tagName.toUpperCase() : '';
                    if ((tag === 'INPUT' || tag === 'TEXTAREA') && (evtName === 'copy' || evtName === 'cut' || evtName === 'contextmenu')) {
                        return;
                    }
                    e.preventDefault();
                });
            });

            document.addEventListener('fullscreenchange', () => {
                const isFull = !(!document.fullscreenElement);
                sendHeartbeat({ is_fullscreen: isFull, event_trigger: isFull ? 'fullscreen_enter' : 'fullscreen_exit' });
                if (!isFull && window.CBT_DATA.fullscreenLockEnabled) {
                    takeAndUploadSnapshot('fullscreen_exit');
                }
            });
        }

        function openMobilePalette() {
            const sidebar = document.getElementById('paletteSidebar');
            const toggleBtn = document.getElementById('btnToggleMobilePalette');
            if (!sidebar) return;
            sidebar.classList.remove('hidden');
            if (window.innerWidth < 1024) {
                sidebar.setAttribute('role', 'dialog');
                sidebar.setAttribute('aria-modal', 'true');
            }
            if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
        }

        function closeMobilePalette() {
            const sidebar = document.getElementById('paletteSidebar');
            const toggleBtn = document.getElementById('btnToggleMobilePalette');
            if (!sidebar) return;
            sidebar.classList.add('hidden');
            sidebar.removeAttribute('role');
            sidebar.removeAttribute('aria-modal');
            if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
        }

        function toggleMobilePalette() {
            const sidebar = document.getElementById('paletteSidebar');
            if (!sidebar) return;
            if (sidebar.classList.contains('hidden')) {
                openMobilePalette();
            } else {
                closeMobilePalette();
            }
        }

        function openFinishModal() {
            flushActiveTextAnswer();
            if (navigationMode !== 'all_in_one' && currentIndex < total - 1) {
                const hint = document.getElementById('finishLockHint');
                if (hint) {
                    hint.classList.remove('hidden');
                    hint.classList.add('ring-2', 'ring-amber-400');
                    setTimeout(() => hint.classList.remove('ring-2', 'ring-amber-400'), 1800);
                }
                return;
            }
            updateSummaryCounts();
            document.getElementById('finishModal').classList.remove('hidden');
        }

        function closeFinishModal() {
            const modal = document.getElementById('finishModal');
            if (modal) modal.classList.add('hidden');
        }

        function toggleFullscreen() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().catch(() => {});
            } else {
                document.exitFullscreen().catch(() => {});
            }
        }

        // Accessibility & Accommodations
        let currentScale = 0;
        function toggleDyslexicFont() {
            const isDyslexic = document.documentElement.classList.toggle('font-dyslexic');
            document.body.classList.toggle('font-dyslexic', isDyslexic);
            localStorage.setItem('cbt_pref_dyslexic', isDyslexic ? '1' : '0');
        }
        function cycleFontSize() {
            currentScale = (currentScale + 1) % 3;
            applyFontSize(currentScale);
            localStorage.setItem('cbt_pref_scale', currentScale);
        }
        function applyFontSize(scale) {
            document.documentElement.classList.remove('text-scale-125', 'text-scale-150');
            document.body.classList.remove('text-scale-125', 'text-scale-150');
            const label = document.getElementById('fontSizeLabel');
            if (scale === 1) {
                document.documentElement.classList.add('text-scale-125');
                document.body.classList.add('text-scale-125');
                if (label) label.innerText = 'A+';
            } else if (scale === 2) {
                document.documentElement.classList.add('text-scale-150');
                document.body.classList.add('text-scale-150');
                if (label) label.innerText = 'A++';
            } else {
                if (label) label.innerText = 'A';
            }
        }
        function toggleHighContrast() {
            const isHighContrast = document.documentElement.classList.toggle('high-contrast-mode');
            document.body.classList.toggle('high-contrast-mode', isHighContrast);
            localStorage.setItem('cbt_pref_contrast', isHighContrast ? '1' : '0');
        }

        // Restore accessibility preferences on load
        (function initAccessibility() {
            if (localStorage.getItem('cbt_pref_dyslexic') === '1') {
                document.documentElement.classList.add('font-dyslexic');
                document.body.classList.add('font-dyslexic');
            }
            if (localStorage.getItem('cbt_pref_contrast') === '1') {
                document.documentElement.classList.add('high-contrast-mode');
                document.body.classList.add('high-contrast-mode');
            }
            const savedScale = parseInt(localStorage.getItem('cbt_pref_scale') || '0', 10);
            if (savedScale > 0) {
                currentScale = savedScale;
                applyFontSize(currentScale);
            }

            const submitForm = document.getElementById('submitExamForm');
            if (submitForm) {
                submitForm.addEventListener('submit', function (e) {
                    if (submitForm.dataset.flushCompleted === '1') {
                        return;
                    }
                    e.preventDefault();
                    const submitBtn = submitForm.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.classList.add('opacity-70', 'cursor-wait');
                    }
                    Promise.resolve(flushActiveTextAnswer()).finally(() => {
                        submitForm.dataset.flushCompleted = '1';
                        isRedirectingOut = true;
                        stopCameraAndStreams();
                        HTMLFormElement.prototype.submit.call(submitForm);
                    });
                });
            }

            // Offline Resilience Listeners
            function checkNetwork() {
                const offEl = document.getElementById('offlineBanner');
                if (offEl) {
                    if (!navigator.onLine) {
                        offEl.classList.remove('hidden');
                    } else {
                        offEl.classList.add('hidden');
                    }
                }
            }
            window.addEventListener('offline', checkNetwork);
            window.addEventListener('online', checkNetwork);
            window.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    window.closeCbtImageZoom();
                    closeFinishModal();
                    if (window.innerWidth < 1024) {
                        closeMobilePalette();
                    }
                }
            });
            checkNetwork();
        })();
    </script>

    <!-- Lightbox Perbesar Gambar Soal Peserta -->
    <div id="imageZoomModal" role="dialog" aria-modal="true" aria-label="Perbesaran Media Soal" class="hidden fixed inset-0 z-50 bg-black/75 backdrop-blur-xs flex items-center justify-center p-4" onclick="window.closeCbtImageZoom(event)">
        <div class="relative max-w-4xl max-h-[90vh] flex flex-col items-center">
            <button type="button" onclick="window.closeCbtImageZoom()" class="mb-2 self-end px-3 py-1 rounded-full bg-white text-default-800 text-xs font-bold shadow cursor-pointer">Tutup</button>
            <img id="imageZoomTarget" src="" alt="Perbesaran Media Soal" class="max-h-[82vh] max-w-full rounded-lg shadow-2xl bg-white p-1 object-contain">
        </div>
    </div>
</body>
</html>
