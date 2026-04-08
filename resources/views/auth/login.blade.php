<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PAWS Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Style -->
    <style>
        body {
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            align-items: center;
        }

        .login-section {
            min-height: 500px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .logo-section {
            background-color: #ffffff;
            border-left: 1px solid #dee2e6;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            border-radius: 0 10px 10px 0;
        }

        .logo-section img {
            max-height: 150px;
            margin-bottom: 20px;
        }

        .form-control, .btn {
            border-radius: 8px;
        }

        .btn-primary {
            background-color: #1a73e8;
            border: none;
        }

        .btn-outline-primary {
            border-color: #1a73e8;
            color: #1a73e8;
        }

        .btn-outline-primary:hover {
            background-color: #1a73e8;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center login-section overflow-hidden">
        <!-- Login Form Column -->
        <div class="col-md-6 p-5">
            <h3 class="mb-4 text-center text-primary">🔐 Staff Login</h3>

            <!-- Session Status -->
            @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
@if ($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
@endif




            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" type="email" name="email" class="form-control" required autofocus value="{{ old('email') }}">
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password" name="password" class="form-control" required>
                    @error('password') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember_me">
                    <label class="form-check-label" for="remember_me">Remember me</label>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    @if (Route::has('password.request'))
                        <a class="small text-muted" href="{{ route('password.request') }}">Forgot password?</a>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary w-100">Log In</button>
            </form>
        </div>

        <!-- Logo / Sign Up Column -->
        <div class="col-md-6 p-5 logo-section">
<a href="{{ url('/') }}">
    <img src="{{ asset('images/paws-logo.jpg') }}" alt="PAWS Logo" style="cursor: pointer;">
</a>



            <p class="text-muted">Don't have an account?</p>
            <a href="{{ route('register') }}" class="btn btn-outline-primary">Sign Up</a>
        </div>
    </div>
</div>

</body>
</html>
