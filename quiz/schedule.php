<?php

function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$conn = new mysqli("localhost", "root", "", "quiz_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $course_id = "";
    $new_course_name = "";
    
    if ($_POST['new_course'] == 'yes') {
        $new_course_name = sanitize_input($_POST['new_course_name']);
        $sql_insert_course = "INSERT INTO courses (course_name) VALUES ('$new_course_name')";
        if ($conn->query($sql_insert_course) === TRUE) {
            $course_id = $conn->insert_id;
        } else {
            echo "Error: " . $sql_insert_course . "<br>" . $conn->error;
        }
    } else {
        $course_id = sanitize_input($_POST['course_id']);
    }

    $category = sanitize_input($_POST['category']);
    $exam_date = sanitize_input($_POST['exam_date']);

    $sql_insert_schedule = "INSERT INTO exam_schedule (course_id, category, exam_date) VALUES ('$course_id', '$category', '$exam_date')";
    if ($conn->query($sql_insert_schedule) === TRUE) {
        echo "Schedule created successfully";
    } else {
        echo "Error: " . $sql_insert_schedule . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Create Schedule</title>
</head>

<style>
        body {
            font-family: Arial, sans-serif;
            background-image: url("https://media.istockphoto.com/id/473423540/vector/3d-seamless-wallpaper-pattern.jpg?s=612x612&w=0&k=20&c=6NmJLue_gZaLvizdi44YcEfV55B0zKjGHF8IeUYVeDo=");
        }
        form {
            max-width: 600px;
            margin: 20px auto; 
            padding: 20px;
            background-color: white; 
            border: 2px solid black;
            border-radius: 5px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #333; 
        }
        input[type="text"],
        input[type="datetime-local"],
        select {
            width: calc(100% - 16px); 
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        input[type="radio"] {
            margin-right: 5px;
        }
        input[type="submit"] {
            background-color: #387ADF;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #67C6E3; 
        }
    
        #new_course_fields {
            display: none;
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
}

.menu a:hover {
    background-color: #ddd;
    color: black;
}
    </style>
</head>
<body>

<div class="sidebar">
    <h2><i class="fa-solid fa-house"></i>CREATE SCHEDULE</h2>
    <div id="menu" class="menu">
    <a href="admin.php" onclick="loadadmin()"><i class="fa-solid fa-layer-group"></i></i>Dashboard</a>
      <a href="insert_questions.php" onclick="loadCreateTest()"><i class="fa-solid fa-pen-to-square"></i>Create Test</a>
      <a href="schedule.php" onclick="loadSchedule()"><i class="fa-solid fa-right-from-bracket"></i>Create Schedule</a>
      <a href="manage_students.php"><i class="fa-solid fa-user"></i>Manage Students</a>
      <a href="result.php" onclick="loadViewResults()"><i class="fa-solid fa-square-poll-vertical"></i>View Results</a>
      <a href="admin_feedback.php" onclick="loadFeedback()"><i class="fa-solid fa-comments"></i>Feedback</a>
      <a href="logout.php" onclick="logout()"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
 
    </div>
  </div>
<body>
    <h2><center>Create Schedule</center></h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <label for="course_id">Select Course:</label>
        <select name="course_id" id="course_id">
            <?php
            $sql_select_courses = "SELECT * FROM courses";
            $result_courses = $conn->query($sql_select_courses);
            if ($result_courses->num_rows > 0) {
                while($row = $result_courses->fetch_assoc()) {
                    echo "<option value='" . $row["course_id"] . "'>" . $row["course_name"] . "</option>";
                }
            } else {
                echo "<option value=''>No courses available</option>";
            }
            ?>
        </select><br><br>
        <input type="radio" name="new_course" value="yes" id="new_course_yes">
        <label for="new_course_yes">Add New Course</label><br>
        <input type="radio" name="new_course" value="no" id="new_course_no" checked>
        <label for="new_course_no">Select Existing Course</label><br><br>
        <div id="new_course_fields" style="display: none;">
            New Course Name: <input type="text" name="new_course_name"><br><br>
        </div>
        Category: <input type="text" name="category"><br><br>
        Exam Date: <input type="datetime-local" name="exam_date"><br><br>
        <input type="submit" value="Submit">
    </form>

    <script>
    document.querySelector('input[name="new_course"]').addEventListener('change', function() {
        if (this.value === 'yes') {
            document.getElementById('new_course_fields').style.display = 'block';
        } else {
            document.getElementById('new_course_fields').style.display = 'none';
        }
    });
    </script>
</body>
</html>