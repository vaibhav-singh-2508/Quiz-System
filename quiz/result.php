<?php
include_once 'connect.php';

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$categoryQuery = "SELECT DISTINCT exam_category FROM exam_results";
$categoryResult = $conn->query($categoryQuery);

$searchCategory = isset($_GET['searchCategory']) ? $_GET['searchCategory'] : '';
$resultQuery = "SELECT * FROM exam_results WHERE exam_category LIKE '%$searchCategory%' ORDER BY exam_date DESC";
$result = $conn->query($resultQuery);
?>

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
    font-family: Arial, sans-serif;
    background-color: #f4f4f4; 
}

.container {
    margin-left: 250px; 
    padding: 20px;
    position: relative; 
    z-index: 1; 
}

.result-container {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
    margin-top: 20px;
    position: relative; 
    z-index: 0; 
}

.container::before,
.result-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: url("https://media.istockphoto.com/id/473423540/vector/3d-seamless-wallpaper-pattern.jpg?s=612x612&w=0&k=20&c=6NmJLue_gZaLvizdi44YcEfV55B0zKjGHF8IeUYVeDo=");
    background-size: cover;
    z-index: -1; 
}

.result-card {
    border: 2px solid #000000;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
    background-color: rgba(255, 255, 255, 0.9); 
}
.result-card:hover {
    transform: scale(1.1);
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
    background-color: #f0f0f0; 
}
.search-form {
    position: absolute;
    top: 20px;
    right: 10px;
    display: flex;
    align-items: center;
}

#searchCategory {
    width: 150px;
    padding: 6px;
}

#searchButton {
    padding: 6px 10px;
    cursor: pointer;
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
    <h2><i class="fa-solid fa-house"></i>RESULT</h2>
    <div id="menu" class="menu">
        <a href="admin.php" onclick="loadadmin()"><i class="fa-solid fa-layer-group"></i></i>Dashboard</a>
        <a href="insert_questions.php" onclick="loadCreateTest()"><i class="fa-solid fa-pen-to-square"></i>Create Test</a>
        <a href="manage_students.php"><i class="fa-solid fa-user"></i>Manage Students</a>
        <a href="schedule.php" onclick="loadSchedule()">  <i class="fa-solid fa-calendar-days"></i>Create Schedule</a>
        <a href="result.php" onclick="loadViewResults()"><i class="fa-solid fa-square-poll-vertical"></i>View Results</a>
        <a href="admin_feedback.php" onclick="loadFeedback()"><i class="fa-solid fa-comments"></i>Feedback</a>
        <a href="logout.php" onclick="logout()"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
    </div>
</div>  
<div class="container">
    <center><h2>Results</h2>
    <form method="get" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="search-form">
            <label for="searchCategory">Search by Exam Category:</label>
            <select id="searchCategory" name="searchCategory">
                <option value="">All Categories</option>
                <?php
                while ($categoryRow = $categoryResult->fetch_assoc()) {
                    $selected = ($searchCategory === $categoryRow['exam_category']) ? 'selected' : '';
                    echo "<option value='{$categoryRow['exam_category']}' $selected>{$categoryRow['exam_category']}</option>";
                }
                ?>
            </select>
            <input type="submit" value="Search" id="searchButton">
        </form>
        <div class="result-container">
            <?php
            $result = $conn->query($resultQuery);

            while ($row = $result->fetch_assoc()) {
                echo '<div class="result-card">';
                echo '<h3>ID: ' . $row['id'] . '</h3>';
                echo '<p><strong>Student Name:</strong> ' . $row['student_name'] . '</p>';
                echo '<p><strong>Score:</strong> ' . $row['score'] . '</p>';
                echo '<p><strong>Exam Category:</strong> ' . $row['exam_category'] . '</p>';
                echo '<p><strong>Exam Date:</strong> ' . $row['exam_date'] . '</p>';
                echo '</div>';
            }
            ?>
        </div>
    </center>
</div>
</body>
</html>
