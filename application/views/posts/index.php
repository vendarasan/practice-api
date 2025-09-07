<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Posts</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1>Posts</h1>
            <a class="btn btn-primary" href="<?php echo site_url('posts/create'); ?>">+ New</a>
        </div>
        <?php if (empty($posts)): ?>
            <div class="alert alert-info">No posts yet.</div>
        <?php else: ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Content</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as $p): ?>
                    <tr>
                        <td><?php echo (int)$p->id; ?></td>
                        <td><?php echo html_escape($p->title); ?></td>
                        <td><?php echo nl2br(html_escape($p->content)); ?></td>
                        <td style="width: 200px;">
                            <a class="btn btn-sm btn-secondary" href="<?php echo site_url('posts/edit/'.$p->id); ?>">Edit</a>
                            <a class="btn btn-sm btn-danger" href="<?php echo site_url('posts/delete/'.$p->id); ?>" onclick="return confirm('Delete this post?');">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>