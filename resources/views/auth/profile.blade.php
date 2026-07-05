@extends('layouts.app')

@section('title', 'Profile - Tanaar')

@section('content')
    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-md-8">
                <div style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 30px;">
                    <h2 style="color: var(--dark-color); font-weight: bold; margin-bottom: 30px;">My Profile</h2>
                    
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label" style="color: var(--dark-color); font-weight: 600;">First Name</label>
                                <input type="text" class="form-control form-control-custom" 
                                       id="first_name" name="first_name" value="{{ auth()->user()->first_name }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label" style="color: var(--dark-color); font-weight: 600;">Last Name</label>
                                <input type="text" class="form-control form-control-custom" 
                                       id="last_name" name="last_name" value="{{ auth()->user()->last_name }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label" style="color: var(--dark-color); font-weight: 600;">Email</label>
                            <input type="email" class="form-control form-control-custom" 
                                   id="email" name="email" value="{{ auth()->user()->email }}" disabled>
                            <small style="color: var(--secondary-color);">Email cannot be changed</small>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label" style="color: var(--dark-color); font-weight: 600;">Phone</label>
                            <input type="tel" class="form-control form-control-custom" 
                                   id="phone" name="phone" value="{{ auth()->user()->phone }}" required>
                        </div>

                        <div class="mb-4">
                            <label for="address" class="form-label" style="color: var(--dark-color); font-weight: 600;">Address</label>
                            <textarea class="form-control form-control-custom" 
                                      id="address" name="address" rows="3">{{ auth()->user()->address }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary-custom">Save Changes</button>
                    </form>
                </div>

                <div style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                    <h3 style="color: var(--dark-color); font-weight: bold; margin-bottom: 20px;">Account Information</h3>
                    <p><strong>Member Since:</strong> {{ auth()->user()->created_at->format('M d, Y') }}</p>
                    <p><strong>Account Status:</strong> <span style="background: #d4edda; color: #155724; padding: 5px 10px; border-radius: 5px; font-weight: 600;">Active</span></p>
                </div>
            </div>

            <div class="col-md-4">
                <div style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: #000000; padding: 30px; border-radius: 15px; text-align: center;">
                    <i class="bi bi-person-circle" style="font-size: 4rem; margin-bottom: 15px; display: block;"></i>
                    <h4 style="margin-bottom: 10px;">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</h4>
                    <p>{{ auth()->user()->email }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
