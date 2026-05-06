<?php
session_start();
include_once 'connect.php';

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_SESSION['student_name']) && isset($_SESSION['exam_category'])) {
    $student_name = $_SESSION['student_name'];
    $exam_category = $_SESSION['exam_category'];
} else {
    echo 'Error: Student name or exam category not set.<br>';
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Result</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
    .main-section {
        margin-top: 00px;
        text-align: center;
    }

    .question-container {
        border: 2px solid #ccc;
        padding: 10px; 
        border-radius: 10px;
        background-color: #f9f9f9;
        margin-top: 20px;
        text-align: left;
        transition: background-color 0.3s ease;
        margin-left: 250px;
    }

    .question-container:hover {
        background-color: #B5C0D0;
    }

    .question-text {
        font-weight: bold;
        margin-bottom: 10px;
    }

    .correct-option {
        color: green;
        font-weight: bold;
    }

    .wrong-option {
        color: red;
        font-weight: bold;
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
        background-color: rgba(240, 240, 240, 0.8);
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
</style>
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
    <?php
    $score = 0;
    $totalQuestions = 0;

    foreach ($_POST as $question_id => $selected_option) {
        $question_id = substr($question_id, 1);
        if ($conn) {
            $sql = "SELECT correct_answer FROM questions WHERE id = ?";
            $stmt = $conn->prepare($sql);
            if ($stmt) {
                $stmt->bind_param("i", $question_id);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $correct_answer = $row['correct_answer'];

                    if ($selected_option === $correct_answer) {
                        $score++;
                    }
                } else {
                    echo "Error fetching result from database.";
                }
                $stmt->close();
            } else {
                echo "Prepare statement error: " . $conn->error;
            }
        } else {
            echo "Database connection error.";
        }

        $totalQuestions++;
    }

    $percentage = ($totalQuestions > 0) ? ($score / $totalQuestions) * 100 : 0;

    $insertResultQuery = "INSERT INTO exam_results (student_name, score, total_questions, percentage, exam_category) VALUES (?, ?, ?, ?, ?)";
    $insertResultStmt = $conn->prepare($insertResultQuery);
    if ($insertResultStmt) {
        $insertResultStmt->bind_param("siiis", $student_name, $score, $totalQuestions, $percentage, $exam_category);
        $insertResult = $insertResultStmt->execute();

        echo '<div style="text-align: center; margin-top: 20px;">';
        echo '<div style="border: 2px solid black; padding: 30px; border-radius: 10px; background-color: #40A2E3;">';

        if ($insertResult) {
            echo 'Result inserted successfully.<br>';
        } else {
            echo 'Error inserting result: ' . $insertResultStmt->error . '<br>';
        }

        echo '<div style="font-weight: bold;color:black; margin-top: 10px;">Your Score: ' . $score . '</div>';
        echo '<div>Total Questions Attempted: ' . $totalQuestions . '</div>';
        echo '<div>Percentage: ' . number_format($percentage, 2) . '%</div>';

        echo '</div>';
        echo '</div>';
    } else {
        echo "Prepare statement error: " . $conn->error;
    }

    ?>


    <div class="main-section">
        <?php
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['exam_category'])) {
            $exam_category = $_SESSION['exam_category'];
            $selected_answers = $_POST;
            $stmt = $conn->prepare("SELECT * FROM questions WHERE category=?");
            if ($stmt) {
                $stmt->bind_param("s", $exam_category);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result) {
                    while ($row = $result->fetch_assoc()) {
                        $question_id = $row['id'];

                        if (isset($selected_answers['q' . $question_id])) {
                            $selected_answer = $selected_answers['q' . $question_id];
                        } else {
                            $selected_answer = 'Not answered';
                        }

                        $correct_answer = $row['correct_answer'];

                        echo '<div class="question-container">';
                        echo '<p class="question-text">' . $row['question_text'] . '</p>';

                        foreach (['A', 'B', 'C', 'D'] as $option) {
                            echo '<p class="';
                            echo ($correct_answer == $option) ? 'correct-option' : ($selected_answer == $option ? 'wrong-option' : '');
                            echo '">' . $option . ': ';
                            echo ($selected_answer == $option) ? '<span class="selected">' . $row['option_' . strtolower($option)] . '</span>' : $row['option_' . strtolower($option)];
                            echo '</p>';
                        }

                        echo '<p>Correct Answer: <span class="correct-option">' . $correct_answer . '</span></p>';
                        echo '<p>Your Answer: <span class="' . ($correct_answer == $selected_answer ? 'correct-option' : 'wrong-option') . '">' . $selected_answer . '</span></p>';
                        echo '</div>';
                    }
                } else {
                    echo "Error: " . $conn->error;
                }
                $stmt->close();
            } else {
                echo "Prepare statement error: " . $conn->error;
            }
        } else {
            echo "Invalid request.";
        }

        $conn->close();
        ?>
    </div>
</body>

</html>
