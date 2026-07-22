<?php
/**
 * Database.php
 * -------------
 * Small PDO wrapper around a SQLite database.
 * On first run it creates the schema and seeds a few sample records,
 * so the app works out of the box with no manual setup.
 */

class Database
{
    private static ?PDO $pdo = null;

    /**
     * Returns a shared PDO connection (singleton).
     */
    public static function connection(): PDO
    {
        if (self::$pdo === null) {
            $path = __DIR__ . '/../database/billing.sqlite';

            self::$pdo = new PDO('sqlite:' . $path);
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            // Enforce foreign key constraints (off by default in SQLite).
            self::$pdo->exec('PRAGMA foreign_keys = ON;');

            self::migrate(self::$pdo);
            self::seedIfEmpty(self::$pdo);
        }

        return self::$pdo;
    }

    /**
     * Creates tables if they don't exist yet.
     */
    private static function migrate(PDO $pdo): void
    {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS clients (
                id         INTEGER PRIMARY KEY AUTOINCREMENT,
                name       TEXT    NOT NULL,
                email      TEXT,
                phone      TEXT,
                created_at TEXT    NOT NULL DEFAULT (datetime('now'))
            );
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS invoices (
                id          INTEGER PRIMARY KEY AUTOINCREMENT,
                client_id   INTEGER NOT NULL,
                description TEXT    NOT NULL,
                amount      REAL    NOT NULL,
                due_date    TEXT    NOT NULL,
                status      TEXT    NOT NULL DEFAULT 'pending', -- pending | paid
                created_at  TEXT    NOT NULL DEFAULT (datetime('now')),
                FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE
            );
        ");
    }

    /**
     * Inserts sample data only when the database is still empty.
     */
    private static function seedIfEmpty(PDO $pdo): void
    {
        $count = (int) $pdo->query('SELECT COUNT(*) FROM clients')->fetchColumn();
        if ($count > 0) {
            return;
        }

        $clients = [
            ['Maria Silva',      'maria.silva@example.com',   '+55 64 90000-0001'],
            ['João Pereira',     'joao.pereira@example.com',  '+55 64 90000-0002'],
            ['Ana Costa',        'ana.costa@example.com',     '+55 64 90000-0003'],
            ['Bright Web Ltda.', 'contact@brightweb.example', '+55 11 90000-0004'],
        ];

        $insertClient = $pdo->prepare(
            'INSERT INTO clients (name, email, phone) VALUES (?, ?, ?)'
        );
        foreach ($clients as $c) {
            $insertClient->execute($c);
        }

        $invoices = [
            [1, 'Monthly hosting plan',        149.90, '+7 days',  'pending'],
            [1, 'Domain renewal',               59.90, '-3 days',  'paid'],
            [2, 'Website maintenance',         320.00, '+15 days', 'pending'],
            [3, 'E-commerce setup',           1200.00, '-10 days', 'paid'],
            [3, 'Support package',             199.00, '+2 days',  'pending'],
            [4, 'Custom billing integration',  850.00, '+30 days', 'pending'],
        ];

        $insertInvoice = $pdo->prepare(
            'INSERT INTO invoices (client_id, description, amount, due_date, status)
             VALUES (?, ?, ?, ?, ?)'
        );
        foreach ($invoices as $i) {
            [$clientId, $desc, $amount, $offset, $status] = $i;
            $dueDate = date('Y-m-d', strtotime($offset));
            $insertInvoice->execute([$clientId, $desc, $amount, $dueDate, $status]);
        }
    }
}
