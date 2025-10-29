<?php
session_start();
include('db.php');
$polls = mysqli_query($conn,"SELECT * FROM polls");
?>
<html>
<head><title>Live Results</title>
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
<h2>Live Results</h2>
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
    $poll_id = $_POST['poll_id'];
    $result = mysqli_query($conn,"SELECT c.name, COUNT(v.id) as votes
        FROM votes v RIGHT JOIN candidates c ON v.candidate_id=c.id
        WHERE c.poll_id='$poll_id'
        GROUP BY c.id, c.name ORDER BY votes DESC");
    echo "<table><tr><th>Candidate Name</th><th>Total Votes</th></tr>";
    while($row = mysqli_fetch_assoc($result)){
        echo "<tr><td>".htmlspecialchars($row['name'])."</td><td>{$row['votes']}</td></tr>";
    }
    echo "</table>";
}
?>
<a href="index.php" class="button">Home</a>
</div>
<div class="footer">&copy; 2025 Online Voting System. All rights reserved.</div>


</body>
</html>
