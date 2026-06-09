<h1 class="py-4"><?php echo $heading?></h1>

<?php if(($results)) : ?>
<div class="container">
    <div class="row">
<?php foreach($results as $row): ?>

<?php
//print_r($results);
//print_r($files1);

$file = base_url(). "img/upload/thumbs/". $row->img;

if(preg_match('/.jpg|.png|.webp|.gif|.webp|.jpeg/', $file)){ 

echo "
<div class=\"col-3 py-4\">
<div class=\"card\" style=\"width: 18rem;\">
  <img src=\"$file\" class=\"card-img-top\" alt=\"book-cover\">
  <div class=\"card-body\">
    <h4 class=\"card-title\"><strong>$row->title</strong></h4>";
    if($this->ion_auth->logged_in()){
        //echo 'DEBUG ID:'. $row->book_id;
    if($row->status == 'accepted'){
        echo "<p class=\"badge rounded-pill text-bg-danger mx-2\">Unavailable</p>";
    } else{
        echo "<p class=\"badge rounded-pill text-bg-success mx-2\">Available</p>";
    }
    }
    echo "<p class=\"card-text\">" .word_limiter($row->description, 15). "</p>
    
     <a href=\"" .base_url()."articles/detail/".$row->book_id. "\" class=\"btn btn-primary\">Read More</a>";

    if($this->ion_auth->logged_in()) {
        echo "<a href=\"".base_url()."articles/request/".$row->book_id. "\" class=\"btn btn-success mx-2\">Make Request</a>";
    }

    

echo "</div>
</div>
</div>";

}


?>

<?php endforeach;?>
    </div>
</div>

<?php endif; ?>