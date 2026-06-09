<h1 class="m-4"><?php echo $heading?></h1>

<?php if(($results)) : ?>
<div class="container">
    <div class="row">
<?php foreach($results as $row): ?>

<?php

//print_r($files1);

if($row->status == 'pending' || $row->status == 'accepted') {
echo "
<div class=\"col m-4\">
<div class=\"card\" style=\"width: 18rem;\">
  <div class=\"card-body\">
    <h4 class=\"card-title\">$row->title</h5>
    <p class=\"card-text\">$row->author</p>
    <p class=\"badge rounded-pill text-bg-secondary\">Requested by: $row->username</p>
    <p class=\"badge rounded-pill text-bg-secondary\">Submitted at: $row->created_at</p>";

    if($row->status == 'accepted'){
        echo "<p class=\"badge rounded-pill text-bg-danger\">Book is Unavailable</p>
                <a href=\"" .base_url()."articles/ended_request/".$row->request_id. "\" class=\"btn btn-danger\">End Request</a>
        ";
    } elseif($row->status == 'pending') {
        echo "<a href=\" ".base_url()."articles/accept_request/".$row->request_id. "\" class=\"btn btn-success\">Accept</a>
    <a href=\"" .base_url()."articles/denied_request/".$row->request_id. "\" class=\"btn btn-danger\">Deny</a>";
        echo "<p class=\"badge rounded-pill text-bg-primary mx-2\">Pending</p>";
    }
    
echo"   
</div>
</div>
</div>";
}







?>

<?php endforeach;?>
    </div>
</div>

<?php endif; ?>