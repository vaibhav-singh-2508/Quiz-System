<?php
include_once 'connect.php';

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $courseName = $_POST["course_name"];
    $yearName = $_POST["year_name"];
    $subjectName = $_POST["subject_name"];

    $checkCourseQuery = "SELECT * FROM courses WHERE course_name = ?";
    $stmtCheckCourse = $conn->prepare($checkCourseQuery);
    $stmtCheckCourse->bind_param("s", $courseName);
    $stmtCheckCourse->execute();
    $resultCourse = $stmtCheckCourse->get_result();

    $checkYearQuery = "SELECT * FROM years WHERE year_name = ?";
    $stmtCheckYear = $conn->prepare($checkYearQuery);
    $stmtCheckYear->bind_param("s", $yearName);
    $stmtCheckYear->execute();
    $resultYear = $stmtCheckYear->get_result();

    if ($resultCourse->num_rows == 0) {
        $stmtCourses = $conn->prepare("INSERT INTO courses (course_name) VALUES (?)");
        $stmtCourses->bind_param("s", $courseName);
        if (!$stmtCourses->execute()) {
            echo "Error inserting course: " . $stmtCourses->error;
        }
        $stmtCourses->close();
    }

    if ($resultYear->num_rows == 0) {
        $stmtYears = $conn->prepare("INSERT INTO years (year_name) VALUES (?)");
        $stmtYears->bind_param("s", $yearName);
        if (!$stmtYears->execute()) {
            echo "Error inserting year: " . $stmtYears->error;
        }
        $stmtYears->close();
    }

    $stmtSubjects = $conn->prepare("INSERT INTO subjects (subject_name) VALUES (?)");
    $stmtSubjects->bind_param("s", $subjectName);

    if ($stmtSubjects->execute()) {
        echo "Record inserted successfully!";
    } else {
        echo "Error inserting subject: " . $stmtSubjects->error;
    }

    $stmtSubjects->close();

    $stmtCheckCourse->close();
    $stmtCheckYear->close();
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
    margin-right: 500px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: left;
}

th {
    background-color: #595959;
}

tr:hover {
    background-color: #f5f5f5;
}
    input, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #007bff;
            color: #fff;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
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
}

.menu a {
    padding: 15px;
    text-decoration: none;
    font-size: 18px;
    color: white;
    display: block;
    transition: 0.3s;
}

.menu a:hover {
    background-color: #ddd;
    color: black;
}
    </style>
</head>
<body>
<div class="sidebar">
    <h2><i class="fa-solid fa-house"></i>ADD TEST</h2>
    <div id="menu" class="menu">
        <a href="admin.php" onclick="loadadmin()"><i class="fa-solid fa-layer-group"></i></i>Dashboard</a>
        <a href="insert_questions.php" onclick="loadCreateTest()"><i class="fa-solid fa-pencil"></i>Create Test</a>
        <div class="submenu">
            <div class="subcategories">
                <a href="createexam.php" onclick="loadSubCategory1()"><i class="fa-solid fa-plus"></i>Add New Exam</a>
                <a href="question_update.php" onclick="loadSubCategory2()"><i class="fa-solid fa-pen-to-square"></i>Edit Question</a>   
                <a href="delete_category.php" onclick="loadSubCategory3()"><i class="fa-solid fa-pen-to-square"></i>Delete Category</a>
            </div>
        </div>
        <a href="manage_students.php"><i class="fa-solid fa-user"></i>Manage Students</a>
        <a href="schedule.php" onclick="loadSchedule()">  <i class="fa-solid fa-calendar-days"></i>Create Schedule</a>
        <a href="result.php" onclick="loadViewResults()"><i class="fa-solid fa-square-poll-vertical"></i>View Results</a>
        <a href="admin_feedback.php" onclick="loadFeedback()"><i class="fa-solid fa-comments"></i>Feedback</a>
        <a href="logout.php" onclick="logout()"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
    </div>
</div>
<div class="container">
    <center><h2>Create Exam</h2></center>
    <form action="" method="post">
        <label for="course_name">Course Name:</label>
        <input type="text" name="course_name" ><br>

        <label for="year_name">Year Name:</label>
        <input type="text" name="year_name"><br>

        <label for="subject_name">Subject Name:</label>
        <input type="text" name="subject_name" required><br>

        <input type="submit" value="Add">
    </form>
</div>
</body>
</html>
