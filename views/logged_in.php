<!-- if you need user information, just put them into the $_SESSION variable and output them here -->
<div class="alert alert-success" role="alert">
    <h4 class="alert-heading">Welcome!</h4>
    <p>Hey, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>. You are logged in.</p>
    <hr>
    <p class="mb-0">Try to close this browser tab and open it again. Still logged in! ;)</p>
</div>

<!-- because people were asking: "index.php?logout" is just my simplified form of "index.php?logout=true" -->
<div class="text-center">
    <a href="index.php?logout" class="btn btn-outline-danger">Logout</a>
</div>
