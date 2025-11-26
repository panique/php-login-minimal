<?php
// show potential errors / feedback (from registration object)
if (isset($registration)) {
    if ($registration->errors) {
        foreach ($registration->errors as $error) {
            echo '<div class="alert alert-danger" role="alert">' . htmlspecialchars($error) . '</div>';
        }
    }
    if ($registration->messages) {
        foreach ($registration->messages as $message) {
            echo '<div class="alert alert-success" role="alert">' . htmlspecialchars($message) . '</div>';
        }
    }
}
?>

<!-- register form -->
<form method="post" action="register.php" name="registerform" class="d-flex flex-column gap-3">

    <!-- the user name input field uses a HTML5 pattern check -->
    <div class="mb-3">
        <label for="login_input_username" class="form-label">Username (only letters and numbers, 2 to 64 characters)</label>
        <input id="login_input_username" class="form-control" type="text" pattern="[a-zA-Z0-9]{2,64}" name="user_name" required />
    </div>

    <!-- the email input field uses a HTML5 email type check -->
    <div class="mb-3">
        <label for="login_input_email" class="form-label">User's email</label>
        <input id="login_input_email" class="form-control" type="email" name="user_email" required />
    </div>

    <div class="mb-3">
        <label for="login_input_password_new" class="form-label">Password (min. 6 characters)</label>
        <input id="login_input_password_new" class="form-control" type="password" name="user_password_new" pattern=".{6,}" required autocomplete="off" />
    </div>

    <div class="mb-3">
        <label for="login_input_password_repeat" class="form-label">Repeat password</label>
        <input id="login_input_password_repeat" class="form-control" type="password" name="user_password_repeat" pattern=".{6,}" required autocomplete="off" />
    </div>

    <button type="submit" name="register" class="btn btn-primary w-100">Register</button>

</form>

<!-- backlink -->
<div class="text-center mt-3">
    <a href="index.php" class="text-decoration-none">Back to Login Page</a>
</div>
