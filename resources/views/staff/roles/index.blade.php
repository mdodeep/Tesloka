@extends('layouts.staff')

@section('title', 'Peran & Hak Akses Granular')
@section('page-parent', 'Tata Kelola & Kepatuhan')
@section('page-title', 'Matriks Peran & Hak Akses')

@section('content')
<div class="space-y-6 w-full">

    <div class="card bg-white border border-default-200 rounded-xl p-5 shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-default-900">Pengaturan Kewenangan Berbasis Peran (RBAC Granular)</h2>
            <p class="text-xs text-default-500 mt-1">
                Atur izin tindakan per peran staf sesuai pembagian tugas institusi Anda. Perubahan berlaku langsung pada menu sidebar dan seluruh endpoint server.
            </p>
        </div>
        <a href="{{ route('staff.delegations.index') }}" class="btn btn-sm bg-slate-900 hover:bg-slate-800 text-white rounded-lg text-xs font-semibold px-4 py-2 whitespace-nowrap">
            Kelola Delegasi Sementara
        </a>
    </div>

    <div class="space-y-4">
        @foreach($roles as $role)
            @php
                $isLockedRole = in_array($role->name, ['super_admin', 'admin', 'student'], true);
                $assignedIds = $role->permissions->pluck('id')->all();
            @endphp
            <x-cbt.card>
                <form method="POST" action="{{ route('staff.roles.update', $role) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-default-100">
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <h3 class="text-sm font-bold text-default-900">{{ $role->display_name }}</h3>
                                <span class="px-2 py-0.5 rounded bg-default-100 text-default-700 font-mono text-[11px]">{{ $role->name }}</span>
                                @if($isLockedRole)
                                    <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-semibold">
                                        Bawaan Sistem Terkunci
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-default-500 mt-0.5">{{ $role->description }}</p>
                        </div>

                        @if(! $isLockedRole)
                            <button type="submit" class="btn btn-sm bg-primary hover:bg-primary-hover text-white rounded-lg text-xs font-semibold px-4 py-2 whitespace-nowrap cursor-pointer">
                                Simpan Izin {{ $role->display_name }}
                            </button>
                        @endif
                    </div>

                    <div class="overflow-x-auto -mx-3.5 sm:mx-0">
                        <table class="w-full min-w-[700px] text-left text-xs divide-y divide-default-100">
                            <thead class="bg-default-50 text-default-600 font-semibold uppercase text-[10px]">
                                <tr>
                                    <th class="px-3 py-2 whitespace-nowrap w-28">Modul</th>
                                    <th class="px-3 py-2 whitespace-nowrap">Daftar Izin Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-default-100">
                                @foreach($permissionsByModule as $moduleCode => $modulePermissions)
                                    <tr>
                                        <td class="px-3 py-2.5 font-mono font-bold text-default-700 whitespace-nowrap align-top">
                                            {{ $moduleCode }}
                                        </td>
                                        <td class="px-3 py-2.5">
                                            <div class="flex flex-wrap gap-2">
                                                @foreach($modulePermissions as $perm)
                                                    @php
                                                        $checked = in_array($perm->id, $assignedIds, true);
                                                    @endphp
                                                    <label class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border text-[11px] whitespace-nowrap {{ $checked ? 'bg-primary-50/70 border-primary/40 text-default-900 font-semibold' : 'bg-white border-default-200 text-default-600' }} {{ $isLockedRole ? 'opacity-75 cursor-not-allowed' : 'cursor-pointer hover:border-primary/50' }}">
                                                        <input type="checkbox"
                                                            name="permissions[]"
                                                            value="{{ $perm->id }}"
                                                            {{ $checked ? 'checked' : '' }}
                                                            {{ $isLockedRole ? 'disabled' : '' }}
                                                            class="rounded border-default-300 text-primary focus:ring-primary/30">
                                                        <span>{{ $perm->display_name }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </form>
            </x-cbt.card>
        @endforeach
    </div>

</div>
@endsection
