<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Ensure this file exists

include 'db.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['animal_id'], $_POST['action'])) {
    $animal_id = $_POST['animal_id'];
    $action = $_POST['action'];

    if ($action == 'rescue') {
        // Fetch user details before moving data
        $sql = "SELECT * FROM animals WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $animal_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $animal = $result->fetch_assoc();
        $stmt->close();

        if ($animal) {
            $user_email = $animal['email']; // Get user email from form submission

            // Move data to successful_rescues
            $sql_insert = "INSERT INTO successful_rescues (username, email, phone_number, injury_status, animal_address, category, status)
                           SELECT username, email, phone_number, injury_status, animal_address, category, status
                           FROM animals WHERE id = ?";
            $stmt = $conn->prepare($sql_insert);
            $stmt->bind_param("i", $animal_id);
            $stmt->execute();
            $stmt->close();

            // Delete from animals table
            $sql_delete = "DELETE FROM animals WHERE id = ?";
            $stmt = $conn->prepare($sql_delete);
            $stmt->bind_param("i", $animal_id);
            $stmt->execute();
            $stmt->close();

            // Send email notification to the user
            $mail = new PHPMailer(true);

            try {
                // SMTP Configuration
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com'; // Replace with your email provider
                $mail->SMTPAuth = true;
                $mail->Username = 'rescuestray03@gmail.com';  // Replace with your email
                $mail->Password = 'rescuestray03@12345';  // Replace with your email password or app password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                // Email Details
                $mail->setFrom('rescuestray03@gmail.com', 'FurrFinder');
                $mail->addAddress($user_email);
                $mail->Subject = "Animal Rescue Update - FurrFinder";
                $mail->Body = "Hello,\n\nGood news! The animal you reported has been successfully rescued. Thank you for helping us save lives!\n\n- FurrFinder Team";

                $mail->send();
                echo "Email sent successfully";
            } catch (Exception $e) {
                echo "Error sending email: {$mail->ErrorInfo}";
            }
        }
    }

    // Redirect back to NGO page
    header("Location: ngo.php");
    exit();
}
?>
