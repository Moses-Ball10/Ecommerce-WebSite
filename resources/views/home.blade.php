<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #c7d2fe 100%);
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* ===== Header ===== */
        .header {
            width: 100%;
            box-sizing: border-box;
            padding: 1rem 2.5rem;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(6px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #4f46e5;
        }

        .auth-links {
            display: flex;
            gap: 1rem;

        }

        .btn {
            padding: 0.5rem 1.2rem;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;

        }

        .login-btn {
            background: #4f46e5;
            color: white;
            border: 2px solid;

        }

        .login-btn:hover {
            background: white;
            border-color: #4f46e5;
            border: 2px solid;
            color: #4f46e5;
        }

        .register-btn {
            background: white;
            border-color: #4f46e5;
            border: 2px solid;
            color: #4f46e5;
        }

        .register-btn:hover {
            background: #4f46e5;
            color: white;
        }

        /* ===== Welcome Box ===== */
        .welcome-container {
            margin-top: 8rem;
            /* leave space for fixed header */
            background: #fff;
            padding: 3rem 2.5rem;
            border-radius: 1.5rem;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
            text-align: center;
            max-width: 400px;
        }

        .welcome-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #4f46e5;
            margin-bottom: 1rem;
        }

        .welcome-text {
            font-size: 1.2rem;
            color: #374151;
            margin-bottom: 2rem;
        }

        .welcome-btn {
            background: #4f46e5;
            color: #fff;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 2rem;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .welcome-btn:hover {
            background: #6366f1;
        }
    </style>
</head>


<body>
    <!-- Header -->
    <header class="header">
        <div class="logo">My Shop</div>
        <div class="auth-links">
            <a href="{{ route('login') }}" class="btn login-btn">Login</a>
            <a href="{{ route('register') }}" class="btn register-btn">Register</a>
        </div>
    </header>

    <!-- Welcome Section -->
    <div class="welcome-container">
        <div class="welcome-title">Welcome!</div>
        <div class="welcome-text">
            We're glad to have you here.<br>
            Explore our shop and discover amazing products.
        </div>
        <a href="{{ route('login') }}">
            <button class="welcome-btn">Start Shopping</button>
        </a>
    </div>



</html>