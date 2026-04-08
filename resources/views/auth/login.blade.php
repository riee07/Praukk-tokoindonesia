<div>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        .login-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 350px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        h2 {
            margin-bottom: 5px;
        }

        p {
            color: #666;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .field {
            margin-bottom: 15px;
        }

        .field label {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .field input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .remember {
            margin-bottom: 15px;
            font-size: 13px;
        }

        .btn {
            width: 100%;
            padding: 10px;
            background: #22c55e;
            border: none;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn:hover {
            background: #16a34a;
        }

        .link {
            font-size: 13px;
            display: block;
            margin-top: 10px;
            text-align: center;
        }

        .link a {
            color: #22c55e;
            text-decoration: none;
        }

        .link a:hover {
            text-decoration: underline;
        }

        .error {
            font-size: 12px;
            color: red;
        }

        .status {
            background: #dcfce7;
            padding: 10px;
            border-radius: 5px;
            font-size: 13px;
            margin-bottom: 15px;
        }
    </style>

    <div class="login-container">
        <div class="login-box">

            <h2>Login</h2>
            <p>Masuk ke akun Anda</p>

            @if (session('status'))
                <div class="status">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                    <div class="error">{{ $errors->first('email') }}</div>
                </div>

                <div class="field">
                    <label>Password</label>
                    <input type="password" name="password" required>
                    <div class="error">{{ $errors->first('password') }}</div>
                </div>

                <div class="remember">
                    <input type="checkbox" name="remember"> Ingat saya
                </div>

                <button type="submit" class="btn">Masuk</button>
            </form>

            @if (Route::has('password.request'))
                <div class="link">
                    <a href="{{ route('password.request') }}">Lupa password?</a>
                </div>
            @endif

            @if (Route::has('register'))
                <div class="link">
                    Belum punya akun? 
                    <a href="{{ route('register') }}">Daftar</a>
                </div>
            @endif

        </div>
    </div>
</div>