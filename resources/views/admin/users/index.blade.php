@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 32px;
        gap: 16px;
    }

    .page-title {
        font-size: 28px;
        font-weight: 800;
        color: #1f2937;
    }

    .btn-add {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
        padding: 12px 24px;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
    }

    .users-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 20px;
        margin-bottom: 32px;
    }

    .user-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        border: 1px solid #e5e7eb;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .user-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #3b82f6, #2563eb);
    }

    .user-card.admin::before {
        background: linear-gradient(90deg, #ef4444, #dc2626);
    }

    .user-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
        border-color: #d1d5db;
    }

    .user-avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        font-weight: 700;
        color: white;
        margin-bottom: 16px;
    }

    .user-card.admin .user-avatar {
        background: linear-gradient(135deg, #ef4444, #dc2626);
    }

    .user-name {
        font-size: 18px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 8px;
    }

    .user-email {
        font-size: 14px;
        color: #6b7280;
        margin-bottom: 12px;
        word-break: break-all;
    }

    .role-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 16px;
    }

    .role-badge.admin {
        background: #fee2e2;
        color: #991b1b;
    }

    .role-badge.petugas {
        background: #dbeafe;
        color: #1e40af;
    }

    .user-actions {
        display: flex;
        gap: 8px;
        margin-top: 16px;
        border-top: 1px solid #e5e7eb;
        padding-top: 16px;
    }

    .btn-action {
        flex: 1;
        padding: 10px 12px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-size: 12px;
        transition: all 0.2s ease;
        text-decoration: none;
        text-align: center;
    }

    .btn-edit {
        background: #dbeafe;
        color: #1e40af;
    }

    .btn-edit:hover {
        background: #bfdbfe;
        transform: translateY(-1px);
    }

    .btn-delete {
        background: #fee2e2;
        color: #991b1b;
    }

    .btn-delete:hover {
        background: #fecaca;
        transform: translateY(-1px);
    }

    .btn-delete:disabled {
        background: #f3f4f6;
        color: #9ca3af;
        cursor: not-allowed;
    }

    .pagination-container {
        display: flex;
        justify-content: center;
        padding: 20px;
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
        }

        .users-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="page-header">
    <h1 class="page-title">👥 Manajemen Pengguna</h1>
    <a href="{{ route('admin.users.create') }}" class="btn-add">+ Tambah Pengguna</a>
</div>

<div class="users-grid">
    @foreach($users as $user)
    <div class="user-card {{ $user->isAdmin() ? 'admin' : '' }}">
        <div class="user-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
        <div class="user-name">{{ $user->name }}</div>
        <div class="user-email">📧 {{ $user->email }}</div>
        <span class="role-badge {{ $user->role }}">
            {{ $user->isAdmin() ? '🔐 Admin' : '🔧 Petugas' }}
        </span>
        
        <div class="user-actions">
            <a href="{{ route('admin.users.edit', $user) }}" class="btn-action btn-edit">✏️ Edit</a>
            @if($user->id !== auth()->id())
                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="flex: 1;" onsubmit="return confirm('Yakin hapus pengguna ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-action btn-delete" style="width: 100%;">🗑️ Hapus</button>
                </form>
            @else
                <button class="btn-action btn-delete" disabled style="width: 100%;">🔒 Tidak bisa</button>
            @endif
        </div>
    </div>
    @endforeach
</div>

<div class="pagination-container">
    {{ $users->links() }}
</div>
@endsection