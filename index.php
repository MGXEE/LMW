<?php
require_once 'db_con.php';

if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $sql = "SELECT * FROM books WHERE 
            title LIKE '%$search%' OR 
            author_first_name LIKE '%$search%' OR 
            author_last_name LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM books";
}

$result = mysqli_query($con, $sql);
$rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

$layout = '';
if (mysqli_num_rows($result) > 0) {
    foreach ($rows as $row) {
        $layout .= "<div class='mt-5'>
                        <div class='card h-100' style='width: 18rem;'>
                            <img src='$row[img]' class='card-img-top'>
                            <div class='card-body'>
                                <h4 class='card-title'>$row[title]</h4>
                                <p class='card-text'>Type: $row[type]</p>
                                <p class='card-text'>Publish Date: $row[publish_date]</p>
                                <p class='card-text'>Publisher: <span><a href='publisher.php?publisher=$row[publisher_name]'>$row[publisher_name]</a></span></p>
                                <a href='det.php?id=$row[id]' class='btn btn-primary mt-3'>Details</a>
                            </div>
                        </div>
                    </div>";
    }
} else {
    $layout = '<p>No books found.</p>';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container">
        <h1 class="text-center mt-4">Books</h1>
        <hr>

        <form method="GET" class="mb-4">
            <input type="text" name="search" class="form-control" placeholder="Search by title or author">
            <button type="submit" class="btn btn-primary mt-2">Search</button>
        </form>


        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?= $layout ?>
        </div>

        <a href="create.php" class="btn btn-success mt-5">Add a Book</a>
        <a href="index.php" class="btn btn-primary mt-5 ms-3">Home</a>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>