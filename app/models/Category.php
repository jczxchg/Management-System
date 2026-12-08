<?php

class Category
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getAll()
    {
        $result = $this->conn->query("
            SELECT
                c.*,
                COUNT(p.id) AS product_count
            FROM categories c
            LEFT JOIN products p ON c.id = p.category_id
            GROUP BY c.id
            ORDER BY c.category_name ASC
        ");

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function findById($id)
    {
        $stmt = $this->conn->prepare("
            SELECT * FROM categories
            WHERE id = ?
        ");

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Check whether a category name already exists.
    // The optional excludeId is used when editing a category.
    public function nameExists($categoryName, $excludeId = null)
    {
        if ($excludeId !== null) {
            $stmt = $this->conn->prepare("
                SELECT id FROM categories
                WHERE LOWER(category_name) = LOWER(?)
                AND id != ?
                LIMIT 1
            ");

            $stmt->bind_param("si", $categoryName, $excludeId);
        } else {
            $stmt = $this->conn->prepare("
                SELECT id FROM categories
                WHERE LOWER(category_name) = LOWER(?)
                LIMIT 1
            ");

            $stmt->bind_param("s", $categoryName);
        }

        $stmt->execute();

        return $stmt->get_result()->num_rows > 0;
    }

    public function create($categoryName)
    {
        $stmt = $this->conn->prepare("
            INSERT INTO categories (category_name)
            VALUES (?)
        ");

        $stmt->bind_param("s", $categoryName);

        return $stmt->execute();
    }

    public function update($id, $categoryName)
    {
        $stmt = $this->conn->prepare("
            UPDATE categories
            SET category_name = ?
            WHERE id = ?
        ");

        $stmt->bind_param("si", $categoryName, $id);

        return $stmt->execute();
    }

    public function countProducts($id)
    {
        $stmt = $this->conn->prepare("
            SELECT COUNT(*) AS total
            FROM products
            WHERE category_id = ?
        ");

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result()->fetch_assoc();

        return (int) $result['total'];
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("
            DELETE FROM categories
            WHERE id = ?
        ");

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}