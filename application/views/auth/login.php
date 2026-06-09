<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card shadow-sm" style="max-width: 400px; width: 100%;">
        <div class="card-body p-4">
            <h2 class="text-center mb-3"><?php echo lang('login_heading');?></h2>
            <p class="text-muted text-center"><?php echo lang('login_subheading');?></p>

            <!-- Error Messages -->
            <div id="infoMessage" class="text-danger mb-3 text-center">
                <?php echo $message;?>
            </div>

            <?php echo form_open("auth/login");?>

                <div class="mb-3">
                    <label for="identity" class="form-label"><?php echo lang('login_identity_label');?></label>
                    <?php 
                        // We add form-control class to the input
                        $identity['class'] = 'form-control';
                        $identity['placeholder'] = 'Email or Username';
                        echo form_input($identity); 
                    ?>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label"><?php echo lang('login_password_label');?></label>
                    <?php 
                        $password['class'] = 'form-control';
                        $password['placeholder'] = 'Password';
                        echo form_input($password); 
                    ?>
                </div>

                <div class="form-check mb-3">
                    <?php echo form_checkbox('remember', '1', FALSE, 'id="remember" class="form-check-input"');?>
                    <label class="form-check-label" for="remember">
                        <?php echo lang('login_remember_label');?>
                    </label>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">Login</button>
                </div>

            <?php echo form_close();?>

            <p class="mt-4 text-center">
                <a href="forgot_password" class="text-decoration-none"><?php echo lang('login_forgot_password');?></a>
            </p>
            <p class="mt-4 text-center">
                <a href="<?php echo base_url(); ?>register" class="text-decoration-none">Create Account</a>
            </p>
        </div>
    </div>
</div>