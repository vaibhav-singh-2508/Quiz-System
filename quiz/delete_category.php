<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Categories</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
    body{
        background-image: url(https://media.istockphoto.com/id/473423540/vector/3d-seamless-wallpaper-pattern.jpg?s=612x612&w=0&k=20&c=6NmJLue_gZaLvizdi44YcEfV55B0zKjGHF8IeUYVeDo=);
        background-size: cover;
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

    .content {
        margin-left: 250px; 
        padding: 20px; 
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        background-color: rgba(255, 255, 255, 1); 
    }

    th, td {
        padding: 8px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    th {
        background-color: #333;
        color: white;
    }

    td form {
        display: inline; 
    }
    button[name="delete"]:hover {
        background-color: red;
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
    <h2><i class="fa-solid fa-house"></i>DELETE EXAMS</h2>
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

<div class="content">
    <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "quiz_db";

    $conn = new mysqli($servername, $username, $password, $database);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sqlFetchCategories = "SELECT DISTINCT category FROM questions";
    $result = $conn->query($sqlFetchCategories);

    if ($result->num_rows > 0) {
        echo "<h2>Categories</h2>";
        echo "<table>";
        echo "<tr><th>Category</th><th>Action</th></tr>";
        while ($row = $result->fetch_assoc()) {
            $category = $row["category"];
            echo "<tr><td>$category</td>";
            echo "<td><form method='post'><input type='hidden' name='category' value='$category'><button type='submit' name='delete'>Delete</button></form></td></tr>";
        }
        echo "</table>";

        if (isset($_POST['delete'])) {
            $categoryToDelete = $_POST['category'];
            $sqlDeleteData = "DELETE FROM questions WHERE category = '$categoryToDelete'";
            if ($conn->query($sqlDeleteData) === TRUE) {
                echo "Data in category '$categoryToDelete' deleted successfully from the questions table.";
                echo "<meta http-equiv='refresh' content='0'>";
            } else {
                echo "Error deleting data: " . $conn->error;
            }
        }
    } else {
        echo "No categories found in the questions table.";
    }
    $conn->close();
    ?>
</div>

</body>
</html>
