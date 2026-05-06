<?php
session_start();
require_once("connect.php");
require_once("function.php");

if (isset($_SESSION['login_active'])) {
    header("Location: dashboard.php");
    exit();
} else {
  if (isset($_POST['login'])) {
    $email = htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8');
    $inputpassword = htmlspecialchars($_POST['password'], ENT_QUOTES, 'UTF-8');

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            if (password_verify($inputpassword, $row['password'])) {
                $_SESSION['login_active'] = [
                    'id' => $row["id"],
                    'name' => $row["name"],
                    'email' => $row["email"],
                ];

                $_SESSION['student_name'] = $row["name"];
                $_SESSION['user_course'] = $row["course"]; 
                $_SESSION['msg'] = "Welcome to Dashboard";
                $_SESSION['class'] = "text-bg-success";
                $_SESSION['student_email'] = $email; 
                header("Location: dashboard.php");
                exit();
            } else {
                $_SESSION['msg'] = "Incorrect Password";
                $_SESSION['class'] = "text-bg-danger";
                header("Location: sindex.php");
                exit();
            }
        }
    } else {
        $_SESSION['msg'] = "Check Email & Password";
        $_SESSION['class'] = "text-bg-danger";
        header("Location: sindex.php");
        exit();
    }
}
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quiz Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <style>  
  .box{
  border: 2px solid black;
  }
  .mb-4{
    border: 2px solid black;
  }
 .img {
   background-image: url(https://media.istockphoto.com/id/1582361888/photo/metallic-question-marks-illuminated-by-blue-and-pink-lights-on-blue-and-pink-background.webp?b=1&s=170667a&w=0&k=20&c=hu4_lJFTeTsO4mYfIsomq3Xg4magwAHaJddJaBHvSUo=);
   height: 200px;
 }
 .img-2 {
   background-image: url(https://techcrunch.com/wp-content/uploads/2022/07/GettyImages-1305169776.jpg?w=730&crop=1);
   height: 200px;
 }
 .btn-close{
        position: fixed;
        right: 28px;
        padding: 1px;
        border-radius: 1px;
        color: #fff;
 }
 .py-2{
        right: 28px;
        padding: 1px;
 }
  </style>
</head>
<body>
  <section class="main-section">
    <div class="container">

      <?php if (isset($_SESSION['msg'])) : ?>
        <div class="toast-container position-fixed bottom-0 end-0 p-3">
          <div class="toast fade show" role="alert" aria-live="assertive" aria-atomic="true">
          </div>
        </div>
      <?php endif; ?>

      <div class="row justify-content-center align-items-center" style="height:100vh;">
        <div class="col-md-7 col-lg-4">
          <div class="box rounded">
            <div class="img"></div>
            <div class="login-box p-5">
              <h2 class="pb-4">Login</h2>
              <form action="" method="post">
                <div class="mb-4">
                  <input type="email" class="form-control" placeholder="Enter Email address" name="email">
                </div>
                <div class="mb-4">
                  <input type="password" class="form-control" placeholder="Enter Password" name="password">
                </div>
                <div class="d-grid gap-2">
                  <button type="submit" class="btn btn-primary" name="login">Login</button>
                </div>
              </form>
              <div class="d-flex justify-content-between align-items-center">
              <div class="py-4">
              <a href="signup.php" class="link">Sign Up</a>
               </div>
              <div class="py-2">
              <a href="../index.php">Admin?</a>
              </div>
              <div class="py-2">
              <a href="forget_password.php">forget password?</a>
              </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <?php if (isset($_SESSION['msg'])) : ?>
  <div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div class="toast fade show" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="toast-header ms-auto">
        <strong class="mr-auto">Notification</strong>
        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
      <div class="toast-body <?php echo $_SESSION['class']; ?>">
        <?php echo $_SESSION['msg']; ?>
      </div>
    </div>
  </div>
<?php endif; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
