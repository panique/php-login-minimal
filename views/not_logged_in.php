<?php
// show potential errors / feedback (from login object)
if (isset($login)) {
    if ($login->errors) {
        foreach ($login->errors as $error) {
            echo '<div class="alert alert-danger" role="alert">' . htmlspecialchars($error) . '</div>';
        }
    }
    if ($login->messages) {
        foreach ($login->messages as $message) {
            echo '<div class="alert alert-success" role="alert">' . htmlspecialchars($message) . '</div>';
        }
    }
}
?>

<!-- login form box -->
<form method="post" action="index.php" name="loginform" class="d-flex flex-column gap-3">

    <div class="mb-3">
        <label for="login_input_username" class="form-label">Username</label>
        <input id="login_input_username" class="form-control" type="text" name="user_name" required />
    </div>

    <div class="mb-3">
        <label for="login_input_password" class="form-label">Password</label>
        <input id="login_input_password" class="form-control" type="password" name="user_password" autocomplete="off" required />
    </div>

    <button type="submit" name="login" class="btn btn-primary w-100">Log in</button>

</form>

<div class="text-center mt-3">
    <a href="register.php" class="text-decoration-none">Register new account</a>
</div>
