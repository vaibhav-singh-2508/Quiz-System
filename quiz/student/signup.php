<?php
function sanitizeInput($input) {
    $sanitizedInput = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    return $sanitizedInput;
}

require_once("connect.php");
session_start();

$db_host_users = "localhost";
$db_user_users = "root";
$db_pass_users = "";
$db_name_users = "quiz_db";

$conn_users = new mysqli($db_host_users, $db_user_users, $db_pass_users, $db_name_users);

if ($conn_users->connect_error) {
    die("Connection failed: " . $conn_users->connect_error);
}

$questions_db_host = "localhost";
$questions_db_user = "root";
$questions_db_pass = "";
$questions_db_name = "quiz_db";

$conn_questions = new mysqli($questions_db_host, $questions_db_user, $questions_db_pass, $questions_db_name);

if ($conn_questions->connect_error) {
    die("Connection failed: " . $conn_questions->connect_error);
}

$sql = "SELECT DISTINCT category FROM questions";
$result = $conn_questions->query($sql);

if ($result->num_rows > 0) {
    $categories = array();
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row['category'];
    }
} else {
    $categories = array();
}

$sql_courses = "SELECT DISTINCT course FROM questions";
$result_courses = $conn_questions->query($sql_courses);

if ($result_courses->num_rows > 0) {
    $courses = array();
    while ($row_course = $result_courses->fetch_assoc()) {
        $courses[] = $row_course['course'];
    }
} else {
    $courses = array();
}

if (isset($_POST['signup'])) {
    $stmt = $conn_users->prepare("INSERT INTO users (name, email, password, dob, school, city, contact_number, course) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

    if (!$stmt) {
        die("Error in prepare statement: " . $conn_users->error);
    }

    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $dob = sanitizeInput($_POST['dob']);
    $school = sanitizeInput($_POST['school']);
    $city = sanitizeInput($_POST['city']);
    $contact_number = sanitizeInput($_POST['contact_number']);
    $course = sanitizeInput($_POST['course']);

    $stmt->bind_param("ssssssss", $name, $email, $password, $dob, $school, $city, $contact_number, $course);

    if ($stmt->execute()) {
        $_SESSION['msg'] = "You have Signed Up Successfully";
        $_SESSION['class'] = "text-bg-success";
        header("Location: sindex.php");
        exit();
    } else {
        $_SESSION['msg'] = "Sign Up failed";
        $_SESSION['class'] = "text-bg-danger";
        header("Location: sindex.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <title>Quiz SignUp</title>
    <style>  
        .box {
            border: 2px solid black;
        }
        .mb-4 {
            border: 2px solid black;
        }
        .img {
            background-image: url(https://media.istockphoto.com/id/1582361888/photo/metallic-question-marks-illuminated-by-blue-and-pink-lights-on-blue-and-pink-background.webp?b=1&s=170667a&w=0&k=20&c=hu4_lJFTeTsO4mYfIsomq3Xg4magwAHaJddJaBHvSUo=);
            height: 200px;
        }
        .img-2 {
            background-image: url(https://www.shutterstock.com/shutterstock/videos/16982824/thumb/1.jpg?ip=x480);
            height: 200px;
        }
    </style>
</head>
<body>
    <section class="main-section">
        <div class="container">
            <div class="row justify-content-center align-items-center" style="height:100vh;">
                <div class="col-md-7 col-lg-4">
                    <div class="box rounded">
                        <div class="img-2"></div>
                        <div class="login-box p-5">
                            <h2 class="pb-4">Sign Up</h2>
                            <form action="" method="post">
                                <div class="mb-4">
                                    <input type="text" class="form-control" placeholder="Enter Name" name="name" required>
                                </div>
                                <div class="mb-4">
                                    <input type="email" class="form-control" placeholder="Enter Email address" name="email" required>
                                </div>
                                <div class="mb-4">
                                    <input type="password" class="form-control" placeholder="Enter Password" name="password" required>
                                </div>
                                <div class="mb-4">
                                    <input type="date" class="form-control" placeholder="Date of birth" name="dob" required>
                                </div>
                                <div class="mb-4">
                                    <input type="text" class="form-control" placeholder="School" name="school" required>
                                </div>
                                <div class="mb-4">
                                    <input type="text" class="form-control" placeholder="City" name="city" required>
                                </div>
                                <div class="mb-4">
                                    <input type="text" class="form-control" placeholder="Contact number" name="contact_number" required>
                                </div>
                                <div class="mb-4">
                                    <label for="course" class="form-label">Select Course</label>
                                    <select class="form-select" name="course" id="course" required>
                                        <option value="" selected disabled>Select Course</option>
                                        <?php
                                        foreach ($courses as $course) {
                                            echo "<option value=\"$course\">$course</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary-1" name="signup">Sign Up</button>
                                </div>
                            </form>

                            <div class="py-4 text-center">
                                <a href="sindex.php" class="link">Login</a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
