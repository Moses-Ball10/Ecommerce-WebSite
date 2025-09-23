<x-guest-layout>
    <div class="register-container">
        <h2 class="register-title">Create an Account</h2>
        <p class="register-subtitle">Join us and start shopping today!</p>

        <form method="POST" action="{{ route('register') }}" class="register-form">
            @csrf

            <!-- Name -->
            <div class="form-group">
                <x-input-label for="name" :value="__('Name')" />
                <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus
                    autocomplete="name" class="input" />
                <x-input-error :messages="$errors->get('name')" class="error" />
            </div>

            <!-- Email Address -->
            <div class="form-group">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" type="email" name="email" :value="old('email')" required
                    autocomplete="username" class="input" />
                <x-input-error :messages="$errors->get('email')" class="error" />
            </div>

            <!-- Password -->
            <div class="form-group">
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" type="password" name="password" required autocomplete="new-password"
                    class="input" />
                <x-input-error :messages="$errors->get('password')" class="error" />
            </div>

            <!-- Confirm Password -->
            <div class="form-group">
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                <x-text-input id="password_confirmation" type="password" name="password_confirmation" required
                    autocomplete="new-password" class="input" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="error" />
            </div>

            <!-- Actions -->
            <div class="actions">
                <a class="login-link" href="{{ route('login') }}">
                    {{ __('Already registered?') }}
                </a>

                <button type="submit" class="register-btn">
                    {{ __('Register') }}
                </button>
            </div>
        </form>
    </div>

    <style>
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #c7d2fe 100%);
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-container {
            background: #fff;
            padding: 3rem 2.5rem;
            border-radius: 1.5rem;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.15);
            width: 100%;
            max-width: 420px;
            text-align: center;
        }

        .register-title {
            font-size: 2rem;
            font-weight: bold;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }

        .register-subtitle {
            font-size: 1rem;
            color: #64748b;
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
            text-align: left;
        }

        .input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 0.75rem;
            font-size: 1rem;
        }

        .input:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.3);
        }

        .error {
            font-size: 0.85rem;
            color: #dc2626;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .login-link {
            font-size: 0.9rem;
            color: #4b5563;
            text-decoration: underline;
            transition: color 0.3s;
        }

        .login-link:hover {
            color: #111827;
        }

        .register-btn {
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            font-weight: 600;
            border: none;
            border-radius: 0.75rem;
            background: #4f46e5;
            color: #fff;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .register-btn:hover {
            background: #4338ca;
        }
    </style>
</x-guest-layout>