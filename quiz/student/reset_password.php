<?php
session_start(); 
include("connect.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['useremail'];
    $password = $_POST['userpassword'];

    if ($_SESSION['student_email'] !== $email) {
        $error = "You are not authorized to change this password.";
    } else {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Invalid email format";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
            $stmt->bind_param("ss", $hashed_password, $email);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $error = "Password reset successfully! you will be redirected to the login page.";
                header("Refresh: 2; URL=dashboard.php");
            } else {
                $error = "Failed to reset password. Please try again.";
            }

            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            background-image: url("https://st2.depositphotos.com/6440552/10272/i/450/depositphotos_102723992-stock-photo-infinite-question-marks.jpg");
            background-size: cover;
        }

        .container {
            width: 20%;
            margin: 50px auto;
            background-color: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .header-text {
            font-size: 24px;
            font-weight: bold;
            margin: 0;
        }

        .sub-text {
            font-size: 16px;
            margin: 0;
            color: #333;
        }

        form {
            margin-top: 20px;
        }

        .label-td {
            padding: 10px 0;
            position: relative;
        }

        .form-label {
            font-size: 16px;
            margin-bottom: 5px;
            display: block;
        }

        .input-text {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .logo {
            position: absolute;
            top: 65%;
            right: 10px;
            transform: translateY(-50%);
            color: #555;
        }

        .login-btn {
            background-color: #4CAF50;
            color: #fff;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        .login-btn:hover {
            background-color: #858585;
        }

        .error-message {
            color: #ff3d3d;
            text-align: center;
            margin-top: 10px;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <center>
        <div class="container">
            <p class="header-text">Password Reset</p>
            <p class="sub-text"></p>
            <form action="" method="POST">
                <div class="label-td">
                    <label for="useremail" class="form-label">Email:</label>
                    <input type="email" name="useremail" class="input-text" placeholder="Enter Registered Email ID" required>
                    <i class="fa-solid fa-user logo logo-position"></i>
                </div>
                <div class="label-td">
                    <label for="userpassword" class="form-label">New Password:</label>
                    <input type="password" name="userpassword" class="input-text" placeholder="New Password" required>
                    <i class="fa-solid fa-key logo logo-position"></i>
                </div>
                <div>
                    <?php echo $error ? '<p class="error-message">' . $error . '</p>' : ''; ?>
                </div>
                <div>
                    <button type="submit" class="login-btn btn-primary btn">
                        Reset Password
                        <i class="fa-solid fa-lock"></i>
                    </button>
                        <a href="student/dashboard.php" class="login-btn btn-primary btn">
                        Go Back
                        <i class="fa-solid fa-backward"></i>
                    </a>
                </div>
            </form>
        </div>
    </center>
</body>
</html>
