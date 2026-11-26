<?php
header("Content-Type: application/json");

$servername = "localhost";
$username = "root";  // Change this if needed
$password = "";  // Change this if needed
$database = "vehiclebookings";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    echo json_encode(["success" => false, "message" => "Database connection failed: " . mysqli_connect_error()]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    error_log("Received POST request");

    $full_name = isset($_POST['full_name']) ? mysqli_real_escape_string($conn, $_POST['full_name']) : "";
    $phone = isset($_POST['phone']) ? mysqli_real_escape_string($conn, $_POST['phone']) : "";
    $email = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : "";
    $message = isset($_POST['message']) ? mysqli_real_escape_string($conn, $_POST['message']) : "";

    error_log("Data Received: Name: $full_name, Phone: $phone, Email: $email, Message: $message");

    if (empty($full_name) || empty($phone) || empty($email) || empty($message)) {
        echo json_encode(["success" => false, "message" => "All fields are required."]);
        exit();
    }

    $sql = "INSERT INTO tms_contact (full_name, phone, email, message) VALUES ('$full_name', '$phone', '$email', '$message')";

    if (mysqli_query($conn, $sql)) {
        error_log("Data inserted successfully.");
        echo json_encode(["success" => true, "message" => "Your message has been sent successfully!"]);
    } else {
        error_log("Database Insert Error: " . mysqli_error($conn));
        echo json_encode(["success" => false, "message" => "Database insert failed: " . mysqli_error($conn)]);
    }
    exit();
}

// If request is not POST
error_log("Invalid request method.");
echo json_encode(["success" => false, "message" => "Invalid request."]);
exit();
?>
