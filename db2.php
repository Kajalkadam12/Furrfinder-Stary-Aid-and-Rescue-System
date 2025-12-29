include 'db.php';
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
