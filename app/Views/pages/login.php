<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daily Expenses</title>
<link rel="icon" type="image/x-icon" href="<?= base_url('public/assets/icons/expancessfavicon.png'); ?>">
<!-- Bootstrap -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/material-design-iconic-font/2.2.0/css/material-design-iconic-font.min.css">

<style>

body {
    background: #f8f9fc;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Card */
.login-container {
    width: 100%;
    max-width: 900px;
    display: flex;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

/* Left side (branding) */
.login-left {
    width: 50%;
    background: linear-gradient(135deg, #4e73df, #224abe);
    color: white;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 40px;
}

.login-left h2 {
    font-weight: bold;
    margin-bottom: 10px;
}

/* Right side (form) */
.login-right {
    width: 50%;
    background: white;
    padding: 40px;
}

.form-control {
    border-radius: 10px;
}

.input-group-text {
    border-radius: 10px 0 0 10px;
    background: #4e73df;
    color: white;
}

/* Button */
.btn-login {
    background: #4e73df;
    color: white;
    border-radius: 10px;
    transition: 0.3s;
}

.btn-login:hover {
    background: #2e59d9;
}

/* Mobile */
@media(max-width: 768px){
    .login-container {
        flex-direction: column;
    }

    .login-left {
        width: 100%;
        padding: 30px;
    }

    .login-right {
        width: 100%;
    }
}

</style>

</head>

<body>

<!-- Error Alert show -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if (session()->getFlashdata('error')): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'error!',
    text: '<?= session()->getFlashdata('error') ?>',
    showConfirmButton: false,
    timer: 2000,
    timerProgressBar: true
});
</script>
<?php endif; ?>
<?php if (session()->getFlashdata('success')): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Success!',
    text: '<?= session()->getFlashdata('success') ?>',
    showConfirmButton: false,
    timer: 2000,
    timerProgressBar: true
});
</script>
<?php endif; ?>

<div class="login-container">

<!-- Left Side -->
<div class="login-left">
    <h2>💰 Daily Expenses</h2>
    <p>Manage your income & expenses easily</p>
</div>

<!-- Right Side -->
<div class="login-right">

    <h4 class="mb-4 text-center">Login Account</h4>

    <form action="<?= base_url('auth/login') ?>" method="POST">

        <!-- Email -->
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="zmdi zmdi-email"></i></span>
            <input type="email" class="form-control" name="email" placeholder="Enter email" required>
        </div>

        <!-- Password -->
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="zmdi zmdi-lock"></i></span>
            <input type="password" id="password" class="form-control" name="password" placeholder="Enter password" required>
            <span class="input-group-text" onclick="togglePassword()" style="cursor:pointer;">
                <i class="zmdi zmdi-eye"></i>
            </span>
        </div>
        <!-- Remember -->
        <div class="form-check mb-3">
            <input type="checkbox" class="form-check-input" id="remember" required>
            <label class="form-check-label">Remember me</label>
        </div>

        <!-- Button -->
        <button type="submit" class="btn btn-login w-100">Login</button>

        <div class="text-center mt-3">
            <small>Forgot password?</small>
        </div>
        <div class="text-center mt-3">
    <small>
        Don't have an account?
        <a href="<?= base_url('registerPage') ?>">Create Account</a>
    </small>
</div>

    </form>

</div>


</div>

<script>
function togglePassword() {
    let pass = document.getElementById("password");
    pass.type = pass.type === "password" ? "text" : "password";
}
</script>

</body>
</html>
