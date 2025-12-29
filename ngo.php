<?php
session_start(); // Start session to manage login state
include 'db.php'; // Include database connection

// Handle login logic
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['username'], $_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Hardcoded credentials (Consider using a database for admin authentication)
    if ($username === 'admin' && $password === 'ngo123') {
        session_regenerate_id(true);
        $_SESSION['loggedin'] = true; // Set session for successful login
    } else {
        $error = "Invalid credentials!";
    }
}

// Redirect user to login form if they are not logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ngo admin Login</title>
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
    <?php
    exit(); // Stop further rendering if not logged in
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: ngo.php");
    exit();
}

// Fetch all rescue requests sorted by most recent
$sql = "SELECT * FROM animals ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NGO Rescue Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { width: 80%; margin: auto; padding: 20px; background: white; border-radius: 10px; margin-top: 50px; box-shadow: 0px 0px 10px #aaa; }
        h1 { text-align: center; }
        .logout-btn { float: right; padding: 10px; background: red; color: white; border: none; cursor: pointer; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: center; border: 1px solid #ddd; }
        th { background-color: #18255D; color: white; }
        .actions button { padding: 8px 12px; border: none; cursor: pointer; border-radius: 5px; }
        .rescue { background-color: green; color: white; }
        .wait { background-color: orange; color: white; }
        .ignore { background-color: red; color: white; }
        .actions button:hover { opacity: 0.8; }
    </style>
</head>
<body>
<div class="container">
    <h1>NGO Rescue Dashboard <button class="logout-btn" onclick="window.location.href='ngo.php?logout=true'">Logout</button></h1>
    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone No</th>
            <th>Injury Status</th>
            <th>Address</th>
            <th>Category</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $injury_status = ($row['injury_status'] == 1) ? "High" : (($row['injury_status'] == 2) ? "Medium" : "Low");
                $category = ($row['category'] == 1) ? "Dog" : "Cat";
                $status_text = ($row['status'] == 1) ? "Injured" : (($row['status'] == 2) ? "Rescued" : (($row['status'] == 3) ? "Waiting" : "Ignored"));

                echo "<tr>
                        <td>{$row['username']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['phone_number']}</td>
                        <td>$injury_status</td>
                        <td>{$row['animal_address']}</td>
                        <td>$category</td>
                        <td>$status_text</td>
                        <td class='actions'>
                            <form action='update_status.php' method='POST'>
                                <input type='hidden' name='animal_id' value='{$row['id']}'>
                                <button type='submit' name='action' value='rescue' class='rescue'>Rescue</button>
                                <button type='submit' name='action' value='wait' class='wait'>Wait</button>
                                <button type='submit' name='action' value='ignore' class='ignore'>Ignore </button>
                            </form>
                        </td>
                    </tr>";
            }
        } else {
            echo "<tr><td colspan='8'>No rescue requests available</td></tr>";
        }
        ?>
    </table>

    <center><h2>Successful Rescues</h2></center>
<table>
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Phone No</th>
        <th>Injury Status</th>
        <th>Address</th>
        <th>Category</th>
        <th>Status</th>
    </tr>
    <?php
    $sql = "SELECT * FROM successful_rescues ORDER BY id DESC";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['username']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['phone_number']}</td>
                    <td>{$row['injury_status']}</td>
                    <td>{$row['animal_address']}</td>
                    <td>{$row['category']}</td>
                    <td>Rescued</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='7'>No successful rescues yet</td></tr>";
    }
    ?>
</table>
</div>

<center><h2>Ignored Rescue Reports</h2></center>
<div style="background: #FFD1D1; padding: 20px; border-radius: 10px; margin-top: 20px;">
    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone No</th>
            <th>Injury Status</th>
            <th>Address</th>
            <th>Category</th>
            <th>Status</th>
        </tr>
        <?php
       $sql = "SELECT * FROM ignored_reports ORDER BY id DESC";
       $result = $conn->query($sql);
       

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['username']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['phone_number']}</td>
                        <td>{$row['injury_status']}</td>
                        <td>{$row['animal_address']}</td>
                        <td>{$row['category']}</td>
                        <td>{$row['status']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No ignored reports</td></tr>";
        }
        ?>
    </table>
</div>



</body>
</html>




<?php
$conn->close();
?>   