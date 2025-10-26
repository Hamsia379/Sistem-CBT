@extends('layouts.app')

@section('title','Login')

@section('content')
<style>
    .login-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 80vh;
    }

    .login-box {
        display: flex;
        width: 900px;
        height: 500px;
        background: #fff;
        box-shadow: 0px 5px 15px rgba(0,0,0,0.2);
        border-radius: 12px;
        overflow: hidden;
    }

    .login-left, .login-right {
        flex: 1;
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    .login-right {
        background-color: #142850;
        color: white;
        text-align: center;
    }

    .form-control {
        background-color: #e5e5e5;
        border: none;
        height: 45px;
    }

    .btn-login {
        background-color: #9bd3f9;
        color: white;
        border: none;
        width: 100%;
        padding: 10px;
        border-radius: 25px;
        margin-top: 20px;
    }

    .btn-switch {
        background: black;
        color: white;
        padding: 10px 25px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: bold;
    }

    small a {
        text-decoration: none;
        color: #666;
    }

    small a:hover {
        text-decoration: underline;
    }

    .social-icons i {
        font-size: 30px;
        margin: 0 10px;
        cursor: pointer;
    }
</style>

<div class="login-wrapper">
    <div class="login-box">
        
        {{-- LEFT SIDE (FORM LOGIN) --}}
        <div class="login-left w-75">
            <h2 class="mb-3">Login</h2>

            <div class="social-icons my-3">
                <i class="fab fa-facebook"></i>
                <i class="fab fa-google"></i>
                <i class="fab fa-linkedin"></i>
            </div>

            <p>Atau gunakan akun anda</p>

            <form method="POST" action="{{ route('login.attempt') }}" class="w-100">
                @csrf
                <div class="mb-3">
                  <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Email" required>
                </div>
                <div class="mb-3">
                  <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>

                <small class="d-block mb-3 text-center">
                    <a href="#">Lupa kata sandi anda?</a>
                </small>

                <button class="btn-login" type="submit">login</button>
            </form>
        </div>

        {{-- RIGHT SIDE --}}
        <div class="login-right">
            <h2>Halo, Teman!</h2>
            <p>Daftarkan diri kamu dan mulai bersaing dengan siswa lain</p>
            <a href="{{ route('register') }}" class="btn-switch">Sign Up</a>
        </div>

    </div>
</div>

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
@endsection
