<?php
include('connect.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Questions List</title>
    <style>
       
       body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding-left: 260px; 
            background-color: #f0f0f0;
            color: #000;
            background-image: url("https://media.istockphoto.com/id/473423540/vector/3d-seamless-wallpaper-pattern.jpg?s=612x612&w=0&k=20&c=6NmJLue_gZaLvizdi44YcEfV55B0zKjGHF8IeUYVeDo=");
        }

        h2 {
            color: black;
            text-align: center;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #fff;
            border: 1px solid black;
        }

        th, td {
            border:  1px solid black;
            padding: 8px;
            text-align: left;
        }
        tr:hover {
                 background-color: #F7EEDD;
            }

        th {
            background-color: #222831;
            color: white;
        }

        form {
            margin-top: 10px;
            text-align: center;
        }

        label {
            margin-right: 5px;
        }

        input[type="text"] {
            padding: 5px;
        }

        input[type="submit"] {
            padding: 5px 10px;
            background-color: #008DDA;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #41C9E2;
        }

        input[type="submit"].update {
            background-color: #0D9276;
        }

        input[type="submit"].update:hover {
            background-color: #d32f2f;
        }

        a {
            text-decoration: none;
            color: #333;
        }

        a:hover {
            text-decoration: underline;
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
    <h2><i class="fa-solid fa-house"></i>UPDATE QUESTIONS</h2>
    <div id="menu" class="menu">
        <a href="admin.php" onclick="loadadmin()"><i class="fa-solid fa-layer-group"></i></i>Dashboard</a>
        <a href="insert_questions.php" onclick="loadCreateTest()"><i class="fa-solid fa-pencil"></i>Create Test</a>
    
        <div class="submenu">
            <div class="subcategories">
                <a href="createexam.php" onclick="loadSubCategory1()"><i class="fa-solid fa-arrow-right"></i>Add New Exam</a>
                <a href="question_update.php" onclick="loadSubCategory2()"><i class="fa-solid fa-pen-to-square"></i>Edit Question</a>
                <a href="delete_category.php" onclick="loadSubCategory3()"><i class="fa-solid fa-pen-to-square"></i>Delete Category</a>
            </div>
        </div>
        <a href="schedule.php" onclick="loadSchedule()"><i class="fa-solid fa-right-from-bracket"></i>Create Schedule</a>
        <a href="manage_students.php"><i class="fa-solid fa-user"></i>Manage Students</a>
        <a href="result.php" onclick="loadViewResults()"><i class="fa-solid fa-square-poll-vertical"></i>View Results</a>
        <a href="admin_feedback.php" onclick="loadFeedback()"><i class="fa-solid fa-comments"></i>Feedback</a>
        <a href="logout.php" onclick="logout()"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
    </div>
</div>
<?php
$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';
$whereClause = '';

if (!empty($searchTerm)) {
    $whereClause = " WHERE question_text LIKE '%$searchTerm%' OR category LIKE '%$searchTerm%' OR course LIKE '%$searchTerm%'";
}

$sql_retrieve = "SELECT * FROM questions" . $whereClause;
$result_retrieve = $conn->query($sql_retrieve);

echo "<form action='' method='get'>
        <label for='search'>Search:</label>
        <input type='text' name='search' value='$searchTerm'>
        <input type='submit' value='Search'>
      </form>";

if ($result_retrieve->num_rows > 0) {
    echo "<h2>Questions List:</h2>";
    echo "<table border='1'>
            <tr>
                <th>ID</th>
                <th>Question</th>
                <th>Option A</th>
                <th>Option B</th>
                <th>Option C</th>
                <th>Option D</th>
                <th>Correct Answer</th>
                <th>Category</th>
                <th>Course ID</th>
                <th>Year ID</th>
                <th>Subject ID</th>
                <th>Course</th>
                <th>Action</th>
            </tr>";

    while ($row = $result_retrieve->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['question_text']}</td>
                <td>{$row['option_a']}</td>
                <td>{$row['option_b']}</td>
                <td>{$row['option_c']}</td>
                <td>{$row['option_d']}</td>
                <td>{$row['correct_answer']}</td>
                <td>{$row['category']}</td>
                <td>{$row['course_id']}</td>
                <td>{$row['year_id']}</td>
                <td>{$row['subject_id']}</td>
                <td>{$row['course']}</td>
                <td><a href='update_form.php?id={$row['id']}'><i class='fas fa-pencil-alt'></i></a></td> <!-- Update icon -->
            </tr>";
    }

    echo "</table>";
} else {
    echo "0 results";
}

$conn->close();
?>
</body>
</html>