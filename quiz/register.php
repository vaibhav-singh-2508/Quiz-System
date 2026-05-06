<?php
session_start();
include_once("config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname = sanitizeInput($_POST['fname']);
    $lname = sanitizeInput($_POST['lname']);
    $dob = sanitizeInput($_POST['dob']);
    $school = sanitizeInput($_POST['school']);
    $city = sanitizeInput($_POST['city']);
    $email = sanitizeInput($_POST['email']);
    $contact_number = sanitizeInput($_POST['contact_number']);
    $plain_password = $_POST['password'];

    $sql = "INSERT INTO users (fname, lname, dob, school, city, email, contact_number, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("ssssssss", $fname, $lname, $dob, $school, $city, $email, $contact_number, $plain_password);

        if ($stmt->execute()) {
            $stmt->close();
            header("location: login.php");
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }
    } else {
        echo "Error preparing statement: " . $conn->error;
    }

    $conn->close();
}
function sanitizeInput($input) {
    return htmlspecialchars(strip_tags($input));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <link rel="stylesheet" href="css/login.css">
    <title>Sign Up</title>
</head>
<body>
<form action="" method="POST">
    <center>
        <div class="container">
            <table border="0">
                <tr>
                    <td colspan="2">
                        <p class="header-text">Let's Get Started</p>
                     <h1> <b>  <p class="sub-text">Add Your Personal Details to Continue</p></h1>
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                        <label for="name" class="form-label">Name: </label>
                    </td>
                </tr>
                <tr>
                    <td class="label-td">
                        <input type="text" name="fname" class="input-text" placeholder="First Name" required>
                    </td>
                    <td class="label-td">
                        <input type="text" name="lname" class="input-text" placeholder="Last Name" required>
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                        <label for="dob" class="form-label">Date of Birth: </label>
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                        <input type="date" name="dob" class="input-text" required>
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2"></td>
                </tr>

                <tr>
                    <td class="label-td" colspan="2">
                        <label for="school" class="form-label">College: </label>
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                        <input type="text" id="school" name="school" class="input-text" placeholder="Enter College" required>
                    </td>
                </tr>

                <tr>
                    <td class="label-td" colspan="2">
                        <label for="city" class="form-label">City: </label>
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                        <select id="city" name="city" class="input-text" required>
                            <option value="" disabled selected>Select City</option>
                            <option value="ahmedabad">Ahmedabad</option>
                            <option value="surat">Surat</option>
                            <option value="vadodara">Vadodara</option>
                            <option value="rajkot">Rajkot</option>
                            <option value="navsari">Navsari</option>
                            <option value="bardoli">bardoli</option>
                            <option value="sachin">Sachin</option>
                            <option value="vapi">Vapi</option>
                            <option value="valsad">Valsad</option>
                            <option value="mumbai">Mumbai</option>
                            <option value="borivali">Borivali</option>
                            <option value="bandra">Bandra</option>

                        </select>
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                        <label for="Email" class="form-label">Email </label>
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                        <input type="email" name="email" class="input-text" placeholder="Enter your email" required>
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                        <label for="Contact Number" class="form-label">Contact number</label>
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                        <input type="text" name="contact_number" class="input-text" placeholder="Contact Number" required>
                    </td>
                </tr>

                <tr>
                    <td class="label-td" colspan="2">
                        <label for="password" class="form-label">Password: </label>
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                        <input type="password" id="password" name="password" class="input-text" placeholder="Enter Password" required>
                    </td>
                </tr>

                <tr>
                    <td>
                        <input type="reset" value="Reset" class="login-btn btn-primary-soft btn">
                    </td>
                    <td>
                        <input type="submit" value="Next" class="login-btn btn-primary btn">
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <br>
                        <label for="" class="sub-text" style="font-weight: 280;">Already have an account&#63; </label>
                        <a href="login.php" class="hover-link1 non-style-link">Login</a>
                        <br><br><br>
                    </td>
                </tr>
            </table>
        </div>
    </center>
</form>
</body>
</html>
