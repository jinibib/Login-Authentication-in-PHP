<?php include "views/templates/header.php"; ?>
<style>
/* simple modal styles */
.modal {
  position: fixed;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0,0,0,0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
}
.modal-content {
  background: #fff;
  padding: 20px;
  border-radius: 4px;
  max-width: 90%;
  text-align: center;
}
</style>
<div class="container">
<h2>Login </h2>
<?php if(isset($message)): ?>
    <!-- modal overlay -->
    <div id="messageModal" class="modal">
        <div class="modal-content">
            <p><?php echo htmlspecialchars($message); ?></p>
            <button id="closeModal">OK</button>
        </div>
    </div>
<?php endif; ?>
<form method="post" action="index.php?action=login">
    <label>Email:<input type="email" name="email" required></label><br>
    <label>Password:<input type="password" name="password" required></label><br>
    <button type="submit">Login</button>
</form>

<hr>

<h3>Or login with Google:</h3>
<a href="<?php echo htmlspecialchars($login_url); ?>">
    <img src="https://developers.google.com/identity/images/btn_google_signin_dark_normal_web.png" alt="Sign in with Google">
</a>

<p>Don't have an account? <a href="index.php?action=register">Register here</a>.</p></div>
<?php if(isset($message)): ?>
<script>
// simple modal behaviour
const modal = document.getElementById('messageModal');
const btn = document.getElementById('closeModal');
if(btn){
    btn.addEventListener('click', function() {
        modal.style.display = 'none';
    });
    // optionally auto-hide after 5 seconds
    setTimeout(() => { if(modal) modal.style.display='none'; }, 5000);
}

// additional alert triggers
const msgText = <?php echo json_encode($message); ?>.toLowerCase();
if (msgText.includes('login successful')) {
    alert('You have logged in successfully!');
    <?php if(!empty($loginSuccess)): ?>
    // if login succeeded, redirect to home after alert
    window.location = 'index.php?action=home';
    <?php endif; ?>
}
</script>
<?php unset($message); endif; ?>
<?php include "views/templates/footer.php"; ?>
