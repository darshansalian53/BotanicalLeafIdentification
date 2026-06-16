<?php
require_once 'include/connection.php';

if (isset($_POST['register'])) {

    // Get form inputs and sanitize them
    $u_name = mysqli_real_escape_string($conn, $_POST['username']);
    $u_email = mysqli_real_escape_string($conn, $_POST['email']);
    $u_phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $u_password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Check if the email is already registered
    $check_email = "SELECT * FROM registration WHERE email = '$u_email'";
    $email_result = mysqli_query($conn, $check_email);

    if (mysqli_num_rows($email_result) > 0) {
        echo "<script>alert('Email already registered. Please use a different email.');</script>";
    } else {
        // Insert new user into the database
        $sql = "INSERT INTO registration (username, email, phone, password, user_type, status, created_at) 
                VALUES ('$u_name', '$u_email', '$u_phone', '$u_password', 'User', 'Active', NOW())";

        $result = mysqli_query($conn, $sql);

        if ($result) {
            echo "<script>alert('You have registered successfully'); location.href='login.php';</script>";
        } else {
            echo "<script>alert('Unable to process your request');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Botanical Leaf Identification">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Register | Botanical Leaf Identification</title>

    <link rel="icon" href="img/core-img/favicon.ico">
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

    <!-- ##### Registration Area Start ##### -->
    <section class="contact-area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <!-- Section Heading -->

                    <!-- Registration Form Area with Card Style -->
                    <div class="contact-form-area mb-100">
                        <div class="card p-4">
                            <div class="section-heading text-center mb-4">
                                <h2>Registration Form</h2>
                            </div>

                            <form action="" method="post">
                                <div class="row">
                                    <!-- Username -->
                                    <div class="col-12">
                                        <div class="form-group">
                                            <input type="text" class="form-control" id="contact-name" name="username" placeholder="Your Username" required>
                                        </div>
                                    </div>
                                    <!-- Email -->
                                    <div class="col-12">
                                        <div class="form-group">
                                            <input type="email" class="form-control" id="contact-email" name="email" placeholder="Your Email" required>
                                        </div>
                                    </div>
                                    <!-- Phone -->
                                    <div class="col-12">
                                        <div class="form-group">
                                            <input type="text" class="form-control" id="contact-phone" name="phone" placeholder="Your Phone Number" required>
                                        </div>
                                    </div>
                                    <!-- Password -->
                                    <div class="col-12">
                                        <div class="form-group">
                                            <input type="password" class="form-control" id="contact-password" name="password" placeholder="Your Password" required>
                                        </div>
                                    </div>
                                    <!-- Submit Button -->
                                    <div class="col-12">
                                        <button type="submit" name="register" class="btn mt-3">Register</button>
                                    </div>
                                    <div class="col-12 text-center mt-3">
                                        <p>Already have an account? <a href="login.php">Login here</a></p>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ##### Registration Area End ##### -->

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