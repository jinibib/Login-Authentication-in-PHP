<?php include "views/templates/header.php"; ?>
<div class="container">
<h2>Register</h2>
<?php if(isset($message)) echo "<p>$message</p>"; ?>
<form method="post" action="index.php?action=register">
    <label>Email:<input type="email" name="email" required></label><br>
    <label>Password:<input type="password" name="password" required></label><br>
    <button type="submit">Register</button>
</form>
<p>Already have an account? <a href="index.php?action=login">Login here</a>.</p>
</div>
<?php include "views/templates/footer.php"; ?>
