<?php
require_once "auth.php";
require_once "db.php";

$userName = $_SESSION["user_name"];
$userEmail = $_SESSION["user_email"];

$status = isset($_GET["status"]) ? $_GET["status"] : "";
$message = isset($_GET["message"]) ? $_GET["message"] : "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Add Note - NoteFlow</title>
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
                        <h2 class="text-xl font-semibold">Add a New Note</h2>
                        <p class="text-xs text-slate-400">Create a note and attach a PDF if needed</p>
                    </div>
                    <a class="text-sm text-slate-300 hover:text-white" href="notes.php">View Notes</a>
                </div>
            </header>

            <div class="max-w-4xl mx-auto px-4 py-10">
                <?php if ($status === "success" && $message !== ""): ?>
                    <div class="mb-6 rounded-xl bg-emerald-500/10 border border-emerald-500/40 px-4 py-3 text-emerald-200">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php elseif ($status === "error" && $message !== ""): ?>
                    <div class="mb-6 rounded-xl bg-rose-500/10 border border-rose-500/40 px-4 py-3 text-rose-200">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <div class="glass-card-dark p-6">
                    <form id="note-form" action="add_note.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                        <input type="hidden" name="redirect" value="notes" />
                        <div>
                            <label class="block text-sm font-medium mb-1" for="title">Note Title</label>
                            <input class="w-full rounded-xl bg-slate-900/70 border border-slate-700 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500" type="text" name="title" id="title" placeholder="Eg: Study Plan" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1" for="description">Note Description</label>
                            <textarea class="w-full rounded-xl bg-slate-900/70 border border-slate-700 px-3 py-2 text-sm text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500" name="description" id="description" rows="6" placeholder="Write your note here..."></textarea>
                            <p class="mt-1 text-xs text-slate-400">Explain your note briefly. <span id="desc-count">0</span>/500</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1" for="pdf_file">Attach PDF (optional)</label>
                            <input class="w-full rounded-xl bg-slate-900/70 border border-slate-700 px-3 py-2 text-sm text-slate-100 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-800 file:px-3 file:py-2 file:text-slate-200" type="file" name="pdf_file" id="pdf_file" accept="application/pdf" />
                            <p class="mt-1 text-xs text-slate-400">Max file size: 20 MB. PDF only.</p>
                        </div>
                        <p id="form-error" class="text-sm text-rose-300"></p>
                        <button class="w-full rounded-xl bg-gradient-to-r from-blue-500 to-violet-500 text-white font-medium py-2 shadow hover:opacity-90 transition" type="submit">
                            Add Note
                        </button>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script src="script.js"></script>
</body>
</html>
