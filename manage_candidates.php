<?php
session_start();
include('db.php');
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin'){
    header("Location: admin_login.php"); exit();
}

if(isset($_GET['approve'])){
    mysqli_query($conn, "UPDATE candidates SET approved=1, rejected=0 WHERE id={$_GET['approve']}");
}
if(isset($_GET['reject'])){
    mysqli_query($conn, "UPDATE candidates SET rejected=1, approved=0 WHERE id={$_GET['reject']}");
}
if(isset($_GET['delete'])){
    mysqli_query($conn, "DELETE FROM candidates WHERE id={$_GET['delete']}");
}
$res = mysqli_query($conn,
"SELECT c.*, p.title as poll_title FROM candidates c LEFT JOIN polls p ON c.poll_id=p.id");
?>
<html>
<head>
<title>Manage Candidates</title>
<style>
body { background: linear-gradient(90deg, #232526 0%, #414345 100%);
color: #d1d1d1 !important; font-family: 'Segoe UI', Arial, sans-serif; margin: 0; min-height: 97vh; }
.container { background: #161616e0; margin: 70px auto 40px; padding: 25px 95px; border-radius: 10px; box-shadow: 0 0 16px #2e2e2eed; max-width: 430px; }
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
<h2>Manage Candidates</h2>
<table border="4">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Poll</th><th>Status</th><th>Action</th></tr>
<?php while($row = mysqli_fetch_assoc($res)){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo htmlspecialchars($row['name']); ?></td>
<td><?php echo htmlspecialchars($row['email']); ?></td>
<td><?php echo htmlspecialchars($row['poll_title']); ?></td>
<td>
<?php
if($row['approved']) echo "Approved";
else if($row['rejected']) echo "Rejected";
else echo "Pending";
?>
</td>
<td>
<a href="?approve=<?php echo $row['id']; ?>">Approve</a> |
<a href="?reject=<?php echo $row['id']; ?>">Reject</a> |
<a href="?delete=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>
<?php } ?>
</table>
<a href="admin_dashboard.php" class="button">Back to Dashboard</a>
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
