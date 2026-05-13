<?php

session_start();
if (isset($_SESSION['admin'])) {

    include("includes/DB/db.php");
    include("includes/temp/header.php");
    include("includes/temp/navbar.php");
    // fetch users
    $statement1 = $connect->prepare("select * from users");
    $statement1->execute();
    // fetch categories
    $statement2 = $connect->prepare("select * from categories");
    $statement2->execute();
    // fetch posts
    $statement3 = $connect->prepare("select * from posts");
    $statement3->execute();
    // fetch comments
    $statement4 = $connect->prepare("select * from comments");
    $statement4->execute();
?>

    <div class="container pt-5 pb-5 mt-5 pt-5">
        <div class="row">
            <div class="col-md-3 mt-2">
                <div class="box text-center">
                    <i class="fa-solid fa-user fa-2xl"></i>
                    <h4 class="mt-3">Users</h4>
                    <h6><?php echo $statement1->rowCount(); ?></h6>
                    <a href="users.php" class="btn btn-primary"><i class="fa-solid fa-eye"></i></a>
                </div>
            </div>
            <div class="col-md-3 mt-2">
                <div class="box text-center">
                    <i class="fa-solid fa-shapes fa-2xl"></i>
                    <h4 class="mt-3">Categories</h4>
                    <h6><?php echo $statement2->rowCount(); ?></h6>
                    <a href="categories.php" class="btn btn-success"><i class="fa-solid fa-eye"></i></a>
                </div>
            </div>
            <div class="col-md-3 mt-2">
                <div class="box text-center">
                    <i class="fa-solid fa-address-card fa-2xl"></i>
                    <h4 class="mt-3">Post</h4>
                    <h6><?php echo $statement3->rowCount(); ?></h6>
                    <a href="posts.php" class="btn btn-warning"><i class="fa-solid fa-eye"></i></a>
                </div>
            </div>
            <div class="col-md-3 mt-2">
                <div class="box text-center">
                    <i class="fa-solid fa-comments fa-2xl"></i>
                    <h4 class="mt-3">Comments</h4>
                    <h6><?php echo $statement4->rowCount(); ?></h6>
                    <a href="comments.php" class="btn btn-danger"><i class="fa-solid fa-eye"></i></a>
                </div>
            </div>
        </div>
    </div>

<?php
    include("includes/temp/footer.php");
} else {
    $_SESSION['login_err'] = "Login first ya حرامي يابن الاحبه! &#128514";
    header("Location:../login.php");
}
?>