<?php /** Dashboard view. */ ?>
<div class="page-head">
    <h1>Dashboard</h1>
    <p class="subtitle">Overview of your clients and billing.</p>
</div>

<section class="stats">
    <div class="stat-card">
        <span class="stat-label">Clients</span>
        <span class="stat-value"><?= (int) $totalClients ?></span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Total billed</span>
        <span class="stat-value"><?= money($totalBilled) ?></span>
    </div>
    <div class="stat-card accent-green">
        <span class="stat-label">Received</span>
        <span class="stat-value"><?= money($totalPaid) ?></span>
    </div>
    <div class="stat-card accent-orange">
        <span class="stat-label">Pending</span>
        <span class="stat-value"><?= money($totalPending) ?></span>
    </div>
</section>

<section class="panel">
    <div class="panel-head">
        <h2>Recent invoices</h2>
        <a class="btn btn-sm" href="index.php?r=invoices">View all</a>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Client</th>
                <th>Description</th>
                <th class="right">Amount</th>
                <th>Due date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($recent as $inv): ?>
            <tr>
                <td><?= e($inv['client_name']) ?></td>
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
            </tr>
        <?php endforeach; ?>
        <?php if (empty($recent)): ?>
            <tr><td colspan="5" class="empty">No invoices yet.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>
