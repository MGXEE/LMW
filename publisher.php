<?php

require_once 'db_con.php';

$publisher = $_GET['publisher'];

$sql = "SELECT * FROM books WHERE publisher_name = '$publisher'";

$result = mysqli_query($con, $sql);

$rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

$layout = '';
if (mysqli_num_rows($result) > 0) {
    foreach ($rows as $row) {
        $layout .= "<div class='mt-5'>
                        <div class='card h-100 ' style='width: 18rem;'>
                            <img src='$row[img]' class='card-img-top'>
                                <div class='card-body'>
                                    <h4 class='card-title'>$row[title]</h5>
                                    <p class='card-text'>Type: $row[type]</p>
                                    <p class='card-text'>Publish Date: $row[publish_date]</p>
                                    <a href='det.php?id=$row[id]' class='btn btn-primary mt-3'>Details</a>
                                    <a href='index.php' class='btn btn-secondary mt-3'>Home</a>


                                </div>
                        </div>
                    </div>";
    }
} else {
    $layout = 'No books found.';
}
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
        <h1 class="text-center">Books</h1>
        <hr>
        <div class="row row-cols-3"><?= $layout ?></div>

        <a href="create.php" class="btn btn-primary mt-5 ">Add a Book</a>
    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>

</html>