<?php
session_start();
include('db.php');
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
if(!isset($_SESSION['user_type']) || $_SESSION['user_type']!="candidate"){
    header("Location: index.php"); exit();
}
$candidate_id = $_SESSION['candidate_id'];
$row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT c.*, p.title as poll_title FROM candidates c LEFT JOIN polls p ON c.poll_id=p.id WHERE c.id='$candidate_id'"));
?>
<html>
<head><title>Candidate Dashboard</title>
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
<h2>Welcome, <?php echo htmlspecialchars($row['name']); ?></h2>
<p>Email: <?php echo htmlspecialchars($row['email']); ?></p>
<p>Position: <?php echo htmlspecialchars($row['position']); ?></p>
<p>Poll: <?php echo htmlspecialchars($row['poll_title']); ?></p>
<?php
$res = mysqli_query($conn,"SELECT COUNT(id) as votes FROM votes WHERE candidate_id='$candidate_id'");
$data = mysqli_fetch_assoc($res);
echo "<p>Your Vote Count: {$data['votes']}</p>";
?>
<a href="results.php" class="button">View Live Results</a><br>
<a href="logout.php" class="button">Logout</a>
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
