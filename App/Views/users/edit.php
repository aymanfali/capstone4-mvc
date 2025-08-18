<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Edit User with id = <?= isset($user['id']) ? htmlspecialchars($user['id']) : '' ?></h1>
    <form method="POST" action="<?= \App\Core\DotEnv::env('APP_URL') ?>/users/update">
        <input type="hidden" name="id" value="<?= isset($user['id']) ? htmlspecialchars($user['id']) : '' ?>">
        <label for="">email</label>
        <input type="email" name="email" placeholder="Enter your email" value="<?= isset($user['email']) ? htmlspecialchars($user['email']) : '' ?>"><br>
        <label for="">password</label>
        <input type="password" name="password" placeholder="Enter new password (leave blank to keep current)"><br>
        <label for="">confirm password</label>
        <input type="password" name="confirm_password" placeholder="Confirm new password"><br>
        <input type="submit" value="Send">
    </form>
</body>

</html>
