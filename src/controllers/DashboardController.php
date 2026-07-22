<?php
/**
 * DashboardController.php
 * ------------------------
 * Aggregates high-level billing metrics for the home screen.
 */

class DashboardController
{
    public static function index(): void
    {
        $pdo = Database::connection();

        $totalClients = (int) $pdo->query('SELECT COUNT(*) FROM clients')->fetchColumn();

        $totalBilled = (float) $pdo->query('SELECT COALESCE(SUM(amount), 0) FROM invoices')->fetchColumn();

        $totalPaid = (float) $pdo->query(
            "SELECT COALESCE(SUM(amount), 0) FROM invoices WHERE status = 'paid'"
        )->fetchColumn();

        $totalPending = (float) $pdo->query(
            "SELECT COALESCE(SUM(amount), 0) FROM invoices WHERE status = 'pending'"
        )->fetchColumn();

        // Most recent invoices joined with client names.
        $recent = $pdo->query("
            SELECT invoices.*, clients.name AS client_name
            FROM invoices
            JOIN clients ON clients.id = invoices.client_id
            ORDER BY invoices.created_at DESC, invoices.id DESC
            LIMIT 6
        ")->fetchAll();

        view('dashboard', [
            'title'        => 'Dashboard',
            'totalClients' => $totalClients,
            'totalBilled'  => $totalBilled,
            'totalPaid'    => $totalPaid,
            'totalPending' => $totalPending,
            'recent'       => $recent,
        ]);
    }
}
