<div>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        .register-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .register-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 360px;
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

        .error {
            font-size: 12px;
            color: red;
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
            text-align: center;
            margin-top: 15px;
            font-size: 13px;
        }

        .link a {
            color: #22c55e;
            text-decoration: none;
        }

        .link a:hover {
            text-decoration: underline;
        }
    </style>

    <div class="register-container">
        <div class="register-box">

            <h2>Register</h2>
            <p>Buat akun baru</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="field">
                    <label>Nama</label>
                    <input type="text" name="name" value="{{ old('name') }}" required>
                    <div class="error">{{ $errors->first('name') }}</div>
                </div>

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

                <div class="field">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required>
                    <div class="error">{{ $errors->first('password_confirmation') }}</div>
                </div>

                <div class="field">
                    <label for="role" class="block font-medium text-sm text-gray-700">Role</label>
                    <select name="role" id="role" class="border-gray-300 rounded-md shadow-sm w-full">
                        <option value="gudang" {{ old('role') == 'gudang' ? 'selected' : '' }}>Gudang</option>
                        <option value="gerai" {{ old('role') == 'gerai' ? 'selected' : '' }}>Gerai</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    @error('role')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn">Daftar</button>
            </form>

            <div class="link">
                Sudah punya akun? 
                <a href="{{ route('login') }}">Login</a>
            </div>

        </div>
    </div>
</div>