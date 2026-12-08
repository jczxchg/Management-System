
<?php

class Dashboard
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Get dashboard summary
    public function getSummary()
    {
        $query = "
            SELECT
                (SELECT COUNT(*) FROM products) AS total_products,

                (SELECT COUNT(*)
                 FROM products
                 WHERE stock > 0) AS available_products,

                (SELECT COUNT(*) FROM sales) AS sold_products,

                (SELECT COALESCE(SUM(selling_price), 0)
                 FROM sales) AS total_sales
        ";

        $result = $this->conn->query($query);

        return $result->fetch_assoc();
    }

    // Get recent sales
    public function getRecentSales()
    {
        $query = "
            SELECT
                product_name,
                product_code,
                selling_price,
                sold_at
            FROM sales
            ORDER BY sold_at DESC
            LIMIT 5
        ";

        $result = $this->conn->query($query);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Get recent inventory movements
    public function getRecentMovements()
    {
        $query = "
            SELECT
                products.product_name,
                stock_movements.movement_type,
                stock_movements.quantity,
                stock_movements.movement_date
            FROM stock_movements
            INNER JOIN products
                ON stock_movements.product_id = products.id
            ORDER BY stock_movements.movement_date DESC
            LIMIT 5
        ";

        $result = $this->conn->query($query);

        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
