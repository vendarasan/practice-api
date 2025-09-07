<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Create Post</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container">
    <h1>Create Post</h1>
    <?php echo validation_errors('<div class="alert alert-danger">','</div>'); ?>
    <form method="post" action="<?php echo site_url('posts/store'); ?>">
        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="<?php echo set_value('title'); ?>">
        </div>
        <div class="form-group">
            <label>Content</label>
            <textarea name="content" class="form-control" rows="5"><?php echo set_value('content'); ?></textarea>
        </div>
        <a class="btn btn-light" href="<?php echo site_url('posts'); ?>">Back</a>
        <button class="btn btn-primary" type="submit">Save</button>
    </form>
</div>
</body>
</html>