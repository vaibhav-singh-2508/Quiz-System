<?php
session_start();

require_once("connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['schedule_id']) && isset($_POST['name']) && isset($_POST['email']) && isset($_POST['category'])) {
        $schedule_id = $_POST['schedule_id'];
        $category = $_POST['category']; 
        $name = $_POST['name'];
        $email = $_POST['email'];
        $insert_sql = "INSERT INTO schedule_registration (schedule_id, category, name, email) 
                       VALUES ('$schedule_id', '$category', '$name', '$email')";
        if ($conn->query($insert_sql) === TRUE) {
            echo "<script>alert('You have successfully registered for this schedule!');</script>";
        } else {
            echo "Error: " . $insert_sql . "<br>" . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <title>View and Register for Schedule</title>
    <style>
        body {
            background-image: url(https://images.rawpixel.com/image_800/czNmcy1wcml2YXRlL3Jhd3BpeGVsX2ltYWdlcy93ZWJzaXRlX2NvbnRlbnQvbHIvcm0zNzNiYXRjaDEzLTA4MS1rcHhrOWs1Zi5qcGc.jpg);
            background-repeat: no-repeat;
            background-size: cover;
            margin: 0;
        }

        .card {
            margin: auto;
            width: 70%;
            padding: 20px;
            background: #DFF5FF;
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
            transition: 0.3s;
            border-radius: 10px;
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
            color: black;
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
            background-color: #555;
            color: white;
        }

        .content {
            margin-left: 250px;
            padding: 20px;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th,
        table td {
            border: 2px solid #000;
            padding: 8px;
            text-align: left;
        }

        table th {
            background-color:#81b9e3;
            color: white;
        }

        table tr {
            background-color: #81b9e3;
        }

        table tr:hover {
            background-color: #e5e5e5;
        }

        input[type='text'],
        input[type='email'],
        button[type='submit'] {
            padding: 6px 12px;
            margin-bottom: 8px;
            width: calc(100% - 16px);
            box-sizing: border-box;
            font-size: 14px;
        }

        button[type='submit'] {
            background-color: #387ADF;
            color: white;
            border: none;
            cursor: pointer;
        }

        button[type='submit']:hover {
            background-color: #76ABAE;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <h2><i class="fa-solid fa-school"></i>Student Panel</h2>
        <div id="menu" class="menu">
            <a href="dashboard.php" onclick="loadadmin()"><i class="fa-solid fa-layer-group"></i></i>Dashboard</a>
            <a href="view_schedule.php" onclick="loadViewSchedule()"><i class="fa-solid fa-calendar-days"></i></i>View
                Schedule</a>
            <a href="histroy.php" onclick="loadViewResults()"><i class="fa-solid fa-book"></i>Histroy</a>
            <a href="leaderboard.php" onclick="loadViewResults()"><i
                    class="fa-solid fa-square-poll-vertical"></i>Leaderboard</a>
            <a href="feedback.php" onclick="loadCreateTest()"><i class="fa-solid fa-pen-to-square"></i>feedback</a>
            <a href="logout.php" onclick="logout()"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
        </div>
    </div>

    <div class="content">
        <div class="card">
            <h2>Available Schedules</h2>
            <table>
                <tr>
                    <th>Category</th>
                    <th>Exam Date</th>
                    <th>Action</th>
                </tr>
                <?php
                $sql = "SELECT * FROM exam_schedule";
                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row["category"] . "</td>";
                        echo "<td>" . $row["exam_date"] . "</td>";
                        $schedule_id = $row["schedule_id"];
                        echo "<td>
                            <form method='post'>
                                <input type='hidden' name='schedule_id' value='$schedule_id'>
                                <input type='hidden' name='category' value='{$row["category"]}'>
                                <input type='text' name='name' placeholder='Enter your name' required>
                                <input type='email' name='email' placeholder='Enter your email' required>
                                <button type='submit'>Register</button>
                            </form>
                        </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>No schedules available</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>
</body>

</html>
