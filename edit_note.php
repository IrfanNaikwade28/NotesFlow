<?php
require_once "auth.php";
require_once "db.php";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$userId = $_SESSION["user_id"];
$maxPdfSize = 20 * 1024 * 1024;

if ($id <= 0) {
    header("Location: index.php?status=error&message=Invalid+note+ID");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = isset($_POST["title"]) ? trim($_POST["title"]) : "";
    $description = isset($_POST["description"]) ? trim($_POST["description"]) : "";
    $pdfPath = null;

    if ($title === "" || $description === "" || strlen($title) < 3) {
        header("Location: edit_note.php?id=" . $id . "&status=error&message=Please+enter+a+valid+title+and+description");
        exit;
    }

    $existingSql = "SELECT pdf_path FROM notes WHERE id = ? AND user_id = ?";
    $existingStmt = mysqli_prepare($conn, $existingSql);
    mysqli_stmt_bind_param($existingStmt, "ii", $id, $userId);
    mysqli_stmt_execute($existingStmt);
    $existingResult = mysqli_stmt_get_result($existingStmt);
    $existingNote = mysqli_fetch_assoc($existingResult);
    mysqli_stmt_close($existingStmt);

    if (!$existingNote) {
        header("Location: index.php?status=error&message=Note+not+found");
        exit;
    }

    $pdfPath = $existingNote["pdf_path"];

    if (isset($_FILES["pdf_file"]) && $_FILES["pdf_file"]["error"] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES["pdf_file"]["error"] !== UPLOAD_ERR_OK) {
            header("Location: edit_note.php?id=" . $id . "&status=error&message=Failed+to+upload+PDF");
            exit;
        }

        if ($_FILES["pdf_file"]["size"] > $maxPdfSize) {
            header("Location: edit_note.php?id=" . $id . "&status=error&message=PDF+must+be+20MB+or+less");
            exit;
        }

        $originalName = $_FILES["pdf_file"]["name"];
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if ($extension !== "pdf") {
            header("Location: edit_note.php?id=" . $id . "&status=error&message=Only+PDF+files+are+allowed");
            exit;
        }

        $safeName = uniqid("note_", true) . ".pdf";
        $uploadDir = __DIR__ . "/uploads/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if (!is_writable($uploadDir)) {
            header("Location: edit_note.php?id=" . $id . "&status=error&message=Uploads+folder+is+not+writable");
            exit;
        }

        $targetPath = $uploadDir . $safeName;

        if (!move_uploaded_file($_FILES["pdf_file"]["tmp_name"], $targetPath)) {
            header("Location: edit_note.php?id=" . $id . "&status=error&message=Failed+to+save+PDF");
            exit;
        }

        if ($pdfPath) {
            $oldPath = __DIR__ . "/" . $pdfPath;
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }

        $pdfPath = "uploads/" . $safeName;
    }

    $sql = "UPDATE notes SET title = ?, description = ?, pdf_path = ? WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssii", $title, $description, $pdfPath, $id, $userId);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: notes.php?status=success&message=Note+updated+successfully");
        exit;
    }

    mysqli_stmt_close($stmt);
    header("Location: edit_note.php?id=" . $id . "&status=error&message=Failed+to+update+note");
    exit;
}

$sql = "SELECT id, title, description, pdf_path FROM notes WHERE id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $id, $userId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$note = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$note) {
    header("Location: index.php?status=error&message=Note+not+found");
    exit;
}

$status = isset($_GET["status"]) ? $_GET["status"] : "";
$message = isset($_GET["message"]) ? $_GET["message"] : "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit Note - NoteFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css" />
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <header class="sticky top-0 z-10 border-b border-slate-800/70 bg-slate-950/70 backdrop-blur">
        <div class="max-w-4xl mx-auto px-4 py-4 flex items-center justify-between">
            <div>
                <h1 class="text-xl font-semibold">Edit Note</h1>
                <p class="text-xs text-slate-400">Update your note details</p>
            </div>
            <a class="text-sm text-slate-300 hover:text-white" href="notes.php">Back</a>
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-4 py-10">
        <?php if ($status === "error" && $message !== ""): ?>
            <div class="mb-6 rounded-xl bg-rose-500/10 border border-rose-500/40 px-4 py-3 text-rose-200">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <div class="glass-card-dark p-6">
            <form action="edit_note.php?id=<?php echo $note["id"]; ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1" for="title">Note Title</label>
                    <input class="w-full rounded-xl bg-slate-900/70 border border-slate-700 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500" type="text" name="title" id="title" value="<?php echo htmlspecialchars($note["title"]); ?>" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1" for="description">Note Description</label>
                    <textarea class="w-full rounded-xl bg-slate-900/70 border border-slate-700 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500" name="description" id="description" rows="6"><?php echo htmlspecialchars($note["description"]); ?></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1" for="pdf_file">PDF Attachment (optional)</label>
                    <input class="w-full rounded-xl bg-slate-900/70 border border-slate-700 px-3 py-2 text-sm text-slate-100 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-800 file:px-3 file:py-2 file:text-slate-200" type="file" name="pdf_file" id="pdf_file" accept="application/pdf" />
                    <p class="mt-1 text-xs text-slate-400">Max file size: 20 MB. PDF only.</p>
                </div>
                <?php if (!empty($note["pdf_path"])): ?>
                    <div class="rounded-xl border border-slate-700 overflow-hidden">
                        <embed src="<?php echo htmlspecialchars($note["pdf_path"]); ?>" type="application/pdf" class="w-full h-64" />
                    </div>
                <?php endif; ?>
                <div class="flex gap-3">
                    <button class="rounded-xl bg-gradient-to-r from-blue-500 to-violet-500 text-white font-medium px-5 py-2 shadow hover:opacity-90 transition" type="submit">
                        Update Note
                    </button>
                    <a class="rounded-xl border border-slate-700 px-5 py-2 text-slate-300 hover:text-white" href="index.php">Cancel</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
