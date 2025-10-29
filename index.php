<?php
session_start();
session_unset();
session_destroy();
// Prevent caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
?>

<!DOCTYPE html>
<html>
<head>
<title>Online Voting System</title>
<style>
body {
    background: linear-gradient(90deg, #232526 0%, #414345 100%);
    color: #d1d1d1 !important;
    font-family: 'Segoe UI', Arial, sans-serif;
    margin: 0;
    min-height: 97vh;
}
.container {
    background: #161616e0;
    margin: 90px auto 40px;
    padding: 36px 22px 26px;
    border-radius: 14px;
    box-shadow: 0 0 18px #2e2e2eed;
    max-width: 440px;
    text-align: center;
}
button, a.button {
    display: block;
    width: 90%;
    margin: 15px auto;
    background: #bcbcbc;
    color: #232526;
    border: none;
    padding: 13px 0;
    border-radius: 7px;
    font-size: 1.1em;
    cursor: pointer;
    text-decoration: none;
    font-weight: bold;
    transition: background 0.3s, color 0.3s;
}
button:hover, a.button:hover {
    background: #8d8d8d;
    color: #fff;
}
h1 {
    letter-spacing: 2px;
    color: #ddd;
}
.footer {
    width: 100%;
    text-align: center;
    position: fixed;
    bottom: 0;
    padding: 10px 0;
    background: #232526;
    color: #bbb;
    font-size: 15px;
    letter-spacing: 1px;
}
</style>
</head>
<body>
    <div class="container">
        <h1>Online Voting System</h1>
        <a href="admin_login.php" class="button">Admin Login</a>
        <a href="voter_login.php" class="button">Voter Login</a>
        <a href="voter_signup.php" class="button">Voter Signup</a>
        <a href="candidate_login.php" class="button">Candidate Login</a>
        <a href="candidate_signup.php" class="button">Candidate Signup</a>
        <a href="results.php" class="button">Live Results</a>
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
