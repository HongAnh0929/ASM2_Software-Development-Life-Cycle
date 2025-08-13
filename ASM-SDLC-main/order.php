<?php
session_start();
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST['fullname']);
    $phone    = trim($_POST['phone']);
    $email    = trim($_POST['email']);
    $service  = trim($_POST['service']);
    $doctor   = trim($_POST['doctor']);
    $date     = trim($_POST['date']);
    $time     = trim($_POST['time']);
    $note     = trim($_POST['note']);

    if (empty($fullname) || empty($phone) || empty($service) || empty($doctor) || empty($date) || empty($time)) {
        echo "<script>alert('Please fill in mandatory information.'); history.back();</script>";
        exit();
    }
    $sql = "INSERT INTO appointments (fullname, phone, email, service, doctor, date, time, note)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssssssss",
            $fullname, $phone, $email, $service, $doctor, $date, $time, $note);
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('Successful examination schedule!'); window.location.href = 'index.php';</script>";
        } else {
            echo "<script>alert('Error when scheduling. Please try again.'); history.back();</script>";
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('Database connection error.'); history.back();</script>";
    }
    mysqli_close($conn);
} else {
    echo "Invalid access.";
}
?>

