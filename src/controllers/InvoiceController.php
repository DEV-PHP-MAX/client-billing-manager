<?php
/**
 * InvoiceController.php
 * ----------------------
 * Manages invoices/charges: list, create, mark as paid, delete,
 * and trigger a (simulated) WhatsApp billing reminder.
 */

class InvoiceController
{
    /** List invoices, optionally filtered by status via ?status=pending|paid. */
    public static function index(): void
    {
        $pdo = Database::connection();
        $status = $_GET['status'] ?? 'all';

        $sql = "
            SELECT invoices.*, clients.name AS client_name, clients.phone AS client_phone
            FROM invoices
            JOIN clients ON clients.id = invoices.client_id
        ";
        $params = [];
        if (in_array($status, ['pending', 'paid'], true)) {
            $sql .= ' WHERE invoices.status = ?';
            $params[] = $status;
        }
        $sql .= ' ORDER BY invoices.due_date ASC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        view('invoices/index', [
            'title'    => 'Invoices',
            'invoices' => $stmt->fetchAll(),
            'status'   => $status,
        ]);
    }

    /** Show the "new invoice" form with a client dropdown. */
    public static function create(): void
    {
        $pdo = Database::connection();
        $clients = $pdo->query('SELECT id, name FROM clients ORDER BY name')->fetchAll();

        view('invoices/form', [
            'title'   => 'New Invoice',
            'clients' => $clients,
        ]);
    }

    /** Persist a new invoice. */
    public static function store(): void
    {
        $clientId    = (int) ($_POST['client_id'] ?? 0);
        $description = trim($_POST['description'] ?? '');
        $amount      = (float) str_replace(',', '.', $_POST['amount'] ?? '0');
        $dueDate     = $_POST['due_date'] ?? date('Y-m-d');

        if ($clientId <= 0 || $description === '' || $amount <= 0) {
            http_response_code(422);
            exit('Client, description and a positive amount are required.');
        }

        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'INSERT INTO invoices (client_id, description, amount, due_date)
             VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$clientId, $description, $amount, $dueDate]);

        setFlash('Invoice created successfully.');
        redirect('invoices');
    }

    /** Mark an invoice as paid. */
    public static function pay(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $pdo = Database::connection();
        $stmt = $pdo->prepare("UPDATE invoices SET status = 'paid' WHERE id = ?");
        $stmt->execute([$id]);

        setFlash('Invoice marked as paid.');
        redirect('invoices');
    }

    /** Delete an invoice. */
    public static function delete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $pdo = Database::connection();
        $stmt = $pdo->prepare('DELETE FROM invoices WHERE id = ?');
        $stmt->execute([$id]);

        setFlash('Invoice deleted.');
        redirect('invoices');
    }

    /**
     * Trigger a simulated WhatsApp billing reminder for one invoice.
     * Demonstrates the WhatsApp/payment integration pattern.
     */
    public static function notify(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $pdo = Database::connection();

        $stmt = $pdo->prepare("
            SELECT invoices.*, clients.name, clients.phone
            FROM invoices
            JOIN clients ON clients.id = invoices.client_id
            WHERE invoices.id = ?
        ");
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if (!$row) {
            http_response_code(404);
            exit('Invoice not found.');
        }

        $message = Notifier::sendBillingReminder(
            ['name' => $row['name'], 'phone' => $row['phone']],
            $row
        );

        setFlash('WhatsApp reminder sent (simulated): "' . $message . '"');
        redirect('invoices');
    }
}
