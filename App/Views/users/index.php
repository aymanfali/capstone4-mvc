<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <ul>
        <li><a href="<?= \App\Core\DotEnv::env('APP_URL') ?>/home">Home</a></li>
        <li>Users</li>
    </ul>
    <form method="GET" action="/capstone4-mvc/public/users">
        <input type="text" name="search" placeholder="Search by email">
        <input type="submit" value="Search">
    </form>
    <p>Here is your Users:</p>
    <a href='/capstone4-mvc/public/users/create'>Create</a>
    <a href='/capstone4-mvc/public/auth/logout' style='margin-left:20px;'>Logout</a>
    <a href='/capstone4-mvc/public/auth/login' style='margin-left:20px;'>Login</a>
    <a href='/capstone4-mvc/public/auth/register' style='margin-left:20px;'>Register</a>
    <table>
        <thead>
            <th>id</th>
            <th>email</th>
            <th>actions</th>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo $user['email']; ?></td>
                    <td><a href="/capstone4-mvc/public/users/edit?id=<?php echo $user['id']; ?>">Edit</a></td>
                    <td>
                        <form method="POST" action="/capstone4-mvc/public/users/delete" style="display:inline;">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']) ?>">
                            <input type="submit" value="Delete">
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>
