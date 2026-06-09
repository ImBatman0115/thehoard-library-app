<h1>New Book</h1>

<?php echo form_open_multipart('articles/write'); ?>

<div class="form-group">

<label for="title">Book Title</label>

<input type="text" name="title" class="form-control form-width" value="<?php echo set_value('title'); ?>" />

<?php echo form_error('title'); ?>

</div>

<div class="form-group">

<label for="author">Author</label>

<input type="text" name="author" class="form-control form-width" value="<?php echo set_value('author'); ?>" />

<?php echo form_error('author'); ?>

</div>

<div class="form-group">

<label for="description">Description</label>

<textarea name="description" class="form-control form-width textarea-height"><?php echo set_value('description'); ?></textarea>

<?php echo form_error('description'); ?>

</div>

<div class="form-group">

<label for="userfile">Book Cover</label>

<input type="file" name="userfile" class="form-control form-width" value="<?php echo set_value('userfile'); ?>" />

<?php echo form_error('userfile'); ?>

</div>

<input class="btn btn-primary" type="submit" value="Submit">

</form>