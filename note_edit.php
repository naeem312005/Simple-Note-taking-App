<?php 

include("auth_check.php");
include("db.php");

$user_id=$_SESSION['user_id'];
$id=$_GET['id'];
$sql = "SELECT * FROM note WHERE id=$id AND user_id=$user_id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
   
    $update = "UPDATE note SET title='$title',content='$content',updated_atgit add=now() WHERE id=$id AND user_id=$user_id";
    if ($conn->query($update)) {
        header("Location: note_view.php");
    }
}

?>





<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Create Note</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container col-6 mt-5 border p-5 bg-light">
        <h1 class="m-2 text-center p-2 fw-bold">Update Note</h1>
    <form method="post" id="logForm" >
            <div class="mb-3">
                <label class="form-label">Title</label>
                <small id="titlelError" class="text-danger"></small>
                <input type="text" name="title" id="title" class="form-control" placeholder="Enter title">
            </div>
            <div class="mb-3">
                <label class="form-label">Note content</label>
                <small id="contentError" class="text-danger"></small>
                <textarea name="content" class="form-control" placeholder="Write your note..."></textarea>
            </div>

           
        <button type="submit" name="update" class="btn btn-success">Update</button>
        <a href="note_view.php" class="btn btn-secondary">Cancel</a>            
        </form>
    </div>


</body>

</html>
