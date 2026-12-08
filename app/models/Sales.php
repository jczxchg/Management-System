
<?php

class Sales
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Get available products for the sale form
    public function getAvailableProducts()
    {
        $sql = "
            SELECT
                id,
                product_code,
                product_name,
                stock,
                price,
                purchase_cost
            FROM products
            WHERE stock > 0
            ORDER BY product_name ASC
        ";

        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Get sales history with search and pagination
    public function getAllSales($search = '', $limit = 10, $offset = 0)
    {
        $sql = "
            SELECT
                id,
                product_id,
                product_code,
                product_name,
                selling_price,
                purchase_cost,
                (selling_price - purchase_cost) AS profit,
                sold_at
            FROM sales
            WHERE product_name LIKE ?
               OR product_code LIKE ?
            ORDER BY sold_at DESC, id DESC
            LIMIT ? OFFSET ?
        ";

        $stmt = $this->conn->prepare($sql);

        $searchTerm = "%{$search}%";

        $stmt->bind_param(
            "ssii",
            $searchTerm,
            $searchTerm,
            $limit,
            $offset
        );

        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Count sales for pagination
    public function countSales($search = '')
    {
        $sql = "
            SELECT COUNT(*) AS total
            FROM sales
            WHERE product_name LIKE ?
               OR product_code LIKE ?
        ";

        $stmt = $this->conn->prepare($sql);

        $searchTerm = "%{$search}%";

        $stmt->bind_param("ss", $searchTerm, $searchTerm);

        $stmt->execute();

        $result = $stmt->get_result();

        return (int) $result->fetch_assoc()['total'];
    }

    // Get sales summary
    public function getSummary()
    {
        $sql = "
            SELECT
                COUNT(*) AS total_transactions,
                COALESCE(SUM(selling_price), 0) AS total_sales,
                COALESCE(SUM(purchase_cost), 0) AS total_capital,
                COALESCE(SUM(selling_price - purchase_cost), 0) AS total_profit
            FROM sales
        ";

        $result = $this->conn->query($sql);

        return $result->fetch_assoc();
    }

    // Record a sale and deduct one unit from inventory
    public function recordSale($productId)
    {
        $this->conn->begin_transaction();

        try {
            // Lock the product row to prevent simultaneous sales
            $stmt = $this->conn->prepare("
                SELECT
                    id,
                    product_code,
                    product_name,
                    stock,
                    price,
                    purchase_cost
                FROM products
                WHERE id = ?
                FOR UPDATE
            ");

            $stmt->bind_param("i", $productId);
            $stmt->execute();

            $product = $stmt->get_result()->fetch_assoc();

            if (!$product) {
                throw new Exception("Product not found.");
            }

            if ((int) $product['stock'] < 1) {
                throw new Exception("This product is out of stock.");
            }

            // Save the sale using the current product details
            $stmt = $this->conn->prepare("
                INSERT INTO sales (
                    product_id,
                    product_code,
                    product_name,
                    selling_price,
                    purchase_cost
                )
                VALUES (?, ?, ?, ?, ?)
            ");

            $stmt->bind_param(
                "issdd",
                $product['id'],
                $product['product_code'],
                $product['product_name'],
                $product['price'],
                $product['purchase_cost']
            );

            $stmt->execute();

            // Deduct one unit from product stock
            $stmt = $this->conn->prepare("
                UPDATE products
                SET stock = stock - 1
                WHERE id = ? AND stock > 0
            ");

            $stmt->bind_param("i", $productId);
            $stmt->execute();

            if ($stmt->affected_rows !== 1) {
                throw new Exception("Unable to update product stock.");
            }

            // Record the sale as an OUT inventory movement
            $movementType = "OUT";
            $quantity = 1;

            $stmt = $this->conn->prepare("
                INSERT INTO stock_movements (
                    product_id,
                    movement_type,
                    quantity
                )
                VALUES (?, ?, ?)
            ");

            $stmt->bind_param(
                "isi",
                $productId,
                $movementType,
                $quantity
            );

            $stmt->execute();

            // Complete all database operations together
            $this->conn->commit();

            return true;

        } catch (Throwable $e) {
            $this->conn->rollback();

            throw $e;
        }
    }
}
