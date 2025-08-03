<?= $this->extend('layout/loginlayout'); ?>
<?= $this->section('content'); ?>

<div class="login-container">
    <h2>Reset Password</h2>
    <form action="<?= route_to('password.reset') ?>" method="POST">
        <?= csrf_field() ?>

        <label>Username:</label>
        <input type="text" name="username" required>

        <label>New Password:</label>
        <input type="password" name="new_password" required>

        <label>Confirm New Password:</label>
        <input type="password" name="confirm_password" required>

        <?php if(session()->getFlashdata('error')): ?>
            <div style="color:red;"><?= session()->getFlashdata('error'); ?></div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('success')): ?>
            <div style="color:green;"><?= session()->getFlashdata('success'); ?></div>
        <?php endif; ?>

        <input type="submit" value="Reset Password">

<a href="<?= route_to('login') ?>">
    <button type="button" style="margin-top:10px; width:100%; background-color: gray; color:white; border:none; padding:10px; border-radius:4px; cursor:pointer;">
        Back to Login
    </button>
</a>
    </form>
</div>

<?= $this->endSection(); ?>