<?php
include("connect.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['useremail'];
    $password = $_POST['userpassword'];

    $isAdmin = false;

    $stmt = $conn->prepare("SELECT email, password FROM admins WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $isAdmin = true;
    }

    $stmt->close();

    if (!$isAdmin) {
        $stmt = $conn->prepare("SELECT email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($stored_email, $stored_password);
            $stmt->fetch();

            if ($password === $stored_password) {
                $_SESSION['user'] = $email;
                header("location: student/dashboard.php");
                exit();
            } else {
                $error = "Wrong credentials: Invalid email or password";
            }
        } else {
            $error = "Wrong credentials: Invalid email or password";
        }

        $stmt->close();
    } else {
        $stmt = $conn->prepare("SELECT name FROM admins WHERE email = ? AND password = ?");
        $stmt->bind_param("ss", $email, $password);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $_SESSION['admin'] = $email;
            header("location: admin.php");
            exit();
        } else {
            $error = "Wrong credentials: Invalid email or password";
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/login.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
body {
            background-image: url('https://img.freepik.com/free-vector/hand-drawn-school-supplies-pattern-background_23-2150855728.jpg');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center center;
            height: 100vh; 
            margin: 0; 
        }
        .logo {
            width: 50px;
            height: auto;
            transition: transform 0.3s ease-in-out;
        }
        .logo:hover {
            transform: scale(1.2);
        }
        .label-td {
            position: relative;
        }
        .input-text {
            padding-right: 60px;
        }
        .logo-position {
            position: absolute;
            top: 40%;
            right: -60px; 
            transform: translateY(-50%);
        }
</style>
</head>
<body>
    <center>
        <div class="container">
            <table border="0" style="margin: 0;padding: 0;width: 60%;">
                <tr>
                    <td>
                        <p class="header-text">Welcome</p>
                    </td>   
                </tr>
                <tr>
                    <td>
                        <p class="sub-text">Login with your details to continue</p>
                    </td>
                </tr>
                <form action="" method="POST">
                    <tr>
                        <td class="label-td">
                            <label for="useremail" class="form-label">Email: </label>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-td">
                        <input type="email" name="useremail" class="input-text" placeholder="Email Address"  required>
                        <i class="fa-solid fa-user logo logo-position"></i>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-td">
                            <label for="userpassword" class="form-label">Password: </label>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-td">
                            <input type="password" name="userpassword" class="input-text" placeholder="Password" required>
                            <i class="fa-solid fa-key logo logo-position"></i>
                        </td>
                    </tr>
                    <tr>
                        <td><br>
                            <?php echo $error ? '<label for="promter" class="form-label" style="color: rgb(255, 62, 62);text-align: center;">' . $error . '</label>' : ''; ?>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <input type="submit" value="Login" class="login-btn btn-primary btn">
                        </td>
                    </tr>
                </form>
                <tr>
                    <td>
                        <br>
                        <a href="student/sindex.php" class="hover-link1 non-style-link" style="float:;">Student Login here?</a><br>
                        <br>
                       <br>
                    </td>
                </tr>
            </table>
        </div>
    </center>
</body>
</html>
