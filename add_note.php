<?php
require_once "auth.php";
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: add_note_form.php");
    exit;
}

$title = isset($_POST["title"]) ? trim($_POST["title"]) : "";
$description = isset($_POST["description"]) ? trim($_POST["description"]) : "";
$userId = $_SESSION["user_id"];
$pdfPath = null;
$maxPdfSize = 20 * 1024 * 1024;

$redirect = isset($_POST["redirect"]) ? $_POST["redirect"] : "notes";
$redirectMap = [
    "notes" => "notes.php",
    "dashboard" => "index.php",
    "add" => "add_note_form.php"
];
$redirectTo = isset($redirectMap[$redirect]) ? $redirectMap[$redirect] : "notes.php";

if ($title === "" || $description === "" || strlen($title) < 3) {
    header("Location: " . $redirectTo . "?status=error&message=Please+enter+a+title+(min+3+chars)+and+description");
    exit;
}

if (isset($_FILES["pdf_file"]) && $_FILES["pdf_file"]["error"] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES["pdf_file"]["error"] !== UPLOAD_ERR_OK) {
        header("Location: " . $redirectTo . "?status=error&message=Failed+to+upload+PDF");
        exit;
    }

    if ($_FILES["pdf_file"]["size"] > $maxPdfSize) {
        header("Location: " . $redirectTo . "?status=error&message=PDF+must+be+20MB+or+less");
        exit;
    }

    $originalName = $_FILES["pdf_file"]["name"];
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    if ($extension !== "pdf") {
        header("Location: " . $redirectTo . "?status=error&message=Only+PDF+files+are+allowed");
        exit;
    }

    $safeName = uniqid("note_", true) . ".pdf";
    $uploadDir = __DIR__ . "/uploads/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    if (!is_writable($uploadDir)) {
        header("Location: " . $redirectTo . "?status=error&message=Uploads+folder+is+not+writable");
        exit;
    }

    $targetPath = $uploadDir . $safeName;

    if (!move_uploaded_file($_FILES["pdf_file"]["tmp_name"], $targetPath)) {
        header("Location: " . $redirectTo . "?status=error&message=Failed+to+save+PDF");
        exit;
    }

    $pdfPath = "uploads/" . $safeName;
}

$sql = "INSERT INTO notes (user_id, title, description, pdf_path) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "isss", $userId, $title, $description, $pdfPath);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: " . $redirectTo . "?status=success&message=Note+added+successfully");
    exit;
}

mysqli_stmt_close($stmt);
header("Location: " . $redirectTo . "?status=error&message=Failed+to+add+note");
exit;
?>
