<x-guest-layout>
    <style>
        body {
            background-color: #f0f2f5; /* A light gray background */
        }
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center; /* Center the container */
        }
        .login-container {
            display: flex;
            width: 100%;
            max-width: 960px; /* Max width for the container */
            box-shadow: 0 20px 50px rgba(0,0,0,0.15);
            border-radius: 20px;
            overflow: hidden; /* To keep the border radius */
        }
        .login-info {
            background: linear-gradient(45deg, #6f42c1, #fd7e14);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 50px;
        }
        .login-info h1 {
            font-weight: 700;
            font-size: 3.5rem;
            margin-bottom: 15px;
        }
        .login-form-container {
            padding: 50px;
            background-color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .login-form {
            width: 100%;
            max-width: 400px;
            margin: 0 auto; /* Center the form in the column */
        }
        .password-toggle {
            position: absolute;
            top: 70%;
            right: 15px;
            transform: translateY(-50%);
            cursor: pointer;
        }
    </style>

    <div class="container login-wrapper">
        <div class="login-container">
            <div class="col-lg-6 d-none d-lg-flex login-info">
                <h1>Kripskuyy</h1>
                <p>Selamat datang kembali</p>
            </div>
            <div class="col-lg-6 login-form-container">
                <div class="login-form">
                    <h2 class="text-center mb-4">Login Akun</h2>
                    <!-- Session Status -->
                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Email Address -->
                        <div class="mb-3">
                            <label for="email" class="form-label">{{ __('Email') }}</label>
                            <input id="email" class="form-control" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- Password -->
                        <div class="mb-3 position-relative">
                            <label for="password" class="form-label">{{ __('Password') }}</label>
                            <input id="password" class="form-control" type="password" name="password" required autocomplete="current-password" />
                            <i class="bi bi-eye-slash password-toggle" id="togglePassword"></i>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <!-- Remember Me -->
                        <div class="mb-3 form-check d-flex justify-content-between">
                            <div>
                                <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                                <label for="remember_me" class="form-check-label">{{ __('Ingat saya') }}</label>
                            </div>
                            @if (Route::has('password.request'))
                                <a class="text-sm text-decoration-none" href="{{ route('password.request') }}">
                                    {{ __('Lupa password?') }}
                                </a>
                            @endif
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                {{ __('Log in') }}
                            </button>
                        </div>

                        <div class="text-center mt-4">
                            <p class="text-muted">Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none">Daftar sekarang</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function (e) {
            // toggle the type attribute
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            // toggle the eye / eye-slash icon
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });
    </script>
</x-guest-layout>
