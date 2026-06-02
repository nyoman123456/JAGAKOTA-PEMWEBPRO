@extends('layouts.app')

@section('title', 'Ubah Profil - JagaKota')

@section('content')
<style>
    body {
        background-color: #FEF9F0;
        min-height: 100vh;
    }

    .edit-card {
        background: white;
        border-radius: 12px;
        padding: 40px;
        max-width: 500px;
        width: 100%;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        margin: 0 auto;
    }

    .page-title { font-weight: 800; font-size: 1.5rem; margin-bottom: 0; }
    .page-subtitle { color: #888; font-size: 0.9rem; margin-bottom: 20px; }
    .divider { height: 2px; background-color: #F0E6D2; margin-bottom: 20px; width: 100%; }

    .profile-upload-area {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-bottom: 20px;
    }
    .upload-icon-box {
        width: 80px;
        height: 80px;
        border: 2px solid #D6B656;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #D6B656;
        font-size: 2rem;
        margin-bottom: 10px;
        background-color: white;
        position: relative;
    }
    .btn-upload-gold {
        background-color: #D6B656;
        color: white;
        border: none;
        padding: 5px 20px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.9rem;
    }
    .btn-upload-gold:hover { background-color: #c4a548; }

    .form-label { font-weight: 700; margin-bottom: 5px; color: #000; }
    .form-control-custom {
        background-color: #F2E8D5;
        border: none;
        border-radius: 8px;
        padding: 12px 15px;
        color: #555;
    }
    .form-control-custom:focus {
        background-color: #F2E8D5;
        box-shadow: 0 0 0 2px rgba(106, 142, 114, 0.5);
        outline: none;
    }

    .btn-sage {
        background-color: #6A8E72;
        color: white;
        border: none;
        padding: 12px;
        border-radius: 8px;
        font-weight: 700;
        width: 100%;
        margin-bottom: 10px;
    }
    .btn-sage:hover { background-color: #587960; color: white; }

    .btn-outline-dark-custom {
        background-color: white;
        border: 2px solid #6A8E72;
        color: #000;
        padding: 10px;
        border-radius: 8px;
        font-weight: 700;
        width: 100%;
        display: block;
        text-align: center;
        text-decoration: none;
    }
    .btn-outline-dark-custom:hover { background-color: #f8fcf9; color: #000; }
</style>

<div class="container pb-5">
    <div class="edit-card">
        <h2 class="page-title">Ubah Profil</h2>
        <p class="page-subtitle">Perbaharui informasi profilmu</p>
        
        <div class="divider"></div>

        {{-- UPDATE: Menggunakan POST dan route profile.update --}}
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data"> 
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="form-label">Ganti Profil</label>
                <div class="profile-upload-area">
                    <div class="upload-icon-box">
                        <i class="bi bi-image"></i>
                        <span style="position: absolute; font-size: 1rem; right: 20px; top: 20px;">+</span>
                    </div>
                    <button type="button" class="btn btn-upload-gold" onclick="document.getElementById('photoInput').click()">Unggah</button>
                    <input type="file" name="profile_photo" id="photoInput" style="display: none;"> 
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Pengguna</label>
                <input type="text" name="name" class="form-control form-control-custom" value="{{ auth()->user()->name }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Pos-el (Email)</label>
                <input type="email" name="email" class="form-control form-control-custom" value="{{ auth()->user()->email }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kata Sandi Baru (Kosongkan jika tidak ingin ganti)</label>
                <input type="password" name="password" class="form-control form-control-custom" placeholder="********">
            </div>

            <div class="mb-5">
                <label class="form-label">Deskripsi Diri</label>
                {{-- Gunakan textarea jika deskripsi panjang, atau input teks seperti desain Anda --}}
                <input type="text" name="bio" class="form-control form-control-custom" value="{{ auth()->user()->bio }}" placeholder="Ceritakan tentang dirimu">
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-sage">Simpan Data Baru</button>
                <a href="{{ url('/profile') }}" class="btn btn-outline-dark-custom">Batalkan Perubahan</a>
            </div>
        </form>
    </div>
</div>
@endsection