<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input data
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $date = $conn->real_escape_string($_POST['date']);
    $time = $conn->real_escape_string($_POST['time']);
    $guests = $conn->real_escape_string($_POST['guests']);
    $message = $conn->real_escape_string($_POST['message']);

    // Insert into database
    $sql = "INSERT INTO reservations (name, email, phone, reservation_date, reservation_time, guests, message)
            VALUES ('$name', '$email', '$phone', '$date', '$time', '$guests', '$message')";

    if ($conn->query($sql) === TRUE) {
        // Success: Redirect back with a success message (using a simple alert script for now or session)
        echo "<script>alert('Reservation successfully booked!'); window.location.href='../index.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
