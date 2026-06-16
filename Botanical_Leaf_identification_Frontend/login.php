<?php
session_start();

require_once 'include/connection.php';

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = "SELECT * FROM registration WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['isLogin'] = true;
            $_SESSION['username'] = $row['username'];

            echo "<script>alert('Login successful!'); location.href = 'home.php';</script>";
        } else {
            echo "<script>alert('Incorrect password. Please try again.'); location.href = 'login.php';</script>";
        }
    } else {
        echo "<script>alert('No user found with the provided username.'); location.href = 'login.php';</script>";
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
    <!-- The above 4 meta tags *must* come first in the head; any other head content must come *after* these tags -->

    <!-- Title -->
    <title>Login | Botanical Leaf Identification</title>

    <!-- Favicon -->
    <link rel="icon" href="img/core-img/favicon.ico">

    <!-- Core Stylesheet -->
    <link rel="stylesheet" href="style.css">
    <style>
        .contact-area {
            background-color: #f8f9fa;
            padding: 60px 0;
        }

        .card {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            background-color: white;
        }

        .section-heading h2 {
            color: #333;
            font-size: 28px;
            font-weight: bold;
        }

        .contact-form-area .form-group input {
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #ddd;
            width: 100%;
        }

        .contact-form-area .btn {
            width: 100%;
            background-color: #28a745;
            color: white;
            padding: 12px;
            border-radius: 5px;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        .contact-form-area .btn:hover {
            background-color: #218838;
        }

        .contact-area .container {
            max-width: 1140px;
        }
    </style>
</head>

<body>
    <!-- ##### Header Area Start ##### -->
    <header class="header-area">
    </header>

    <!-- ##### Contact Area Start ##### -->
    <section class="contact-area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <!-- Section Heading -->

                    <!-- Contact Form Area with Card Style -->
                    <div class="contact-form-area mb-100">
                        <div class="card p-4">
                            <div class="section-heading text-center mb-4">
                                <h2>Login Form</h2>
                            </div>
                            <form action="" method="post">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <input type="text" class="form-control" id="contact-name" name="username" placeholder="Your Name" required>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <input type="password" class="form-control" id="contact-password" name="password" placeholder="Your Password" required>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" name="login" class="btn mt-3">Login</button>
                                    </div>
                                    <div class="col-12 text-center mt-3">
                                        <p>Don't have an account? <a href="registration.php">Register here</a></p>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ##### Contact Area End ##### -->

    <!-- ##### All Javascript Files ##### -->
    <!-- jQuery-2.2.4 js -->
    <script src="js/jquery/jquery-2.2.4.min.js"></script>
    <!-- Popper js -->
    <script src="js/bootstrap/popper.min.js"></script>
    <!-- Bootstrap js -->
    <script src="js/bootstrap/bootstrap.min.js"></script>
    <!-- All Plugins js -->
    <script src="js/plugins/plugins.js"></script>
    <!-- Active js -->
    <script src="js/active.js"></script>
</body>

</html>