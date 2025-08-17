<h1 class="text-xl font-bold">Register</h1>
<form method="POST" action="/capstone4-mvc/public/auth/register">

    <?php if (isset($_SESSION['error'])): ?>
        <div style="color:red;"> <?= $_SESSION['error'];
                                    unset($_SESSION['error']); ?> </div>
    <?php endif; ?>
    <?php if (isset($_SESSION['success'])): ?>
        <div style="color:green;"> <?= $_SESSION['success'];
                                    unset($_SESSION['success']); ?> </div>
    <?php endif; ?>
    <label>Email:</label><br>
    <input type="email" name="email" required><br>
    <label>Password:</label><br>
    <input type="password" name="password" required><br>
    <label>Confirm Password:</label><br>
    <input type="password" name="confirm_password" required><br>
    <button type="submit">Register</button>
</form>
