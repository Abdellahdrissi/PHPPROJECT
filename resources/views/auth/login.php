
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="/css/auth.css">
</head>
<body>

<div class="box">
    <h2>Login</h2>

    <form method="POST" action="/login">
        <input type="hidden" name="_token" value="<?= csrf_token() ?>">

        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <button>Login</button>
    </form>

    <a href="/register">Create account</a>
</div>

</body>
</html>
