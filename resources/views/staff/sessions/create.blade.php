@extends('layouts.staff')

@section('title', 'Jadwalkan Sesi Ujian Baru')
@section('page-parent', 'Pelaksanaan Ujian')
@section('page-title', 'Jadwalkan Sesi Baru')
@section('page-subtitle', 'Pilih ujian, tentukan ruang ujian sesuai batasan kapasitas DEC-001, dan jadwalkan rentang waktu pelaksanaan.')

@section('page-actions')
    <a href="{{ route('staff.sessions.index') }}" class="btn btn-sm bg-white hover:bg-default-50 text-default-700 border border-default-200 font-semibold inline-flex items-center gap-1.5 shadow-2xs transition">
        <i data-lucide="arrow-left" class="size-4"></i>
        <span>Kembali ke Sesi</span>
    </a>
@endsection

@section('content')
<div class="space-y-6 w-full">

    @if($errors->any())
        <x-cbt.alert type="danger" dismissible="true">
            <ul class="list-disc list-inside space-y-1 text-sm">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </x-cbt.alert>
    @endif

    <div class="max-w-2xl">
        <x-cbt.card title="Formulir Penjadwalan Sesi">
            <form action="{{ route('staff.sessions.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-default-700 uppercase mb-1">Ujian Terkait *</label>
                    <select id="select-session-exam" name="exam_id" class="form-select w-full h-10 text-xs rounded border-default-200 bg-white shadow-2xs focus:ring-2 focus:ring-primary/20 focus:border-primary font-medium" required>
                        <option value="">-- Pilih Ujian --</option>
                        @foreach($exams as $ex)
                            <option value="{{ $ex->id }}"
                                data-duration="{{ $ex->duration_minutes }}"
                                data-start="{{ $ex->scheduled_start?->format('d/m/Y H:i') ?? '' }}"
                                data-end="{{ $ex->scheduled_end?->format('d/m/Y H:i') ?? '' }}"
                                {{ (old('exam_id') == $ex->id || $selectedExamId == $ex->id) ? 'selected' : '' }}>
                                {{ $ex->title }} ({{ $ex->code }}) - Durasi {{ $ex->duration_minutes }} menit [{{ $ex->getDeliveryModeLabel() }}]
                            </option>
                        @endforeach
                    </select>
                    <div id="exam-window-hint" class="hidden mt-2 p-2.5 rounded-lg bg-sky-50 border border-sky-200 text-[11px] text-sky-900"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-default-700 uppercase mb-1">Mode Pelaksanaan Sesi *</label>
                        <select name="delivery_mode" id="select-session-delivery-mode" class="form-select w-full h-10 text-xs rounded border-default-200 bg-white shadow-2xs focus:ring-2 focus:ring-primary/20 focus:border-primary font-medium" required>
                            <option value="online" {{ old('delivery_mode', 'online') == 'online' ? 'selected' : '' }}>Daring / Jarak Jauh (Online)</option>
                            <option value="offline" {{ old('delivery_mode') == 'offline' ? 'selected' : '' }}>Luring / Tatap Muka (Ruang Lab)</option>
                            <option value="hybrid" {{ old('delivery_mode') == 'hybrid' ? 'selected' : '' }}>Hybrid (Daring & Luring)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-default-700 uppercase mb-1">Nama / Keterangan Sesi *</label>
                        <input type="text" name="name" value="{{ old('name', 'Sesi 1') }}" placeholder="Contoh: Sesi 1 (Pagi) / Shift 1" class="form-input w-full h-10 text-xs rounded border-default-200 bg-white shadow-2xs focus:ring-2 focus:ring-primary/20 focus:border-primary" required>
                    </div>
                </div>

                <div id="container-exam-room">
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-xs font-semibold text-default-700 uppercase">
                            Ruang Ujian Fisik <span id="room-required-indicator" class="text-rose-500 hidden">*</span>
                        </label>
                        <span id="room-optional-badge" class="text-[11px] text-teal-600 font-medium">Opsional pada mode Daring</span>
                    </div>
                    <select name="exam_room_id" id="select-exam-room" class="form-select w-full h-10 text-xs rounded border-default-200 bg-white shadow-2xs focus:ring-2 focus:ring-primary/20 focus:border-primary font-medium">
                        <option value="">-- Daring / Jarak Jauh (Tanpa Ruangan Fisik) --</option>
                        @foreach($rooms as $rm)
                            <option value="{{ $rm->id }}" {{ old('exam_room_id') == $rm->id ? 'selected' : '' }}>
                                {{ $rm->name }} ({{ $rm->code }}) &bull; Kapasitas {{ $rm->capacity }} Peserta &bull; {{ $rm->location ?? 'Gedung Utama' }}
                            </option>
                        @endforeach
                    </select>
                    <p id="room-info-help" class="text-[11px] text-default-500 mt-1">
                        Sesi ujian daring tidak memerlukan ruangan fisik. Peserta dapat mengakses ujian dari mana saja menggunakan browser dan token rilis.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-default-700 uppercase mb-1">Waktu Mulai Sesi (WIB) *</label>
                        <input type="datetime-local" name="start_time" value="{{ old('start_time', now()->addHour()->format('Y-m-d\TH:00')) }}" class="form-input w-full h-10 text-xs rounded border-default-200 bg-white shadow-2xs focus:ring-2 focus:ring-primary/20 focus:border-primary" required>
                        <p class="text-[11px] text-default-400 mt-1">Sesi terjadwal akan aktif secara otomatis begitu waktu mulai ini tiba.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-default-700 uppercase mb-1">Waktu Selesai Sesi (WIB) *</label>
                        <input type="datetime-local" name="end_time" value="{{ old('end_time', now()->addHours(3)->format('Y-m-d\TH:00')) }}" class="form-input w-full h-10 text-xs rounded border-default-200 bg-white shadow-2xs focus:ring-2 focus:ring-primary/20 focus:border-primary" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-default-700 uppercase mb-1">Kode Sesi (Opsional)</label>
                        <input type="text" name="session_code" value="{{ old('session_code') }}" placeholder="Otomatis jika kosong (cth: SES-AB12CD)" class="form-input w-full h-10 text-xs rounded border-default-200 bg-white shadow-2xs focus:ring-2 focus:ring-primary/20 focus:border-primary font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-default-700 uppercase mb-1">Kuota Maksimal Peserta (Opsional)</label>
                        <input type="number" min="1" max="5000" name="max_participants" value="{{ old('max_participants') }}" placeholder="Kosongkan untuk ikuti ruang / fleksibel" class="form-input w-full h-10 text-xs rounded border-default-200 bg-white shadow-2xs focus:ring-2 focus:ring-primary/20 focus:border-primary font-mono">
                        <p class="text-[11px] text-default-400 mt-1">Bila tercapai penuh, siswa tidak dapat mendaftar lagi ke sesi ini.</p>
                    </div>
                </div>

                <label class="flex items-center justify-between p-3 rounded-lg border border-default-200 bg-default-50/70 cursor-pointer">
                    <div>
                        <span class="text-xs font-bold text-default-800 block">Buka Pendaftaran Mandiri di Dashboard Siswa</span>
                        <span class="text-[11px] text-default-500">Sesi akan tampil otomatis pada dashboard peserta untuk dipilih saat mendaftar.</span>
                    </div>
                    <input type="hidden" name="allow_self_registration" value="0">
                    <input type="checkbox" name="allow_self_registration" value="1" {{ filter_var(old('allow_self_registration', '1'), FILTER_VALIDATE_BOOLEAN) ? 'checked' : '' }} class="form-switch">
                </label>

                <div class="pt-4 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2 sm:gap-3 border-t border-default-100">
                    <a href="{{ route('staff.sessions.index') }}" class="w-full sm:w-auto px-4 py-2.5 bg-white hover:bg-default-50 text-default-700 text-xs font-semibold rounded border border-default-200 shadow-2xs transition text-center">
                        Batal
                    </a>
                    <button type="submit" class="w-full sm:w-auto px-5 py-2.5 bg-primary hover:bg-primary-hover text-white text-xs font-semibold rounded shadow-xs transition">
                        Jadwalkan Sesi Ujian
                    </button>
                </div>
            </form>
        </x-cbt.card>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectMode = document.getElementById('select-session-delivery-mode');
        const selectRoom = document.getElementById('select-exam-room');
        const reqIndicator = document.getElementById('room-required-indicator');
        const optBadge = document.getElementById('room-optional-badge');
        const infoHelp = document.getElementById('room-info-help');

        function updateRoomMode() {
            if (!selectMode) return;
            const mode = selectMode.value;
            if (mode === 'offline') {
                if (reqIndicator) reqIndicator.classList.remove('hidden');
                if (optBadge) optBadge.classList.add('hidden');
                if (selectRoom) selectRoom.required = true;
                if (infoHelp) infoHelp.textContent = 'Mode luring (tatap muka) wajib memilih ruang lab komputer fisik dengan alokasi kursi.';
            } else {
                if (reqIndicator) reqIndicator.classList.add('hidden');
                if (optBadge) optBadge.classList.remove('hidden');
                if (selectRoom) selectRoom.required = false;
                if (infoHelp) infoHelp.textContent = 'Sesi ujian daring tidak memerlukan ruangan fisik. Peserta dapat mengakses ujian dari mana saja menggunakan browser dan token rilis.';
            }
        }

        if (selectMode) {
            selectMode.addEventListener('change', updateRoomMode);
            updateRoomMode();
        }

        const selectExam = document.getElementById('select-session-exam');
        const examWindowHint = document.getElementById('exam-window-hint');
        function updateExamWindowHint() {
            if (!selectExam || !examWindowHint) return;
            const opt = selectExam.options[selectExam.selectedIndex];
            if (!opt || !opt.value) {
                examWindowHint.classList.add('hidden');
                return;
            }
            const dur = opt.dataset.duration || '-';
            const st = opt.dataset.start || '';
            const en = opt.dataset.end || '';
            let msg = `<strong>Durasi Ujian:</strong> ${dur} menit. `;
            if (st || en) {
                msg += `<strong>Periode Ketersediaan Ujian Induk:</strong> ${st || 'Fleksibel'} s/d ${en || 'Fleksibel'} WIB.`;
            } else {
                msg += 'Periode ketersediaan ujian induk bersifat fleksibel (tidak dibatasi tanggal tertentu).';
            }
            examWindowHint.innerHTML = msg;
            examWindowHint.classList.remove('hidden');
        }
        if (selectExam) {
            selectExam.addEventListener('change', updateExamWindowHint);
            updateExamWindowHint();
        }
    });
</script>
@endpush
@endsection

