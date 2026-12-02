@extends('layouts.app')

@section('title', 'Manajemen Pengguna - SinarPOS')
@section('page_title', 'Pengguna & Kasir')

@section('content')
    <div class="card">
        <div class="page-header">
            <h2>Manajemen Pengguna / Kasir</h2>
            <a href="{{ route('users.create') }}" class="btn">+ Tambah Pengguna</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th class="num">Jumlah Transaksi</th>
                    <th style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $u)
                    <tr>
                        <td><strong>{{ $u->name }}</strong></td>
                        <td>{{ $u->email }}</td>
                        <td>
                            <span class="badge {{ $u->role === 'admin' ? 'badge-blue' : 'badge-success' }}">
                                {{ ucfirst($u->role) }}
                            </span>
                        </td>
                        <td class="num">{{ $u->transactions_count }}</td>
                        <td>
                            <a href="{{ route('users.edit', $u->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            @if ($u->id !== auth()->id())
                                <form action="{{ route('users.destroy', $u->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pengguna ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $users->links() }}
    </div>
@endsection
