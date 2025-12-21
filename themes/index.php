<?php
require_once "../config/db.php";

require_once "../auth/session.php";

$user_id = $_SESSION["user_id"];
$errors = [];

//add
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name  = trim($_POST["name"]);
    $color = $_POST["color"];
    $tags = $_POST["tags"] ? trim($_POST["tags"]) : '';
    $tags = explode(',', $tags);

    if (strlen($name) < 3) {
        $errors[] = "Theme name must be at least 3 characters";
    }

    if (empty($errors)) {
        $sql = "INSERT INTO themes (name, color, user_id) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssi", $name, $color, $user_id);
        mysqli_stmt_execute($stmt);
        $theme_id = mysqli_insert_id($conn);
        foreach ($tags as $tag) {
            //check if tag already exists
            $sql = "SELECT id FROM tags WHERE name = ? AND user_id = ? ";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, 'si', $tag, $user_id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if ($row = mysqli_fetch_assoc($result)) {
                $tag_id = $row['id'];
            } else {
                //insert tag
                $sql = "insert into tags (name, user_id) value (?,?)";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, 'si', $tag, $user_id);
                mysqli_stmt_execute($stmt);
                $tag_id = mysqli_insert_id($conn);
            }
            //pivot
            $sql = "insert into theme_tag(theme_id , tag_id) values (?,?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, 'ii', $theme_id, $tag_id);
            mysqli_stmt_execute($stmt);
        }
    }
}

//get themes
$sql = "SELECT t.*, count(distinct n.id) AS notes_count,
        GROUP_CONCAT(distinct tg.name order by tg.name separator ', ' ) AS tags
        from themes t
        Left join notes n 
            on n.theme_id = t.id
        Left join theme_tag tt
            on tt.theme_id = t.id
        Left join tags tg
            on tg.id = tt.tag_id
        where t.user_id = ?
        group by t.id;
        ";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$themes = mysqli_stmt_get_result($stmt);



?>

<!DOCTYPE html>
<html>

<head>
    <title>My Themes</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-green-50 min-h-screen p-8">

    <div class="max-w-4xl mx-auto">

        <h1 class="text-3xl font-bold text-green-600 mb-6">
            🌱 My Themes
        </h1>

        <!-- ➕ Add Theme -->
        <form method="POST" class="bg-white p-6 rounded-xl shadow mb-8">
            <h2 class="text-xl font-semibold mb-4">Add Theme</h2>

            <div class="mb-4">
                <input type="text" name="name" placeholder="Theme name"
                    class="w-full px-4 py-2 border rounded-lg" required>
            </div>

            <div class="mb-4">
                <input type="color" name="color" value="#22c55e"
                    class="w-20 h-10 border rounded">
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Tags (optional)</label>
                <input type="text" name="tags"
                    placeholder="work, ideas, personal"
                    value="<?= isset($theme) ? htmlspecialchars($theme['tags']) : '' ?>"
                    class="w-full mb-4 border px-3 py-2 rounded
              focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>
            <button class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
                Add
            </button>
        </form>

        <!-- 📄 Themes List -->
        <?php if (mysqli_num_rows($themes) === 0): ?>
            <p class="text-gray-600">No themes created yet.</p>
        <?php else: ?>
            <div class="grid md:grid-cols-2 gap-4">
                <?php while ($theme = mysqli_fetch_assoc($themes)): ?>
                    <div class="bg-white p-5 rounded-xl shadow flex justify-between items-center">
                        <div>
                            <h3 class="font-semibold"><?= htmlspecialchars($theme["name"]) ?></h3>
                            <span class="inline-block mt-1 px-3 py-1 text-white text-sm rounded"
                                style="background-color: <?= $theme["color"] ?>">
                                <?= $theme["notes_count"] ?> notes
                            </span>
                            <?php if (!empty($theme['tags'])): ?>
                                <div class="flex flex-wrap gap-2 mt-2">
                                    <?php foreach (explode(',', $theme['tags']) as $tag): ?>
                                        <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded">
                                            <?= htmlspecialchars(trim($tag)) ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="space-x-2">
                            <a href="edit.php?id=<?= $theme["id"] ?>"
                                class="text-blue-600 hover:underline">
                                Edit
                            </a>
                            <a href="delete.php?id=<?= $theme["id"] ?>"
                                class="text-red-600 hover:underline"
                                onclick="return confirm('Delete this theme?')">
                                Delete
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>

        <a href="../auth/dashboard.php"
            class="inline-block mt-6 text-green-600 hover:underline">
            ← Back to dashboard
        </a>

    </div>
</body>

</html>