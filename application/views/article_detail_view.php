<?php
// Get the current logged in user ID
$current_user_id = $this->ion_auth->get_user_id();
?>

<h1><?php echo $heading ?></h1>

<?php if (($results)) : ?>

    <?php foreach ($results as $row): ?>

        <div class="well">

            <?php $file = base_url() . "img/upload/thumbs/" . $row->img; ?>

            <div class="container">
                <div class="row">
                    <div class="col-4"><img src="<?php echo $file ?>" alt="book-cover"></div>

                    <div class="col-8">
                        <h3><?php echo $row->title ?></h3>

                        <p><?php echo $this->typography->nl2br_except_pre($row->description); ?></p>

                        <?php if ($row->user_id == $current_user_id): ?>
                            <div>
                                <a class="btn btn-primary" href="<?php echo base_url(); ?>articles/edit/<?php echo $row->book_id; ?>" role="button">
                                    <i class="material-icons">edit</i>Edit</a>

                                <a class="btn btn-danger" href="<?php echo base_url(); ?>articles/delete/<?php echo $row->book_id; ?>" role="button">
                                    <i class="material-icons">delete</i>Delete</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>


        </div>

    <?php endforeach; ?>

<?php else: ?>

    <p>No results</p>

<?php endif; ?>