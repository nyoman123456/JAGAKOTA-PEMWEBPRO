@extends('layouts.app')

@section('title', 'Riwayat Laporan - JagaKota')

@section('content')
<style>
    body { background-color: #FEF9F0; min-height: 100vh; }

    /* Sidebar */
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
        font-weight: 700;
        text-decoration: none;
        margin-bottom: 5px;
        font-size: 1.1rem;
        border-radius: 8px;
    }
    .sidebar-menu-item:hover { color: #eee; }
    .sidebar-menu-item.active { background-color: #55755E; color: white; }
    .sidebar-menu-item.inactive { color: #000; }

    /* --- Report Cards Styles --- */
    .report-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        border: none;
        margin-bottom: 20px;
        transition: transform 0.2s;
    }
    .report-card:hover { transform: translateY(-5px); }
    
    .card-img-container {
        height: 180px;
        overflow: hidden;
        background-color: #F2E8D5;
        position: relative;
    }
    .card-img-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .status-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 800;
        text-transform: uppercase;
    }
    .status-diproses { background-color: #FCEEB5; color: #856404; }
    .status-diterima { background-color: #A3D9A5; color: #1e4620; }
    .status-ditolak { background-color: #FFB3B3; color: #721c24; }

    .card-content { padding: 20px; }
    .card-date { font-size: 0.8rem; color: #888; margin-bottom: 5px; }
    .card-title { font-weight: 800; font-size: 1.1rem; color: #333; margin-bottom: 10px; }

    /* --- Empty State --- */
    .empty-state-card {
        background: white;
        border-radius: 12px;
        padding: 60px 20px;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }
    .icon-box { font-size: 4rem; color: #333; margin-bottom: 20px; }
    .btn-sage {
        background-color: #6A8E72;
        color: white;
        padding: 10px 30px;
        border-radius: 8px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
    }
</style>

<div class="container py-5">
    <div class="row" style="min-height: 500px;">
        <div class="col-md-3 mb-4">
            <div class="sidebar-card">
                <a href="{{ url('/profile') }}" class="sidebar-menu-item inactive">Profil Diri</a>
                <a href="#" class="sidebar-menu-item active">Riwayat Laporan</a>
                <a href="{{ url('/leaderboard') }}" class="sidebar-menu-item inactive">Papan Peringkat</a>
            </div>
        </div>

        <div class="col-md-9">
            <div class="row">
                @forelse($reports as $report)
                    <div class="col-md-6 mb-4">
                        <div class="report-card">
                            <div class="card-img-container">
                                @if($report->image_path)
                                    <img src="{{ asset('storage/' . $report->image_path) }}" alt="Foto Laporan">
                                @else
                                    <div class="d-flex align-items-center justify-content-center h-100">
                                        <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                @endif
                                
                                {{-- Badge Status --}}
                                @php
                                    $statusSlug = strtolower($report->status);
                                    $badgeClass = 'status-diproses';
                                    if(in_array($statusSlug, ['diterima', 'selesai'])) $badgeClass = 'status-diterima';
                                    if($statusSlug == 'ditolak') $badgeClass = 'status-ditolak';
                                @endphp
                                <span class="status-badge {{ $badgeClass }}">{{ $report->status }}</span>
                            </div>
                            
                            <div class="card-content">
                                <div class="card-date">{{ $report->created_at->format('d F Y') }}</div>
                                <h5 class="card-title text-truncate">{{ $report->title }}</h5>
                                <p class="text-muted small text-truncate">{{ $report->description }}</p>
                                <hr>
                                <a href="{{ route('laporan.show', $report->id) }}" class="btn btn-sm w-100 fw-bold" style="background-color: #F2E8D5; color: #333;">Lihat Detail Laporan</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state-card">
                            <div class="icon-box">
                                <i class="bi bi-x-square"></i>
                            </div>
                            <h4 class="fw-bold mb-3">Tidak ada riwayat laporan</h4>
                            <p class="text-muted mb-4" style="max-width: 500px;">
                                Mulai buat laporan untuk mengisi riwayat dan kumpulkan poin untuk meningkatkan peringkat
                            </p>
                            <a href="{{ url('/laporan/buat') }}" class="btn btn-sage">Buat Laporan</a>
                        </div>
                    </div>
                @endforelse
            </div>
            
            <div class="d-flex justify-content-center mt-4">
                {{ $reports->links() }}
            </div>
        </div>
    </div>
</div>
@endsection