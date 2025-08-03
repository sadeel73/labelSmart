<?php $validation = \Config\Services::validation(); ?>
    <?= $this->extend('layout/loginlayout'); ?>
    <?= $this->section('content'); ?>

    <div class="login-container">
        <h2>Login</h2>
        <form action="<?=route_to('login.handler'); ?>" method="POST">
   <!--when the form is send it will route to the function handler that exist in Authcontroller-->
            <label for="username" >UserName:</label>
            <input type="text" name="Username" placeholder="Username" value="<?= set_value('Username'); ?>" required>
<!-- we made the value tag in the pre tag so if the user wrote the wrong info his info still in the form si he can fix the mistake-->


           


           <?php if($validation->getError('Username')): ?>
           <div class="d-block text-danger" style="magrin-top:-25px; margin-bottom:15px; color:red;">
           <?= $validation->getError('Username') ; ?>
           </div>
           <?php endif; ?>
           <!--in this step we want the error to show to the user , the error we wrote in the authcontroller -->
            <label for="password" >Password:</label>
            <input type="password" name="Password" placeholder="Password" required>

           <?php if($validation->getError('Password')) : ?>
           <div class="d-block text-danger" style="magrin-top:-25px; margin-bottom:15px; color:red;">
           <?= $validation->getError('Password') ; ?>
           </div>
           <?php endif; ?>

           <?php if(!empty(session()->getFlashdata('fail'))): ?>
           <div class="alert alert-danger" style="magrin-top:-25px; margin-bottom:15px; color:red;"> 
            <?= session()->getFlashdata('fail'); ?>
           </div>
           <?php endif; ?>


            <input type="submit" value="Login">
            <p style="text-align: center; margin-top: 10px;">
    <a href="<?= route_to('password.form') ?>">Forgot Password?</a>
</p>
        </form>
    </div>
    <?= $this->endSection('content');?>