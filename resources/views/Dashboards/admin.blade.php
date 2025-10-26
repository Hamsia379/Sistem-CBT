{{-- resources/views/dashboards/admin.blade.php --}}
@extends('layouts.app')

@section('content')
<style>
    .sidebar {
        height: 100vh;
        background-color: #142850;
        color: white;
        padding-top: 20px;
    }
    .sidebar a, .sidebar button {
        color: white;
        text-decoration: none;
        padding: 12px;
        display: block;
        border-radius: 8px;
        background: none;
        border: none;
        width: 100%;
        text-align: left;
    }
    .sidebar a.active,
    .sidebar a:hover,
    .sidebar button:hover {
        background-color: #78C0E0;
        color: black;
        cursor: pointer;
    }
    .card-custom {
        border-radius: 15px;
        padding: 25px;
        color: white;
        text-align: center;
        font-size: 20px;
    }
    .bg-green { background-color: #2e8b57; }
    .bg-orange { background-color: #ff8c00; }
    .bg-blue { background-color: #4169e1; }
    .bg-purple { background-color: #6a0dad; }
</style>

<div class="container-fluid">
    <div class="row">

        {{-- Sidebar --}}
        <div class="col-md-2 sidebar">
            <h4 class="text-center fw-bold">CBT Admin</h4>
            <hr style="background:white;">
            <a href="#" class="active">🏠 Dashboard</a>
            <a href="#">🔔 Admin User</a>
            <a href="#">⚙ Pengaturan Sistem</a>
            <a href="#">📅 Jadwal Mata Pelajaran</a>
            <a href="#">🛠 Troubleshoot CBT</a>

            {{-- Logout dengan POST --}}
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">🚪 Logout</button>
            </form>
        </div>

        {{-- Main Content --}}
        <div class="col-md-10 p-4">

            {{-- Sapaan --}}
            <div class="mb-4">
                <h3>Selamat datang, {{ Auth::user()->name }}!</h3>
                <p>Kamu login sebagai <strong>{{ Auth::user()->role }}</strong>.</p>
            </div>

            {{-- Dashboard cards --}}
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card-custom bg-green">
                        ✏️ <br>
                        <h2>10</h2>
                        Jadwal Aktif
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card-custom bg-orange">
                        🏫 <br>
                        <h2>5</h2>
                        Kelas CBT
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card-custom bg-blue">
                        👤 <br>
                        <h2>10</h2>
                        User Terkelola
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card-custom bg-purple">
                        🔑 <br>
                        <h2>3</h2>
                        Token Aktif
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
