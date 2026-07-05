@extends('layouts.app')

@section('title', 'Register - Tanaar')

@section('content')
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div style="background: white; padding: 40px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                    <h1 class="mb-4" style="color: var(--dark-color); font-weight: bold; text-align: center;">Create Account</h1>
                    <form action="{{ route('register') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="first_name" class="form-label" style="color: var(--dark-color); font-weight: 600;">First Name</label>
                            <input type="text" class="form-control form-control-custom @error('first_name') is-invalid @enderror" 
                                   id="first_name" name="first_name" value="{{ old('first_name') }}" required>
                            @error('first_name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="last_name" class="form-label" style="color: var(--dark-color); font-weight: 600;">Last Name</label>
                            <input type="text" class="form-control form-control-custom @error('last_name') is-invalid @enderror" 
                                   id="last_name" name="last_name" value="{{ old('last_name') }}" required>
                            @error('last_name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label" style="color: var(--dark-color); font-weight: 600;">Email</label>
                            <input type="email" class="form-control form-control-custom @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}" required>
                            @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label" style="color: var(--dark-color); font-weight: 600;">Phone</label>
                            <input type="tel" class="form-control form-control-custom @error('phone') is-invalid @enderror" 
                                   id="phone" name="phone" value="{{ old('phone') }}" required>
                            @error('phone')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label" style="color: var(--dark-color); font-weight: 600;">Address</label>
                            <textarea class="form-control form-control-custom @error('address') is-invalid @enderror" 
                                      id="address" name="address" rows="2">{{ old('address') }}</textarea>
                            @error('address')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label" style="color: var(--dark-color); font-weight: 600;">Password</label>
                            <div class="password-input-wrapper" style="position: relative;">
                                <input type="password" class="form-control form-control-custom @error('password') is-invalid @enderror" 
                                       id="password" name="password" onfocus="document.getElementById('password-requirements').style.display='block'" 
                                       onblur="document.getElementById('password-requirements').style.display='none'" 
                                       required style="padding-right: 45px;">
                                <button type="button" class="password-toggle-btn" onclick="togglePassword('password')" 
                                        style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); 
                                               background: none; border: none; color: var(--secondary-color); 
                                               cursor: pointer; padding: 5px; font-size: 1.2rem;">
                                    <i class="bi bi-eye" id="password-eye"></i>
                                </button>
                            </div>
                            @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            
                            <!-- Password Requirements Box -->
                            <div id="password-requirements" style="display:none; background: var(--accent-color); padding: 15px; margin-top: 10px; border-radius: 8px;">
                                <p style="margin-bottom: 10px; font-weight: 600; color: var(--dark-color);">Password must contain:</p>
                                <p id="req-lower" style="margin-bottom: 8px;"><i class="bi bi-x-circle" style="color: red;"></i> <span>Lowercase letter</span></p>
                                <p id="req-upper" style="margin-bottom: 8px;"><i class="bi bi-x-circle" style="color: red;"></i> <span>Uppercase letter</span></p>
                                <p id="req-number" style="margin-bottom: 8px;"><i class="bi bi-x-circle" style="color: red;"></i> <span>Number</span></p>
                                <p id="req-special" style="margin-bottom: 8px;"><i class="bi bi-x-circle" style="color: red;"></i> <span>Special character (!@#$%^&*)</span></p>
                                <p id="req-length" style="margin-bottom: 8px;"><i class="bi bi-x-circle" style="color: red;"></i> <span>Minimum 8 characters</span></p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label" style="color: var(--dark-color); font-weight: 600;">Confirm Password</label>
                            <div class="password-input-wrapper" style="position: relative;">
                                <input type="password" class="form-control form-control-custom @error('password_confirmation') is-invalid @enderror" 
                                       id="password_confirmation" name="password_confirmation" required style="padding-right: 45px;">
                                <button type="button" class="password-toggle-btn" onclick="togglePassword('password_confirmation')" 
                                        style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); 
                                               background: none; border: none; color: var(--secondary-color); 
                                               cursor: pointer; padding: 5px; font-size: 1.2rem;">
                                    <i class="bi bi-eye" id="password_confirmation-eye"></i>
                                </button>
                            </div>
                            @error('password_confirmation')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <button type="submit" class="btn btn-primary-custom w-100 mb-3" style="padding: 12px;">Create Account</button>
                    </form>

                    <p style="text-align: center; color: var(--secondary-color);">
                        Already have an account? <a href="{{ route('login') }}" style="color: var(--primary-color); font-weight: 600; text-decoration: none;">Login here</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const passwordInput = document.getElementById('password');
        
        function validatePassword() {
            const password = passwordInput.value;
            
            // Lowercase
            const hasLower = /[a-z]/.test(password);
            updateRequirement('req-lower', hasLower);
            
            // Uppercase
            const hasUpper = /[A-Z]/.test(password);
            updateRequirement('req-upper', hasUpper);
            
            // Number
            const hasNumber = /[0-9]/.test(password);
            updateRequirement('req-number', hasNumber);
            
            // Special character
            const hasSpecial = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?~`]/.test(password);
            updateRequirement('req-special', hasSpecial);
            
            // Length
            const hasLength = password.length >= 8;
            updateRequirement('req-length', hasLength);
        }
        
        function updateRequirement(id, isValid) {
            const element = document.getElementById(id);
            const icon = element.querySelector('i');
            const span = element.querySelector('span');
            
            if (isValid) {
                icon.className = 'bi bi-check-circle';
                icon.style.color = 'green';
                span.style.color = 'green';
                span.style.fontWeight = 'bold';
            } else {
                icon.className = 'bi bi-x-circle';
                icon.style.color = 'red';
                span.style.color = 'red';
                span.style.fontWeight = 'normal';
            }
        }
        
        passwordInput.addEventListener('keyup', validatePassword);
        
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
@endsection
