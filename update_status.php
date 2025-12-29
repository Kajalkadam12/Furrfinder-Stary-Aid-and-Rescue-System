<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['animal_id'], $_POST['action'])) {
    $animal_id = $_POST['animal_id'];
    $action = $_POST['action'];

    // Table names based on action
    $target_table = ($action === 'rescue') ? 'successful_rescues' : (($action === 'ignore') ? 'ignored_reports' : null);

    if ($target_table) {
        // Move data to the respective table
        $sql = "INSERT INTO $target_table (username, email, phone_number, injury_status, animal_address, category, status)
                SELECT username, email, phone_number, injury_status, animal_address, category, ? FROM animals WHERE id = ?";
        
        $stmt = $conn->prepare($sql);
        $status_value = ucfirst($action); // 'Rescue' or 'Ignored'
        $stmt->bind_param("si", $status_value, $animal_id);
        $stmt->execute();
        $stmt->close();

        // Delete from `animals` table
        $sql = "DELETE FROM animals WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $animal_id);
        $stmt->execute();
        $stmt->close();
    }

    // Redirect back to the NGO dashboard
    header("Location: ngo.php");
    exit();
}
?>
