<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            background-color: #1e2330;
            color: #fff;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        #particles-js {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 0;
        }

        .login-card {
            background-color: #141924;
            border-radius: 12px;
            padding: 3rem 2.5rem;
            width: 500px;
            max-width: 90%;
            position: relative;
            z-index: 2;
        }

        .login-card input {
            background-color: #1e2330;
            border: 1px solid #555;
            color: #fff;
            padding: 12px;
            font-size: 1rem;
        }

        .login-card input::placeholder {
            color: #aaa;
        }

        .login-card .btn {
            background-color: #f9a825;
            border: none;
            color: #141924;
            font-weight: 600;
            padding: 12px;
            font-size: 1.1rem;
        }

        .login-card a {
            color: #f9a825;
            text-decoration: none;
        }

        .login-card a:hover {
            text-decoration: underline;
        }

        .login-card .form-label {
            font-weight: 600;
            font-size: 1rem;
        }
    </style>

</head>

<body class="min-vh-100 d-flex align-items-center justify-content-center overflow-hidden">


    <div id="particles-js"></div>

    <div class="login-card shadow-lg text-center">
        <h4 class="mb-4">Sign in to continue</h4>
        <form class="pt-3" method="POST" id="Login-Form" action="javascript:void(0);">
            @csrf
            <div class="mb-3 text-start">
                <label class="form-label">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control"
                    placeholder="your@email.com" required>
                <small id="email_error" class="text-danger"></small>
            </div>
            <div class="mb-3 text-start">
                <label class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="********"
                    required>
                <small id="password_error" class="text-danger"></small>
            </div>
            <button type="submit" class="btn w-100 mb-3">Sign In →</button>
        </form>
        <p class="mt-2">Don't have an account?
            <a href="/Register">Create Account</a>

        </p>
        <p class="mt-2">
            <a href="/Forgot-password">Forgot Password?</a>
        </p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('request/Auth.js') }}"></script>

</body>

</html>
