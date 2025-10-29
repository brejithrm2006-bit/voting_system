<?php
session_start();
include('db.php');
header('Cache-Control: no-cache, must-revalidate');
header('Expires: Sat, 1 Jan 2000 00:00:00 GMT');
header('Pragma: no-cache');
if(!isset($_SESSION['user_type']) || $_SESSION['user_type']!="voter"){
    header("Location: index.php"); exit();
}
$voter_id = $_SESSION['voter_id'];
// The poll to vote for (could be selected)
$polls = mysqli_query($conn,"SELECT * FROM polls WHERE status='open'");
if(isset($_POST['poll_id']) && isset($_POST['candidate_id'])){
    $poll_id = $_POST['poll_id'];
    $candidate_id = $_POST['candidate_id'];
    $check = mysqli_query($conn,"SELECT * FROM votes WHERE voter_id='$voter_id' AND poll_id='$poll_id'");
    if(mysqli_num_rows($check)==0){
        mysqli_query($conn,"INSERT INTO votes (voter_id,candidate_id,poll_id) VALUES ('$voter_id','$candidate_id','$poll_id')");
        $msg="Vote cast!";
    } else {
        $msg="You have already voted in this poll!";
    }
}
?>
<html>
<head><title>Cast Your Vote</title>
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
<h2>Cast Your Vote</h2>
<?php if(isset($msg)) echo "<p>$msg</p>"; ?>
<form method="POST">
<select name="poll_id" required onchange="this.form.submit()">
    <option value="">Select Poll</option>
    <?php while($p = mysqli_fetch_assoc($polls)){ ?>
        <option value="<?php echo $p['id']; ?>" <?php if(isset($_POST['poll_id']) && $_POST['poll_id']==$p['id']) echo "selected"; ?>>
            <?php echo $p['title']; ?>
        </option>
    <?php } ?>
</select>
</form>
<?php
if(isset($_POST['poll_id'])){
    $poll_id=$_POST['poll_id'];
    $candidates = mysqli_query($conn,"SELECT * FROM candidates WHERE poll_id='$poll_id' AND approved=1");
    echo "<form method='POST'>";
    echo "<input type='hidden' name='poll_id' value='$poll_id'>";
    echo "<table>";
    echo "<tr><th>Candidate Name</th><th>Position</th><th>Vote</th></tr>";
    while($row=mysqli_fetch_assoc($candidates)){
        echo "<tr>";
        echo "<td>".htmlspecialchars($row['name'])."</td>";
        echo "<td>".htmlspecialchars($row['position'])."</td>";
        echo "<td><button type='submit' name='candidate_id' value='{$row['id']}'>Vote</button></td>";
        echo "</tr>";
    }
    echo "</table></form>";
}
?>
<a href="voter_dashboard.php" class="button">Back to Dashboard</a>
</div>
<div class="footer">&copy; 2025 Online Voting System. All rights reserved.</div>
</body>
</html>
