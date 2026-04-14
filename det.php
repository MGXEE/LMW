<?php

require_once 'db_con.php';

$id = $_GET['id'];

$sql = "SELECT * FROM books WHERE id = $id";

$result = mysqli_query($con, $sql);

$row = mysqli_fetch_assoc($result);

$layout = "<div class='card mb-3'>
  <div class='card-body'>
    <h5 class='card-title'>$row[title]</h5>
    <p class='card-text'>Type: $row[type]</p>
    <p class='card-text'>Publish Date: $row[publish_date]</p>
    <p class='card-text'>Discription: $row[des]</p>
    <p class='card-text'>Auther: $row[author_first_name] $row[author_last_name]</p>
    <p class='card-text'>Publisher: $row[publisher_name]</p>
    <p class='card-text'>Publisher Adress: $row[publisher_address]</p>
    <p class='card-text'>ISBN-Number: $row[ISBN]</p>
    <a href='index.php' class='btn btn-primary'>Go Back</a>
  </div>
    <img src='$row[img]' class='card-img-top'>
</div>";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<body>
    <div class="container">
        <h1 class="text-center">Book Details</h1>
        <div class="row">
            <div class="col-md-12">
                <?= $layout ?>
            </div>
        </div>
    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>

</html>