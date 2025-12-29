<?php
session_start();
include 'db.php'; // Include database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['animal_id'], $_POST['action'])) {
    $animal_id = $_POST['animal_id'];
    $action = $_POST['action'];

    // Update the status in the database based on the action
    if ($action === 'rescue') {
        $status = 2; // Assuming 2 means rescued
        $sql = "UPDATE animals SET status = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $status, $animal_id);
        $stmt->execute();

        // Fetch user details to send email
        $sql = "SELECT username, email FROM animals WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $animal_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        // Send email notification
        $to = $user['email'];
        $subject = "Successful Rescue Notification";
        $message = "Dear " . $user['username'] . ",\n\nThank you for reporting the rescue request. We are pleased to inform you that the animal has been successfully rescued.\n\nBest regards,\nYour NGO Team";
        $headers = "From: no-reply@yourngo.org"; // Change to your NGO's email

        if (mail($to, $subject, $message, $headers)) {
            // Email sent successfully
        } else {
            // Handle email sending failure
        }
    } elseif ($action === 'wait') {
        $status = 3; // Assuming 3 means waiting
        $sql = "UPDATE animals SET status = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $status, $animal_id);
        $stmt->execute();
    } elseif ($action === 'ignore') {
        $status = 4; // Assuming 4 means ignored
        $sql = "UPDATE animals SET status = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $status, $animal_id);
        $stmt->execute();
    }

    // Redirect back to the dashboard
    header("Location: ngo.php");
    exit();
}

$conn->close();
?>