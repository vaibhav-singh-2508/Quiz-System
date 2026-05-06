<?php
require_once("connect.php");
session_start();

function connectToDatabase($host, $user, $password, $database) {
    $conn = new mysqli($host, $user, $password, $database);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    return $conn;
}

$db_host_quiz = "localhost";
$db_user_quiz = "root";
$db_pass_quiz = "";
$db_name_quiz = "quiz_db";

if (!isset($_SESSION['login_active'])) {
    header("Location: login.php"); 
    exit();
}

$userId = $_SESSION['login_active']['id'];
$conn = connectToDatabase($db_host_quiz, $db_user_quiz, $db_pass_quiz, $db_name_quiz);

$userQuery = "SELECT * FROM users WHERE id = $userId";
$userResult = $conn->query($userQuery);

if ($userResult->num_rows > 0) {
    $userData = $userResult->fetch_assoc();
} else {
    echo 'Error: User not found';
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_profile'])) {

    $newName = isset($_POST['new_name']) ? $_POST['new_name'] : '';
    $newEmail = isset($_POST['new_email']) ? $_POST['new_email'] : '';
    $newDob = isset($_POST['new_dob']) ? $_POST['new_dob'] : '';
    $newSchool = isset($_POST['new_school']) ? $_POST['new_school'] : '';
    $newCity = isset($_POST['new_city']) ? $_POST['new_city'] : '';
    $newContactNumber = isset($_POST['new_contact_number']) ? $_POST['new_contact_number'] : '';
    $newCourse = isset($_POST['new_course']) ? $_POST['new_course'] : '';

    $updateQuery = "UPDATE users SET 
                    name = '$newName', 
                    email = '$newEmail', 
                    dob = '$newDob', 
                    school = '$newSchool', 
                    city = '$newCity', 
                    contact_number = '$newContactNumber', 
                    course = '$newCourse'
                    WHERE id = $userId";

    $updateResult = $conn->query($updateQuery);

    if ($updateResult) {
        echo '........................................................  Profile updated successfully';
    } else {
        echo 'Error updating profile: ' . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Edit Profile</title>
    <style>
        .sidebar {
        width: 250px;
        height: 100%;
        background: #DFF5FF;
        position: fixed;
        top: 0;
        left: 0;
        overflow-x: hidden;
        padding-top: 20px;
        color: #000000;
        z-index: 1;
        font-weight: bold; 
      }


        .sidebar h2 {
            text-align: center;
            color: black;
            margin-bottom: 30px;
        }

        .menu a {
            padding: 15px;
            text-decoration: none;
            font-size: 18px;
            color: black;
            display: block;
            transition: 0.3s;
        }

        .menu a:hover {
            background-color: #555;
            color: white;
        }
     body {
            font-family: Arial, sans-serif;
            background-color: #B5C0D0;
            margin: 0;
            padding: 0;
        }

        .container {
    background: #DFF5FF;
    color: ; 
    border: 1px solid black;
    max-width: 1000px;
    margin: 30px auto;
    margin-right: 160px; 
    padding: 30px;
    border-radius: 8px;
    }
        .box {
            border: 2px solid black;
        }

        .container h2 {
            margin-bottom: 20px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 10px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 10px;
        }

        input[type="text"],
        input[type="email"],
        input[type="date"] {
            width: calc(100% - 22px);
            padding: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="date"]:focus {
            outline: none;
            border-color: #719ECE;
        }

        .btn {
            background-color: #2196F3;
            color: white;
            padding: 16px 20px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            width: 100%;
        }

        .btn:hover {
            background-color: #0b7dda;
        }

    </style>
</head>
<body>
<div class="sidebar">
        <h2><i class="fa-solid fa-school"></i>Student Panel</h2>
        <div id="menu" class="menu">
            <a href="#" onclick="loadadmin()"><i class="fa-solid fa-layer-group"></i></i>Dashboard</a>
            <a href="view_schedule.php" onclick="loadViewSchedule()"><i class="fa-solid fa-calendar-days"></i>View Schedule</a>
            <a href="histroy.php" onclick="loadViewResults()"><i class="fa-solid fa-book"></i>Histroy</a>
            <a href="leaderboard.php" onclick="loadViewResults()"><i class="fa-solid fa-square-poll-vertical"></i>Leaderboard</a>
            <a href="feedback.php" onclick="loadCreateTest()"><i class="fa-solid fa-pen-to-square"></i>feedback</a>
            <a href="logout.php" onclick="logout()"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
        </div>
    </div>

<div class="container">
    <h2>Edit Profile</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <div class="form-group">
            <label for="new_name">Name:</label>
            <input type="text" class="form-control" id="new_name" name="new_name" value="<?php echo isset($userData['name']) ? htmlspecialchars($userData['name']) : ''; ?>">
        </div>
        <div class="form-group">
            <label for="new_email">Email:</label>
            <input type="email" class="form-control" id="new_email" name="new_email" value="<?php echo isset($userData['email']) ? htmlspecialchars($userData['email']) : ''; ?>">
        </div>
        <div class="form-group">
            <label for="new_dob">Date of Birth:</label>
            <input type="date" class="form-control" id="new_dob" name="new_dob" value="<?php echo isset($userData['dob']) ? htmlspecialchars($userData['dob']) : ''; ?>">
        </div>
        <div class="form-group">
            <label for="new_school">School:</label>
            <input type="text" class="form-control" id="new_school" name="new_school" value="<?php echo isset($userData['school']) ? htmlspecialchars($userData['school']) : ''; ?>">
        </div>
        <div class="form-group">
            <label for="new_city">City:</label>
            <input type="text" class="form-control" id="new_city" name="new_city" value="<?php echo isset($userData['city']) ? htmlspecialchars($userData['city']) : ''; ?>">
        </div>
        <div class="form-group">
            <label for="new_contact_number">Contact Number:</label>
            <input type="text" class="form-control" id="new_contact_number" name="new_contact_number" value="<?php echo isset($userData['contact_number']) ? htmlspecialchars($userData['contact_number']) : ''; ?>">
        </div>
        <div class="form-group">
            <label for="new_course">Course:</label>
            <input type="text" class="form-control" id="new_course" name="new_course" value="<?php echo isset($userData['course']) ? htmlspecialchars($userData['course']) : ''; ?>">
        </div>
        <button type="submit" class="btn" name="update_profile">Update Profile</button>
    </form>
</div>

</body>
</html>
