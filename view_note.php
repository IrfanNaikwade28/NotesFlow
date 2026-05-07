<?php
require_once "auth.php";
require_once "db.php";

$userId = $_SESSION["user_id"];
$userName = $_SESSION["user_name"];
$userEmail = $_SESSION["user_email"];

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

if ($id <= 0) {
    header("Location: notes.php?status=error&message=Invalid+note+ID");
    exit;
}

$sql = "SELECT id, title, description, created_at, pdf_path FROM notes WHERE id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $id, $userId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$note = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$note) {
    header("Location: notes.php?status=error&message=Note+not+found");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>View Note - NoteFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css" />
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <div class="min-h-screen flex">
        <aside class="hidden lg:flex w-72 flex-col border-r border-slate-800/60 bg-slate-950/40 backdrop-blur">
            <div class="p-6">
                <div class="flex items-center gap-3">
                    <div class="h-11 w-11 rounded-2xl bg-gradient-to-br from-blue-500 to-violet-500 shadow"></div>
                    <div>
                        <h1 class="text-lg font-semibold">NoteFlow</h1>
                        <p class="text-xs text-slate-400">Personal Notes System</p>
                    </div>
                </div>
            </div>
            <nav class="px-4 space-y-2">
                <a class="sidebar-link" href="index.php">Dashboard</a>
                <a class="sidebar-link" href="notes.php">Notes</a>
                <a class="sidebar-link" href="add_note_form.php">Add Note</a>
            </nav>
            <div class="mt-auto p-4">
                <div class="glass-card-dark p-4">
                    <p class="text-xs text-slate-400">Signed in as</p>
                    <p class="font-semibold"><?php echo htmlspecialchars($userName); ?></p>
                    <p class="text-xs text-slate-400 mb-3"><?php echo htmlspecialchars($userEmail); ?></p>
                    <a class="text-sm text-rose-300 hover:text-rose-200" href="logout.php">Logout</a>
                </div>
            </div>
        </aside>

        <main class="flex-1">
            <header class="sticky top-0 z-10 border-b border-slate-800/70 bg-slate-950/60 backdrop-blur">
                <div class="max-w-4xl mx-auto px-4 py-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-semibold">Note Details</h2>
                        <p class="text-xs text-slate-400">Full view of your note</p>
                    </div>
                    <a class="text-sm text-slate-300 hover:text-white" href="notes.php">Back to Notes</a>
                </div>
            </header>

            <div class="max-w-4xl mx-auto px-4 py-10 space-y-6">
                <div class="glass-card-dark p-6">
                    <h3 class="text-2xl font-semibold text-slate-100"><?php echo htmlspecialchars($note["title"]); ?></h3>
                    <p class="mt-4 text-sm text-slate-300 whitespace-pre-line"><?php echo htmlspecialchars($note["description"]); ?></p>
                    <p class="mt-4 text-xs text-slate-400">Created: <?php echo date("M d, Y", strtotime($note["created_at"])); ?></p>
                    <?php if (!empty($note["pdf_path"])): ?>
                        <div class="mt-6 rounded-xl border border-slate-700 overflow-hidden">
                            <embed src="<?php echo htmlspecialchars($note["pdf_path"]); ?>" type="application/pdf" class="w-full h-72" />
                        </div>
                        <a class="mt-2 inline-block text-xs text-blue-300 hover:text-blue-200" href="<?php echo htmlspecialchars($note["pdf_path"]); ?>" target="_blank" rel="noopener">Open PDF</a>
                    <?php endif; ?>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a class="rounded-xl bg-gradient-to-r from-blue-500 to-violet-500 text-white font-medium px-5 py-2 shadow hover:opacity-90 transition" href="edit_note.php?id=<?php echo $note["id"]; ?>&redirect=notes">Edit Note</a>
                    <a class="rounded-xl border border-slate-700 px-5 py-2 text-slate-300 hover:text-white delete-link" href="delete_note.php?id=<?php echo $note["id"]; ?>&redirect=notes">Delete Note</a>
                </div>
            </div>
        </main>
    </div>

    <script src="script.js"></script>
</body>
</html>
