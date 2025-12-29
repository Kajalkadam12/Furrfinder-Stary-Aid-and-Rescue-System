<!-- 
<?php 
include 'db.php'; // Include database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $username = $_POST['username'];
    $email = $_POST['Email'];
    $phone_number = $_POST['PhoneNumber'];
    $injury_status = $_POST['Injury_Status'];
    $animal_address = $_POST['Address'];
    $category = $_POST['Category'];
    $status = $_POST['Status'];

    // Prepare SQL query to insert data into database
    $sql = "INSERT INTO animals (username, email, phone_number, injury_status, animal_address, category, status) 
            VALUES ('$username', '$email', '$phone_number', '$injury_status', '$animal_address', '$category', '$status')";

    if ($conn->query($sql) === TRUE) {
        // Redirect to msg.html after successful submission
        header("Location: msg.html");
        exit(); // Ensure script stops executing after redirection
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Close database connection
    $conn->close();
}
?>
 -->
 <?php 
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['Email'];
    $phone_number = $_POST['PhoneNumber'];
    $injury_status = $_POST['Injury_Status'];
    $animal_address = $_POST['Address'];
    $category = $_POST['Category'];
    $status = $_POST['Status'];

    $sql = "INSERT INTO animals (username, email, phone_number, injury_status, animal_address, category, status) 
            VALUES ('$username', '$email', '$phone_number', '$injury_status', '$animal_address', '$category', '$status')";

    if (mysqli_query($conn, $sql)) {
        header("Location: msg.html");
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    $conn->close();
}
?>
