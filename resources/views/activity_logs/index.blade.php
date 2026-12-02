@extends('layouts.app')

@section('title', 'Audit Log - SinarPOS')
@section('page_title', 'Audit Log Aktivitas')

@section('content')
    <div class="card">
        <div class="page-header">
            <h2>Riwayat Aktivitas Sistem</h2>
        </div>

        <form method="GET" action="{{ route('activity-logs.index') }}" class="filter-bar">
            <div style="min-width: 180px;">
                <label for="modul">Filter Modul</label>
                <select id="modul" name="modul" onchange="this.form.submit()">
                    <option value="">Semua Modul</option>
                    @foreach ($modules as $mod)
                        <option value="{{ $mod }}" {{ request('modul') === $mod ? 'selected' : '' }}>{{ $mod }}</option>
                    @endforeach
                </select>
            </div>
            @if (request('modul'))
                <div><a href="{{ route('activity-logs.index') }}" class="btn btn-secondary">Reset</a></div>
            @endif
        </form>

        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Pengguna</th>
                    <th>Modul</th>
                    <th>Aksi</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td>{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                        <td><strong>{{ $log->user->name ?? 'Sistem' }}</strong></td>
                        <td><span class="badge badge-blue">{{ $log->modul }}</span></td>
                        <td><code>{{ $log->aksi }}</code></td>
                        <td>{{ $log->deskripsi }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: var(--text-muted);">Belum ada catatan aktivitas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $logs->links() }}
    </div>
@endsection
