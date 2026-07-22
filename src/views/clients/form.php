<?php /** Create/edit client form. Expects $client and $action. */ ?>
<div class="page-head">
    <h1><?= e($title) ?></h1>
    <a class="btn" href="index.php?r=clients">Back</a>
</div>

<section class="panel form-panel">
    <form method="post" action="index.php?r=<?= e($action) ?>">
        <label>
            Name <span class="req">*</span>
            <input type="text" name="name" value="<?= e($client['name']) ?>" required autofocus>
        </label>
        <label>
            Email
            <input type="email" name="email" value="<?= e($client['email']) ?>">
        </label>
        <label>
            Phone
            <input type="text" name="phone" value="<?= e($client['phone']) ?>" placeholder="+55 ...">
        </label>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save client</button>
        </div>
    </form>
</section>
