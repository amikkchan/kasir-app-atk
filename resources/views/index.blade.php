@extends('layouts.main')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-bold text-white tracking-tight">Audit Trail / Log Aktivitas</h1>
        <div class="px-4 py-2 bg-sky-500/10 border border-sky-500/20 rounded-xl text-sky-400 text-sm">
            <i class="fa-solid fa-clock-rotate-left mr-2"></i> Real-time Monitoring
        </div>
    </div>

    <div class="glass overflow-hidden rounded-3xl border border-white/5 shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white/5 text-slate-400 uppercase text-xs tracking-widest">
                        <th class="px-6 py-4 font-semibold">Waktu</th>
                        <th class="px-6 py-4 font-semibold">User</th>
                        <th class="px-6 py-4 font-semibold">Aksi</th>
                        <th class="px-6 py-4 font-semibold">Model</th>
                        <th class="px-6 py-4 font-semibold">Deskripsi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5 text-slate-300">
                    @forelse($logs as $log)
                    <tr class="hover:bg-white/5 transition duration-200">
                        <td class="px-6 py-4 text-sm font-mono text-slate-500">
                            {{ $log->created_at->format('d/m/Y H:i:s') }}
                        </td>
                        <td class="px-6 py-4 text-sm font-bold text-white">
                            {{ $log->user->name }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase
                                {{ $log->action == 'Create' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 
                                   ($log->action == 'Update' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20' : 
                                   'bg-red-500/10 text-red-400 border border-red-500/20') }}">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm italic text-slate-400">{{ $log->model }}</td>
                        <td class="px-6 py-4 text-sm leading-relaxed max-w-md">
                            {{ $log->description }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-slate-500">Belum ada aktivitas tercatat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
        <div class="px-6 py-4 bg-white/5 border-t border-white/5">
            {{ $logs->links() }}
        </div>
        @endif
    </div>
</div>
@endsection