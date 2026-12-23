<?php
require_once "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fullname = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($fullname === "" || $email === "" ||
        $phone === "" || $password === "") {

        $message = "Please complete all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Invalid email address.";

    } elseif (strlen($password) < 8) {

        $message = "Password must be at least 8 characters.";

    } else {

        $check = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $check->bind_param("s", $email);
        $check->execute();

        $existing = $check->get_result();

        if ($existing->num_rows > 0) {

            $message = "Email is already registered.";

        } else {

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $conn->prepare(
                "INSERT INTO users (fullname, email, phone, password)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssss",
                $fullname,
                $email,
                $phone,
                $hashedPassword
            );

            if ($stmt->execute()) {
                header("Location: login.html?registered=success");
                exit();
            } else {
                $message = "Registration failed.";
            }

            $stmt->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | CampusShare</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-blue-900 flex items-center justify-center p-5">

<div class="bg-white w-full max-w-md p-8 rounded-2xl shadow-xl">

    <h1 class="text-3xl font-bold text-blue-800 text-center mb-6">
        Create Account
    </h1>

    <?php if ($message !== ""): ?>
        <p class="text-red-600 text-center mb-4">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="register.php">

        <input type="text" name="fullname"
               placeholder="Full Name" required
               class="w-full border p-3 rounded-lg mb-4">

        <input type="email" name="email"
               placeholder="Email Address" required
               class="w-full border p-3 rounded-lg mb-4">

        <input type="text" name="phone"
               placeholder="Phone Number" required
               class="w-full border p-3 rounded-lg mb-4">

        <input type="password" name="password"
               placeholder="Password (at least 8 characters)"
               minlength="8" required
               class="w-full border p-3 rounded-lg mb-5">

        <button type="submit"
                class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold p-3 rounded-lg">
            Register
        </button>

    </form>

    <p class="text-center mt-5 text-gray-600">
        Already have an account?
        <a href="login.html" class="text-blue-700 font-bold">
            Login
        </a>
    </p>

</div>

</body>
</html>
