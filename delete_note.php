<?php
require_once "auth.php";
require_once "db.php";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$userId = $_SESSION["user_id"];
$redirect = isset($_GET["redirect"]) ? $_GET["redirect"] : "dashboard";
$redirectMap = [
    "notes" => "notes.php",
    "dashboard" => "index.php"
];
$redirectTo = isset($redirectMap[$redirect]) ? $redirectMap[$redirect] : "index.php";

if ($id <= 0) {
    header("Location: " . $redirectTo . "?status=error&message=Invalid+note+ID");
    exit;
}

$pathSql = "SELECT pdf_path FROM notes WHERE id = ? AND user_id = ?";
$pathStmt = mysqli_prepare($conn, $pathSql);
mysqli_stmt_bind_param($pathStmt, "ii", $id, $userId);
mysqli_stmt_execute($pathStmt);
$pathResult = mysqli_stmt_get_result($pathStmt);
$note = mysqli_fetch_assoc($pathResult);
mysqli_stmt_close($pathStmt);

if (!$note) {
    header("Location: " . $redirectTo . "?status=error&message=Note+not+found");
    exit;
}

$sql = "DELETE FROM notes WHERE id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $id, $userId);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);

    if (!empty($note["pdf_path"])) {
        $filePath = __DIR__ . "/" . $note["pdf_path"];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    header("Location: " . $redirectTo . "?status=success&message=Note+deleted+successfully");
    exit;
}

mysqli_stmt_close($stmt);
header("Location: " . $redirectTo . "?status=error&message=Failed+to+delete+note");
exit;
?>
