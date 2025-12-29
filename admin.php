<?php
session_start();
include 'db.php'; // Database connection
// include 'config/db.php';
include('config/db.php');



// Handle login logic
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['username'], $_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Simple hardcoded login for example purposes
    if ($username === 'admin' && $password === 'project123') {
        $_SESSION['loggedin'] = true;
    } else {
        $error = "Invalid credentials!";
    }
}

// Redirect to login page if not logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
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
        body {
    font-family: 'Arial', sans-serif;
    margin: 0;
    padding: 0;
    background: linear-gradient(to right, #e0eafc, #cfdef3);
}

.container {
    width: 80%;
    margin: auto;
    padding: 20px;
    background: white;
    border-radius: 10px;
    margin-top: 50px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

h1 {
    text-align: center;
    color: #333;
    font-size: 2.5em;
    margin-bottom: 20px;
}

.team {
    display: flex;
    justify-content: space-around;
    margin-bottom: 20px;
}

.team-member {
    text-align: center;
    background: #f9f9f9;
    border-radius: 10px;
    padding: 15px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s;
}

.team-member:hover {
    transform: scale(1.05);
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}

th, td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: center;
}

th {
    background-color: #4a90e2;
    color: white;
    font-weight: bold;
}

td {
    background-color: #f9f9f9;
}

td:hover {
    background-color: #f1f1f1;
}

button {
    padding: 10px 20px;
    background-color: #28a745;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s;
}

button:hover {
    background-color: #218838;
}

.error {
    color: red;
    font-weight: bold;
}

h2 {
    text-align: center;
    color: #333;
    margin: 20px 0;
}

.center {
    text-align: center;
}

div[style*="background: #FFC0CB"] {
    background: #FFC0CB;
    padding: 20px;
    border-radius: 10px;
    margin-top: 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}
        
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

// Fetch all rescue requests sorted by most recent
$sql = "SELECT * FROM animals ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Animal Rescue Project</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { width: 80%; margin: auto; padding: 20px; background: white; border-radius: 10px; margin-top: 50px; box-shadow: 0px 0px 10px #aaa; }
        h1 { text-align: center; }
        .team { display: flex; justify-content: space-around; margin-bottom: 20px; }
        .team-member { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background-color: #18255D; color: white; }
        button { padding: 10px 20px; background-color: #28a745; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #218838; }
    </style>
</head>
<body>
<div class="container">
    <h1>Admin Dashboard</h1>
    
    <center><h2>Our Team</h2></center>
    <div class="team">
        <div class="team-member"><h3>Pranjali Pawar</h3><p>Rescue Coordinator</p></div>
        <div class="team-member"><h3>Kajal Kadam</h3><p>NGO Coordinator</p></div>
        <div class="team-member"><h3>Sakshi Patil</h3><p>Database Manager</p></div>
    </div>

    <center><h2>User Information</h2></center>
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
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $injury_status = ($row['injury_status'] == 1) ? "High" : (($row['injury_status'] == 2) ? "Medium" : "Low");
                $category = ($row['category'] == 1) ? "Dog" : "Cat";
                $status_text = ($row['status'] == 1) ? "Injured" : (($row['status'] == 2) ? "Skin Disease" : "Accident");

                echo "<tr>
                        <td>{$row['username']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['phone_number']}</td>
                        <td>$injury_status</td>
                        <td>{$row['animal_address']}</td>
                        <td>$category</td>
                        <td>$status_text</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No data found</td></tr>";
        }
        ?>
    </table>
</div>


<center><h2>Contact Messages</h2></center>
    <table>
      <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Message</th>
        <th>Action</th>
      </tr>

      <?php
      $sqlMessages = "SELECT * FROM contact_messages ORDER BY id DESC";

    //   if (!$contactResult) {
    //     echo "Query Error: " . $conn->error;
    // }
    
      $contactResult = $conn->query($sqlMessages);

      if ($contactResult && $contactResult->num_rows > 0) {
          while ($row = $contactResult->fetch_assoc()) {
              echo "<tr>
                      <td>{$row['name']}</td>
                      <td>{$row['email']}</td>
                      <td>{$row['message']}</td>
                      <td>
                          <a href='delete_message.php?id={$row['id']}'>Delete</a> |
                          <a href='mailto:{$row['email']}'>Reply</a>
                      </td>
                    </tr>";
          }
      } else {
          echo "<tr><td colspan='4'>No messages found</td></tr>";
      }

     // $conn->close(); // Closing connection here
      ?>
    </table>
<center><h2>Pending Rescues</h2></center>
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
    $sql = "SELECT * FROM animals ORDER BY id DESC";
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
        echo "<tr><td colspan='7'>No pending rescues</td></tr>";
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
<center><h2>Ignored Rescue Reports</h2></center>
<div style="background: #FFC0CB; padding: 20px; border-radius: 10px; margin-top: 20px;">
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
