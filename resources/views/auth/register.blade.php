<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PAWS Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Styles -->
    <style>
        body {
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            align-items: center;
        }

        .register-section {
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
    <div class="row justify-content-center register-section overflow-hidden">
        <!-- Register Form Column -->
        <div class="col-md-6 p-5">
            <h3 class="mb-4 text-center text-primary">📝 Create Staff Account</h3>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input id="name" type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
                    @error('name') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    @error('email') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password" name="password" class="form-control" required>
                    @error('password') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Sign Up</button>
            </form>
        </div>

        <!-- Logo / Login Prompt Column -->
        <div class="col-md-6 p-5 logo-section">
<a href="{{ url('/') }}">
    <img src="{{ asset('images/paws-logo.jpg') }}" alt="PAWS Logo" style="cursor: pointer;">
</a>

            <p class="text-muted">Already have an account?</p>
            <a href="{{ route('login') }}" class="btn btn-outline-primary">Sign In</a>
        </div>
    </div>
</div>

</body>
</html>
