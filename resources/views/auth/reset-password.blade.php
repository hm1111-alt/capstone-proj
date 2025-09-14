<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CLSU Motor Pool | Reset Password</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}"> <!-- optional -->

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(120deg, #fff 45%, #006400 55%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .reset-container {
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .reset-container img {
            width: 120px;
            margin-bottom: 20px;
        }

        .reset-container h2 {
            color: #006400;
            margin-bottom: 20px;
        }

        .reset-container label {
            display: block;
            text-align: left;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }

        .reset-container input[type="email"],
        .reset-container input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        .reset-container input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #006400;
            color: #fff;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .reset-container input[type="submit"]:hover {
            background-color: #004d00;
        }

        .status {
            color: green;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .error {
            color: red;
            margin-bottom: 10px;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="reset-container">
        <!-- CLSU Logo -->
        <img src="{{ asset('images/logo2.png') }}" alt="Motor Pool Logo">

        <h2>Reset Your Password</h2>

        <!-- Session Status -->
        @if (session('status'))
            <div class="status">{{ session('status') }}</div>
        @endif

        <!-- Reset Password Form -->
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label>New Password</label>
                <input type="password" name="password" required>
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation" required>
            </div>

            <input type="submit" value="Reset Password">
        </form>
    </div>
</body>
</html>
