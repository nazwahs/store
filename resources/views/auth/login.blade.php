@extends('app')

@section('title', 'Login')

@section('content')
    <div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="card shadow-lg p-4" style="width: 100%; max-width: 420px; border-radius: 15px;">

            <div class="text-center mb-4">
                <div class="rounded-circle d-inline-flex justify-content-center align-items-center"
                style="width: 70px; height: 70px; background-color: #A8BBA3;">
                    <i class="bi bi-shop-window" style="font-size: 2rem;"></i>
                </div>
                <h3 class="mt-3 fw-bold">Selamat Datang!</h3>
                <p class="text-muted">Indahnya Hari, Mekar Bersama Kami.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control" id="email"
                            placeholder="contoh@email.com" required value="{{ old('email') }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control" id="password" placeholder="password"
                            required>
                    </div>
                </div>

                <button type="submit"
                    class="btn w-100 py-2 fw-semibold" 
                    style="background-color: #A8BBA3;">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                </button>

                <div class="text-center mt-3">
                    <small class="text-muted">Sudah punya akun?</small>
                    <a href="{{ route('register') }}" 
                    style="color: rgba(60, 50, 65, 1); font-weight: 600; text-decoration: none;"> Daftar Sekarang
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
