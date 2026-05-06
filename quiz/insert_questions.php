<?php
include_once 'connect.php';

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$coursesResult = $conn->query("SELECT * FROM courses");
if (!$coursesResult) {
    die("Error fetching courses: " . $conn->error);
}

$yearsResult = $conn->query("SELECT * FROM years");
if (!$yearsResult) {
    die("Error fetching years: " . $conn->error);
}

$subjectsResult = $conn->query("SELECT * FROM subjects");
if (!$subjectsResult) {
    die("Error fetching subjects: " . $conn->error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $courseID = $_POST["stream"];
    $yearID = $_POST["year"];
    $subjectID = $_POST["subject"];

    $courseNameResult = $conn->query("SELECT course_name FROM courses WHERE course_id = $courseID");
    $yearNameResult = $conn->query("SELECT year_name FROM years WHERE year_id = $yearID");
    $subjectNameResult = $conn->query("SELECT subject_name FROM subjects WHERE subject_id = $subjectID");

    if (!$courseNameResult || !$yearNameResult || !$subjectNameResult) {
        die("Error fetching course, year, or subject names: " . $conn->error);
    }

    $courseName = $courseNameResult->fetch_assoc()['course_name'];
    $yearName = $yearNameResult->fetch_assoc()['year_name'];
    $subjectName = $subjectNameResult->fetch_assoc()['subject_name'];

    $category = "$courseName - $yearName - $subjectName";

    $question_text = $_POST["question_text"];
    $option_a = $_POST["option_a"];
    $option_b = $_POST["option_b"];
    $option_c = $_POST["option_c"];
    $option_d = $_POST["option_d"];
    $correct_answer = strtoupper($_POST["correct_answer"]);

    $stmt = $conn->prepare("INSERT INTO questions (question_text, option_a, option_b, option_c, option_d, correct_answer, category, course_id, year_id, subject_id, course) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssssss", $question_text, $option_a, $option_b, $option_c, $option_d, $correct_answer, $category, $courseID, $yearID, $subjectID, $courseName);

    if ($stmt->execute()) {
        echo "";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
</head>
<body>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
    body {
        margin: 0;
        padding: 0;
        font-family: 'Arial', sans-serif;
        display: flex;
        justify-content: center;
        align-items: left;
        min-height: 100vh;
        background-image: url(https://media.istockphoto.com/id/473423540/vector/3d-seamless-wallpaper-pattern.jpg?s=612x612&w=0&k=20&c=6NmJLue_gZaLvizdi44YcEfV55B0zKjGHF8IeUYVeDo=);
        background-size: cover;
    }

    .overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.7);
        z-index: -1;
    }

    .container {
        position: relative;
        z-index: 1;
        max-width: 800px;
        margin: 20px;
        background-color: #fff;
        padding: 40px;
        border-radius: 8px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    }   

    .questions-container {
        max-width: 50%;
        margin: 20px;
        background-color: #fff;
        padding: 40px;
        border-radius: 8px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    }

    h2 {
        text-align: center;
        color: #333;
    }

    form {
        max-width: 400px;
        margin: 20px auto;
    }

    label {
        margin-top: 10px;
        color: #333;
    }

    input {
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 4px;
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

    .question-list {
        list-style: none;
        padding: 25px;
    }

    .question-item {
        border: 1px solid #ddd;
        padding: 15px;
        margin-bottom: 15px;
        border-radius: 8px;
    }

    .question-item p {
        color: #333;
        margin-bottom: 10px;
    }

    .options-list li {
        margin-bottom: 8px;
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
    <title>Add Exam Questions</title>
</head>
<body>

<div class="sidebar">
    <h2><i class="fa-solid fa-house"></i>INSERT EXAM QUESTIONS</h2>
    <div id="menu" class="menu">
        <a href="admin.php" onclick="loadadmin()"><i class="fa-solid fa-layer-group"></i></i>Dashboard</a>
        <a href="insert_questions.php" onclick="loadCreateTest()"><i class="fa-solid fa-pencil"></i>Create Test</a>
        <div class="submenu">
            <div class="subcategories">
                <a href="createexam.php" onclick="loadSubCategory1()"><i class="fa-solid fa-plus"></i>Add New Exam</a>
                <a href="question_update.php" onclick="loadSubCategory2()"><i class="fa-solid fa-pen-to-square"></i>Edit Questions</a>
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
<form action="insert_questions.php" method="post">
<label for="stream">Stream:</label>
        <select name="stream" id="stream" required>
            <?php
            while ($course = $coursesResult->fetch_assoc()) {
                echo "<option value='{$course['course_id']}'>{$course['course_name']}</option>";
            }
            ?>
        </select><br>

        <label for="year">Year:</label>
        <select name="year" id="year" required>
            <?php
            while ($year = $yearsResult->fetch_assoc()) {
                echo "<option value='{$year['year_id']}'>{$year['year_name']}</option>";
            }
            ?>
        </select><br>

        <label for="subject">Subject:</label>
        <select name="subject" id="subject" required>
            <?php
            while ($subject = $subjectsResult->fetch_assoc()) {
                echo "<option value='{$subject['subject_id']}'>{$subject['subject_name']}</option>";
            }
            ?>
        </select><br>

    <label for="question_text">Question:</label>
    <input type="text" name="question_text" required><br>

    <label for="option_a">Option A:</label>
    <input type="text" name="option_a" required><br>

    <label for="option_b">Option B:</label>
    <input type="text" name="option_b" required><br>

    <label for="option_c">Option C:</label>
    <input type="text" name="option_c" required><br>

    <label for="option_d">Option D:</label>
    <input type="text" name="option_d" required><br>

    <label for="correct_answer">Correct Answer (A, B, C, or D):</label>
    <input type="text" name="correct_answer" required><br>

    <input type="submit" value="Add Question">
</form>
</div>
</div>
</body>
</html>