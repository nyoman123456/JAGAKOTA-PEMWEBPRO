@extends('layouts.app')

@section('title', 'Profil Diri - JagaKota')

@section('content')
<style>
    /* --- Styles Khusus Halaman Profil --- */
    body {
        background-color: #FEF9F0;
        min-height: 100vh;
    }

    /* --- Sidebar Menu --- */
    .sidebar-card {
        background-color: #6A8E72; 
        border-radius: 12px;
        padding: 20px;
        color: white;
        height: 100%;
        min-height: 300px;
    }
    
    .sidebar-menu-item {
        display: block;
        padding: 10px 15px;
        color: #000; /* Warna teks menu tidak aktif sesuai desain */
        font-weight: 700;
        text-decoration: none;
        margin-bottom: 5px;
        font-size: 1.1rem;
    }
    .sidebar-menu-item:hover {
        color: #fff;
    }

    .sidebar-menu-item.active {
        background-color: #55755E; 
        color: white;
        border-radius: 8px;
    }

    /* --- Profile Main Card --- */
    .profile-card {
        background: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        margin-bottom: 30px;
    }

    .profile-pic-box {
        width: 150px;
        height: 150px;
        background-color: #E8D8B0;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
        border: 2px solid #333;
        overflow: hidden;
    }
    .profile-icon {
        font-size: 5rem;
        color: #333;
    }
    .profile-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .form-control-custom {
        background-color: #F2E8D5;
        border: none;
        border-radius: 8px;
        padding: 12px 15px;
        color: #333;
        margin-bottom: 15px;
        font-weight: 500;
    }
    
    .desc-box {
        background-color: #F2E8D5;
        border-radius: 8px;
        padding: 15px;
        height: 100%;
        min-height: 150px;
        position: relative;
    }
    .edit-icon {
        position: absolute;
        bottom: 15px;
        right: 15px;
        color: #555;
        cursor: pointer;
    }

    .btn-edit-profile {
        background-color: #D6B656; 
        color: #000;
        font-weight: 700;
        border: none;
        width: 100%;
        padding: 8px;
        border-radius: 8px;
        margin-bottom: 10px;
    }
    .btn-logout {
        background-color: #FF9F9F; 
        color: #000;
        font-weight: 700;
        border: none;
        width: 100%;
        padding: 8px;
        border-radius: 8px;
    }

    /* --- Stats Cards --- */
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        height: 100%;
    }
    .stat-number {
        font-size: 2rem;
        font-weight: 800;
        color: #000;
        margin-bottom: 5px;
    }
    .stat-label {
        font-size: 0.85rem;
        color: #333;
        font-weight: 600;
    }
</style>

<div class="container py-5">
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="sidebar-card">
                <a href="{{ url('/profile') }}" class="sidebar-menu-item active">
                    Profil Diri
                </a>
                
                <a href="{{ url('/profile/riwayat') }}" class="sidebar-menu-item">
                    Riwayat Laporan
                </a>
                
                <a href="{{ url('/leaderboard') }}" class="sidebar-menu-item">
                    Papan Peringkat
                </a>
            </div>
        </div>

        <div class="col-md-9">
            <div class="profile-card">
                <div class="row">
                    <div class="col-md-3 d-flex flex-column align-items-center">
                        <div class="profile-pic-box">
                            @if(auth()->user()->profile_photo)
                                <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}" class="profile-img">
                            @else
                                <i class="bi bi-person profile-icon"></i>
                            @endif
                        </div>
                        <a href="{{ url('/profile/edit') }}" class="btn btn-edit-profile text-center text-decoration-none">Ubah Profil</a>
                        
                        {{-- Form Logout --}}
                        <form action="{{ route('logout') }}" method="POST" class="w-100">
                            @csrf
                            <button type="submit" class="btn btn-logout">Keluar Akun</button>
                        </form>
                    </div>

                    <div class="col-md-4">
                        <label class="small fw-bold text-muted">Nama Pengguna</label>
                        <input type="text" class="form-control form-control-custom" value="{{ auth()->user()->name }}" readonly>
                        
                        <label class="small fw-bold text-muted">Pos-el</label>
                        <input type="email" class="form-control form-control-custom" value="{{ auth()->user()->email }}" readonly>
                        
                        <label class="small fw-bold text-muted">Bergabung Sejak</label>
                        <input type="text" class="form-control form-control-custom" value="{{ auth()->user()->created_at->format('d/m/Y') }}" readonly>
                    </div>

                    <div class="col-md-5">
                        <div class="desc-box">
    <span class="text-muted fw-bold small">Deskripsi diri</span>
    <p class="mt-2" style="color: #333;">
        {{-- Memanggil data bio dari database --}}
        {{ auth()->user()->bio ?? 'Belum ada deskripsi diri.' }}
    </p>
    <a href="{{ url('/profile/edit') }}">
        <i class="bi bi-pencil-fill edit-icon"></i>
    </a>
</div>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number">#{{ $rank ?? '-' }}</div>
                        <div class="stat-label">Papan Peringkat</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number">{{ $poin ?? 0 }}</div>
                        <div class="stat-label">Poin Jaga</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        {{-- Menghitung total laporan user secara otomatis --}}
                        <div class="stat-number">{{ auth()->user()->reports()->count() }}</div>
                        <div class="stat-label">Laporan Diunggah</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number">{{ $notif_count ?? 0 }}</div>
                        <div class="stat-label">Notifikasi Masuk</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div style="height: 100px;"></div>
@endsection