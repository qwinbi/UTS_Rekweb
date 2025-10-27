@extends('layouts.app')

@section('content')
<div class="row justify-content-center min-vh-100 align-items-center">
    <div class="col-md-5">
        <div class="vielunaid-card vielunaid-glass vielunaid-fade-in-up">
            <div class="vielunaid-card-header text-center">
                <h4><i class="fas fa-lock me-2"></i>Login Vielunaid</h4>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-4">
                        <label for="email" class="vielunaid-form-label">Email</label>
                        <input type="email" class="form-control vielunaid-form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="password" class="vielunaid-form-label">Password</label>
                        <input type="password" class="form-control vielunaid-form-control @error('password') is-invalid @enderror" 
                               id="password" name="password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="vielunaid-btn vielunaid-btn-primary w-100 py-3">
                        <i class="fas fa-sign-in-alt me-2"></i>Login
                    </button>
                </form>
                
                <div class="mt-4 p-3 vielunaid-card bg-light">
                    <h6 class="vielunaid-gradient-text fw-bold mb-3"><i class="fas fa-key me-2"></i>Akun Demo:</h6>
                    <small><strong>Admin:</strong> admin@mail.com / 041102</small><br>
                    <small><strong>Guest:</strong> guest@mail.com / 12345</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection