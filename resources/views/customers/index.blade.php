@extends('layouts.app')

@section('title', 'Daftar Pelanggan - Toko Sinar Baru')

@section('content')
    <div class="card">
        <div class="page-header">
            <h2>Daftar Pelanggan</h2>
            <a href="{{ route('customers.create') }}" class="btn">+ Tambah Pelanggan</a>
        </div>

        <form method="GET" action="{{ route('customers.index') }}" class="filter-bar">
            <div style="flex: 1; min-width: 220px;">
                <label for="search">Cari Pelanggan (Nama / Kode / No. HP)</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Ketik nama atau kode pelanggan...">
            </div>
            <div>
                <button type="submit" class="btn">Cari</button>
                @if (request('search'))
                    <a href="{{ route('customers.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>No. HP</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th style="width: 190px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td><code>{{ $customer->kode_pelanggan }}</code></td>
                        <td><strong>{{ $customer->nama }}</strong></td>
                        <td>{{ $customer->no_hp ?? '-' }}</td>
                        <td>{{ $customer->email ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $customer->status === 'aktif' ? 'badge-success' : 'badge-muted' }}">
                                {{ ucfirst($customer->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('customers.show', $customer->id) }}" class="btn btn-sm btn-secondary">Detail</a>
                            <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pelanggan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: #64748b;">Tidak ada data pelanggan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $customers->links() }}
    </div>
@endsection
