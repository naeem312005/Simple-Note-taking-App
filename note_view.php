<?php
include("auth_check.php");
include("db.php");

$user_id = $_SESSION["user_id"];
$result = $conn->query("SELECT * FROM note WHERE user_id=$user_id ORDER BY updated_at DESC");
?>





<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Note</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="style.css">
</head>

<body></body>
<div class=" mt-5 container col-8">
    <h2>Your Notes</h2>
    <a class='btn btn-sm btn-primary' href="note_create.php">+ New Note</a>
    <a class='btn btn-sm btn-primary' href="logout.php">Logout</a><br><br>
</div>
 <?php while ($row = $result->fetch_assoc()) { ?>



        <div class="mt-5 container col-8 card border-dark mb-3">
            <div class="card-header bg-transparent border-dark">
                <h1 class=" text-center"><?php echo $row['title']; ?></h1>
            </div>
            <div class="card-body text-dark">
                <p class="card-text mb-2"><?php echo $row['content'] ?></p>
                <p class="card-text mb-2">Created:<?php echo $row['created_at'] ?> |
                    Updated:<?php echo $row['updated_at'] ?></p>

            </div>
            <div class="card-footer bg-transparent border-dark">
                 <a href="note_edit.php?id=<?= $row['id'] ?>" class='btn btn-sm btn-primary'>Edit</a> 
                 <a href="note_delete.php?id=<?= $row['id'] ?>" class='btn btn-sm btn-danger'>Delete</a>
                

            </div>
        </div>

 
<?php } ?>



</body>

</html>