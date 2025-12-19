<?php
require_once "../auth/session.php";
require_once "../config/db.php";

$id = $_GET["id"];
$user_id = $_SESSION["user_id"];

$sql = "DELETE FROM notes WHERE id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
mysqli_stmt_execute($stmt);

header("Location: index.php");
exit;
