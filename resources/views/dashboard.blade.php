<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="card shadow-lg p-4">
        <h2 class="mb-3">Welcome, {{ Auth::user()->name }}</h2>
        <p>You are logged in!</p>
       <form method="POST" action="/Logout">

            @csrf
            <button class="btn btn-danger">Logout</button>
        </form>
    </div>
</body>
</html>
