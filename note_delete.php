<?php
include("auth_check.php");
include("db.php");






$id = $_GET["id"];
$user_id = $_SESSION["user_id"];

$conn->query("DELETE FROM note WHERE id=$id AND user_id=$user_id");
header("Location: note_view.php");
exit();

?>