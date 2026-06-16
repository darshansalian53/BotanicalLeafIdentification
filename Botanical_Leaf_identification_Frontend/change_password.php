<?php
session_start();

require_once 'include/connection.php';

if (!isset($_SESSION['isLogin']) || $_SESSION['isLogin'] !== true) {
    header('Location: login.php');
    exit;
}

if (isset($_POST['change_password'])) {

    $current_password = mysqli_real_escape_string($conn, $_POST['current_password']);
    $new_password = mysqli_real_escape_string($conn, $_POST['new_password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);
    $username = $_SESSION['username'];

    if ($new_password !== $confirm_password) {
        echo "<script>alert('New password and confirm password do not match.'); location.href = 'change_password.php';</script>";
        exit;
    }

    $query = "SELECT password FROM registration WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($current_password, $row['password'])) {

            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            $update_query = "UPDATE registration SET password = '$hashed_password' WHERE username = '$username'";
            if (mysqli_query($conn, $update_query)) {
                echo "<script>alert('Password updated successfully.'); location.href = 'home.php';</script>";
            } else {
                echo "<script>alert('Failed to update the password. Please try again.'); location.href = 'change_password.php';</script>";
            }
        } else {
            echo "<script>alert('Current password is incorrect.'); location.href = 'change_password.php';</script>";
        }
    } else {
        echo "<script>alert('User not found.'); location.href = 'login.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Title -->
    <title>Change Password | Botanical Leaf Identification</title>

    <!-- Favicon -->
    <link rel="icon" href="img/core-img/favicon.ico">

    <!-- Core Stylesheet -->
    <link rel="stylesheet" href="style.css">

    <style>
        /* Styling for the Change Password Form */
        .change-password-form {
            background-color: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .change-password-form h2 {
            font-size: 28px;
            margin-bottom: 20px;
            color: #333;
        }

        .form-control {
            border-radius: 5px;
            padding: 12px;
            font-size: 16px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
        }

        .form-control:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 8px rgba(76, 175, 80, 0.5);
        }

        .btn-primary {
            background-color: #4CAF50;
            border: none;
            color: white;
            padding: 12px 30px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #45a049;
        }

        .alert {
            color: #d9534f;
            font-size: 14px;
        }

        .breadcrumb {
            background-color: transparent;
            padding: 0;
        }

        .breadcrumb-item a {
            color: #555;
        }

        .breadcrumb-item.active {
            color: #4CAF50;
        }

        .preloader {
            display: none;
        }
    </style>
</head>

<body>
    <!-- Preloader -->
    <div class="preloader d-flex align-items-center justify-content-center">
        <div class="preloader-circle"></div>
        <div class="preloader-img">
            <img src="img/core-img/leaf.png" alt="">
        </div>
    </div>

    <!-- ##### Header Area Start ##### -->
    <header class="header-area">
        <div class="alazea-main-menu">
            <div class="classy-nav-container breakpoint-off">
                <div class="container">
                    <nav class="classy-navbar justify-content-between" id="alazeaNav">
                        <!-- Nav Brand -->
                        <style>
                            .bold-white {
                                font-weight: bold;
                                color: white;
                            }
                        </style>

                        <h3 class="bold-white">Botanical Identification</h3>

                        <div class="classy-navbar-toggler">
                            <span class="navbarToggler"><span></span><span></span><span></span></span>
                        </div>
                        <div class="classy-menu">
                            <div class="classynav">
                                <ul>
                                    <li><a href="home.php">Home</a></li>
                                    <li><a href="about.php">About</a></li>
                                    <li><a href="http://127.0.0.1:5001" target="_blank">Detect</a></li>
                                    <li><a href="change_password.php">Change Password</a></li>
                                    <li><a href="include/logout.php">Logout</a></li>
                                </ul>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- ##### Header Area End ##### -->

    <!-- ##### Breadcrumb Area Start ##### -->
    <div class="breadcrumb-area">
        <div class="top-breadcrumb-area bg-img bg-overlay d-flex align-items-center justify-content-center" style="background-image: url(img/bg-img/24.jpg);">
            <h2>Change Password</h2>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="home.php"><i class="fa fa-home"></i> Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Change Password</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- ##### Breadcrumb Area End ##### -->

    <!-- ##### Change Password Area Start ##### -->
    <section class="contact-area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <div class="change-password-form">
                        <h2>Change Your Password</h2>

                        <?php
                        // Displaying errors if any
                        if (isset($error_message)) {
                            echo "<div class='alert'>$error_message</div>";
                        }
                        ?>

                        <form action="" method="post">
                            <div class="form-group">
                                <input type="password" class="form-control" name="current_password" placeholder="Current Password" required>
                            </div>
                            <div class="form-group">
                                <input type="password" class="form-control" name="new_password" placeholder="New Password" required>
                            </div>
                            <div class="form-group">
                                <input type="password" class="form-control" name="confirm_password" placeholder="Confirm Password" required>
                            </div>
                            <button type="submit" name="change_password" class="btn-primary">Change Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ##### Change Password Area End ##### -->

    <!-- ##### Footer Area Start ##### -->
    <footer class="footer-area" style="background-color: #333; padding: 20px 0; text-align: center; color: white;">
        <div class="container">
            <p>&copy; <script>
                    document.write(new Date().getFullYear());
                </script> All rights reserved | Created by YourName</p>
        </div>
    </footer>
    <!-- ##### Footer Area End ##### -->

    <!-- ##### All Javascript Files ##### -->
    <script src="js/jquery/jquery-2.2.4.min.js"></script>
    <script src="js/bootstrap/popper.min.js"></script>
    <script src="js/bootstrap/bootstrap.min.js"></script>
    <script src="js/plugins/plugins.js"></script>
    <script src="js/active.js"></script>
</body>

</html>