<?php
include('connect.php');

if (isset($_GET['id'])) {
    $question_id = $_GET['id'];

    $sql_fetch = "SELECT * FROM questions WHERE id = $question_id";
    $result_fetch = $conn->query($sql_fetch);

    if ($result_fetch->num_rows == 1) {
        $row = $result_fetch->fetch_assoc();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $question_text = $_POST['question_text'];
            $option_a = $_POST['option_a'];
            $option_b = $_POST['option_b'];
            $option_c = $_POST['option_c'];
            $option_d = $_POST['option_d'];
            $correct_answer = $_POST['correct_answer'];

            $sql_update = "UPDATE questions SET 
                question_text = '$question_text',
                option_a = '$option_a',
                option_b = '$option_b',
                option_c = '$option_c',
                option_d = '$option_d',
                correct_answer = '$correct_answer'
                WHERE id = $question_id";

if ($conn->query($sql_update) === TRUE) {
    echo "<script>
            alert('Question updated successfully!');
            window.location.href = 'question_update.php?id=$question_id';
          </script>";
    exit(); 
} else {
    echo "Error updating question: " . $conn->error;
}
}
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Update Question</title>
            <style>
                body {
                    font-family: 'Arial', sans-serif;
                    margin: 20px;
                    background-color: #f5f5f5;
                }

                h2 {
                    color: #333;
                    text-align: center;
                }

                form {
                    margin: 20px auto;
                    max-width: 600px;
                    padding: 20px;
                    background-color: #fff;
                    border-radius: 5px;
                    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                }

                label {
                    margin-bottom: 5px;
                    display: block;
                    font-weight: bold;
                }

                input[type="text"] {
                    width: 100%;
                    padding: 8px;
                    margin-bottom: 10px;
                    box-sizing: border-box;
                }

                input[type="submit"] {
                    padding: 10px 15px;
                    background-color: #4CAF50;
                    color: white;
                    border: none;
                    cursor: pointer;
                    border-radius: 3px;
                    font-size: 16px;
                }

                input[type="submit"]:hover {
                    background-color: #45a049;
                }
            </style>
        </head>
        <body>
            <h2>Update Question</h2>
            <form action="" method="post">
                <input type="hidden" name="question_id" value="<?php echo $row['id']; ?>">

                <label for="question_text">Question Text:</label>
                <input type="text" name="question_text" value="<?php echo $row['question_text']; ?>" required>

                <label for="option_a">Option A:</label>
                <input type="text" name="option_a" value="<?php echo $row['option_a']; ?>" required>

                <label for="option_b">Option B:</label>
                <input type="text" name="option_b" value="<?php echo $row['option_b']; ?>" required>

                <label for="option_c">Option C:</label>
                <input type="text" name="option_c" value="<?php echo $row['option_c']; ?>" required>

                <label for="option_d">Option D:</label>
                <input type="text" name="option_d" value="<?php echo $row['option_d']; ?>" required>

                <label for="correct_answer">Correct Answer:</label>
                <input type="text" name="correct_answer" value="<?php echo $row['correct_answer']; ?>" required>

                <input type="submit" value="Update">
            </form>
        </body>
        </html>
        <?php
    } else {
        echo "Question not found";
    }
} else {
    echo "Invalid request. Please provide a question ID.";
}

$conn->close();
?>