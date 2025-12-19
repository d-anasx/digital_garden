<?php
require_once "../auth/session.php";
require_once "../config/db.php";

$user_id = $_SESSION["user_id"];

// filtres
$theme_id   = $_GET["theme_id"] ?? "";
$importance = $_GET["importance"] ?? "";
$keyword    = $_GET["keyword"] ?? "";

// get themes for filter
$themes = mysqli_query($conn, "SELECT id, name FROM themes WHERE user_id = $user_id");

// query notes
$sql = "SELECT n.*, t.name AS theme_name
        FROM notes n
        JOIN themes t ON t.id = n.theme_id
        WHERE n.user_id = ?";

$params = [];
$types = "i";
$params[] = $user_id;

if ($theme_id) {
    $sql .= " AND n.theme_id = ?";
    $types .= "i";
    $params[] = $theme_id;
}

if ($importance) {
    $sql .= " AND n.importance = ?";
    $types .= "i";
    $params[] = $importance;
}

if ($keyword) {
    $sql .= " AND (n.title LIKE ? OR n.content LIKE ?)";
    $types .= "ss";
    $params[] = "%$keyword%";
    $params[] = "%$keyword%";
}

$sql .= " ORDER BY n.created_at DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$notes = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Notes</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-green-50 min-h-screen p-8">

<div class="max-w-5xl mx-auto">

<h1 class="text-3xl font-bold text-green-600 mb-6">🍃 My Notes</h1>

<!-- filters -->
<form method="GET" class="bg-white p-4 rounded-xl shadow mb-6 grid md:grid-cols-4 gap-4">

    <select name="theme_id" class="border rounded px-3 py-2">
        <option value="">All Themes</option>
        <?php while ($t = mysqli_fetch_assoc($themes)): ?>
            <option value="<?= $t["id"] ?>" <?= $theme_id == $t["id"] ? "selected" : "" ?>>
                <?= htmlspecialchars($t["name"]) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <select name="importance" class="border rounded px-3 py-2">
        <option value="">All Importance</option>
        <?php for ($i=1; $i<=5; $i++): ?>
            <option value="<?= $i ?>" <?= $importance == $i ? "selected" : "" ?>>
                Importance <?= $i ?>
            </option>
        <?php endfor; ?>
    </select>

    <input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>"
           placeholder="Search..."
           class="border rounded px-3 py-2">

    <button class="bg-green-600 text-white rounded-lg px-4 py-2">
        Filter
    </button>
</form>

<a href="create.php"
   class="inline-block mb-4 bg-green-600 text-white px-4 py-2 rounded-lg">
   ➕ Add Note
</a>

<!-- Notes list -->
<?php if (mysqli_num_rows($notes) === 0): ?>
    <p class="text-gray-600">No notes found.</p>
<?php else: ?>
<div class="space-y-4">
<?php while ($note = mysqli_fetch_assoc($notes)): ?>
    <div class="bg-white p-5 rounded-xl shadow">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold">
                <?= htmlspecialchars($note["title"]) ?>
            </h3>
            <span class="text-sm text-gray-500">
                <?= $note["created_at"] ?>
            </span>
        </div>

        <p class="text-gray-600 mt-2">
            <?= substr(htmlspecialchars($note["content"]), 0, 120) ?>...
        </p>

        <div class="mt-3 flex justify-between items-center">
            <div class="text-sm">
                <span class="bg-green-100 text-green-700 px-2 py-1 rounded">
                    <?= $note["theme_name"] ?>
                </span>
                <span class="ml-2 bg-yellow-100 text-yellow-700 px-2 py-1 rounded">
                    Importance <?= $note["importance"] ?>
                </span>
            </div>

            <div class="space-x-2">
                <a href="edit.php?id=<?= $note["id"] ?>" class="text-blue-600">Edit</a>
                <a href="delete.php?id=<?= $note["id"] ?>"
                   class="text-red-600"
                   onclick="return confirm('Delete this note?')">
                   Delete
                </a>
            </div>
        </div>
    </div>
<?php endwhile; ?>
</div>
<?php endif; ?>

<a href="../auth/dashboard.php" class="inline-block mt-6 text-green-600">
    ← Back to dashboard
</a>

</div>
</body>
</html>
