<x-guest-layout>
    <style>
        body {
            background-color: #f0f2f5; /* A light gray background */
        }
        .register-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center; /* Center the container */
        }
        .register-container {
            display: flex;
            width: 100%;
            max-width: 960px; /* Max width for the container */
            box-shadow: 0 20px 50px rgba(0,0,0,0.15);
            border-radius: 20px;
            overflow: hidden; /* To keep the border radius */
        }
        .register-info {
            background: linear-gradient(45deg, #6f42c1, #fd7e14);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 50px;
        }
        .register-info h1 {
            font-weight: 700;
            font-size: 3.5rem;
            margin-bottom: 15px;
        }
        .register-form-container {
            padding: 50px;
            background-color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow-y: auto; /* Add scroll for smaller screens */
        }
        .register-form {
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

    <div class="container register-wrapper">
        <div class="register-container">
            <div class="col-lg-6 d-none d-lg-flex register-info">
                <h1>Kripskuyy</h1>
                <p>Bergabunglah dengan kami dan nikmati kelezatan tiada tara.</p>
            </div>
            <div class="col-lg-6 register-form-container">
                <div class="register-form">
                    <h2 class="text-center mb-4">Buat Akun Baru</h2>
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <!-- Name -->
                        <div class="mb-3">
                            <label for="name" class="form-label">{{ __('Nama') }}</label>
                            <input id="name" class="form-control" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Email Address -->
                        <div class="mb-3">
                            <label for="email" class="form-label">{{ __('Email') }}</label>
                            <input id="email" class="form-control" type="email" name="email" :value="old('email')" required autocomplete="username" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- Password -->
                        <div class="mb-3 position-relative">
                            <label for="password" class="form-label">{{ __('Password') }}</label>
                            <input id="password" class="form-control" type="password" name="password" required autocomplete="new-password" />
                            <i class="bi bi-eye-slash password-toggle" id="togglePassword"></i>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-3 position-relative">
                            <label for="password_confirmation" class="form-label">{{ __('Konfirmasi Password') }}</label>
                            <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required autocomplete="new-password" />
                            <i class="bi bi-eye-slash password-toggle" id="togglePasswordConfirmation"></i>
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                {{ __('Daftar') }}
                            </button>
                        </div>

                        <div class="text-center mt-4">
                            <p class="text-muted">Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none">Login di sini</a></p>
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

        const togglePasswordConfirmation = document.querySelector('#togglePasswordConfirmation');
        const passwordConfirmation = document.querySelector('#password_confirmation');

        togglePasswordConfirmation.addEventListener('click', function (e) {
            // toggle the type attribute
            const type = passwordConfirmation.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordConfirmation.setAttribute('type', type);
            // toggle the eye / eye-slash icon
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });
    </script>
</x-guest-layout>
