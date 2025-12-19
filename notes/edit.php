<?php
require_once "../auth/session.php";
require_once "../config/db.php";

$user_id = $_SESSION["user_id"];
$id = $_GET["id"];

$sql = "SELECT * FROM notes WHERE id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
mysqli_stmt_execute($stmt);
$note = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$note) die("Note not found");

$themes = mysqli_query($conn, "SELECT id, name FROM themes WHERE user_id = $user_id");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $sql = "UPDATE notes SET title=?, content=?, importance=?, theme_id=?
            WHERE id=? AND user_id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssiiii",
        $_POST["title"], $_POST["content"],
        $_POST["importance"], $_POST["theme_id"],
        $id, $user_id
    );
    mysqli_stmt_execute($stmt);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Note</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-green-50 min-h-screen flex items-center justify-center">

<form method="POST" class="bg-white p-8 rounded-xl shadow w-full max-w-md">

    
    <h2 class="text-2xl font-bold text-green-600 mb-6 text-center">
        ✏️ Edit Note
    </h2>

    
    <label class="block mb-1 text-sm font-medium">Theme</label>
    <select name="theme_id" required
            class="w-full mb-4 border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-green-500">
        <?php while ($t = mysqli_fetch_assoc($themes)): ?>
            <option value="<?= $t['id'] ?>"
                <?= $note['theme_id'] == $t['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($t['name']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    
    <label class="block mb-1 text-sm font-medium">Title</label>
    <input type="text" name="title"
           value="<?= htmlspecialchars($note['title']) ?>"
           required
           class="w-full mb-4 border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-green-500">

    
    <label class="block mb-1 text-sm font-medium">Importance</label>
    <select name="importance" required
            class="w-full mb-4 border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-green-500">
        <?php for ($i = 1; $i <= 5; $i++): ?>
            <option value="<?= $i ?>"
                <?= $note['importance'] == $i ? 'selected' : '' ?>>
                Importance <?= $i ?>
            </option>
        <?php endfor; ?>
    </select>

    
    <label class="block mb-1 text-sm font-medium">Content</label>
    <textarea name="content" rows="4" required
              class="w-full mb-6 border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-green-500"><?= htmlspecialchars($note['content']) ?></textarea>

    
    <div class="flex justify-between items-center">
        <a href="index.php" class="text-green-600 hover:underline">
            ← Cancel
        </a>

        <button type="submit"
                class="bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700 transition">
            Update
        </button>
    </div>

</form>

</body>
</html>

