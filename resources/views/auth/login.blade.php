@extends('layouts.app')

@section('title', 'Login - Tanaar')

@section('content')
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div style="background: white; padding: 40px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                    <h1 class="mb-4" style="color: var(--dark-color); font-weight: bold; text-align: center;">Login</h1>
                    
                    @if($errors->any())
                        <div class="alert alert-error alert-custom">
                            <i class="bi bi-exclamation-circle"></i> Invalid email or password
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="email" class="form-label" style="color: var(--dark-color); font-weight: 600;">Email</label>
                            <input type="email" class="form-control form-control-custom" 
                                   id="email" name="email" value="{{ old('email') }}" required>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label" style="color: var(--dark-color); font-weight: 600;">Password</label>
                            <div class="password-input-wrapper" style="position: relative;">
                                <input type="password" class="form-control form-control-custom" 
                                       id="password" name="password" required style="padding-right: 45px;">
                                <button type="button" class="password-toggle-btn" onclick="togglePassword('password')" 
                                        style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); 
                                               background: none; border: none; color: var(--secondary-color); 
                                               cursor: pointer; padding: 5px; font-size: 1.2rem;">
                                    <i class="bi bi-eye" id="password-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary-custom w-100 mb-3" style="padding: 12px;">Login</button>
                    </form>

                    <p style="text-align: center; color: var(--secondary-color);">
                        Don't have an account? <a href="{{ route('register') }}" style="color: var(--primary-color); font-weight: 600; text-decoration: none;">Register here</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <style>
        .password-toggle-btn {
            transition: all 0.3s ease;
        }
        .password-toggle-btn:hover {
            color: var(--primary-color) !important;
            transform: translateY(-50%) scale(1.1);
        }
        .password-toggle-btn:focus {
            outline: none;
        }
    </style>

    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const eyeIcon = document.getElementById(inputId + '-eye');
            
            if (input.type === 'password') {
                input.type = 'text';
                eyeIcon.classList.remove('bi-eye');
                eyeIcon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                eyeIcon.classList.remove('bi-eye-slash');
                eyeIcon.classList.add('bi-eye');
            }
        }
    </script>
@endsection
