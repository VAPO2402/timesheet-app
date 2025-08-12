<?php
// views/login.php
include '../includes/db.php';
include '../includes/functions.php';
session_start();
if (isset($_SESSION['user_id'])) header('Location: ../index.php');
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <main>
        <h2>Login</h2>
        <form id="login-form">
            <label for="email">Email:</label>
            <input type="email" id="email" required>
            <label for="password">Password:</label>
            <input type="password" id="password" required>
            <button type="submit">Login</button>
            <div id="error" class="error"></div>
        </form>
        <p>No account? <a href="signup.php">Signup</a></p>
    </main>
    <script src="../js/app.js"></script>
    <script>
    document.getElementById('login-form').addEventListener('submit', async e => {
        e.preventDefault();
        const data = {
            email: document.getElementById('email').value,
            password: document.getElementById('password').value
        };
        try {
            await apiFetch('../api/auth.php?action=login', 'POST', data);
            window.location.href = '../index.php';
        } catch (err) {
            showError(err.message);
        }
    });
    </script>
</body>
</html>