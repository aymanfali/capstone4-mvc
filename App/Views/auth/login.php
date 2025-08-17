<h1 class="text-xl font-bold">Login</h1>
<form method="POST" action="/capstone4-mvc/public/auth/login">
    <?php if (isset($_SESSION['error'])): ?>
        <div style="color:red;"> <?= $_SESSION['error'];
                                    unset($_SESSION['error']); ?> </div>
    <?php endif; ?>
    <label>Email:</label><br>
    <input type="email" name="email" required><br>
    <label>Password:</label><br>
    <input type="password" name="password" required><br>
    <button type="submit">Login</button>
</form>
