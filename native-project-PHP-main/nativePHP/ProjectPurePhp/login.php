<?php
session_start();
include("includes/DB/db.php");
include("includes/temp/header.php");
$emailErr = $passErr = "";
$email = $pass = "";
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = $_POST['email'];
    $pass = $_POST['password'];
    if (empty($email)) {
        $emailErr = "Enter a valid Email";
    }
    if (empty($pass)) {
        $passErr = "Enter a valid Password";
    }
    if (empty($emailErr) && empty($passErr)) {
        // Prepare and execute the SQL statement
        $statement1 = $connect->prepare("SELECT * FROM users WHERE email=? AND `password`=?");
        $statement1->execute([$email, $pass]);
        $row = $statement1->rowCount();


        if ($row > 0) {
            $result = $statement1->fetch();
            if ($result['status'] == 1) {
                if ($result['role'] === "admin") {
                    $_SESSION['admin'] = $email;
                    header("Location: admin/dashboard.php");
                    exit();
                } else if ($result['role'] === "user") {
                    header("Location: index.php");
                    exit();
                } else {
                    $_SESSION['login_err'] = "Login first ya حرامي يابن الاحبه! &#128514";
                    header("Location: login.php");
                    exit();
                }
            } else {
                $_SESSION['login_err'] = "Not Active";
            }
        } else {
            $_SESSION['login_err'] = "Not Found Your Account!";
        }
    }
}
?>
<div class="container mt-5 pt-5 pb-5 mb-5">
    <div class="row">
        <div class="col-md-8 m-auto">
            <?php
            if (isset($_SESSION['login_err'])) {
            ?>
                <div class="alert alert-danger text-center alert-dismissible fade show" role="alert">
                    <?php echo $_SESSION['login_err']; ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php
                unset($_SESSION['login_err']); // Unset the error message after displaying it
            }
            ?>
            <h3 class="text-center mt-5 pt-5 mb-3">Login</h3>
            <form action="" method="POST">
                <div class="form-group">
                    <input type="email" name="email" placeholder="Email" class="form-control mb-5" value="<?php echo htmlspecialchars($email); ?>">
                    <h5 class="text-center text-danger"><?php echo $emailErr; ?></h5>
                    <input type="password" name="password" placeholder="Password" class="form-control mb-5" value="<?php echo htmlspecialchars($pass); ?>">
                    <h5 class="text-center text-danger"><?php echo $passErr; ?></h5>
                    <input type="submit" value="Login" class="form-control mb-5 btn btn-success">
                </div>
            </form>
        </div>
    </div>
</div>
<?php
include("includes/temp/footer.php");
?>