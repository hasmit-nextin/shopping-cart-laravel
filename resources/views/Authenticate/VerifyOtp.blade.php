<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Verify OTP</title>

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
.otp-card {
    background-color: #141924;
    border-radius: 12px;
    padding: 3rem 2.5rem;
    width: 500px;
    max-width: 90%;
    position: relative;
    z-index: 2;
}
.otp-inputs {
    display: flex;
    justify-content: space-between;
    gap: 10px;
}
.otp-inputs input {
    background-color: #1e2330;
    border: 1px solid #555;
    color: #fff;
    text-align: center;
    font-size: 1.5rem;
    padding: 12px 0;
    width: 50px;
    border-radius: 6px;
}
.otp-card .btn { 
    background-color: #f9a825; 
    border: none; 
    color: #141924; 
    font-weight: 600; 
    padding: 12px; 
    font-size: 1.1rem; 
    margin-top: 20px;
}
</style>
</head>

<body class="min-vh-100 d-flex align-items-center justify-content-center overflow-hidden">

<div id="particles-js"></div>

<div class="otp-card shadow-lg text-center">
    <h4 class="mb-4">Verify Your OTP</h4>
    <form id="Otp-Form" method="POST" action="javascript:void(0);">
        @csrf
        <input type="hidden" name="user_id" value="{{ $user_id }}">
        <div class="mb-3 text-center otp-inputs">
            <input type="text" maxlength="1" name="otp1" required>
            <input type="text" maxlength="1" name="otp2" required>
            <input type="text" maxlength="1" name="otp3" required>
            <input type="text" maxlength="1" name="otp4" required>
            <input type="text" maxlength="1" name="otp5" required>
            <input type="text" maxlength="1" name="otp6" required>
        </div>
        <small id="otp_error" class="text-danger"></small>
        <button type="submit" class="btn w-100">Verify →</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('request/Auth.js') }}"></script>



</body>
</html>
