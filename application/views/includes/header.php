<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php

if(APP_NAME){

$title = APP_NAME;
}
if(isset($heading)){
$title = $title . "-" . $heading;
}
echo $title;?>
</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link href="<?php echo base_url(); ?>css/styles.css" rel="stylesheet">

     
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

  </head>
  <body>

  <!-- Navbar -->

<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?php echo base_url()?>"><img src="<?php echo base_url()?>img/fly.svg" alt="dragon home button" width="50" height="50"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
    <a class="nav-link" href="<?php echo base_url();?>articles">Books</a>
  </li>
        <?php if ($this->ion_auth->is_admin()) : ?>

<?php

$user_id = $this->ion_auth->user()->row()->id ;

$username = $this->ion_auth->user()->row()->username ;

?>

 <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Logged in <?php echo $username; ?>
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="<?php echo base_url();?>articles/write">Add Book</a></li>
            <li><a class="dropdown-item" href="<?php echo base_url();?>articles/requests">Requests</a></li>
            <li><a class="dropdown-item" href="<?php echo base_url();?>auth/change_password">Change Password</a></li>
            <li><a class="dropdown-item" href="<?php echo base_url();?>auth/logout">Logout</a></li>
          </ul>
        </li>



<?php elseif ($this->ion_auth->logged_in()): ?>
  <?php

$user_id = $this->ion_auth->user()->row()->id ;

$username = $this->ion_auth->user()->row()->username ;

?>
<li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Logged in <?php echo $username; ?>
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="<?php echo base_url();?>articles/userRequest/<?php echo $user_id ?>">Your Requests</a></li>
            <li><a class="dropdown-item" href="<?php echo base_url();?>auth/change_password">Change Password</a></li>
            <li><a class="dropdown-item" href="<?php echo base_url();?>auth/logout">Logout</a></li>
          </ul>
        </li>


<?php else: ?>
<a href="<?php echo base_url()?>auth/login">Login </a>
<?php endif; ?>
        <!-- <li class="nav-item">
          <a class="nav-link disabled" aria-disabled="true">Disabled</a>
        </li> -->
      </ul>
      <!-- <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form> -->
    </div>
  </div>
</nav>
<script type="text/javascript">

$(document).ready(function(){

// fade #message if exists

if($('#message').length){

$( "#message" ).delay(3000).fadeOut({}, 3000);

}

});

</script>

<?php $message = $this->session->userdata('message'); ?>

<?php if(isset($message)): ?>

<h3 class="alert alert-info" id="message"><i class="material-icons">thumb_up</i> <?php echo $message; ?></h3>

<?php endif; ?>

<?php $this->session->unset_userdata('message'); ?>

  <!-- /Navbar -->

    <div class="container">


<!-- /header -->