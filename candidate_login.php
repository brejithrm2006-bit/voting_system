<?php
session_start();
include('db.php');
$message = "";
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];
    $q = mysqli_query($conn,"SELECT * FROM candidates WHERE email='$email' AND password='$password'");
    if(mysqli_num_rows($q)>0){
        $row = mysqli_fetch_assoc($q);
        if($row['rejected']){
            $message = "Your approval was rejected by admin.";
        } else if($row['approved']) {
            $_SESSION['user_type'] = "candidate";
            $_SESSION['candidate_id'] = $row['id'];
            $_SESSION['candidate_name'] = $row['name'];
            header("Location: candidate_dashboard.php");
            exit();
        } else {
            $message = "Approval pending. Please wait for admin.";
        }
    } else {
        $message = "Invalid credentials!";
    }
}
?>
<html>
<head><title>Candidate Login</title>
<style>
body { background: linear-gradient(90deg, #232526 0%, #414345 100%);
color: #d1d1d1 !important; font-family: 'Segoe UI', Arial, sans-serif; margin: 0; min-height: 97vh; }
.container { background: #161616e0; margin: 70px auto 40px; padding: 25px 18px; border-radius: 10px; box-shadow: 0 0 16px #2e2e2eed; max-width: 430px; }
input { background: #232226; color: #dedede; border: 1px solid #787878; border-radius: 6px; padding: 8px; margin: 8px 0; width: 90%; }
input[type=submit] { background: #bcbcbc; color: #232526; border: none; padding: 9px 18px; border-radius: 8px; cursor: pointer; margin: 8px 0; }
input[type=submit]:hover { background: #8d8d8d; color: #222; }
a { color: #b6b6fc; text-decoration: none; }
a:hover { color: #fff; }
.footer { width: 100%; text-align: center; position: fixed; bottom: 0; padding: 10px 0; background: #232526; color: #bbb; font-size: 15px; letter-spacing: 1px; }
</style>
</head>
<body>
<div class="container">
<h2>Candidate Login</h2>
<form method="POST">
<input type="email" name="email" placeholder="Email" required><br>
<input type="password" name="password" placeholder="Password" required><br>
<input type="submit" name="login" value="Login">
</form>
<p><?php echo $message; ?></p>
<a href="candidate_signup.php">Sign up</a>
</div>
<div class="footer">&copy; 2025 Online Voting System. All rights reserved.</div>



</body>
</html>
