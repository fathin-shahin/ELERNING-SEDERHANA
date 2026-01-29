<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>

    <!-- Panggil CSS kamu di sini -->
    <link rel="stylesheet" href="/css/style.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <div class="login-wrapper">
        <div class="login-card">

            <h2>Login Admin</h2>

            <form action="/login" method="POST">
                @csrf

                <label>Email</label>
                <input type="email" name="email" required>

                <label>Password</label>
                <input type="password" name="password" required>

                <button type="submit" class="login-btn">Login</button>
            </form>

        </div>
    </div>

</body>
</html>
