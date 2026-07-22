<?php
/**
 * ClientController.php
 * ---------------------
 * Full CRUD for clients. All queries use prepared statements to
 * prevent SQL injection.
 */

class ClientController
{
    /** List all clients with how many invoices each one has. */
    public static function index(): void
    {
        $pdo = Database::connection();
        $clients = $pdo->query("
            SELECT clients.*,
                   COUNT(invoices.id) AS invoice_count,
                   COALESCE(SUM(CASE WHEN invoices.status = 'pending' THEN invoices.amount END), 0) AS pending_amount
            FROM clients
            LEFT JOIN invoices ON invoices.client_id = clients.id
            GROUP BY clients.id
            ORDER BY clients.name
        ")->fetchAll();

        view('clients/index', [
            'title'   => 'Clients',
            'clients' => $clients,
        ]);
    }

    /** Show the "new client" form. */
    public static function create(): void
    {
        view('clients/form', [
            'title'  => 'New Client',
            'client' => ['id' => '', 'name' => '', 'email' => '', 'phone' => ''],
            'action' => 'clients.store',
        ]);
    }

    /** Persist a new client. */
    public static function store(): void
    {
        $data = self::validate($_POST);
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'INSERT INTO clients (name, email, phone) VALUES (:name, :email, :phone)'
        );
        $stmt->execute($data);

        setFlash('Client created successfully.');
        redirect('clients');
    }

    /** Show the "edit client" form. */
    public static function edit(): void
    {
        $client = self::find((int) ($_GET['id'] ?? 0));
        view('clients/form', [
            'title'  => 'Edit Client',
            'client' => $client,
            'action' => 'clients.update&id=' . $client['id'],
        ]);
    }

    /** Persist changes to an existing client. */
    public static function update(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $data = self::validate($_POST);
        $data['id'] = $id;

        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'UPDATE clients SET name = :name, email = :email, phone = :phone WHERE id = :id'
        );
        $stmt->execute($data);

        setFlash('Client updated successfully.');
        redirect('clients');
    }

    /** Delete a client (their invoices are removed via ON DELETE CASCADE). */
    public static function delete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $pdo = Database::connection();
        $stmt = $pdo->prepare('DELETE FROM clients WHERE id = ?');
        $stmt->execute([$id]);

        setFlash('Client deleted.');
        redirect('clients');
    }

    /** Fetch a single client or stop with a 404. */
    private static function find(int $id): array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM clients WHERE id = ?');
        $stmt->execute([$id]);
        $client = $stmt->fetch();

        if (!$client) {
            http_response_code(404);
            exit('Client not found.');
        }
        return $client;
    }

    /** Basic server-side validation / sanitisation. */
    private static function validate(array $input): array
    {
        $name = trim($input['name'] ?? '');
        if ($name === '') {
            http_response_code(422);
            exit('Client name is required.');
        }

        return [
            'name'  => $name,
            'email' => trim($input['email'] ?? ''),
            'phone' => trim($input['phone'] ?? ''),
        ];
    }
}
