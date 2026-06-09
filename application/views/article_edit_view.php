<h1>New Monster</h1>

<?php

if($results){

foreach($results as $row){

$title = $row->title;

$author = $row->author;

$description = $row->description;

$userfile = $row->img;

$id = $row->book_id;

}

}

?>

<?php echo form_open_multipart("articles/edit/$id"); ?>

<div class="form-group">

<label for="title">Book Title</label>

<input type="text" name="title" class="form-control form-width" value="<?php echo set_value('title', $title); ?>" />

<?php echo form_error('title'); ?>

</div>

<div class="form-group">

<label for="author">Author</label>

<input type="text" name="author" class="form-control form-width" value="<?php echo set_value('author', $author); ?>" />

<?php echo form_error('author'); ?>

</div>

<div class="form-group">

<label for="description">Description</label>

<textarea name="description" class="form-control form-width textarea-height"><?php echo set_value('description', $description); ?></textarea>

<?php echo form_error('description'); ?>

</div>

<div class="form-group">

<label for="userfile">Book Cover</label>

<input type="file" name="userfile" class="form-control form-width" value="<?php echo set_value('userfile', $userfile); ?>" />

<?php echo form_error('userfile'); ?>

</div>

<div class="form-group"><input type="submit" value="Submit" class="btn" /></div>

</form>