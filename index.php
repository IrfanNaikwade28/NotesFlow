<?php
require_once "auth.php";
require_once "db.php";

$userId = $_SESSION["user_id"];
$userName = $_SESSION["user_name"];
$userEmail = $_SESSION["user_email"];

$status = isset($_GET["status"]) ? $_GET["status"] : "";
$message = isset($_GET["message"]) ? $_GET["message"] : "";

$recentNotes = [];
$recentSql = "SELECT id, title, description, created_at FROM notes WHERE user_id = ? ORDER BY created_at DESC LIMIT 4";
$recentStmt = mysqli_prepare($conn, $recentSql);
mysqli_stmt_bind_param($recentStmt, "i", $userId);
mysqli_stmt_execute($recentStmt);
$recentResult = mysqli_stmt_get_result($recentStmt);

if ($recentResult) {
    while ($row = mysqli_fetch_assoc($recentResult)) {
        $recentNotes[] = $row;
    }
}

mysqli_stmt_close($recentStmt);

$totalNotes = 0;
$latestDate = "No notes yet";
$displayCount = count($recentNotes);

$statsSql = "SELECT COUNT(*) AS total, MAX(created_at) AS latest FROM notes WHERE user_id = ?";
$statsStmt = mysqli_prepare($conn, $statsSql);
mysqli_stmt_bind_param($statsStmt, "i", $userId);
mysqli_stmt_execute($statsStmt);
$statsResult = mysqli_stmt_get_result($statsStmt);

if ($statsRow = mysqli_fetch_assoc($statsResult)) {
    $totalNotes = (int)$statsRow["total"];
    if ($statsRow["latest"]) {
        $latestDate = date("M d, Y", strtotime($statsRow["latest"]));
    }
}

mysqli_stmt_close($statsStmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>NoteFlow - Personal Notes Management System</title>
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
                        <h2 class="text-xl font-semibold">Welcome, <?php echo htmlspecialchars($userName); ?></h2>
                        <p class="text-xs text-slate-400">Manage your notes in a clean dashboard</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <a class="text-sm text-slate-300 hover:text-white" href="logout.php">Logout</a>
                    </div>
                </div>
            </header>

            <div class="max-w-6xl mx-auto px-4 py-8 space-y-8">
                <?php if ($status === "success" && $message !== ""): ?>
                    <div class="rounded-xl bg-emerald-500/10 border border-emerald-500/40 px-4 py-3 text-emerald-200">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php elseif ($status === "error" && $message !== ""): ?>
                    <div class="rounded-xl bg-rose-500/10 border border-rose-500/40 px-4 py-3 text-rose-200">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <section class="grid gap-4 md:grid-cols-3">
                    <div class="glass-card-dark p-5">
                        <p class="text-xs text-slate-400">Total Notes</p>
                        <p class="text-2xl font-semibold mt-2"><?php echo $totalNotes; ?></p>
                    </div>
                    <div class="glass-card-dark p-5">
                        <p class="text-xs text-slate-400">Latest Note</p>
                        <p class="text-2xl font-semibold mt-2"><?php echo $latestDate; ?></p>
                    </div>
                    <div class="glass-card-dark p-5">
                        <p class="text-xs text-slate-400">Displayed</p>
                        <p class="text-2xl font-semibold mt-2"><?php echo $displayCount; ?></p>
                    </div>
                </section>

                <section class="glass-card-dark p-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold">Quick Actions</h3>
                            <p class="text-xs text-slate-400">Jump to the most common tasks</p>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <a class="rounded-xl bg-gradient-to-r from-blue-500 to-violet-500 text-white font-medium px-4 py-2 shadow hover:opacity-90 transition" href="add_note_form.php">Add Note</a>
                            <a class="rounded-xl border border-slate-700 px-4 py-2 text-slate-300 hover:text-white" href="notes.php">View Notes</a>
                        </div>
                    </div>
                </section>

                <section class="glass-card-dark p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold">Recent Notes</h3>
                            <p class="text-xs text-slate-400">Latest notes from your library</p>
                        </div>
                        <a class="text-sm text-slate-300 hover:text-white" href="notes.php">See all</a>
                    </div>

                    <?php if (count($recentNotes) === 0): ?>
                        <div class="mt-6 text-center text-slate-400">
                            <p class="text-lg font-medium">No notes yet</p>
                            <p class="text-sm">Create your first note to see it here.</p>
                        </div>
                    <?php else: ?>
                        <div class="mt-6 grid sm:grid-cols-2 gap-6">
                            <?php foreach ($recentNotes as $note): ?>
                                <div class="note-card-dark p-5">
                                    <h4 class="text-lg font-semibold text-slate-100">
                                        <?php echo htmlspecialchars($note["title"]); ?>
                                    </h4>
                                    <p class="mt-2 text-sm text-slate-300">
                                        <?php echo nl2br(htmlspecialchars(substr($note["description"], 0, 120))); ?>
                                    </p>
                                    <div class="mt-4 flex items-center justify-between text-xs text-slate-400">
                                        <span><?php echo date("M d, Y", strtotime($note["created_at"])); ?></span>
                                        <a class="text-slate-300 hover:text-white" href="view_note.php?id=<?php echo $note["id"]; ?>">View</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>
            </div>
        </main>
    </div>

    <script src="script.js"></script>
</body>
</html>
