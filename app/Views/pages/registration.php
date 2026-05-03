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

/* Background like dashboard */
body {
    background: #f8f9fc;
}

/* Full center wrapper */
.register-wrapper {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Card */
.register-card {
    width: 100%;
    max-width: 900px;
    display: flex;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

/* LEFT SIDE */
.register-left {
    width: 45%;
    background: linear-gradient(135deg, #4e73df, #224abe);
    color: white;
    padding: 50px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.register-left h2 {
    font-weight: bold;
}

.register-left p {
    opacity: 0.9;
}

/* RIGHT SIDE */
.register-right {
    width: 55%;
    background: white;
    padding: 40px;
}

/* Inputs */
.form-control {
    border-radius: 10px;
}

.input-group-text {
    background: #4e73df;
    color: white;
    border-radius: 10px 0 0 10px;
}

/* Button */
.btn-register {
    background: #4e73df;
    color: white;
    border-radius: 10px;
    transition: 0.3s;
}

.btn-register:hover {
    background: #2e59d9;
}

/* Footer link */
.login-link {
    text-align: center;
    margin-top: 15px;
}

/* Responsive */
@media(max-width: 768px){
    .register-card {
        flex-direction: column;
    }

    .register-left, .register-right {
        width: 100%;
        padding: 30px;
    }
}

</style>

</head>
<body>

<div class="register-wrapper">

<div class="register-card">

<!-- LEFT SIDE -->
<div class="register-left">
    <h2>💰 Daily Expenses</h2>
    <p>
Create your account and manage your income & expenses easily. 
To activate your account, please pay ₹10 by scanning the QR code. 
Your access will be activated by the admin after payment verification.
</p>
    <hr style="background: white;">
    <!-- QR Code Image -->
    <div style="margin-top:20px;">
        <img src="<?= base_url('public/assets/image/mybandhan_bankqr.jpeg'); ?>" 
             alt="QR Code" 
             style="width:200px; height:200px; border-radius:10px;">
    </div>
    <hr style="background: white;">
    <small>Track, Analyze & Control your money</small>
</div>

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

<!-- RIGHT SIDE -->
<div class="register-right">

    <h4 class="mb-4 text-center">Create Account</h4>

    <form action="<?= base_url('auth/register') ?>" method="POST" enctype="multipart/form-data">

        <!-- Name -->
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="zmdi zmdi-account"></i></span>
            <input type="text" class="form-control" name="name" placeholder="Full Name" required>
        </div>

        <!-- Email -->
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="zmdi zmdi-email"></i></span>
            <input type="email" class="form-control" name="email" placeholder="Email" required>
        </div>

        <!-- Password -->
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="zmdi zmdi-lock"></i></span>
            <input type="password" class="form-control" name="password" placeholder="Password" required>
        </div>

        <!-- Confirm Password -->
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="zmdi zmdi-lock-outline"></i></span>
            <input type="password" class="form-control" name="confirm_password" placeholder="Confirm Password" required>
        </div>

        <!-- Transaction ID -->
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="zmdi zmdi-receipt"></i></span>
            <input type="text" class="form-control" name="transaction_id" placeholder="Transaction ID / UTR Number" required>
        </div>

        <!-- Payment Screenshot Upload -->
        <div class="mb-3">
            <label class="form-label">Upload Payment Screenshot<span style="color:red">* Only JPG, JPEG, PNG allowed</span></label>
            <input type="file" class="form-control" name="payment_image" accept="image/*" required>
        </div>

        <!-- Button -->
        <button type="submit" class="btn btn-register w-100">Register</button>

        <!-- Login Link -->
        <div class="login-link">
            <small>Already have an account?
                <a href="<?= base_url('/') ?>">Login</a>
            </small>
        </div>

    </form>

</div>

</div>

</div>

</body>
</html>
