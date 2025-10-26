@extends('layouts.app')

@section('title','Register')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-4">
    <div class="card shadow-sm border-0 rounded-3">
      <div class="card-header bg-primary text-white text-center fw-semibold">
        Daftar Akun
      </div>
      <div class="card-body p-4">
        <form method="POST" action="{{ route('register.store') }}">
          @csrf

          {{-- Nama --}}
          <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <div class="input-group">
              <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
              <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>
          </div>

          {{-- Email --}}
          <div class="mb-3">
            <label class="form-label">Email</label>
            <div class="input-group">
              <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
              <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>
          </div>

          {{-- Role --}}
          <div class="mb-3">
            <label class="form-label">Pilih Role</label>
            <div class="input-group">
              <span class="input-group-text bg-light"><i class="bi bi-people"></i></span>
              <select name="role" class="form-select" required>
                <option value="">-- Pilih Role --</option>
                <option value="guru" {{ old('role')=='guru' ? 'selected' : '' }}>Guru</option>
                <option value="siswa" {{ old('role')=='siswa' ? 'selected' : '' }}>Siswa</option>
              </select>
            </div>
          </div>

          {{-- Password --}}
          <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group">
              <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
              <input type="password" name="password" class="form-control" required>
            </div>
          </div>

          {{-- Konfirmasi Password --}}
          <div class="mb-3">
            <label class="form-label">Konfirmasi Password</label>
            <div class="input-group">
              <span class="input-group-text bg-light"><i class="bi bi-lock-fill"></i></span>
              <input type="password" name="password_confirmation" class="form-control" required>
            </div>
          </div>

          {{-- Tombol Submit --}}
          <button type="submit" class="btn btn-primary w-100">
            Daftar Sekarang
          </button>
        </form>

        {{-- Link ke Login --}}
        <div class="text-center mt-3">
          <small>Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></small>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
