<?php include "views/templates/header.php"; ?>
<div class="container">
<h2>Welcome home!</h2>
<?php
// show any flash message as a simple alert on the home page
if (isset($_SESSION['message'])) {
    echo "<script>alert(" . json_encode($_SESSION['message']) . ");</script>";
    unset($_SESSION['message']);
}
?>

<?php if(isset($_SESSION["user"])): ?>
    <p>Hello, <?php echo htmlspecialchars($_SESSION["user"]["email"] ?? ""); ?></p>
<?php elseif(isset($_SESSION['email'])): ?>
    <p>Hello, <?php echo htmlspecialchars($_SESSION['name'] ?? $_SESSION['email']); ?>!</p>
    <p>Email: <?php echo htmlspecialchars($_SESSION['email']); ?></p>
<?php endif; ?>

<p><a href="index.php?action=logout">Logout</a></p>
</div>
<?php include "views/templates/footer.php"; ?>
