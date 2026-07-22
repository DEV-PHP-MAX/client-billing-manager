<?php /** Invoices list view. Expects $invoices and $status. */ ?>
<div class="page-head">
    <h1>Invoices</h1>
    <a class="btn btn-primary" href="index.php?r=invoices.create">+ New invoice</a>
</div>

<section class="filters">
    <a class="chip <?= $status === 'all' ? 'active' : '' ?>" href="index.php?r=invoices">All</a>
    <a class="chip <?= $status === 'pending' ? 'active' : '' ?>" href="index.php?r=invoices&status=pending">Pending</a>
    <a class="chip <?= $status === 'paid' ? 'active' : '' ?>" href="index.php?r=invoices&status=paid">Paid</a>
</section>

<section class="panel">
    <table class="table">
        <thead>
            <tr>
                <th>Client</th>
                <th>Description</th>
                <th class="right">Amount</th>
                <th>Due date</th>
                <th>Status</th>
                <th class="right">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($invoices as $inv): ?>
            <tr>
                <td class="strong"><?= e($inv['client_name']) ?></td>
                <td><?= e($inv['description']) ?></td>
                <td class="right"><?= money((float) $inv['amount']) ?></td>
                <td><?= formatDate($inv['due_date']) ?></td>
                <td>
                    <?php if ($inv['status'] === 'paid'): ?>
                        <span class="badge badge-paid">Paid</span>
                    <?php elseif (isOverdue($inv)): ?>
                        <span class="badge badge-overdue">Overdue</span>
                    <?php else: ?>
                        <span class="badge badge-pending">Pending</span>
                    <?php endif; ?>
                </td>
                <td class="right actions">
                    <?php if ($inv['status'] !== 'paid'): ?>
                        <a class="link" href="index.php?r=invoices.notify&id=<?= (int) $inv['id'] ?>"
                           title="Send a simulated WhatsApp billing reminder">Remind</a>
                        <a class="link success" href="index.php?r=invoices.pay&id=<?= (int) $inv['id'] ?>">Mark paid</a>
                    <?php endif; ?>
                    <a class="link danger"
                       href="index.php?r=invoices.delete&id=<?= (int) $inv['id'] ?>"
                       onclick="return confirm('Delete this invoice?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($invoices)): ?>
            <tr><td colspan="6" class="empty">No invoices found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>
