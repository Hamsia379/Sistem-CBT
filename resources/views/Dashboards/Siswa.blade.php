@extends('layouts.app')

@section('title','Dashboard Siswa')

@section('content')
<style>
  body {
    background-color: #d6cccc;
  }

  .sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 240px;
    height: 100vh;
    background-color: #14285f;
    color: #fff;
    display: flex;
    flex-direction: column;
    padding-top: 20px;
  }

  .sidebar h4 {
    text-align: center;
    font-weight: 700;
    margin-bottom: 40px;
  }

  .sidebar a {
    color: #fff;
    text-decoration: none;
    padding: 12px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 500;
  }

  .sidebar a.active, .sidebar a:hover {
    background-color: #5fa8ef;
    color: #000;
    border-radius: 8px;
  }

  .content {
    margin-left: 260px;
    padding: 20px;
  }

  .topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #1f2c5b;
    color: white;
    padding: 12px 25px;
    border-radius: 8px;
    margin-bottom: 25px;
  }

  .topbar h2 {
    font-weight: 700;
    margin: 0;
  }

  .topbar .btn-home {
    background-color: #78c3ff;
    color: #fff;
    border: none;
    padding: 6px 20px;
    border-radius: 8px;
    font-weight: 600;
  }

  .topbar .btn-logout {
    background-color: #d9d3cf;
    color: #000;
    border: none;
    padding: 6px 20px;
    border-radius: 8px;
    font-weight: 700;
  }

  .welcome {
    font-weight: 600;
    font-size: 1.2rem;
  }

  .welcome small {
    font-weight: 400;
    color: #333;
  }

  .exam-card, .class-info, .exam-list {
    background-color: #fff;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
  }

  .exam-card {
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .exam-card .countdown {
    background-color: #d9d9d9;
    padding: 10px 20px;
    border-radius: 6px;
    font-size: 1.5rem;
    font-weight: 700;
  }

  .btn-blue {
    background-color: #78c3ff;
    color: #000;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    font-weight: 600;
  }

  .status {
    background-color: #ff7f50;
    color: white;
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 0.85rem;
  }

  table th, table td {
    padding: 8px 12px;
    vertical-align: middle;
  }
</style>

<div class="sidebar">
  <h4>Computer Based Test</h4>
  <a href="#" class="active"><i class="bi bi-house"></i> Dasboard</a>
  <a href="#"><i class="bi bi-calendar"></i> Jadwal Ujian</a>
  <a href="#"><i class="bi bi-journal-bookmark"></i> Kelas Saya</a>
  <a href="#"><i class="bi bi-trophy"></i> Hasil & Nilai</a>
  <a href="#"><i class="bi bi-gear"></i> Pengaturan</a>
</div>

<div class="content">
  <div class="topbar">
    <h2>Computer Based Test</h2>
    <div>
      <button class="btn btn-home me-2">Home</button>
      <form action="{{ route('logout') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-logout"><i class="bi bi-box-arrow-right"></i> Logout</button>
      </form>
    </div>
  </div>

  <div class="welcome mb-4">
    Selamat Datang, <strong>Cia</strong><br>
    <small>Anda Berada Di Kelas, A</small>
  </div>

  <!-- Ujian Mendatang -->
  <div class="exam-card">
    <div>
      <h5>Ujian Mendatang</h5>
      <p class="mb-1"><strong>Ujian Matematika - Aljabar</strong></p>
      <small>Kamis, 10 November 2025 - 09.00 WIB</small><br>
      <button class="btn-blue mt-2">Mulai Ujian</button>
    </div>
    <div class="countdown">02:35:18</div>
  </div>

  <!-- Informasi Kelas -->
  <div class="class-info">
    <h5>Informasi Kelas</h5>
    <div class="mt-2">
      <p><strong>Pengumuman:</strong> Remedial Agama Islam Hari Jumat</p>
      <p><strong>Materi Baru:</strong> Kehidupan Kedua Setelah Kiamat</p>
    </div>
  </div>

  <!-- Daftar Ujian -->
  <div class="exam-list">
    <h5>Daftar Ujian</h5>
    <table class="table mt-2">
      <thead>
        <tr>
          <th>Nama Ujian</th>
          <th>Mata Pelajaran</th>
          <th>Waktu</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Ujian To Be</td>
          <td>Bahasa Inggris</td>
          <td>09.30</td>
          <td><span class="status">Sedang Berlangsung</span></td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
@endsection
