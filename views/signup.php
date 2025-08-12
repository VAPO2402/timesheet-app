<?php
// views/signup.php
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
        <h2>Signup</h2>
        <form id="signup-form">
            <label for="name">Name:</label>
            <input type="text" id="name" required>
            <label for="email">Email:</label>
            <input type="email" id="email" required>
            <label for="password">Password:</label>
            <input type="password" id="password" required>
            <label for="role">Role:</label>
            <select id="role">
                <option value="employee">Employee</option>
                <option value="manager">Manager</option>
            </select>
            <button type="submit">Signup</button>
            <div id="error" class="error"></div>
        </form>
        <p>Have account? <a href="login.php">Login</a></p>
    </main>
    <script src="../js/app.js"></script>
    <script>
    document.getElementById('signup-form').addEventListener('submit', async e => {
        e.preventDefault();
        const data = {
            name: document.getElementById('name').value,
            email: document.getElementById('email').value,
            password: document.getElementById('password').value,
            role: document.getElementById('role').value
        };
        try {
            await apiFetch('../api/auth.php?action=signup', 'POST', data);
            window.location.href = 'login.php';
        } catch (err) {
            showError(err.message);
        }
    });
    </script>
</body>
</html>