<?php
require_once("connect.php");
session_start();

if (!isset($_SESSION['login_active'])) {
    header("Location: index.php");
    exit();
}

$studentName = $_SESSION['student_name'];
$sqlQuizHistory = "SELECT * FROM quiz_db.exam_results WHERE student_name = '$studentName' ORDER BY exam_date DESC";
$resultQuizHistory = mysqli_query($conn, $sqlQuizHistory);

$quizData = [];
$totalTests = 0;
$totalScore = 0;
$totalPercentage = 0;

while ($rowQuiz = mysqli_fetch_assoc($resultQuizHistory)) {
    $quizData[] = $rowQuiz;
    $totalTests++;
    $totalScore += $rowQuiz["score"];
    $totalPercentage += $rowQuiz["percentage"];
}

$averageScore = $totalTests > 0 ? $totalScore / $totalTests : 0;
$averagePercentage = $totalTests > 0 ? $totalPercentage / $totalTests : 0;

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Histroy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
            background-color: #dddddd;
            transform: scale(1.1);
            color: black;
        }
     body {
            background-image: url("https://images.rawpixel.com/image_800/czNmcy1wcml2YXRlL3Jhd3BpeGVsX2ltYWdlcy93ZWJzaXRlX2NvbnRlbnQvbHIvcm0zNzNiYXRjaDEzLTA4MS1rcHhrOWs1Zi5qcGc.jpg");
            background-repeat: no-repeat;
            background-size: cover;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .container {
            background: #DFF5FF;
            color: ;
            border: 1px solid black;
            max-width: 800px;
            margin: 30px auto;
            padding: 30px;
            border-radius: 8px;
        }

        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
            background:#67C6E3;
        }

        .card:hover {
            transform: translateY(-5px);
            color:#378CE7;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .card-text {
            font-size: 1.2rem;
            font-weight: bold;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="sidebar">
        <h2><i class="fa-solid fa-school"></i>Student Panel</h2>
        <div id="menu" class="menu">
            <a href="dashboard.php" onclick="loadadmin()"><i class="fa-solid fa-layer-group"></i></i>Dashboard</a>
            <a href="view_schedule.php" onclick="loadViewSchedule()"><i class="fa-solid fa-calendar-days"></i>View Schedule</a>
            <a href="histroy.php" onclick="loadViewResults()"><i class="fa-solid fa-book"></i>Histroy</a>
            <a href="leaderboard.php" onclick="loadViewResults()"><i class="fa-solid fa-square-poll-vertical"></i>Leaderboard</a>
            <a href="feedback.php" onclick="loadCreateTest()"><i class="fa-solid fa-pen-to-square"></i>feedback</a>
            <a href="logout.php" onclick="logout()"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
        </div>
    </div>
      
    <div class="container">
        <center>
            <h2 class="pt-4"><b>Quiz History</b></h2>
        </center>
        <div class="row justify-content-center">
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Total Tests Given</h5>
                        <p class="card-text"><?php echo $totalTests; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Average Score</h5>
                        <p class="card-text"><?php echo $averageScore; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Average Percentage</h5>
                        <p class="card-text"><?php echo $averagePercentage; ?>%</p>
                    </div>
                </div>
            </div>
        </div>

        <?php
        if (!empty($quizData)) {
            echo "<table class='table'>";
            echo "<thead>";
            echo "<tr><th>Quiz Date</th><th>Category</th><th>Score</th><th>Percentage</th></tr>";
            echo "</thead>";
            echo "<tbody>";
            foreach ($quizData as $rowQuiz) {
                echo "<tr>";
                echo "<td>" . $rowQuiz["exam_date"] . "</td>";
                echo "<td>" . $rowQuiz["exam_category"] . "</td>";
                echo "<td>" . $rowQuiz["score"] . "</td>";
                echo "<td>" . $rowQuiz["percentage"] . "%</td>";
                echo "</tr>";
            }
            echo "</tbody>";
            echo "</table>";
        } else {
            echo "<p>No quiz history available</p>";
        }
        ?>
        
    <script>
        function loadPage(url) {
            window.location.href = url;
        }
    </script>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>