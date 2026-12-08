
<?php

class Report
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Get financial summary
    public function getSummary()
    {
        $sql = "
            SELECT
                COALESCE(SUM(selling_price), 0) AS total_sales,
                COALESCE(SUM(purchase_cost), 0) AS total_capital,
                COALESCE(SUM(selling_price - purchase_cost), 0) AS total_profit,
                COUNT(*) AS total_transactions
            FROM sales
        ";

        $result = $this->conn->query($sql);

        $summary = $result->fetch_assoc();

        // Get total savings
        $result = $this->conn->query("
            SELECT COALESCE(SUM(amount), 0) AS total_savings
            FROM savings
        ");

        $savings = $result->fetch_assoc();

        $summary['total_savings'] = $savings['total_savings'];

        return $summary;
    }

    // Get sales records
    public function getSalesHistory($limit = 10, $offset = 0)
    {
        $stmt = $this->conn->prepare("
            SELECT
                id,
                product_code,
                product_name,
                selling_price,
                purchase_cost,
                (selling_price - purchase_cost) AS profit,
                sold_at
            FROM sales
            ORDER BY sold_at DESC, id DESC
            LIMIT ? OFFSET ?
        ");

        $stmt->bind_param("ii", $limit, $offset);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Count sales records
    public function countSales()
    {
        $result = $this->conn->query("
            SELECT COUNT(*) AS total
            FROM sales
        ");

        return (int) $result->fetch_assoc()['total'];
    }

    // Get savings records
    public function getSavings()
    {
        $result = $this->conn->query("
            SELECT id, amount, description, created_at
            FROM savings
            ORDER BY created_at DESC, id DESC
        ");

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Add a savings record
    public function addSavings($amount, $description)
    {
        $stmt = $this->conn->prepare("
            INSERT INTO savings (amount, description)
            VALUES (?, ?)
        ");

        $stmt->bind_param("ds", $amount, $description);

        return $stmt->execute();
    }
}
