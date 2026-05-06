<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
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
        background-color: #ddd;
        transform: scale(1.1);
        color: black;
      }
        body {
            background-image: url("https://images.rawpixel.com/image_800/czNmcy1wcml2YXRlL3Jhd3BpeGVsX2ltYWdlcy93ZWJzaXRlX2NvbnRlbnQvbHIvcm0zNzNiYXRjaDEzLTA4MS1rcHhrOWs1Zi5qcGc.jpg");
            background-repeat: no-repeat;
            background-size: cover;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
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

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #007bff;
            color: #fff;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #ddd;
        }

        .rank-column {
            width: 50px;
        }

        .score-column {
            width: 100px;
        }
    </style>
</head>
<body>
        
<div class="sidebar">
        <h2><i class="fa-solid fa-school"></i>Student Panel</h2>
        <div id="menu" class="menu">
            <a href="dashboard.php" onclick="loadadmin()"><i class="fa-solid fa-layer-group"></i></i>Dashboard</a>
            <a href="view_schedule.php" onclick="loadViewSchedule()"><i class="fa-solid fa-calendar-days"></i></i>View Schedule</a>
            <a href="histroy.php" onclick="loadViewResults()"><i class="fa-solid fa-book"></i>Histroy</a>
            <a href="leaderboard.php" onclick="loadViewResults()"><i class="fa-solid fa-square-poll-vertical"></i>Leaderboard</a>
            <a href="feedback.php" onclick="loadCreateTest()"><i class="fa-solid fa-pen-to-square"></i>feedback</a>
            <a href="logout.php" onclick="logout()"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
        </div>
    </div>
<div class="container">
            
            <?php

            session_start();
            include_once 'connect.php';
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
            
            if (isset($_SESSION['exam_category'])) {
                $exam_category = $_SESSION['exam_category'];
            } else {    
                echo 'Exam category not set ,so fisrt give exam.<br>';
                exit;
            }
            
            $sqlLeaderboard = "SELECT student_name, score FROM exam_results WHERE exam_category = ? ORDER BY score DESC LIMIT 10";
            
            $stmtLeaderboard = $conn->prepare($sqlLeaderboard);
            if (!$stmtLeaderboard) {
                echo "Error preparing statement: " . $conn->error;
                exit;
            }
            
            $stmtLeaderboard->bind_param("s", $exam_category);
            
            if (!$stmtLeaderboard->execute()) {
                echo "Error executing statement: " . $stmtLeaderboard->error;
                exit;
            }
            $resultLeaderboard = $stmtLeaderboard->get_result();
            if ($resultLeaderboard->num_rows > 0) {
                echo '<h2>Leaderboard</h2>';
                echo '<table border="1">';
                echo '<tr><th>Rank</th><th>Student Name</th><th>Score</th></tr>';
            
                $rank = 1;
            
                while ($rowLeaderboard = $resultLeaderboard->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>';
                    if ($rank == 1) {
                        echo '🥇';
                    } elseif ($rank == 2) {
                        echo '🥈';
                    } elseif ($rank == 3) {
                        echo '🥉';
                    } elseif ($rank == 4) {
                        echo '🏅';
                    } else {
                        echo $rank;
                    }
                    echo '</td>';
                    echo '<td>' . $rowLeaderboard['student_name'] . '</td>';
                    echo '<td>' . $rowLeaderboard['score'] . '</td>';
                    echo '</tr>';
            
                    $rank++;
                }
            
                echo '</table>';
            } else {
                echo 'No data available in the leaderboard.';
            }
            $stmtLeaderboard->close();
            $conn->close();
            ?>

</div>
</body>
</html>