<?php

session_start();
if (isset($_SESSION['admin'])) {


    include("includes/DB/db.php");
    include("includes/temp/header.php");
    include("includes/temp/navbar.php");
    $statement1 = $connect->prepare("SELECT * FROM users ");
    $statement1->execute();
    $result = $statement1->fetchAll();
    $userCount = $statement1->rowCount();

    $page = "All";
    if (isset($_GET['page'])) {
        $page = $_GET['page'];
    }
    if ($page == "All") {
?>
        <div class="container mt-10 pt-5 pb-5 mb-5">
            <div class="row">
                <div class="col-md-10 m-auto">
                    <?php
                    if (isset($_SESSION['message'])) {
                    ?>
                        <div class="alert alert-success text-center alert-dismissible fade show" role="alert">
                            <?php echo $_SESSION['message'] ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php
                        unset($_SESSION['message']);
                    }
                    ?>

                    <h3 class="text-center">Details of users <span class="badge badge-primary"><?php echo $userCount; ?></span> <a href="users.php?page=create" class="btn btn-success text-center text-capitalize">create new user</a></h3>
                    <table class="table table-active text-center table-bordered table-striped table-dark table-sm table-hover">
                        <thead>
                            <tr>
                                <td>ID</td>
                                <td>Name</td>
                                <td>Email</td>
                                <td>Operations</td>
                            </tr>
                        </thead>
                        <?php
                        foreach ($result as $user) {
                        ?>
                            <tr>
                                <td><?php echo $user['user_id']; ?></td>
                                <td><?php echo $user['name']; ?></td>
                                <td><?php echo $user['email']; ?></td>
                                <td>
                                    <a href="users.php?page=show&user_id=<?php echo $user['user_id']; ?>" class="btn btn-success"><i class="fa-solid fa-eye"></i></a>
                                    <a href="users.php?page=edit&user_id=<?php echo $user['user_id']; ?>" class="btn btn-primary"><i class="fa-solid fa-pen-to-square"></i></a>
                                    <a href="users.php?page=delete&user_id=<?php echo $user['user_id']; ?>" class="btn btn-danger"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php

    } else if ($page === "show") {
        if (isset($_GET['user_id'])) {
            $user_id = $_GET['user_id'];
        }
        $statement1 = $connect->prepare("SELECT * FROM users WHERE user_id=?");
        $statement1->execute([$user_id]);
        $result1 = $statement1->fetch();
    ?>
        <div class="container mt-5 pt-5 mb-5 pt-5">
            <div class="row">
                <div class="col-md-10 m-auto">
                    <h3 class="text-center  pb-3">User Details <span class="badge badge-primary">1</span></h3>
                    <table class="table table-active text-center table-bordered table-striped table-dark table-sm table-hover">
                        <thead>
                            <tr>
                                <td>ID</td>
                                <td>Name</td>
                                <td>Email</td>
                                <td>Password</td>
                                <td>Status</td>
                                <td>Role</td>
                                <td>Created_At</td>
                                <td>Operations</td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><?php echo $result1['user_id']; ?></td>
                                <td><?php echo $result1['name']; ?></td>
                                <td><?php echo $result1['email']; ?></td>
                                <td><?php echo $result1['password']; ?></td>
                                <td><?php echo $result1['status']; ?></td>
                                <td><?php echo $result1['role']; ?></td>
                                <td><?php echo $result1['created_at']; ?></td>
                                <td>
                                    <a href="users.php" class="btn btn-success"><i class="fa-solid fa-eye"></i></a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php
    } else if ($page === "delete") {
        if (isset($_GET['user_id'])) {
            $user_id = $_GET['user_id'];
        }
        $statementRole = $connect->prepare("SELECT role FROM users WHERE user_id = ?");
        $statementRole->execute([$user_id]);
        $result = $statementRole->fetch();
        if ($result && trim($result['role']) === "user") {
            $statement1  = $connect->prepare("DELETE FROM users WHERE user_id=?");
            $statement1->execute([$user_id]);
            $_SESSION['message'] = "Deleted Successfully!";
            header("Location: users.php");
            exit();
        } else {
            $_SESSION['message'] = "You don't have permission to delete this user";
            header("Location: users.php");
        }
    } else if ($page === "create") {
        $idErr = $nameErr = $passErr = $emailErr =  "";
        $id  = $name = $email = $pass = "";

        if ($_SERVER['REQUEST_METHOD'] == "POST") {
            $id = $_POST['id'];
            $name = $_POST['name'];
            $email = $_POST['email'];
            $pass = $_POST['password'];
            $status = $_POST['status'];
            $role = $_POST['role'];
            // Validate inputs
            if (empty($id)) {
                $idErr = "Please enter id";
            }
            if (empty($name)) {
                $nameErr = "Please enter name";
            }
            if (empty($pass)) {
                $passErr = "Please enter password";
            }
            if (empty($email)) {
                $emailErr = "Please enter email";
            }
            // Check for errors
            if (empty($idErr) && empty($nameErr) && empty($passErr) && empty($emailErr)) {
                // Store data in session
                $_SESSION['id'] = $id;
                $_SESSION['name'] = $name;
                $_SESSION['email'] = $email;
                $_SESSION['pass'] = $pass; // Store hashed password
                $_SESSION['status'] = $status;
                $_SESSION['role'] = $role;
                // Redirect to save page
                header("Location: users.php?page=save");
                exit();
            }
        }
    ?>
        <div class="container mt-2 pt-5 pb-5 mb-5">
            <div class="row">
                <div class="col-md-10 m-auto ">
                    <?php
                    if (isset($_SESSION['message_err'])) {
                    ?>
                        <div class="alert alert-danger text-center alert-dismissible fade show" role="alert">
                            <?php echo $_SESSION['message_err'] ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php
                        unset($_SESSION['message_err']);
                    }
                    ?>
                    <form action="users.php?page=create" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <input name="id" type="text" placeholder="ID" class="form-control mb-5" value="<?php echo htmlspecialchars($id); ?>">
                            <h5 class="text-center"><?php echo $idErr; ?></h5>
                            <input name="name" type="text" placeholder="Name" class="form-control mb-5" value="<?php echo htmlspecialchars($name); ?>">
                            <h5 class="text-center"><?php echo $nameErr; ?></h5>
                            <input name="email" type="email" placeholder="Email" class="form-control mb-5" value="<?php echo htmlspecialchars($email); ?>">
                            <h5 class="text-center"><?php echo $emailErr; ?></h5>
                            <input name="password" type="password" placeholder="Password" class="form-control mb-5" value="<?php echo htmlspecialchars($pass); ?>">
                            <h5 class="text-center"><?php echo $passErr; ?></h5>
                            <select name="role" class="form-control mb-5">
                                <option value="user">User</option>
                                <option value="admin">Admin</option>
                            </select>
                            <select name="status" class="form-control mb-5">
                                <option value="1">Active</option>
                                <option value="0">Block</option>
                            </select>
                            <input type="submit" class="btn btn-success btn-block" value="Create">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php
    } else if ($page === "save") {
        if ($_SERVER['REQUEST_METHOD'] == "GET" && isset($_SESSION['id'])) { // Change to GET for redirection
            $id = $_SESSION['id'];
            $name = $_SESSION['name'];
            $email = $_SESSION['email'];
            $pass = $_SESSION['pass'];
            $status = $_SESSION['status'];
            $role = $_SESSION['role'];

            try {
                // Prepare and execute the SQL statement
                $statement1 = $connect->prepare(
                    "INSERT INTO users (user_id, `name`, email, `password`, `status`, `role`, created_at)
                VALUES (?, ?, ?, ?, ?, ?, NOW())"
                );
                $statement1->execute([$id, $name, $email, $pass, $status, $role]);
                // Set a success message
                $_SESSION['message'] = "Created Successfully!";

                // Clear session data
                unset($_SESSION['id'], $_SESSION['name'], $_SESSION['email'], $_SESSION['pass'], $_SESSION['status'], $_SESSION['role']);
                // Redirect to users page
                header("Location: users.php");
                exit();
            } catch (PDOException $e) {
                // Set an error message
                $_SESSION['message_err'] = "Duplicate ID!";
                header("Location: users.php?page=create");
            }
        }
    } else if ($page === "edit") {
        if (isset($_GET['user_id'])) {
            $user_id = $_GET['user_id'];
        }
        $statement1 = $connect->prepare("SELECT * FROM users WHERE user_id = ?");
        $statement1->execute([$user_id]);
        $result = $statement1->fetch();
        $idErr = $nameErr = $passErr = $emailErr =  "";
        $id  = $name = $email = $pass = $old_id = "";
        if ($_SERVER['REQUEST_METHOD'] == "POST") {
            $id = $_POST['id'];
            $old_id = $_POST['old_id'];
            $name = $_POST['name'];
            $email = $_POST['email'];
            $pass = $_POST['password'];
            $status = $_POST['status'];
            $role = $_POST['role'];
            // Validate inputs
            if (empty($id)) {
                $idErr = "Please enter id";
            }
            if (empty($name)) {
                $nameErr = "Please enter name";
            }
            if (empty($email)) {
                $emailErr = "Please enter email";
            }
            // Password can be optional for update, handle it accordingly
            if (empty($pass)) {
                $passErr = "Please enter password"; // You may choose to skip this if you don't want to change the password
            }
            // Check for errors
            if (empty($idErr) && empty($nameErr) && empty($emailErr) && empty($passErr)) {
                // Hash the password only if it's provided
                // Store data in session
                $_SESSION['id'] = $id;
                $_SESSION['old_id'] = $old_id;
                $_SESSION['name'] = $name;
                $_SESSION['email'] = $email;
                $_SESSION['pass'] = $pass; // Store hashed password
                $_SESSION['status'] = $status;
                $_SESSION['role'] = $role;
                // Redirect to save page
                header("Location: users.php?page=saveEdit");
                exit();
            }
        }
    ?>
        <div class="container mt-2 pt-5 pb-5 mb-5">
            <div class="row justify-content-center">
                <div class="col-md-8 m-auto">
                    <?php
                    if (isset($_SESSION['message_err'])) {
                    ?>
                        <div class="alert alert-danger text-center alert-dismissible fade show" role="alert">
                            <?php echo $_SESSION['message_err'] ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php
                        unset($_SESSION['message_err']);
                    }
                    ?>
                    <form action="" method="post">
                        <div class="form-group">
                            <input type="hidden" name="old_id" value="<?php echo $result['user_id'] ?>" placeholder="Old ID">
                            <input value="<?php echo $result['user_id'] ?>" type="text" placeholder="ID" name="id" class="form-control mb-5">
                            <h5 class="text-center"><?php echo $idErr ?></h5>
                            <input value="<?php echo $result['name'] ?>" type="text" placeholder="Name" name="name" class="form-control mb-5">
                            <h5 class="text-center"><?php echo $nameErr ?></h5>
                            <input value="<?php echo $result['email'] ?>" type="email" placeholder="Email" name="email" class="form-control mb-5">
                            <h5 class="text-center"><?php echo $emailErr ?></h5>
                            <input type="password" placeholder="Password (leave empty to keep current)" name="password" class="form-control mb-5">
                            <h5 class="text-center"><?php echo $passErr ?></h5>
                            <select name="role" class="form-control mb-5">
                                <option value="user" <?php if ($result['role'] == "user") echo 'selected'; ?>>User</option>
                                <option value="admin" <?php if ($result['role'] == "admin") echo 'selected'; ?>>Admin</option>
                            </select>
                            <select name="status" class="form-control mb-5">
                                <option value='1' <?php if ($result['status'] == "1") echo 'selected'; ?>>Active</option>
                                <option value='0' <?php if ($result['status'] == "0") echo 'selected'; ?>>Block</option>
                            </select>
                            <input type="submit" class="btn btn-success btn-block" value="Update">
                    </form>
                </div>
            </div>
        </div>
    <?php
    } else if ($page === "saveEdit") {
        if ($_SERVER['REQUEST_METHOD'] == "GET" && isset($_SESSION['id'])) {
            $id = $_SESSION['id'];
            $old_id = $_SESSION['old_id'];
            $name = $_SESSION['name'];
            $email = $_SESSION['email'];
            $pass = $_SESSION['pass'];
            $status = $_SESSION['status'];
            $role = $_SESSION['role'];

            try {
                // Correct the SQL statement
                $statement1 = $connect->prepare(
                    "UPDATE users SET 
            user_id = ?, 
            name = ?, 
            email = ?, 
            password = ?, 
            role = ?, 
            status = ?, 
            updated_at = NOW() 
            WHERE user_id = ?"
                );

                $statement1->execute([
                    $id,
                    $name,
                    $email,
                    $pass,
                    $role,
                    $status,
                    $old_id,
                ]);
                $_SESSION['message'] = "Updated Successfully!";
                header("Location: users.php");
                exit();
            } catch (PDOException $e) {
                // Set an error message
                $_SESSION['message_err'] = "Duplicate ID!";
                header("Location: users.php?page=edit&user_id=$old_id");
            }
        }
    }
    ?>


<?php
    include("includes/temp/footer.php");
} else {
    $_SESSION['login_err'] = "Login first ya حرامي يابن الاحبه!";
    header("Location:../login.php");
}
?>