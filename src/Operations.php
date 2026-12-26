<?php
declare(strict_types=1);

namespace Portfolio;

use DomainException;
use PDO;
use Throwable;

final class Operations
{
    public function __construct(private PDO $db)
    {
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $this->db->exec('PRAGMA foreign_keys = ON');
        $this->db->exec("CREATE TABLE IF NOT EXISTS customers (
            id INTEGER PRIMARY KEY, name TEXT NOT NULL, email TEXT NOT NULL UNIQUE);
            CREATE TABLE IF NOT EXISTS rfqs (
            id INTEGER PRIMARY KEY, customer_id INTEGER NOT NULL REFERENCES customers(id),
            product TEXT NOT NULL, quantity INTEGER NOT NULL CHECK(quantity BETWEEN 1 AND 10000),
            state TEXT NOT NULL DEFAULT 'new' CHECK(state IN ('new','quoted','approved')));
            CREATE TABLE IF NOT EXISTS quotations (
            id INTEGER PRIMARY KEY, rfq_id INTEGER NOT NULL UNIQUE REFERENCES rfqs(id),
            unit_cents INTEGER NOT NULL CHECK(unit_cents BETWEEN 1 AND 100000000),
            total_cents INTEGER NOT NULL CHECK(total_cents > 0), currency TEXT NOT NULL CHECK(currency='USD'))");
    }

    public static function memory(): self
    {
        return new self(new PDO('sqlite::memory:'));
    }

    public function customer(string $name, string $email): int
    {
        if (trim($name) === '' || strlen($name) > 120 || strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new DomainException('Invalid customer fields');
        }
        $statement = $this->db->prepare('INSERT INTO customers(name,email) VALUES(?,?)');
        $statement->execute([trim($name), $email]);
        return (int) $this->db->lastInsertId();
    }

    public function rfq(int $customerId, string $product, int $quantity): int
    {
        if (trim($product) === '' || strlen($product) > 120 || $quantity < 1 || $quantity > 10000) {
            throw new DomainException('Invalid RFQ fields');
        }
        $customer = $this->db->prepare('SELECT id FROM customers WHERE id=?');
        $customer->execute([$customerId]);
        if ($customer->fetch() === false) {
            throw new DomainException('Unknown customer');
        }
        $statement = $this->db->prepare('INSERT INTO rfqs(customer_id,product,quantity) VALUES(?,?,?)');
        $statement->execute([$customerId, trim($product), $quantity]);
        return (int) $this->db->lastInsertId();
    }

    public function quote(int $rfqId, int $unitCents): array
    {
        if ($unitCents < 1 || $unitCents > 100000000) {
            throw new DomainException('Unit price must be between 1 and 100000000 cents');
        }
        $this->db->beginTransaction();
        try {
            $select = $this->db->prepare('SELECT * FROM rfqs WHERE id=?');
            $select->execute([$rfqId]);
            $rfq = $select->fetch();
            if ($rfq === false) {
                throw new DomainException('Unknown RFQ');
            }
            $existing = $this->db->prepare('SELECT * FROM quotations WHERE rfq_id=?');
            $existing->execute([$rfqId]);
            $quotation = $existing->fetch();
            if ($quotation !== false) {
                if ((int) $quotation['unit_cents'] !== $unitCents) {
                    throw new DomainException('Existing quotation has a different price');
                }
                $this->db->commit();
                return $quotation;
            }
            if ($rfq['state'] !== 'new') {
                throw new DomainException('RFQ cannot be quoted in its current state');
            }
            $insert = $this->db->prepare("INSERT INTO quotations(rfq_id,unit_cents,total_cents,currency) VALUES(?,?,?,'USD')");
            $insert->execute([$rfqId, $unitCents, (int) $rfq['quantity'] * $unitCents]);
            $update = $this->db->prepare("UPDATE rfqs SET state='quoted' WHERE id=?");
            $update->execute([$rfqId]);
            $existing->execute([$rfqId]);
            $quotation = $existing->fetch();
            $this->db->commit();
            return $quotation;
        } catch (Throwable $error) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $error;
        }
    }

    public function approve(int $rfqId): void
    {
        $statement = $this->db->prepare("UPDATE rfqs SET state='approved' WHERE id=? AND state='quoted'");
        $statement->execute([$rfqId]);
        if ($statement->rowCount() !== 1) {
            throw new DomainException('Only quoted RFQs can be approved');
        }
    }

    public function rows(): array
    {
        return $this->db->query('SELECT r.id,c.name AS customer,c.email,r.product,r.quantity,r.state,
            q.unit_cents,q.total_cents FROM rfqs r JOIN customers c ON c.id=r.customer_id
            LEFT JOIN quotations q ON q.rfq_id=r.id ORDER BY r.id')->fetchAll();
    }

    public function summary(): array
    {
        $rows = $this->rows();
        return ['rfqs'=>count($rows), 'customers'=>(int) $this->db->query('SELECT COUNT(*) FROM customers')->fetchColumn(),
            'quoted_cents'=>array_sum(array_map(static fn(array $row): int => (int) ($row['total_cents'] ?? 0), $rows)),
            'approved'=>count(array_filter($rows, static fn(array $row): bool => $row['state']==='approved'))];
    }
}

function escape(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function money(int $cents): string
{
    return '$' . number_format($cents / 100, 2, '.', ',');
}

function demo(): Operations
{
    $app = Operations::memory();
    $first = $app->customer('Example Distribution', 'buyer@example.com');
    $second = $app->customer('Sample Retail Group', 'retail@example.com');
    $third = $app->customer('Demo Supply Studio', 'supply@example.com');
    $one = $app->rfq($first, 'Synthetic cooling module', 24);
    $two = $app->rfq($second, 'Demo sensor kit', 40);
    $app->rfq($third, 'Sample service package', 3);
    $app->quote($one, 1850); $app->approve($one);
    $app->quote($two, 4200);
    return $app;
}
