<?php $error ??= null; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <?php require __DIR__ . '/layout.php'; ?>
</head>
<body class="login-body">
    <div class="login-box">
        <h2>🎓 Student Records</h2>
        <p class="login-subtitle">Please log in to continue</p>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="POST" action="index.php?action=login">
            <label>Username:</label>
            <input type="text" name="username">

            <label>Password:</label>
            <input type="password" name="password">

            <button type="submit">Log In</button>
        </form>
    </div>
</body>
</html>