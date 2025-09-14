<?php
// app/views/auth/register.php
require_once '../app/views/layouts/header.php';
?>

<div class="container">
    <h2>Student Registration</h2>
    <form method="POST" action="/index.php?page=register" onsubmit="return validateForm()">
        <input type="text" name="fullname" id="fullname" placeholder="Full Name" required>
        <span class="error" id="fullnameError"></span>

        <input type="email" name="email" id="email" placeholder="Email" required>
        <span class="error" id="emailError"></span>

        <input type="date" name="dob" id="dob" required>
        <span class="error" id="dobError"></span>

        <input type="text" name="username" id="username" placeholder="Username" required>
        <span class="error" id="usernameError"></span>

        <input type="password" name="password" id="password" placeholder="Password" required>
        <span class="error" id="passwordError"></span>

        <input type="password" name="confirmpassword" id="confirmpassword" placeholder="Confirm Password" required>
        <span class="error" id="confirmPasswordError"></span>

        <button type="submit">Register</button>
    </form>
</div>

<script>
function validateForm() {
    let fullname = document.getElementById("fullname").value.trim();
    let email = document.getElementById("email").value.trim();
    let dob = document.getElementById("dob").value.trim();
    let username = document.getElementById("username").value.trim();
    let password = document.getElementById("password").value;
    let confirmpassword = document.getElementById("confirmpassword").value;

    let fullnameRegex = /^[A-Za-z ]{3,}$/;
    let usernameRegex = /^[A-Za-z0-9 ]+$/;
    let passwordRegex = /^(?=.*[A-Za-z])(?=.*\d)(?=.*[\W_]).{6,}$/;
    let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    let valid = true;

    // Clear errors
    document.querySelectorAll(".error").forEach(el => el.innerText = "");

    if (!fullnameRegex.test(fullname)) {
        document.getElementById("fullnameError").innerText = "Full name must have at least 3 letters and only letters/spaces.";
        valid = false;
    }

    if (!emailRegex.test(email)) {
        document.getElementById("emailError").innerText = "Invalid email format.";
        valid = false;
    }

    if (dob === "") {
        document.getElementById("dobError").innerText = "Date of birth is required.";
        valid = false;
    }

    if (!usernameRegex.test(username)) {
        document.getElementById("usernameError").innerText = "Username can contain letters, numbers, and spaces only.";
        valid = false;
    }

    if (!passwordRegex.test(password)) {
        document.getElementById("passwordError").innerText = "Password must contain letter, number, special character (min 6 chars).";
        valid = false;
    }

    if (password !== confirmpassword) {
        document.getElementById("confirmPasswordError").innerText = "Passwords do not match.";
        valid = false;
    }

    return valid;
}
</script>

<?php require_once '../app/views/layouts/footer.php'; ?>