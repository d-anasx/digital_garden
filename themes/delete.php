<?php
require_once "../auth/session.php";
require_once "../config/db.php";

$user_id = $_SESSION["user_id"];
$id = $_GET["id"];

$sql = "DELETE FROM themes WHERE id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
mysqli_stmt_execute($stmt);

header("Location: index.php");
exit;
