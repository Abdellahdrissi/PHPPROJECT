<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
    <link rel="stylesheet" href="/css/auth.css">
</head>
<body>

<div class="box">
    <h2>Sign Up</h2>

    <form method="POST" action="/register">
        <input type="hidden" name="_token" value="<?= csrf_token() ?>">

        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <button>Register</button>
    </form>

    <a href="/login">Already have account?</a>
</div>

</body>
</html>
