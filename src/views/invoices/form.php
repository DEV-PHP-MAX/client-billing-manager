<?php /** Create invoice form. Expects $clients. */ ?>
<div class="page-head">
    <h1><?= e($title) ?></h1>
    <a class="btn" href="index.php?r=invoices">Back</a>
</div>

<section class="panel form-panel">
    <form method="post" action="index.php?r=invoices.store">
        <label>
            Client <span class="req">*</span>
            <select name="client_id" required>
                <option value="">— Select a client —</option>
                <?php foreach ($clients as $c): ?>
                    <option value="<?= (int) $c['id'] ?>"><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Description <span class="req">*</span>
            <input type="text" name="description" placeholder="e.g. Monthly hosting plan" required>
        </label>
        <div class="form-row">
            <label>
                Amount (R$) <span class="req">*</span>
                <input type="number" name="amount" step="0.01" min="0.01" placeholder="0.00" required>
            </label>
            <label>
                Due date <span class="req">*</span>
                <input type="date" name="due_date" value="<?= date('Y-m-d') ?>" required>
            </label>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Create invoice</button>
        </div>
    </form>
</section>
