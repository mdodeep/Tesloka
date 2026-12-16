@extends('layouts.staff')

@php
    $staffUser = auth('staff')->user();
    $canManageSessions = $staffUser?->hasAnyPermission(['exams.create', 'exams.edit', 'exams.assign']) ?? false;
    $canOpenSessionMgmt = $staffUser?->hasAnyPermission(['exams.view', 'exams.create', 'exams.edit', 'exams.assign', 'proctoring.manage_all']) ?? false;
    $canProctorMonitor = $staffUser?->hasAnyPermission(['proctoring.view', 'proctoring.manage', 'proctoring.manage_all']) ?? false;
    $canProctorCamera = $staffUser?->hasAnyPermission(['proctoring.camera', 'proctoring.view', 'proctoring.manage']) ?? false;
    $isPureProctor = $isPureProctor ?? (! $canOpenSessionMgmt && $canProctorMonitor);
@endphp

@section('title', $isPureProctor ? 'Pengawasan Sesi Aktif' : 'Sesi & Penjadwalan Ujian')
@section('page-parent', 'Pelaksanaan Ujian')
@section('page-title', $isPureProctor ? 'Pengawasan Sesi Aktif' : 'Sesi & Penjadwalan')
@section('page-subtitle', $isPureProctor ? 'Daftar sesi ujian aktif yang ditugaskan kepada Anda untuk pengawasan langsung dan pantauan kamera peserta.' : 'Kelola jadwal pelaksanaan, penugasan ruang, token rilis ujian, pengawas, dan daftar hadir peserta.')

@section('page-actions')
    @if($canManageSessions)
        <a href="{{ route('staff.sessions.create') }}" class="btn btn-sm bg-primary hover:bg-primary-hover text-white rounded text-xs font-semibold shadow-xs transition inline-flex items-center gap-1.5 cursor-pointer">
            <i data-lucide="plus" class="size-4"></i>
            <span>Jadwalkan Sesi Baru</span>
        </a>
    @endif
@endsection

@section('content')
<div class="space-y-6 w-full">

    @if(! $isPureProctor)
        <!-- Quick Stats Grid (Unified Metric Cards) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-cbt.stat-card
                title="Total Sesi Ujian"
                value="{{ number_format($sessions->total()) }}"
                subtitle="Sesi Terdaftar Sistem"
                icon="clock"
                color="primary" />
            <x-cbt.stat-card
                title="Sesi Aktif"
                value="{{ number_format($sessions->where('status', 'active')->count()) }}"
                subtitle="Sedang Berlangsung"
                icon="activity"
                color="success" />
            <x-cbt.stat-card
                title="Sesi Terjadwal"
                value="{{ number_format($sessions->where('status', 'scheduled')->count()) }}"
                subtitle="Menunggu Pelaksanaan"
                icon="calendar"
                color="info" />
            <x-cbt.stat-card
                title="Sesi Selesai"
                value="{{ number_format($sessions->where('status', 'finished')->count()) }}"
                subtitle="Arsip & Penilaian"
                icon="check-check"
                color="warning" />
        </div>

        <!-- Filter Bar (Design System) -->
        <x-cbt.card>
            <form method="GET" action="{{ route('staff.sessions.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <div>
                    <label for="filter_exam_id" class="block text-[11px] font-bold text-default-600 uppercase tracking-wider mb-1.5">Ujian Terkait</label>
                    <select id="filter_exam_id" name="exam_id" class="form-select w-full h-10 text-xs rounded border-default-200 bg-white shadow-2xs focus:ring-2 focus:ring-primary/20 focus:border-primary">
                        <option value="">-- Semua Ujian --</option>
                        @foreach($exams as $ex)
                            <option value="{{ $ex->id }}" {{ request('exam_id') == $ex->id ? 'selected' : '' }}>
                                {{ $ex->title }} ({{ $ex->code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter_room_id" class="block text-[11px] font-bold text-default-600 uppercase tracking-wider mb-1.5">Ruang Ujian</label>
                    <select id="filter_room_id" name="room_id" class="form-select w-full h-10 text-xs rounded border-default-200 bg-white shadow-2xs focus:ring-2 focus:ring-primary/20 focus:border-primary">
                        <option value="">-- Semua Ruang --</option>
                        @foreach($rooms as $rm)
                            <option value="{{ $rm->id }}" {{ request('room_id') == $rm->id ? 'selected' : '' }}>
                                {{ $rm->name }} (Kap: {{ $rm->capacity }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter_status" class="block text-[11px] font-bold text-default-600 uppercase tracking-wider mb-1.5">Status Sesi</label>
                    <select id="filter_status" name="status" class="form-select w-full h-10 text-xs rounded border-default-200 bg-white shadow-2xs focus:ring-2 focus:ring-primary/20 focus:border-primary">
                        <option value="">-- Semua Status --</option>
                        <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Terjadwal</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Sedang Berlangsung</option>
                        <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Ditangguhkan</option>
                        <option value="finished" {{ request('status') === 'finished' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="btn btn-sm bg-primary hover:bg-primary-hover text-white text-xs font-semibold rounded inline-flex items-center justify-center gap-1.5 shadow-xs transition flex-1 h-10 cursor-pointer">
                        <i data-lucide="filter" class="size-3.5"></i>
                        <span>Filter</span>
                    </button>
                    <a href="{{ route('staff.sessions.index') }}" class="btn btn-sm bg-default-100 hover:bg-default-200 text-default-700 text-xs font-medium rounded inline-flex items-center justify-center transition h-10 px-3.5" title="Reset Filter">
                        Reset
                    </a>
                </div>
            </form>
        </x-cbt.card>
    @endif

    <!-- Table of Sessions -->
    <x-cbt.card flush title="{{ $isPureProctor ? 'Sesi Ujian Aktif yang Diawasi' : 'Daftar Sesi Pelaksanaan Ujian' }}" subtitle="{{ $isPureProctor ? 'Pilih sesi aktif yang ditugaskan kepada Anda untuk membuka layar pengawasan dan grid kamera.' : 'Pantau alokasi ruang CBT, kapasitas peserta, token rilis, dan status pengawasan live.' }}">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] divide-y divide-default-200/80 dark:divide-white/14 text-left text-xs" id="table-sessions">
                <thead class="bg-default-100 border-b border-default-200 text-xs font-semibold text-default-700">
                    <tr class="whitespace-nowrap">
                        <th class="py-3 ps-4 sm:ps-6 pe-4 text-start font-semibold text-default-700">Kode &amp; Nama Sesi</th>
                        <th class="py-3 px-4 text-start font-semibold text-default-700">Ujian &amp; Mapel</th>
                        <th class="py-3 px-4 text-start font-semibold text-default-700">Ruang &amp; Kapasitas</th>
                        <th class="py-3 px-4 text-start font-semibold text-default-700">Jadwal Waktu</th>
                        <th class="py-3 px-4 text-center font-semibold text-default-700">Status</th>
                        <th class="py-3 ps-4 pe-4 sm:pe-6 text-end font-semibold text-default-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-default-200/80 dark:divide-white/14">
                    @forelse($sessions as $session)
                        <tr class="hover:bg-default-50/80 transition-colors">
                            <td class="py-3.5 ps-4 sm:ps-6 pe-4 min-w-[160px] max-w-[220px]">
                                <a href="{{ $canOpenSessionMgmt ? route('staff.sessions.show', $session) : route('staff.sessions.monitor', $session) }}" class="font-bold text-default-900 hover:text-primary text-sm block leading-snug">
                                    {{ $session->name }}
                                </a>
                                <span class="text-[11px] font-mono text-default-400">{{ $session->session_code }}</span>
                            </td>
                            <td class="py-3.5 px-4 min-w-[180px] max-w-[260px]">
                                <div class="font-semibold text-default-800 text-sm leading-snug">{{ $session->exam->title ?? '-' }}</div>
                                <div class="text-[11px] text-default-500 mt-0.5">{{ $session->exam->subject->name ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="flex items-center gap-1.5 font-semibold text-default-800 text-sm">
                                    @if($session->isOnline() || ! $session->exam_room_id)
                                        <x-cbt.badge color="info">
                                            <i data-lucide="globe" class="size-3"></i> Daring
                                        </x-cbt.badge>
                                    @else
                                        <x-cbt.badge color="primary">
                                            <i data-lucide="building" class="size-3"></i> Ruang Lab
                                        </x-cbt.badge>
                                    @endif
                                    <span>{{ $session->room->name ?? 'Daring (Online)' }}</span>
                                </div>
                                <div class="text-[11px] text-default-500 mt-0.5">
                                    @if($session->isOnline() || ! $session->exam_room_id)
                                        Terdaftar: <strong class="text-default-800">{{ $session->participants_count }}</strong> Peserta
                                    @else
                                        Terisi: <strong class="{{ $session->participants_count > ($session->room->capacity ?? 30) ? 'text-rose-600' : 'text-default-800' }}">{{ $session->participants_count }}</strong> / {{ $session->room->capacity ?? 30 }} Peserta
                                    @endif
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-default-700 whitespace-nowrap">
                                <div class="font-medium text-default-800">{{ $session->start_time->format('d M Y H:i') }}</div>
                                <div class="text-[11px] text-default-400">s/d {{ $session->end_time->format('H:i') }} WIB</div>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                @if($session->status === 'scheduled')
                                    <x-cbt.badge color="info">Terjadwal</x-cbt.badge>
                                @elseif($session->status === 'active')
                                    <x-cbt.badge color="success">Aktif Berlangsung</x-cbt.badge>
                                @elseif($session->status === 'suspended')
                                    <x-cbt.badge color="warning">Ditangguhkan</x-cbt.badge>
                                @else
                                    <x-cbt.badge color="slate">Selesai</x-cbt.badge>
                                @endif
                            </td>
                            <td class="py-3.5 ps-4 pe-4 sm:pe-6 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5 justify-end">
                                    @if($canProctorMonitor && in_array($session->status, ['scheduled', 'active']))
                                        <a href="{{ route('staff.sessions.monitor', $session) }}" class="btn btn-sm bg-primary/10 hover:bg-primary/20 text-primary border border-primary/20 rounded-lg inline-flex items-center gap-1.5 shadow-2xs transition" title="Monitoring Pelaksanaan">
                                            <i data-lucide="monitor-check" class="size-3.5"></i>
                                            <span>Monitoring</span>
                                        </a>
                                    @endif
                                    @if($canProctorCamera && in_array($session->status, ['scheduled', 'active']))
                                        <a href="{{ route('staff.sessions.camera-grid', $session) }}" class="btn btn-sm bg-slate-900 hover:bg-slate-800 text-white rounded-lg inline-flex items-center gap-1.5 shadow-2xs transition" title="Grid Kamera Live">
                                            <i data-lucide="video" class="size-3.5 text-rose-400"></i>
                                            <span>Kamera</span>
                                        </a>
                                    @endif
                                    @if($canManageSessions)
                                        <a href="{{ route('staff.sessions.edit', $session) }}" class="btn btn-icon size-8 bg-white hover:bg-amber-50 text-default-600 hover:text-amber-600 border border-default-200/90 hover:border-amber-300 rounded-lg inline-flex items-center justify-center shadow-2xs transition" title="Edit Jadwal &amp; Ruang Sesi">
                                            <i data-lucide="edit" class="size-3.5"></i>
                                        </a>
                                    @endif
                                    @if($canOpenSessionMgmt)
                                        <a href="{{ route('staff.sessions.show', $session) }}" class="btn btn-sm bg-white hover:bg-default-50 text-default-700 border border-default-200/90 rounded-lg inline-flex items-center gap-1.5 shadow-2xs transition" title="{{ $canManageSessions ? 'Kelola Sesi, Peserta &amp; Pengawas' : 'Lihat Detail Sesi' }}">
                                            <i data-lucide="{{ $canManageSessions ? 'settings' : 'eye' }}" class="size-3.5 text-default-500"></i>
                                            <span>{{ $canManageSessions ? 'Kelola Sesi' : 'Detail' }}</span>
                                        </a>
                                    @endif
                                    @if($canManageSessions)
                                        <form action="{{ route('staff.sessions.destroy', $session) }}" method="POST" class="inline" onsubmit="return confirm('Hapus sesi ujian ini? Sesi yang sudah memiliki riwayat pengerjaan peserta tidak dapat dihapus.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-icon size-8 bg-white hover:bg-rose-50 text-default-600 hover:text-rose-600 border border-default-200/90 hover:border-rose-300 rounded-lg inline-flex items-center justify-center shadow-2xs transition cursor-pointer" title="Hapus Sesi">
                                                <i data-lucide="trash-2" class="size-3.5"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-default-400">
                                <div class="max-w-xs mx-auto space-y-3">
                                    <div class="size-12 rounded-md bg-primary/10 text-primary flex items-center justify-center mx-auto">
                                        <i data-lucide="clock" class="size-6 text-primary"></i>
                                    </div>
                                    <div class="font-bold text-default-800 text-sm">
                                        {{ $isPureProctor ? 'Belum Ada Sesi Aktif yang Ditugaskan' : 'Belum Ada Sesi Ujian' }}
                                    </div>
                                    <p class="text-xs text-default-500">
                                        {{ $isPureProctor ? 'Saat ini belum ada sesi ujian berstatus aktif yang menugaskan Anda sebagai pengawas.' : 'Jadwalkan sesi pelaksanaan ujian baru dan tentukan ruang serta peserta.' }}
                                    </p>
                                    @if($canManageSessions)
                                        <a href="{{ route('staff.sessions.create') }}" class="btn btn-sm bg-primary hover:bg-primary-hover text-white rounded text-xs font-semibold shadow-xs transition inline-flex items-center gap-1.5">
                                            <i data-lucide="plus" class="size-4"></i>
                                            <span>Jadwalkan Sesi Pertama</span>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($sessions->hasPages())
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3 px-4 sm:px-6 py-3.5 border-t border-default-200/80 dark:border-white/14 bg-default-50/30">
                <p class="text-xs text-default-500">
                    Menampilkan <span class="font-semibold text-default-700">{{ $sessions->firstItem() ?? 0 }}</span> sampai <span class="font-semibold text-default-700">{{ $sessions->lastItem() ?? 0 }}</span> dari <span class="font-semibold text-default-700">{{ $sessions->total() }}</span> data
                </p>
                <div>
                    {{ $sessions->links() }}
                </div>
            </div>
        @endif
    </x-cbt.card>
</div>
@endsection
