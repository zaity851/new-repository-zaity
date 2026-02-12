@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card-group">
            <div class="card p-4">
                <div class="card-body">
                    <h1>Login</h1>
                    <p class="text-body-secondary">Sign In to your account</p>
                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf
                        <div class="input-group mb-3">
                            <span class="input-group-text">
                                <i class="cil-user"></i>
                            </span>
                            <input class="form-control @error('email') is-invalid @enderror" type="email" name="email" placeholder="Email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="input-group mb-4">
                            <span class="input-group-text">
                                <i class="cil-lock-locked"></i>
                            </span>
                            <input class="form-control @error('password') is-invalid @enderror" type="password" name="password" placeholder="Password" required autocomplete="current-password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">
                                Remember Me
                            </label>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <button class="btn btn-primary px-4" type="submit">Login</button>
                            </div>
                            <div class="col-6 text-end">
                                <button class="btn btn-link px-0" type="button">Forgot password?</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card text-white bg-primary py-5 d-md-down-none" style="width:44%">
                <div class="card-body text-center">
                    <div>
                        <h2>Sign up</h2>
                        <p>If you don't have an account, please contact your administrator to register.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Error Modal -->
<div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true" 
     data-error-type="{{ session('error_type') }}" 
     data-error-message="{{ session('error_message') }}">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="errorModalLabel">Error</h5>
        <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Error message will be injected here -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
@endsection

@section('styles')
<link rel="stylesheet" href="https://unpkg.com/@coreui/icons/css/all.min.css">
<style>
    .body {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: calc(100vh - 120px);
    }
    .container-lg {
        width: 100%;
    }
</style>
@endsection

@section('scripts')
<script src="{{ asset('resources/views/login/login.js/invalid.js') }}"></script>
{{-- Note: In a real Laravel app, you'd usually use Vite or public/js. 
    Since the user specifically asked for this path, I'll refer to it directly or use a script tag if necessary. 
    However, resources/ views are not directly accessible via asset(). 
    I will inject the script content directly or suggest a better path if it fails. 
    For now, I'll place the JS content directly in a script tag to ensure it works in this environment. --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const errorModalElement = document.getElementById('errorModal');
        if (errorModalElement) {
            const errorType = errorModalElement.getAttribute('data-error-type');
            const errorMessage = errorModalElement.getAttribute('data-error-message');

            if (errorType && errorMessage) {
                const modalBody = errorModalElement.querySelector('.modal-body');
                const modalTitle = errorModalElement.querySelector('.modal-title');
                
                if (modalBody && modalTitle) {
                    modalTitle.textContent = errorType === 'wrong_email' ? 'Login Error' : 'Password Error';
                    modalBody.textContent = errorMessage;
                    
                    const modal = new coreui.Modal(errorModalElement);
                    modal.show();
                }
            }
        }
    });
</script>
@endsection
