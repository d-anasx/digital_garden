<?php
session_start();
require_once "../config/db.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"]);
    $email    = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm  = $_POST["confirm"];

    //validation
    if (empty($username) || strlen($username) < 3) {
        $errors[] = "Username must be at least 3 characters";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address";
    }

    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }

    if ($password !== $confirm) {
        $errors[] = "Passwords do not match";
    }

    //Check if username or email already exists
    if (empty($errors)) {
        $sql = "SELECT id FROM users WHERE username = ? OR email = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $username, $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = "Username or email already exists";
        }
    }

    //Insert user
    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (username, email, password)
                VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sss", $username, $email, $hashed);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION["user_id"] = mysqli_insert_id($conn);
            $_SESSION["username"] = $username;
            $_SESSION["login_time"] = date("Y-m-d H:i:s");

            header("Location: dashboard.php");
            exit;
        } else {
            $errors[] = "Registration failed";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | Digital Garden</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-green-50">

<div class="bg-white w-full max-w-md p-8 rounded-xl shadow-lg">

    <h1 class="text-2xl font-bold text-center text-green-600 mb-6">
        🌱 Create Account
    </h1>

    <form method="POST" class="space-y-4">

        <div>
            <label class="block text-sm font-medium text-gray-700">
                Username
            </label>
            <input type="text" name="username" required
                   class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-400">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">
                Email
            </label>
            <input type="email" name="email" required
                   class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-400">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">
                Password
            </label>
            <input type="password" name="password" required
                   class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-400">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">
                Confirm Password
            </label>
            <input type="password" name="confirm" required
                   class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-400">
        </div>

        <?php if (!empty($errors)): ?>
            <div class="bg-red-100 text-red-600 p-3 rounded text-sm">
                <ul class="list-disc pl-5">
                    <?php foreach ($errors as $err): ?>
                        <li><?= $err ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <button type="submit"
                class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition">
            Register
        </button>
    </form>

    <p class="text-center text-sm text-gray-600 mt-4">
        Already have an account?
        <a href="login.php" class="text-green-600 hover:underline">
            Login
        </a>
    </p>
</div>

</body>
</html>
