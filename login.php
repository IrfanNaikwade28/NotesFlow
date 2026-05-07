<?php
session_start();
require_once "db.php";

if (isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$status = isset($_GET["status"]) ? $_GET["status"] : "";
$message = isset($_GET["message"]) ? $_GET["message"] : "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
    $password = isset($_POST["password"]) ? trim($_POST["password"]) : "";

    if ($email === "" || $password === "") {
        $error = "Email and password are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        $sql = "SELECT id, name, email, password FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($user && password_verify($password, $user["password"])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["user_email"] = $user["email"];
            header("Location: index.php");
            exit;
        }

        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - NoteFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css" />
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 flex items-center justify-center px-4">
    <div class="w-full max-w-md glass-card-dark p-6">
        <div class="text-center mb-6">
            <div class="mx-auto h-12 w-12 rounded-2xl bg-gradient-to-br from-blue-500 to-violet-500 shadow"></div>
            <h1 class="text-xl font-semibold mt-3">Welcome Back</h1>
            <p class="text-xs text-slate-400">Login to manage your notes</p>
        </div>

        <?php if ($status === "success" && $message !== ""): ?>
            <div class="mb-4 rounded-xl bg-emerald-500/10 border border-emerald-500/40 px-4 py-2 text-emerald-200 text-sm">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <?php if ($error !== ""): ?>
            <div class="mb-4 rounded-xl bg-rose-500/10 border border-rose-500/40 px-4 py-2 text-rose-200 text-sm">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form id="login-form" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1" for="email">Email</label>
                <input class="w-full rounded-xl bg-slate-900/70 border border-slate-700 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500" type="email" name="email" id="email" placeholder="you@example.com" />
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" for="password">Password</label>
                <input class="w-full rounded-xl bg-slate-900/70 border border-slate-700 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500" type="password" name="password" id="password" placeholder="Enter password" />
            </div>
            <p id="login-error" class="text-sm text-rose-300"></p>
            <button class="w-full rounded-xl bg-gradient-to-r from-blue-500 to-violet-500 text-white font-medium py-2 shadow hover:opacity-90 transition" type="submit">
                Login
            </button>
        </form>

        <p class="text-xs text-center text-slate-400 mt-4">
            New user? <a class="text-blue-300 hover:text-blue-200" href="register.php">Create an account</a>
        </p>
    </div>

    <script src="script.js"></script>
</body>
</html>
