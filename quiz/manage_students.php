<?php
include_once 'connect.php';

function createUser($conn, $name, $email, $password, $dob, $school, $city, $contact_number) {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (name, email, password, dob, school, city, contact_number) VALUES ('$name', '$email', '$hashedPassword', '$dob', '$school', '$city', '$contact_number')";
    return $conn->query($sql);
}

function getAllUsers($conn) {
    $sql = "SELECT * FROM users";
    $result = $conn->query($sql);

    if (!$result) {
        return false;
    }

    $users = [];
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }

    return $users;
}

function deleteUser($conn, $id) {
    $sql = "DELETE FROM users WHERE id=$id";
    return $conn->query($sql);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['create_user'])) {
        $name = isset($_POST['name']) ? $_POST['name'] : '';
        $email = isset($_POST['email']) ? $_POST['email'] : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        $dob = isset($_POST['dob']) ? $_POST['dob'] : '';
        $school = isset($_POST['school']) ? $_POST['school'] : '';
        $city = isset($_POST['city']) ? $_POST['city'] : '';
        $contact_number = isset($_POST['contact_number']) ? $_POST['contact_number'] : '';

        if (createUser($conn, $name, $email, $password, $dob, $school, $city, $contact_number)) {
            echo "User created successfully";
        } else {
            echo "Error creating user: " . $conn->error;
        }
    } elseif (isset($_POST['action']) && $_POST['action'] == 'delete_user') {
        $userId = isset($_POST['user_id']) ? $_POST['user_id'] : '';
        if (deleteUser($conn, $userId)) {
            echo "User deleted successfully";
        } else {
            echo "Error deleting user: " . $conn->error;
        }
    }
}

$users = getAllUsers($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Manage Users</title>
    <style>
    body {
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    background-image: url("https://media.istockphoto.com/id/473423540/vector/3d-seamless-wallpaper-pattern.jpg?s=612x612&w=0&k=20&c=6NmJLue_gZaLvizdi44YcEfV55B0zKjGHF8IeUYVeDo=");
    background-size: cover;
}

.container {
    max-width: 900px;
    margin: 20px auto;
    background-color: #fff;
    padding: 40px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    margin-right: 190px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}


th, td {
            border:  1px solid black;
            padding: 8px;
            text-align: left;
}

th {
            background-color: #222831;
            color: white;
        }

tr:hover {
    background-color: #f5f5f5;
}

input[type=text], input[type=date], input[type=email], input[type=password] {
    width: 100%;
    padding: 12px 20px;
    margin: 8px 0;
    box-sizing: border-box;
}

input[type=submit] {
    background-color: #4CAF50;
    color: white;
    padding: 14px 20px;
    margin: 8px;
    border: none;
    cursor: pointer;
    border-radius: 4px;
}

input[type=submit]:hover {
    background-color: #45a049;
}
.delete-button{
    background-color: red;
}

.sidebar {
    width: 250px;
    height: 100%;
    background-color: #333;
    position: fixed;
    top: 0;
    left: 0;
    overflow-x: hidden;
    padding-top: 20px;
}

.sidebar h2 {
    color: white;
    text-align: center;
    margin-bottom: 30px;
    font-weight: bold;
}

.menu a {
    padding: 15px;
    text-decoration: none;
    font-size: 18px;
    color: white;
    display: block;
    transition: 0.3s;
    font-weight:bold;
}

.menu a:hover {
    background-color: #ddd;
    color: black;
}
.submenu {
        display: flex;
        flex-direction: column;
    }

    .submenu a {
        padding: 15px;
        color: #333;
        text-decoration: none;
        cursor: pointer;
    }

    .subcategories {
        display: flex;
        flex-direction: column;
        margin-left: 50px; 
    }

    .subcategories a {
        padding: 10px;
        color: #fff;
        text-decoration: none;
        cursor: pointer;
    }

    .subcategories a:hover {
        background-color: #ddd;
    }
</style>
</head>
<body>
<div class="sidebar">
    <h2><i class="fa-solid fa-house"></i>MANAGE STUDENTS</h2>
    <div id="menu" class="menu">
    <a href="admin.php" onclick="loadadmin()"><i class="fa-solid fa-layer-group"></i></i>Dashboard</a>
      <a href="insert_questions.php" onclick="loadCreateTest()"><i class="fa-solid fa-pen-to-square"></i>Create Test</a>
      <a href="schedule.php" onclick="loadSchedule()"><i class="fa-solid fa-right-from-bracket"></i>Create Schedule</a>
      <a href="manage_students.php"><i class="fa-solid fa-user"></i>Manage Students</a>
      <div class="submenu">
            <div class="subcategories">
                <a href="registereds.php" onclick="loadSubCategory1()"><i class="fa-solid fa-address-book"></i>Schedule Registered</a>
            </div>
        </div>
      <a href="result.php" onclick="loadViewResults()"><i class="fa-solid fa-square-poll-vertical"></i>View Results</a>
      <a href="admin_feedback.php" onclick="loadFeedback()"><i class="fa-solid fa-comments"></i>Feedback</a>
      <a href="logout.php" onclick="logout()"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
    </div>
  </div>
  <div class="container">
   <center> <h2>Manage Users</h2>

   
    <?php
    if ($users !== false) {
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Password</th><th>Date of Birth</th><th>School</th><th>City</th><th>Contact Number</th><th>Action</th></tr>";
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>{$user['id']}</td>";
            echo "<td>" . (isset($user['name']) ? $user['name'] : '') . "</td>";
            echo "<td>" . (isset($user['email']) ? $user['email'] : '') . "</td>";
            echo "<td></td>";
            echo "<td>" . (isset($user['dob']) ? $user['dob'] : '') . "</td>";
            echo "<td>" . (isset($user['school']) ? $user['school'] : '') . "</td>";
            echo "<td>" . (isset($user['city']) ? $user['city'] : '') . "</td>";
            echo "<td>" . (isset($user['contact_number']) ? $user['contact_number'] : '') . "</td>";
            echo "<td>";
            
        
            echo "<form method='post' action='" . htmlspecialchars($_SERVER["PHP_SELF"]) . "'>";
              echo "<input type='hidden' name='user_id' value='{$user['id']}'>";
              echo "<input type='hidden' name='action' value='delete_user'>";
              echo "<button type='submit' class='delete-button'><i class='fas fa-trash-alt'></i> Delete</button>";
            echo "</form>";

        
            echo "</td>";
        
            echo "</tr>";
        }
        

        echo "</table>";
    } else {
        echo "Error fetching users.";
    }
    ?>
</div>
<script src="js/scripts.js"></script>
</body>
</html>