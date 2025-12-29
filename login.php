<?php
session_start(); // Start the session to manage login state

// Check if the form is submitted for login
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['username'], $_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Validate credentials (hardcoded for example purposes)
    if ($username === 'admin' && $password === 'ngo123') {
        $_SESSION['loggedin'] = true; // Set session for successful login
        header("Location: ngo.php"); // Redirect to dashboard
        exit();
    } else {
        $error = "Invalid credentials!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; }
        .container { width: 30%; margin: auto; padding: 20px; background: white; border-radius: 10px; margin-top: 50px; box-shadow: 0px 0px 10px #aaa; text-align: center; }
        h1 { margin-bottom: 20px; }
        input, button { padding: 10px; margin: 10px; width: 90%; }
        .error { color: red; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Admin Login</h1>
        <?php if (isset($error)) { echo "<p class='error'>$error</p>"; } ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
