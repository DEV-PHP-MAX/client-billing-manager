<?php /** Clients list view. */ ?>
<div class="page-head">
    <h1>Clients</h1>
    <a class="btn btn-primary" href="index.php?r=clients.create">+ New client</a>
</div>

<section class="panel">
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th class="center">Invoices</th>
                <th class="right">Pending</th>
                <th class="right">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($clients as $client): ?>
            <tr>
                <td class="strong"><?= e($client['name']) ?></td>
                <td><?= e($client['email']) ?: '<span class="muted">—</span>' ?></td>
                <td><?= e($client['phone']) ?: '<span class="muted">—</span>' ?></td>
                <td class="center"><?= (int) $client['invoice_count'] ?></td>
                <td class="right"><?= money((float) $client['pending_amount']) ?></td>
                <td class="right actions">
                    <a class="link" href="index.php?r=clients.edit&id=<?= (int) $client['id'] ?>">Edit</a>
                    <a class="link danger"
                       href="index.php?r=clients.delete&id=<?= (int) $client['id'] ?>"
                       onclick="return confirm('Delete this client and all their invoices?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($clients)): ?>
            <tr><td colspan="6" class="empty">No clients yet. Add your first one!</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>
