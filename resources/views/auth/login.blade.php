@extends('layouts.app')

@section('content')
<section class="login-section" style="padding: 100px 0; min-height: 100vh; background: #f8f9fa;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="login-card" style="background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
                    <div class="text-center mb-4">
                        <h2 style="color: #1a1a1a; margin-bottom: 10px;">Login</h2>
                        <p style="color: #666;">Masuk ke akun Anda</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger" style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                            @foreach ($errors->all() as $error)
                                {{ $error }}<br>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="username" style="display: block; margin-bottom: 5px; color: #333;">Username</label>
                            <input type="text" id="username" name="username" required 
                                   style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px;"
                                   value="{{ old('username') }}">
                        </div>

                        <div class="mb-3">
                            <label for="password" style="display: block; margin-bottom: 5px; color: #333;">Password</label>
                            <input type="password" id="password" name="password" required 
                                   style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px;">
                        </div>

                        <button type="submit" 
                                style="width: 100%; background: #2c3e50; color: white; padding: 12px; border: none; border-radius: 5px; font-size: 16px; font-weight: 500; cursor: pointer; margin-top: 10px;">
                            Login
                        </button>
                    </form>

                    
                </div>
            </div>
        </div>
    </div>
</section>
@endsection