<?php

class Inventory
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Get all products with their category names.
public function getAllProducts($search = '', $filter = 'all', $limit = 10, $offset = 0)
{
    $sql = "
        SELECT
            p.id,
            p.product_code,
            p.product_name,
            p.stock,
            p.price,
            p.purchase_cost,
            p.image,
            c.category_name
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE 1 = 1
    ";

    if ($search !== '') {
        $sql .= "
            AND (
                p.product_name LIKE ?
                OR p.product_code LIKE ?
            )
        ";
    }

    if ($filter === 'available') {
        $sql .= " AND p.stock > 0";
    } elseif ($filter === 'out_of_stock') {
        $sql .= " AND p.stock = 0";
    }

    $sql .= " ORDER BY p.stock DESC, p.product_name ASC LIMIT ? OFFSET ?";

    $stmt = $this->conn->prepare($sql);

    if ($search !== '') {
        $keyword = '%' . $search . '%';
        $stmt->bind_param("ssii", $keyword, $keyword, $limit, $offset);
    } else {
        $stmt->bind_param("ii", $limit, $offset);
    }

    $stmt->execute();

    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Count products matching the current search and filter.
public function countInventoryProducts($search = '', $filter = 'all')
{
    $sql = "
        SELECT COUNT(*) AS total
        FROM products p
        WHERE 1 = 1
    ";

    if ($search !== '') {
        $sql .= "
            AND (
                p.product_name LIKE ?
                OR p.product_code LIKE ?
            )
        ";
    }

    if ($filter === 'available') {
        $sql .= " AND p.stock > 0";
    } elseif ($filter === 'out_of_stock') {
        $sql .= " AND p.stock = 0";
    }

    $stmt = $this->conn->prepare($sql);

    if ($search !== '') {
        $keyword = '%' . $search . '%';
        $stmt->bind_param("ss", $keyword, $keyword);
    }

    $stmt->execute();

    $result = $stmt->get_result()->fetch_assoc();

    return (int) $result['total'];
}
    // Get a single product.
    public function findProduct($id)
    {
        $stmt = $this->conn->prepare("
            SELECT id, product_code, product_name, stock
            FROM products
            WHERE id = ?
        ");

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Get inventory summary.
    public function getSummary()
    {
        $result = $this->conn->query("
            SELECT
                COUNT(*) AS total_products,
                COALESCE(SUM(stock), 0) AS total_stock,
                SUM(CASE WHEN stock > 0 THEN 1 ELSE 0 END) AS available_products,
                SUM(CASE WHEN stock = 0 THEN 1 ELSE 0 END) AS out_of_stock
            FROM products
        ");

        return $result->fetch_assoc();
    }

    // Get recent stock movement records.
    public function getRecentMovements()
    {
        $result = $this->conn->query("
            SELECT
                sm.id,
                sm.product_id,
                sm.movement_type,
                sm.quantity,
                sm.movement_date,
                p.product_code,
                p.product_name
            FROM stock_movements sm
            INNER JOIN products p ON sm.product_id = p.id
            ORDER BY sm.movement_date DESC, sm.id DESC
            LIMIT 20
        ");

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Record a stock movement and update product stock.
    public function recordMovement($productId, $movementType, $quantity)
    {
        if (!in_array($movementType, ['IN', 'OUT'], true)) {
            throw new InvalidArgumentException('Invalid movement type.');
        }

        if ($quantity < 1) {
            throw new InvalidArgumentException('Quantity must be at least 1.');
        }

        $this->conn->begin_transaction();

        try {
            // Lock the product row while processing this movement.
            $stmt = $this->conn->prepare("
                SELECT stock
                FROM products
                WHERE id = ?
                FOR UPDATE
            ");

            $stmt->bind_param("i", $productId);
            $stmt->execute();

            $product = $stmt->get_result()->fetch_assoc();

            if (!$product) {
                throw new RuntimeException('Product not found.');
            }

            $currentStock = (int) $product['stock'];

            if ($movementType === 'OUT' && $quantity > $currentStock) {
                throw new RuntimeException(
                    'Insufficient stock. Current stock: ' . $currentStock
                );
            }

            if ($movementType === 'IN') {
                $newStock = $currentStock + $quantity;
            } else {
                $newStock = $currentStock - $quantity;
            }

            // Update the product stock.
            $update = $this->conn->prepare("
                UPDATE products
                SET stock = ?
                WHERE id = ?
            ");

            $update->bind_param("ii", $newStock, $productId);
            $update->execute();

            // Save the movement history.
            $insert = $this->conn->prepare("
                INSERT INTO stock_movements
                (product_id, movement_type, quantity)
                VALUES (?, ?, ?)
            ");

            $insert->bind_param(
                "isi",
                $productId,
                $movementType,
                $quantity
            );

            $insert->execute();

            $this->conn->commit();

            return true;

        } catch (Throwable $e) {
            $this->conn->rollback();
            throw $e;
        }
    }
}

