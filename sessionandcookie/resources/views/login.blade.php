@if (Cookie::has('user_cookie'))
    <script>
        window.location.href = '/dashboard';
    </script>
@endif


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #002b5c, #005b96);
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            background-color: #fff;
            padding: 40px 35px;
            border-radius: 14px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            width: 380px;
            text-align: center;
        }

        h2 {
            color: #002b5c;
            font-size: 26px;
            margin-bottom: 25px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0 18px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            transition: 0.3s;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #005b96;
            box-shadow: 0 0 6px rgba(0, 91, 150, 0.5);
            outline: none;
        }

        button {
            width: 100%;
            background-color: #002b5c;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background-color: #004b8d;
        }

        .error {
            color: #d9534f;
            background-color: #f8d7da;
            border: 1px solid #f5c2c7;
            border-radius: 8px;
            padding: 10px;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .footer {
            margin-top: 20px;
            font-size: 13px;
            color: #888;
        }
    </style>
</head>

<body>

    <div class="login-box">
        <h2>Login Perpustakaan</h2>

        @if ($errors->any())
            <div class="error">{{ $errors->first('login') }}</div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Masuk</button>
        </form>

        <div class="footer">
            © {{ date('Y') }} Perpustakaan Unpad
        </div>
    </div>

</body>

</html>
