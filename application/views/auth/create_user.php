<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh; padding-top: 50px; padding-bottom: 50px;">
    <div class="card shadow-sm" style="max-width: 500px; width: 100%;">
        <div class="card-body p-4">
            
            <h2 class="text-center mb-3"><?php echo lang('create_user_heading');?></h2>
            <p class="text-muted text-center"><?php echo lang('create_user_subheading');?></p>

            <!-- Error Messages -->
            <?php if($message): ?>
                <div id="infoMessage" class="alert alert-info py-2 text-center small">
                    <?php echo $message;?>
                </div>
            <?php endif; ?>

            <?php echo form_open("register");?>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><?php echo lang('create_user_fname_label', 'first_name');?></label>
                        <?php 
                            $first_name['class'] = 'form-control';
                            $first_name['placeholder'] = 'John';
                            echo form_input($first_name);
                        ?>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><?php echo lang('create_user_lname_label', 'last_name');?></label>
                        <?php 
                            $last_name['class'] = 'form-control';
                            $last_name['placeholder'] = 'Doe';
                            echo form_input($last_name);
                        ?>
                    </div>
                </div>

                <div class="mb-3">
    <label class="form-label">Username</label>
    <?php 
        $username['class'] = 'form-control';
        $username['placeholder'] = 'e.g. johndoe123';
        echo form_input($username);
    ?>
</div>

                <?php
                if($identity_column !== 'email') {
                    echo '<div class="mb-3">';
                    echo lang('create_user_identity_label', 'identity', array('class' => 'form-label'));
                    echo form_error('identity');
                    $identity['class'] = 'form-control';
                    echo form_input($identity);
                    echo '</div>';
                }
                ?>

                <div class="mb-3">
                    <label class="form-label"><?php echo lang('create_user_email_label', 'email');?></label>
                    <?php 
                        $email['class'] = 'form-control';
                        $email['placeholder'] = 'email@example.com';
                        echo form_input($email);
                    ?>
                </div>

                <div class="mb-3">
                    <label class="form-label"><?php echo lang('create_user_password_label', 'password');?></label>
                    <?php 
                        $password['class'] = 'form-control';
                        echo form_input($password);
                    ?>
                </div>

                <div class="mb-4">
                    <label class="form-label"><?php echo lang('create_user_password_confirm_label', 'password_confirm');?></label>
                    <?php 
                        $password_confirm['class'] = 'form-control';
                        echo form_input($password_confirm);
                    ?>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <?php echo lang('create_user_submit_btn'); ?>
                    </button>
                </div>

            <?php echo form_close();?>

            <p class="mt-4 text-center">
                Already have an account? 
                <a href="<?php echo site_url('auth/login'); ?>" class="text-decoration-none">Login here</a>
            </p>

        </div>
    </div>
</div>