<!DOCTYPE html>
<html>
<head>
    <title>Login Parkir</title>

    <!-- PENTING: pakai path absolute -->
    <link rel="stylesheet" href="/parkir/assets/style.css">

</head>

<body class="login-modern">

<div class="login-card">
    <h2>Login Parkir</h2>

    <form method="POST" action="proses_login.php">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>


        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>