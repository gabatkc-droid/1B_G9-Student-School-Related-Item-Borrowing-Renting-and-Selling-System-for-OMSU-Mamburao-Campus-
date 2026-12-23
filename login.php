<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.html");
    exit();
}

$email = trim($_POST["email"] ?? "");
$userPassword = $_POST["password"] ?? "";

if ($email === "" || $userPassword === "") {
    die("Please enter your email and password.");
}

$stmt = $conn->prepare(
    "SELECT id, fullname, email, phone, password
     FROM users
     WHERE email = ?
     LIMIT 1"
);

if (!$stmt) {
    die("SQL Error: " . $conn->error);
}

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 1) {

    $user = $result->fetch_assoc();

    if (password_verify($userPassword, $user["password"])) {

        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["fullname"] = $user["fullname"];
        $_SESSION["email"] = $user["email"];

        header("Location: homepage.html");
        exit();

    } else {
        die("Incorrect password.");
    }

} else {
    die("Email address not found.");
}

$stmt->close();
$conn->close();
?>