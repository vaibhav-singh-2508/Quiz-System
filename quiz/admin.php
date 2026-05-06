<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "quiz_db";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$servername = "localhost";
$username = "root";
$password = "";
$database = "quiz_db";

$conn2 = new mysqli($servername, $username, $password, $database);

if ($conn2->connect_error) {
    die("Connection failed: " . $conn2->connect_error);
}
$query = "SELECT COUNT(*) as total_students FROM quiz_db.users";
$result = $conn2->query($query);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $totalStudents = $row['total_students'];
} else {
    $totalStudents = 0;
}

$examCategoryQuery = "SELECT DISTINCT category FROM questions";
$examCategoryResult = $conn->query($examCategoryQuery);

$examCategories = [];
if ($examCategoryResult->num_rows > 0) {
    while ($row = $examCategoryResult->fetch_assoc()) {
        $examCategories[] = $row['category'];
    }
}

$averagePercentageQuery = "SELECT AVG(percentage) as average_percentage FROM exam_results";
$averagePercentageResult = $conn->query($averagePercentageQuery);

$averagePercentage = 0;
if ($averagePercentageResult->num_rows > 0) {
    $row = $averagePercentageResult->fetch_assoc();
    $averagePercentage = $row['average_percentage'];
}

$conn->close();
?>
  
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

.content {
    position: relative;
    z-index: 1;
    max-width: 800px;
    margin: 10px;
    background-color: #fff;
    padding: 40px;
    border-radius: 8px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
}

.card {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
    border: 2px solid #000000;
    padding: 10px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    margin-bottom: 15px;
}

.logo {
    width: 80px; /* Adjust as needed */
    height: 80px; /* Adjust as needed */
    margin-left: 10px;
    transition: transform 0.3s ease-in-out;
}

.card:hover {
    transform: scale(1.1);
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
    <title>Admin Dashboard</title>
</head>
<body>

<div class="sidebar">
    <h2><i class="fa-solid fa-house"></i>ADMIN PANEL</h2>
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
  <div class="content">
        <div id="dashboard">
            <h2>Welcome to the Admin Dashboard</h2>

            <div class="card">
                <img src="css/logstud.jpg" alt="Total Students Logo" class="logo" >
                <h2>Total Students Logged In</h2>
                <p><?php echo $totalStudents; ?></p>
            </div>

            <div class="card">
                <img src="css/category.jpg" alt="Exam Categories Logo" class="logo">
                <h2>Exam Categories</h2>
                <ul>
                    <?php foreach ($examCategories as $category): ?>
                        <li><?php echo $category; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="card">
                <img src="css/per.jpg" alt="Average Percentage Logo" class="logo">
                <h2>Average Percentage of All Students</h2>
                <p><?php echo number_format($averagePercentage, 2); ?>%</p>
            </div>
        </div>
  <script src="js/scripts.js"></script>
  <script>
    function loadCreateTest() {
        document.getElementById("dashboard").style.display = "none";
        document.getElementById("createTest").style.display = "block";
    }

    function loadDashboard() {
        document.getElementById("dashboard").style.display = "block";
        document.getElementById("createTest").style.display = "none";
    }
  </script>
</body>
</html>
