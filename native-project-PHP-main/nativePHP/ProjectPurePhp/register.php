<?php
session_start();
include("includes/DB/db.php");
include("includes/temp/header.php");
$emailErr = $passErr = $nameErr = "";
$email = $pass = $name = "";
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $name = $_POST['name'];
    $pattern = "/^[A-z]/i";


    if (!preg_match($pattern, $name)) {
        $nameErr = "Enter a valid name, the first character must not be a number or a special character.";
    }

    if (empty($email)) {

        $emailErr = "Enter a valid Email";
    }
    if (empty($pass)) {
        $passErr = "Enter a valid Password";
    }
    if (empty($name)) {
        $nameErr = "Enter a valid name";
    }
    if (empty($emailErr) && empty($passErr) && empty($nameErr)) {
        // check if is found or not 
        $stet = $connect->prepare("SELECT * FROM users WHERE email = ?");
        $stet->execute([$email]);
        $res  = $stet->fetch();
        if (empty($emailErr) && empty($passErr) && empty($nameErr)) {
            try {
                // Check if the email is already registered
                $statement = $connect->prepare("SELECT * FROM users WHERE email = ?");
                $statement->execute([$email]);
                $res = $statement->fetch();
                if ($res && strtolower($res['email']) === strtolower($email)) {
                    $_SESSION['login_err'] = "This email is already registered.";
                    header("Location: register.php");
                    exit();
                } else {
                    // Insert the new user into the database
                    $statement1 = $connect->prepare("INSERT INTO users
                (`name`, email, `password`, `status`, `role`, created_at)
                VALUES
                (?,?,?, '1','user', NOW())
            ");
                    $statement1->execute([$name, $email, $pass]);
                    header("Location: login.php");
                    exit();
                }
            } catch (PDOException $e) {
                $_SESSION['login_err'] = "A database error occurred. Please try again later.";
                header("Location: register.php");
                exit();
            }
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
            <h3 class="text-center mt-5 pt-5 mb-3">Register Page</h3>
            <form action="" method="POST">
                <div class="form-group">
                    <input type="text" placeholder="Name" name="name" class="form-control mb-5">
                    <h5 class="text-center text-danger"><?php echo $nameErr; ?></h5>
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