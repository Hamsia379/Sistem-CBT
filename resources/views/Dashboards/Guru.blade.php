@extends('layouts.app')

@section('title','Dashboard Guru')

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

  .card-section {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 20px;
  }

  .card {
    border: none;
    border-radius: 10px;
  }

  .card h5 {
    font-weight: 700;
  }

  .summary, .tasks, .exam-list {
    background-color: #fff;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
  }

  .quick-actions, .exam-check {
    background-color: #fff;
    border-radius: 10px;
    padding: 20px;
  }

  .btn-blue {
    background-color: #78c3ff;
    color: #000;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    font-weight: 500;
  }

  table th, table td {
    padding: 8px 12px;
  }

  .status {
    background-color: #ff7f50;
    color: white;
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 0.85rem;
  }
</style>

<div class="sidebar">
  <h4>Computer Based Test</h4>
  <a href="#" class="active"><i class="bi bi-house"></i> Dasboard</a>
  <a href="#"><i class="bi bi-pencil-square"></i> Buat & Edit Soal</a>
  <a href="#"><i class="bi bi-calendar"></i> Jadwal Ujian</a>
  <a href="#"><i class="bi bi-trophy"></i> Kelola Nilai</a>
  <a href="#"><i class="bi bi-gear"></i> Pengaturan</a>
</div>

<div class="content">
  <div class="topbar">
    <h2>Dashboard Guru</h2>
    <div>
      <button class="btn btn-home me-2">Home</button>
      <form action="{{ route('logout') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-logout">Logout</button>
      </form>
    </div>
  </div>

  <div class="card-section">
    <div>
      <div class="summary">
        <h5>Ringkasan</h5>
        <div class="d-flex justify-content-between text-center mt-3">
          <div><i class="bi bi-file-earmark-text"></i><br>Total Soal</div>
          <div><i class="bi bi-calendar-check"></i><br>Total Ujian</div>
          <div><i class="bi bi-people"></i><br>Siswa Terdaftar</div>
        </div>
      </div>

      <div class="tasks">
        <h5>Tugas Menunggu</h5>
        <hr>
        <p>Periksa 25 soal Essay</p>
        <p>Ujian</p>
        <p>Validasi</p>
      </div>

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

    <div>
      <div class="quick-actions mb-3">
        <h5>Aksi Cepat</h5>
        <button class="btn-blue mt-2"><i class="bi bi-pencil-square"></i> Buat Soal Baru</button>
      </div>

      <div class="exam-check">
        <h5>Periksa Hasil Ujian</h5>
        <button class="btn-blue mt-2">Lihat Soal</button>
        <button class="btn-blue mt-2 w-100">...</button>
        <button class="btn-blue mt-2 w-100">...</button>
      </div>
    </div>
  </div>
</div>
@endsection
