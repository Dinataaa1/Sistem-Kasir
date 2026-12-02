@extends('layouts.app')

@section('title', 'Daftar Supplier - SinarPOS')
@section('page_title', 'Supplier')

@section('content')
    <div class="card">
        <div class="page-header">
            <h2>Daftar Supplier</h2>
            <a href="{{ route('suppliers.create') }}" class="btn">+ Tambah Supplier</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Supplier</th>
                    <th>No. HP</th>
                    <th>Email</th>
                    <th class="num">Pembelian</th>
                    <th style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($suppliers as $sup)
                    <tr>
                        <td><code>{{ $sup->kode_supplier }}</code></td>
                        <td><strong>{{ $sup->nama_supplier }}</strong></td>
                        <td>{{ $sup->no_hp ?? '-' }}</td>
                        <td>{{ $sup->email ?? '-' }}</td>
                        <td class="num">{{ $sup->purchases_count }}</td>
                        <td>
                            <a href="{{ route('suppliers.edit', $sup->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('suppliers.destroy', $sup->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus supplier ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--text-muted);">Belum ada data supplier.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $suppliers->links() }}
    </div>
@endsection
