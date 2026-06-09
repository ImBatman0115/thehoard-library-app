<h1 class="m-4"><?php echo $heading?></h1>

<?php if(($results)) : ?>
<div class="container">
    <div class="row">
<?php foreach($results as $row): ?>

<?php

//print_r($files1);


echo "
<div class=\"col-3 m-4\">
<div class=\"card\" style=\"width: 18rem;\">
  <div class=\"card-body\">
    <h4 class=\"card-title\">$row->title</h5>
    <p class=\"card-text\">$row->author</p>";

    if($row->status == 'accepted'){
        echo "<p class=\"badge rounded-pill text-bg-danger\">Accepted</p>";
    } elseif($row->status == 'pending') {
        echo "<p class=\"badge rounded-pill text-bg-primary mx-2\">Pending</p>";
    } else{
        echo "<p class=\"badge rounded-pill text-bg-danger mx-2\">Denied</p>";
    }
    
echo"   
</div>
</div>
</div>";







?>

<?php endforeach;?>
    </div>
</div>

<?php endif; ?>