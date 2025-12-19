<?php
require_once "../auth/session.php";
require_once "../config/db.php";

$user_id = $_SESSION["user_id"];
$themes = mysqli_query($conn, "SELECT id, name FROM themes WHERE user_id = $user_id");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $theme_id   = $_POST["theme_id"];
    $title      = trim($_POST["title"]);
    $importance = $_POST["importance"];
    $content    = trim($_POST["content"]);

    $sql = "INSERT INTO notes (title, content, importance, user_id, theme_id)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssiii",
        $title, $content, $importance, $user_id, $theme_id
    );
    mysqli_stmt_execute($stmt);

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Note</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-green-50 min-h-screen flex items-center justify-center">

<form method="POST" class="bg-white p-8 rounded-xl shadow w-full max-w-md">
    <h2 class="text-xl font-bold mb-4">Add Note</h2>

    <select name="theme_id" required class="w-full mb-3 border px-3 py-2 rounded">
        <?php while ($t = mysqli_fetch_assoc($themes)): ?>
            <option value="<?= $t["id"] ?>">
                <?= htmlspecialchars($t["name"]) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <input type="text" name="title" placeholder="Title"
           class="w-full mb-3 border px-3 py-2 rounded" required>

    <select name="importance" class="w-full mb-3 border px-3 py-2 rounded">
        <?php for ($i=1; $i<=5; $i++): ?>
            <option value="<?= $i ?>">Importance <?= $i ?></option>
        <?php endfor; ?>
    </select>

    <textarea name="content" placeholder="Content"
              class="w-full mb-4 border px-3 py-2 rounded" required></textarea>

    <button class="w-full bg-green-600 text-white py-2 rounded-lg">
        Save
    </button>
</form>

</body>
</html>
