<?php

require_once 'db_con.php';

if (isset($_POST['create'])) {
    $title = $_POST['title'];
    $ISBN = $_POST['ISBN'];
    $type = $_POST['type'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $pname = $_POST['pname'];
    $paddress = $_POST['paddress'];
    $pdate = $_POST['pdate'];
    $des = $_POST['des'];
    $img = $_POST['img'];

    if (empty($title) || empty($ISBN) || empty($type) || empty($fname) || empty($lname) || empty($pname) || empty($des)) {
        echo '<div class="alert alert-danger">Please fill in all required fields.</div>';
        return;
    }

    $sql = "INSERT INTO books (title, ISBN, type, author_first_name, author_last_name, publisher_name, publisher_address, publish_date, des, img)
            VALUES ('$title', '$ISBN', '$type', '$fname', '$lname', '$pname', '$paddress', '$pdate', '$des', '$img')";

    $result = mysqli_query($con, $sql);

    if ($result) {
        header('refresh: 5; url=index.php');
        echo '<div class="alert alert-success" role="alert">
            <h4 class="alert-heading">Well done!</h4>
            <p>You Added A book</p>
            <hr>
            <p class="mb-0">You will be redirected to the main page in 5 Sec!!!</p>
        </div>';
        exit();
    } else {
        echo '<div class="alert alert-warning" role="alert">
            <h4 class="alert-heading">Oh no!</h4>
            <p>There was an error.</p>
            <hr>
        </div>';
        echo "Error: " . mysqli_error($con);
    }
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
        <h1 class="text-center">Add New Book</h1>
        <hr>
        <form method="POST">
            <div class="mb-3">
                <label for="title" class="form-label">Book Title</label>
                <input type="text" class="form-control" id="title" placeholder="Enter book title" name="title">
            </div>
            <div class="mb-3">
                <label for="ISBN" class="form-label">ISBN-Number</label>
                <input type="text" class="form-control" id="ISBN" placeholder="Enter ISBN number" name="ISBN">
            </div>
            <div class="mb-3">
                <label for="type" class="form-label">Type</label>
                <input type="text" class="form-control" id="type" placeholder="Enter type ae.g. Book, Magazine, CD, DVD, etc." name="type">
            </div>
            <div class="mb-3">
                <label for="fname" class="form-label">First Name of Author</label>
                <input type="text" class="form-control" id="fname" placeholder="John" name="fname">
            </div>
            <div class="mb-3">
                <label for="lname" class="form-label">Last Name of Author</label>
                <input type="text" class="form-control" id="lname" placeholder="Doe" name="lname">
            </div>
            <div class="mb-3">
                <label for="pname" class="form-label">Publisher Name</label>
                <input type="text" class="form-control" id="pname" placeholder="Enter publisher name" name="pname">
            </div>
            <div class="mb-3">
                <label for="paddress" class="form-label">Publisher Address </label>
                <input type="text" class="form-control" id="paddress" placeholder="Enter publisher address" name="paddress">
            </div>
            <div class="mb-3">
                <label for="pdate" class="form-label">Publish Date </label>
                <input type="text" class="form-control" id="pdate" placeholder="Enter publish date ae.g. 2025-07-20" name="pdate">
            </div>
            <div class="mb-3">
                <label for="des" class="form-label">Description</label>
                <textarea class="form-control" id="des" rows="3" name="des"> </textarea>
            </div>
            <div class="mb-3">
                <label for="img" class="form-label">Image URL </label>
                <input type="text" class="form-control" id="img" placeholder="Enter image URL" name="img">
            </div>
            <button type="submit" class="btn btn-primary mb-5 mt-5" value="submit" name="create">Submit</button>
        </form>
        <a href="index.php" class="btn btn-primary mb-5">Home</a>

    </div>

</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>

</html>