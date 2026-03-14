@extends('layouts.app')

@section('title', 'Login - TMS TRAX')

@section('styles')
<style>
    html, body {
        height: 100%;
        overflow: hidden;
    }

    .login-page {
        width: 100%;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: linear-gradient(to top right, #061E4A 0%, #082D6E 40%, #0A3A8C 100%);
        position: relative;
        overflow: hidden;
    }

    /* Subtle glow accents */
    .bg-glow {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        opacity: 0.15;
    }

    .bg-glow-1 {
        width: 400px;
        height: 400px;
        background: var(--primary-blue);
        top: -10%;
        right: -5%;
    }

    .bg-glow-2 {
        width: 300px;
        height: 300px;
        background: var(--primary-red);
        bottom: -8%;
        left: -3%;
        opacity: 0.1;
    }

    /* ── Diagonal red groove (right side) ───────────────────────────────── */

    /* Surco rojo — capa inferior al azul */
    .bg-diagonal-step {
        position: absolute;
        right: 12%;
        top: -20%;
        width: 7%;
        height: 140%;
        background: #8B0000;
        transform: skewX(-16deg);
        pointer-events: none;
        overflow: hidden;
    }

    /* Sombra en borde izquierdo — el azul proyecta profundidad al bajar al surco */
    .bg-diagonal-step::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        width: 45%;
        height: 100%;
        background: linear-gradient(to right, rgba(0,0,0,0.65) 0%, transparent 100%);
    }

    /* Floating particles */
    .particle {
        position: absolute;
        background: rgba(255,255,255,0.04);
        border-radius: 50%;
        animation: particleFloat linear infinite;
    }

    .particle:nth-child(3) { width: 6px; height: 6px; left: 10%; animation-duration: 18s; animation-delay: 0s; }
    .particle:nth-child(4) { width: 4px; height: 4px; left: 25%; animation-duration: 22s; animation-delay: 2s; }
    .particle:nth-child(5) { width: 8px; height: 8px; left: 40%; animation-duration: 16s; animation-delay: 4s; }
    .particle:nth-child(6) { width: 5px; height: 5px; left: 55%; animation-duration: 20s; animation-delay: 1s; }
    .particle:nth-child(7) { width: 3px; height: 3px; left: 70%; animation-duration: 24s; animation-delay: 3s; }
    .particle:nth-child(8) { width: 7px; height: 7px; left: 85%; animation-duration: 17s; animation-delay: 5s; }
    .particle:nth-child(9) { width: 4px; height: 4px; left: 50%; animation-duration: 19s; animation-delay: 6s; }
    .particle:nth-child(10) { width: 6px; height: 6px; left: 15%; animation-duration: 21s; animation-delay: 7s; }

    @keyframes particleFloat {
        0% { bottom: -5%; opacity: 0; }
        10% { opacity: 1; }
        90% { opacity: 1; }
        100% { bottom: 105%; opacity: 0; }
    }

    /* Grid lines overlay */
    .grid-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image:
            linear-gradient(rgba(255,255,255,0.015) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,0.015) 1px, transparent 1px);
        background-size: 60px 60px;
        pointer-events: none;
    }

    .login-box {
        background: #FFFFFF;
        border-radius: 12px;
        box-shadow: 0 8px 40px rgba(0,0,0,0.2);
        width: 100%;
        max-width: 400px;
        padding: 2.5rem 2rem 2rem;
        text-align: center;
        position: relative;
        z-index: 1;
        animation: cardEntry 0.5s ease-out;
    }

    @keyframes cardEntry {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    .login-box .logo-img {
        width: 180px;
        height: auto;
        margin-bottom: 0.4rem;
    }

    .login-box .system-name {
        font-size: 0.65rem;
        font-weight: 500;
        letter-spacing: 3px;
        color: var(--text-secondary);
        text-transform: uppercase;
        margin-bottom: 1.75rem;
    }

    .login-box .divider {
        width: 40px;
        height: 3px;
        background: var(--primary-red);
        margin: 0 auto 1.5rem;
        border-radius: 2px;
    }

    .form-group {
        margin-bottom: 0.9rem;
        text-align: left;
    }

    .form-group label {
        display: block;
        font-size: 0.72rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.3rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .input-wrapper {
        position: relative;
    }

    .input-wrapper i.input-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-secondary);
        font-size: 0.85rem;
        transition: color 0.2s;
    }

    .input-wrapper input {
        width: 100%;
        padding: 0.6rem 0.75rem 0.6rem 2.4rem;
        border: 2px solid var(--border-color);
        border-radius: 8px;
        font-size: 0.88rem;
        font-family: 'Inter', sans-serif;
        transition: border-color 0.2s, box-shadow 0.2s;
        background: #FAFAFA;
        outline: none;
    }

    .input-wrapper input:focus {
        border-color: var(--primary-blue);
        box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.1);
        background: #fff;
    }

    .input-wrapper input:focus + i.input-icon,
    .input-wrapper input:focus ~ i.input-icon {
        color: var(--primary-blue);
    }

    .input-wrapper input.is-invalid {
        border-color: var(--error-text);
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
    }

    .input-wrapper input.is-invalid + i.input-icon,
    .input-wrapper input.is-invalid ~ i.input-icon {
        color: var(--error-text);
    }

    .input-wrapper .toggle-password {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
        color: var(--text-secondary);
        font-size: 0.9rem;
        padding: 4px;
        transition: color 0.2s;
    }

    .input-wrapper .toggle-password:hover {
        color: var(--primary-blue);
    }

    .input-wrapper input[type="password"],
    .input-wrapper input.password-field {
        padding-right: 2.5rem;
    }

    .error-message {
        display: flex;
        align-items: center;
        gap: 0.3rem;
        margin-top: 0.25rem;
        font-size: 0.75rem;
        color: var(--error-text);
        animation: shake 0.4s ease-in-out;
    }

    .error-message i {
        font-size: 0.68rem;
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }

    .btn-login {
        width: 100%;
        padding: 0.65rem;
        border: none;
        border-radius: 8px;
        font-size: 0.92rem;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        cursor: pointer;
        background: var(--primary-blue-dark);
        color: #fff;
        transition: transform 0.15s, box-shadow 0.15s, background 0.2s;
        margin-top: 0.35rem;
        letter-spacing: 0.5px;
    }

    .btn-login:hover {
        background: var(--primary-blue);
        transform: translateY(-1px);
        box-shadow: 0 4px 15px rgba(13, 71, 161, 0.3);
    }

    .btn-login:active {
        transform: translateY(0);
    }

    .login-footer {
        text-align: center;
        margin-top: 1.25rem;
        font-size: 0.68rem;
        color: var(--text-secondary);
    }

    /* Responsive */
    @media (max-width: 480px) {
        .login-box {
            margin: 1rem;
            padding: 2rem 1.5rem 1.5rem;
        }

        .login-box .logo-img {
            width: 150px;
        }
    }

    @media (max-height: 580px) {
        .login-box {
            padding: 1.5rem 1.5rem 1.25rem;
        }

        .login-box .system-name {
            margin-bottom: 1rem;
        }

        .login-box .divider {
            margin-bottom: 1rem;
        }

        .form-group {
            margin-bottom: 0.6rem;
        }
    }
</style>
@endsection

@section('content')
<div class="login-page">
    <div class="bg-glow bg-glow-1"></div>
    <div class="bg-glow bg-glow-2"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="bg-diagonal-step"></div>
    <div class="grid-overlay"></div>
    <div class="login-box">
        <img src="{{ asset('images/TMS logos-01.png') }}" alt="TMS" class="logo-img">
        <div class="system-name">TMS TRAX</div>
        <div class="divider"></div>

        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf

            <div class="form-group">
                <label for="username">Username</label>
                <div class="input-wrapper">
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        placeholder="Enter your username"
                        class="{{ $errors->has('username') ? 'is-invalid' : '' }}"
                        autofocus
                        required
                    >
                    <i class="fa-solid fa-user input-icon"></i>
                </div>
                @error('username')
                    <div class="error-message">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        class="password-field {{ $errors->has('password') ? 'is-invalid' : '' }}"
                        required
                    >
                    <i class="fa-solid fa-lock input-icon"></i>
                    <button type="button" class="toggle-password" onclick="togglePassword()" aria-label="Toggle password visibility">
                        <i class="fa-solid fa-eye" id="toggleIcon"></i>
                    </button>
                </div>
                @error('password')
                    <div class="error-message">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn-login">
                Sign In
            </button>
        </form>

        <div class="login-footer">
            TMS TRAX &copy; {{ date('Y') }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }
</script>
@endpush
