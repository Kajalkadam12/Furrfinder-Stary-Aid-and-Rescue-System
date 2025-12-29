<?php
session_start(); // Start session to manage login state
include 'db.php'; // Include database connection

// Handle ignore action
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'ignore') {
    $animal_id = $_POST['animal_id'];
    
    // Move ignored rescue data to ignored_rescues table
    $sqlMove = "INSERT INTO ignored_rescues (username, email, phone_number, injury_status, animal_address, category, status)
                SELECT username, email, phone_number, injury_status, animal_address, category, status FROM animals WHERE id = ?";
    $stmtMove = $conn->prepare($sqlMove);
    $stmtMove->bind_param("i", $animal_id);
    $stmtMove->execute();
    
    // Remove ignored animal from main animals table
    $sqlDelete = "DELETE FROM animals WHERE id = ?";
    $stmtDelete = $conn->prepare($sqlDelete);
    $stmtDelete->bind_param("i", $animal_id);
    $stmtDelete->execute();
    
    header("Location: ngo.php"); // Redirect back
    exit();
}
?>

<!-- Display Ignored Reports at the end of both NGO and Admin Pages -->
<center><h2 style='color: red;'>Ignored Rescue Reports</h2></center>
<div style='background-color: #ffe6e6; padding: 15px; border-radius: 10px; box-shadow: 0px 0px 10px #ff0000; margin-top: 30px;'>
    <table style='width: 100%; border-collapse: collapse;'>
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
        $sqlIgnored = "SELECT * FROM ignored_rescues ORDER BY id DESC";
        $resultIgnored = $conn->query($sqlIgnored);

        if ($resultIgnored && $resultIgnored->num_rows > 0) {
            while ($row = $resultIgnored->fetch_assoc()) {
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
            echo "<tr><td colspan='7'>No ignored rescues</td></tr>";
        }
        ?>
    </table>
</div>
