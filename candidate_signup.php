<?php
include('db.php');
session_start();
$message = "";
$polls = mysqli_query($conn, "SELECT * FROM polls WHERE status='open'");
if(isset($_POST['signup'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $position = $_POST['position'];
    $password = $_POST['password'];
    $poll_id = $_POST['poll_id'];
    $check = mysqli_query($conn,"SELECT * FROM candidates WHERE email='$email'");
    if(mysqli_num_rows($check)>0){
        $message = "Email already exists!";
    } else {
        $insert = mysqli_query($conn,"INSERT INTO candidates (name,email,position,password,poll_id) VALUES ('$name','$email','$position','$password',$poll_id)");
        if($insert){ $message = "Registration submitted! Wait for admin approval."; }
        else { $message = "Registration error."; }
    }
}
?>
<html>
<head><title>Candidate Signup</title>
<style>
body { background: linear-gradient(90deg, #232526 0%, #414345 100%);
color: #d1d1d1 !important; font-family: 'Segoe UI', Arial, sans-serif; margin: 0; min-height: 97vh; }
.container { background: #161616e0; margin: 70px auto 40px; padding: 25px 18px; border-radius: 10px; box-shadow: 0 0 16px #2e2e2eed; max-width: 430px; }
input, select { background: #232226; color: #dedede; border: 1px solid #787878; border-radius: 6px; padding: 8px; margin: 8px 0; width: 90%; }
input[type=submit], button { background: #bcbcbc; color: #232526; border: none; padding: 9px 18px; border-radius: 8px; cursor: pointer; margin: 8px 0; }
input[type=submit]:hover, button:hover { background: #8d8d8d; color: #222; }
a { color: #b6b6fc; text-decoration: none; }
a:hover { color: #fff; }
.footer { width: 100%; text-align: center; position: fixed; bottom: 0; padding: 10px 0; background: #232526; color: #bbb; font-size: 15px; letter-spacing: 1px; }
</style>
</head>
<body>
<div class="container">
<h2>Candidate Signup</h2>
<form method="POST">
<input type="text" name="name" placeholder="Full Name" required><br>
<input type="email" name="email" placeholder="Email" required><br>
<input type="text" name="position" placeholder="Position Applying For" required><br>
<select name="poll_id" required>
  <option value="">Select Poll</option>
  <?php while($p = mysqli_fetch_assoc($polls)) { ?>
      <option value="<?php echo $p['id']; ?>"><?php echo $p['title']; ?></option>
  <?php } ?>
</select><br>
<input type="password" name="password" placeholder="Password" required><br>
<input type="submit" name="signup" value="Sign Up">
</form>
<p><?php echo $message; ?></p>
<a href="candidate_login.php">Already registered? Login</a>
</div>
<div class="footer">&copy; 2025 Online Voting System. All rights reserved.</div>
<script>
// If user clicks back, force browser to reload the page (session check will run)
window.onload = function() {
  if (typeof window.history.replaceState === 'function') {
      window.history.replaceState(null, '', window.location.href);
  }
};

window.addEventListener('pageshow', function(event) {
  if (event.persisted) {
    window.location.reload(); // force a session check and redirect
  }
});
</script>

</body>
</html>
