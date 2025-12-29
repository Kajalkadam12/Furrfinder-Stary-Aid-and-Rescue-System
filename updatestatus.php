<?php
include 'db.php'; // Include database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'], $_POST['animal_id'])) {
    $action = $_POST['action'];
    $animal_id = intval($_POST['animal_id']); // Convert ID to integer to prevent errors

    if ($action === 'ignore') {
        // Move ignored records to ignored_reports table
        $moveQuery = "INSERT INTO ignored_reports (username, email, phone_number, injury_status, animal_address, category, status)
                      SELECT username, email, phone_number, injury_status, animal_address, category, 'Ignored'
                      FROM animals WHERE id = ?";

        // Prepare statement
        if ($stmt = $conn->prepare($moveQuery)) {
            $stmt->bind_param("i", $animal_id); // Bind the animal_id parameter
            if ($stmt->execute()) {
                echo "✅ Record moved to ignored_reports successfully.<br>";
            } else {
                echo "❌ ERROR moving record: " . $stmt->error . "<br>";
            }
            $stmt->close();
        } else {
            echo "❌ ERROR preparing statement: " . $conn->error . "<br>";
        }

        // Delete from animals table
        $deleteQuery = "DELETE FROM animals WHERE id = ?";
        if ($stmt = $conn->prepare($deleteQuery)) {
            $stmt->bind_param("i", $animal_id); // Bind the animal_id parameter
            if ($stmt->execute()) {
                echo "✅ Record deleted from animals table.<br>";
            } else {
                echo "❌ ERROR deleting record: " . $stmt->error . "<br>";
            }
            $stmt->close();
        } else {
            echo "❌ ERROR preparing delete statement: " . $conn->error . "<br>";
        }
    } else {
        echo "❌ Invalid action received.";
    }
} else {
    echo "❌ Invalid request. Check if form is sending correct data.";
}

$conn->close(); // Close the database connection
?>