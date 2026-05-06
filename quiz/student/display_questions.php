<?php
require_once("connect.php");
session_start();

if (!isset($_SESSION['exam_category'])) {
    header("Location: dashboard.php");
    exit;
}

$db_host_quiz = "localhost";
$db_user_quiz = "root";
$db_pass_quiz = "";
$db_name_quiz = "quiz_db";

$conn_quiz = new mysqli($db_host_quiz, $db_user_quiz, $db_pass_quiz, $db_name_quiz);

if ($conn_quiz->connect_error) {
    die("Connection failed: " . $conn_quiz->connect_error);
}

$category = $_SESSION['exam_category'];

$questionQuery = "SELECT * FROM questions WHERE category='$category'";
$result = $conn_quiz->query($questionQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Questions</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="css/style.css">
<style>
    body {
    background-image: url('https://images.rawpixel.com/image_800/czNmcy1wcml2YXRlL3Jhd3BpeGVsX2ltYWdlcy93ZWJzaXRlX2NvbnRlbnQvbHIvcm0zNzNiYXRjaDEzLTA4MS1rcHhrOWs1Zi5qcGc.jpg');
    background-repeat: no-repeat;
    background-size: cover;
    margin: 0;
    font-family: 'Arial', sans-serif;
    }
    .container {
    background: #DFF5FF;
    color: ; 
    border: 1px solid black;
    max-width: 1000px;
    margin: 30px auto;
    margin-right: 160px; 
    padding: 30px;
    border-radius: 8px;
    }
    .timer-container {
    text-align: right; 
    margin-top: 65px;
    margin-right: 20px; 
    }
    #timer {
    position: fixed;
    top: 0;
    right: 0;
    background-color: #343a40;
    padding: 20px;
    border-radius: 5px;
    box-shadow: 0 0 5px rgba(255, 255, 255, 0.3);
    color: #fff;
    font-size: 14px;
    z-index: 1000; 
    }
    #timerInput {
        width: 60px; 
        padding: 8px;
        font-size: 16px;
    }
    #startButton {
        padding: 10px 20px;
        font-size: 16px;
        background-color: #007bff;
        color: #fff;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    #startButton:hover {
        background-color: #0056b3;
    }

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
    color: #333;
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
    background-color: #ddd;
    transform: scale(1.1);
    color: black;
    }

    .card {
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
    }

    .card-body {
    padding: 20px;
    }

    .card-title {
    font-size: 18px;
    margin-bottom: 10px;
    color: #333;
    }

    .form-check-input {
    margin-right: 8px;
    }

    .btn-primary {
    background-color: #007bff;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    color: #fff;
    cursor: pointer;
    transition: background-color 0.3s;
    }

    .btn-primary:hover {
    background-color: #0056b3;
    }
</style>
<script>
    var totalSeconds;
    var timerInterval;

    function updateTimer() {
        var minutes = Math.floor(totalSeconds / 60);
        var seconds = totalSeconds % 60;

        document.getElementById('timer').innerHTML = 'Time Remaining: ' + minutes + 'm ' + seconds + 's';

        if (totalSeconds <= 0) {
            clearInterval(timerInterval);
            document.getElementById('quizForm').submit();
        } else {
            totalSeconds--;
        }
    }
    $(document).ready(function () {
        
        $('#instructionsModal').modal('show');

        $('#instructionsModal').on('shown.bs.modal', function () {
            totalSeconds = 10 * 60;
            timerInterval = setInterval(updateTimer, 1000);
        });
    });
</script>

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
    <div id="timer"></div>
    
    <div class="container mt-4">
        <div class="modal fade" id="instructionsModal" tabindex="-1" role="dialog" aria-labelledby="instructionsModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="instructionsModalLabel">Instructions</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>You Have 10 minutes to complete your test follow the guidelines and  finish your exam.
                            All the Best
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Start Exam</button>
                    </div>
                </div>
            </div>
        </div>
        <h2 class="text-black mb-4">Questions for <?php echo htmlspecialchars($category); ?></h2>

        <form action="submit_quiz.php" method="post">
            <?php
            while ($row = $result->fetch_assoc()) {
                ?>
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($row['question_text']); ?></h5>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="q<?php echo $row['id']; ?>" value="A" required>
                            <label class="form-check-label" for="q<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['option_a']); ?></label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="q<?php echo $row['id']; ?>" value="B" required>
                            <label class="form-check-label" for="q<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['option_b']); ?></label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="q<?php echo $row['id']; ?>" value="C" required>
                            <label class="form-check-label" for="q<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['option_c']); ?></label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="q<?php echo $row['id']; ?>" value="D" required>
                            <label class="form-check-label" for="q<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['option_d']); ?></label>
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>

            <button type="submit" class="btn btn-primary">Submit Quiz</button>
        </form>
    </div>
</body>
</html>
