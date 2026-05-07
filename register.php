<?php
session_start();
require_once "db.php";

if (isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = isset($_POST["name"]) ? trim($_POST["name"]) : "";
    $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
    $password = isset($_POST["password"]) ? trim($_POST["password"]) : "";
    $confirm = isset($_POST["confirm_password"]) ? trim($_POST["confirm_password"]) : "";

    if ($name === "" || $email === "" || $password === "" || $confirm === "") {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        $checkSql = "SELECT id FROM users WHERE email = ?";
        $checkStmt = mysqli_prepare($conn, $checkSql);
        mysqli_stmt_bind_param($checkStmt, "s", $email);
        mysqli_stmt_execute($checkStmt);
        $checkResult = mysqli_stmt_get_result($checkStmt);
        $existing = mysqli_fetch_assoc($checkResult);
        mysqli_stmt_close($checkStmt);

        if ($existing) {
            $error = "Email is already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insertSql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
            $insertStmt = mysqli_prepare($conn, $insertSql);
            mysqli_stmt_bind_param($insertStmt, "sss", $name, $email, $hash);

            if (mysqli_stmt_execute($insertStmt)) {
                mysqli_stmt_close($insertStmt);
                header("Location: login.php?status=success&message=Registration+successful.+Please+login");
                exit;
            }

            mysqli_stmt_close($insertStmt);
            $error = "Registration failed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Register - NoteFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css" />
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 flex items-center justify-center px-4">
    <div class="w-full max-w-md glass-card-dark p-6">
        <div class="text-center mb-6">
            <div class="mx-auto h-12 w-12 rounded-2xl bg-gradient-to-br from-blue-500 to-violet-500 shadow"></div>
            <h1 class="text-xl font-semibold mt-3">Create Account</h1>
            <p class="text-xs text-slate-400">Register to start saving notes</p>
        </div>

        <?php if ($error !== ""): ?>
            <div class="mb-4 rounded-xl bg-rose-500/10 border border-rose-500/40 px-4 py-2 text-rose-200 text-sm">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form id="register-form" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1" for="name">Full Name</label>
                <input class="w-full rounded-xl bg-slate-900/70 border border-slate-700 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500" type="text" name="name" id="name" placeholder="Your name" />
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" for="email">Email</label>
                <input class="w-full rounded-xl bg-slate-900/70 border border-slate-700 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500" type="email" name="email" id="email" placeholder="you@example.com" />
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" for="password">Password</label>
                <input class="w-full rounded-xl bg-slate-900/70 border border-slate-700 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500" type="password" name="password" id="password" placeholder="Min 6 characters" />
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" for="confirm_password">Confirm Password</label>
                <input class="w-full rounded-xl bg-slate-900/70 border border-slate-700 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500" type="password" name="confirm_password" id="confirm_password" placeholder="Re-enter password" />
            </div>
            <p id="register-error" class="text-sm text-rose-300"></p>
            <button class="w-full rounded-xl bg-gradient-to-r from-blue-500 to-violet-500 text-white font-medium py-2 shadow hover:opacity-90 transition" type="submit">
                Create Account
            </button>
        </form>

        <p class="text-xs text-center text-slate-400 mt-4">
            Already registered? <a class="text-blue-300 hover:text-blue-200" href="login.php">Login</a>
        </p>
    </div>

    <script src="script.js"></script>
</body>
</html>
