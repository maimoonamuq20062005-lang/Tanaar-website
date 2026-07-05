@extends('layouts.app')

@section('title', 'Contact Us - Tanaar')

@section('content')
<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="text-center mb-5">
                <h1 style="color: #000000; font-weight: bold; margin-bottom: 15px;">Contact Us</h1>
                <p style="color: #000000; font-size: 1.1rem;">We'd love to hear from you! Send us a message and we'll respond as soon as possible.</p>
            </div>

            <div style="background: white; padding: 40px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
                <form action="{{ route('contact.send') }}" method="POST">
                    @csrf
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Full Name <span style="color: var(--error-color);">*</span></label>
                            <input type="text" class="form-control form-control-custom" id="name" name="name" 
                                   value="{{ old('name') }}" required>
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email Address <span style="color: var(--error-color);">*</span></label>
                            <input type="email" class="form-control form-control-custom" id="email" name="email" 
                                   value="{{ old('email') }}" required>
                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject <span style="color: var(--error-color);">*</span></label>
                        <input type="text" class="form-control form-control-custom" id="subject" name="subject" 
                               value="{{ old('subject') }}" required>
                        @error('subject')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="message" class="form-label">Message <span style="color: var(--error-color);">*</span></label>
                        <textarea class="form-control form-control-custom" id="message" name="message" 
                                  rows="6" required>{{ old('message') }}</textarea>
                        @error('message')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="bi bi-send"></i> Send Message
                        </button>
                    </div>
                </form>
            </div>

            <div class="row mt-5">
                <div class="col-md-4 text-center mb-4">
                    <div class="contact-info-card">
                        <i class="bi bi-envelope" style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 15px;"></i>
                        <h5 style="color: #000000; font-weight: 600;">Email</h5>
                        <p class="contact-text">maimoonamuq20062005@gmail.com</p>
                    </div>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <div class="contact-info-card">
                        <i class="bi bi-clock" style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 15px;"></i>
                        <h5 style="color: #000000; font-weight: 600;">Business Hours</h5>
                        <p class="contact-text">Mon - Fri: 9:00 AM - 6:00 PM</p>
                        <p class="contact-text">Sat - Sun: 10:00 AM - 4:00 PM</p>
                    </div>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <div class="contact-info-card">
                        <i class="bi bi-geo-alt" style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 15px;"></i>
                        <h5 style="color: #000000; font-weight: 600;">Location</h5>
                        <p class="contact-text">Online Store</p>
                        <p class="contact-text">Worldwide Shipping</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .contact-info-card {
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        height: 100%;
        display: flex;
        flex-direction: column;
        word-wrap: break-word;
        overflow-wrap: break-word;
        min-height: 250px;
    }
    
    .contact-text {
        color: #000000;
        margin: 5px 0;
        word-wrap: break-word;
        overflow-wrap: break-word;
        hyphens: auto;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .contact-info-card h5 {
        word-wrap: break-word;
        overflow-wrap: break-word;
        margin-bottom: 10px;
        color: #000000;
    }
    
    @media (max-width: 768px) {
        .contact-info-card {
            min-height: auto;
            margin-bottom: 20px;
        }
    }
</style>
@endsection


