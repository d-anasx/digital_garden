<?php
require_once "../auth/session.php";
require_once "../config/db.php";

$user_id = $_SESSION["user_id"];
$id = $_GET["id"];

/* GET THEME */
$sql = "SELECT * FROM themes WHERE id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
mysqli_stmt_execute($stmt);
$theme = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$theme) {
    die("Theme not found");
}

/* UPDATE */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name  = trim($_POST["name"]);
    $color = $_POST["color"];

    $sql = "UPDATE themes SET name = ?, color = ? WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssii", $name, $color, $id, $user_id);
    mysqli_stmt_execute($stmt);

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Edit Theme</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-green-50 min-h-screen flex items-center justify-center">

    <form method="POST" class="bg-white p-8 rounded-xl shadow w-full max-w-md">
        <h2 class="text-xl font-bold mb-4">Edit Theme</h2>

        <input type="text" name="name" value="<?= htmlspecialchars($theme["name"]) ?>"
            class="w-full mb-4 px-4 py-2 border rounded-lg" required>

        <input type="color" name="color" value="<?= $theme["color"] ?>"
            class="w-20 h-10 mb-4 border rounded">


        <label class="block mb-1 text-sm font-medium">Tags (optional)</label>
        <input type="text" name="tags"
            placeholder="work, ideas, personal"
            value="<?= isset($theme) ? htmlspecialchars($theme['tags']) : '' ?>"
            class="w-full mb-4 border px-3 py-2 rounded
              focus:outline-none focus:ring-2 focus:ring-green-500">


        <button class="w-full bg-green-600 text-white py-2 rounded-lg">
            Update
        </button>
    </form>

</body>

</html>