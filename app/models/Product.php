
<?php

require_once ROOT_PATH . '/config/database.php';

class Product
{
    private $conn;

    public function __construct()
    {
        global $conn;
        $this->conn = $conn;
    }

    // Get all products with category names
    public function getAll()
    {
        $sql = "
            SELECT
                products.*,
                categories.category_name
            FROM products
            LEFT JOIN categories
                ON products.category_id = categories.id
            ORDER BY products.created_at DESC
        ";

        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Get available products
    public function getAvailable()
    {
        $sql = "
            SELECT *
            FROM products
            WHERE stock > 0
            ORDER BY created_at DESC
        ";

        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Get sold products (stock is zero)
    public function getSold()
    {
        $sql = "
            SELECT *
            FROM products
            WHERE stock = 0
            ORDER BY created_at DESC
        ";

        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Find product by ID
    public function findById($id)
    {
        $stmt = $this->conn->prepare("
            SELECT *
            FROM products
            WHERE id = ?
        ");

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Add product
    public function create($data)
    {
        $stmt = $this->conn->prepare("
            INSERT INTO products (
                product_code,
                product_name,
                category_id,
                stock,
                minimum_stock,
                price,
                purchase_cost,
                image
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "ssiiidds",
            $data['product_code'],
            $data['product_name'],
            $data['category_id'],
            $data['stock'],
            $data['minimum_stock'],
            $data['price'],
            $data['purchase_cost'],
            $data['image']
        );

        return $stmt->execute();
    }

    // Update product
    public function update($id, $data)
    {
        $stmt = $this->conn->prepare("
            UPDATE products
            SET
                product_name = ?,
                category_id = ?,
                stock = ?,
                minimum_stock = ?,
                price = ?,
                purchase_cost = ?,
                image = ?
            WHERE id = ?
        ");

        $stmt->bind_param(
            "siiiddsi",
            $data['product_name'],
            $data['category_id'],
            $data['stock'],
            $data['minimum_stock'],
            $data['price'],
            $data['purchase_cost'],
            $data['image'],
            $id
        );

        return $stmt->execute();
    }

    // Delete product
    public function delete($id)
    {
        $stmt = $this->conn->prepare("
            DELETE FROM products
            WHERE id = ?
        ");

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    // Generate product code
    public function generateProductCode()
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

        do {
            $code = 'THR-';

            for ($i = 0; $i < 6; $i++) {
                $code .= $characters[random_int(0, strlen($characters) - 1)];
            }

            $stmt = $this->conn->prepare("
                SELECT id
                FROM products
                WHERE product_code = ?
            ");

            $stmt->bind_param("s", $code);
            $stmt->execute();

            $exists = $stmt->get_result()->num_rows > 0;

        } while ($exists);

        return $code;
    }
}
