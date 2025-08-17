<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="POST" action="/capstone4-mvc/public/users/update">
        <input type="hidden" name="id" value="<?= isset($user['id']) ? htmlspecialchars($user['id']) : '' ?>">
    <input type="email" name="email" placeholder="Enter your email" value="<?= isset($user['email']) ? htmlspecialchars($user['email']) : '' ?>"><br>
    <input type="password" name="password" placeholder="Enter new password (leave blank to keep current)"><br>
    <input type="password" name="confirm_password" placeholder="Confirm new password"><br>
    <input type="submit" value="Send">
    </form>
</body>

</html>
