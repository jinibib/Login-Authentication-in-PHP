<?php include "views/templates/header.php"; ?>
<div class="container">
<h2>Verify Account</h2>
<?php
// display any flash info from registration
if (session_status() === PHP_SESSION_NONE) session_start();
if (isset($_SESSION['message'])) {
    echo "<p>{$_SESSION['message']}</p>";
    unset($_SESSION['message']);
}
if (isset($message)) echo "<p>$message</p>";
?>
<?php if (empty($verified)): ?>
<form method="post" action="index.php?action=verify">
    <label>Verification Code:<input type="text" name="code" required></label><br>
    <button type="submit">Submit Code</button>
</form>
<?php endif; ?>
<p><a href="index.php?action=login">Return to login</a></p>
</div>
<?php include "views/templates/footer.php"; ?>
