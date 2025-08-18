<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Create new user</h1>
    <form method="POST" action="<?= \App\Core\DotEnv::env('APP_URL') ?>/users">
        <label for="">email</label>
        <input type="email" name="email" id="" placeholder="Enter your email"><br>
        <label for="">password</label>
        <input type="password" name="password" id="" placeholder="Enter your password"><br>
        <label for="">confirm password</label>
        <input type="password" name="confirm_password" id="" placeholder="Confirm your password"><br>
        <input type="submit" value="Send">
    </form>
</body>

</html>
