<?php
require_once "auth.php";
require_once "db.php";

$userId = $_SESSION["user_id"];
$userName = $_SESSION["user_name"];
$userEmail = $_SESSION["user_email"];

$search = isset($_GET["search"]) ? trim($_GET["search"]) : "";
$status = isset($_GET["status"]) ? $_GET["status"] : "";
$message = isset($_GET["message"]) ? $_GET["message"] : "";

$notes = [];

if ($search !== "") {
    $sql = "SELECT id, title, description, created_at, pdf_path FROM notes WHERE user_id = ? AND (title LIKE ? OR description LIKE ?) ORDER BY created_at DESC";
    $stmt = mysqli_prepare($conn, $sql);
    $like = "%" . $search . "%";
    mysqli_stmt_bind_param($stmt, "iss", $userId, $like, $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $sql = "SELECT id, title, description, created_at, pdf_path FROM notes WHERE user_id = ? ORDER BY created_at DESC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
}

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $notes[] = $row;
    }
}

mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Notes - NoteFlow</title>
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
                <div class="max-w-6xl mx-auto px-4 py-4 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h2 class="text-xl font-semibold">All Notes</h2>
                        <p class="text-xs text-slate-400">Search, view, and manage your notes</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <a class="text-sm text-slate-300 hover:text-white" href="add_note_form.php">Add Note</a>
                        <a class="text-sm text-slate-300 hover:text-white" href="logout.php">Logout</a>
                    </div>
                </div>
            </header>

            <div class="max-w-6xl mx-auto px-4 py-8 space-y-6">
                <?php if ($status === "success" && $message !== ""): ?>
                    <div class="rounded-xl bg-emerald-500/10 border border-emerald-500/40 px-4 py-3 text-emerald-200">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php elseif ($status === "error" && $message !== ""): ?>
                    <div class="rounded-xl bg-rose-500/10 border border-rose-500/40 px-4 py-3 text-rose-200">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <section class="glass-card-dark p-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold">Notes Library</h3>
                            <p class="text-xs text-slate-400">Use the search bar to filter notes</p>
                        </div>
                        <form method="GET" class="w-full md:w-80">
                            <input class="w-full rounded-xl bg-slate-900/70 border border-slate-700 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500" type="text" name="search" placeholder="Search notes..." value="<?php echo htmlspecialchars($search); ?>" />
                        </form>
                    </div>
                </section>

                <?php if (count($notes) === 0): ?>
                    <div class="glass-card-dark p-10 text-center text-slate-400">
                        <p class="text-lg font-medium">No notes available</p>
                        <p class="text-sm">Add a note to get started.</p>
                    </div>
                <?php else: ?>
                    <div class="grid sm:grid-cols-2 gap-6">
                        <?php foreach ($notes as $note): ?>
                            <div class="note-card-dark p-5">
                                <div>
                                    <h4 class="text-lg font-semibold text-slate-100">
                                        <?php echo htmlspecialchars($note["title"]); ?>
                                    </h4>
                                    <p class="mt-2 text-sm text-slate-300">
                                        <?php echo nl2br(htmlspecialchars($note["description"])); ?>
                                    </p>
                                    <?php if (!empty($note["pdf_path"])): ?>
                                        <div class="mt-3 rounded-xl border border-slate-700 overflow-hidden">
                                            <embed src="<?php echo htmlspecialchars($note["pdf_path"]); ?>" type="application/pdf" class="w-full h-52" />
                                        </div>
                                        <a class="mt-2 inline-block text-xs text-blue-300 hover:text-blue-200" href="<?php echo htmlspecialchars($note["pdf_path"]); ?>" target="_blank" rel="noopener">Open PDF</a>
                                    <?php endif; ?>
                                </div>
                                <div class="mt-4 flex items-center justify-between text-xs text-slate-400">
                                    <span><?php echo date("M d, Y", strtotime($note["created_at"])); ?></span>
                                    <div class="flex gap-3">
                                        <a class="text-slate-300 hover:text-white" href="view_note.php?id=<?php echo $note["id"]; ?>">View</a>
                                        <a class="text-blue-300 hover:text-blue-200" href="edit_note.php?id=<?php echo $note["id"]; ?>&redirect=notes">Edit</a>
                                        <a class="text-rose-300 hover:text-rose-200 delete-link" href="delete_note.php?id=<?php echo $note["id"]; ?>&redirect=notes">Delete</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script src="script.js"></script>
</body>
</html>
