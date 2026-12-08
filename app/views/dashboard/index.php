<div class="dashboard-page">

    <div class="page-header">
        <h1>Dashboard</h1>
        <p>Welcome back! Here's an overview of your inventory.</p>
    </div>

    <!-- Summary Cards -->
    <div class="dashboard-cards">

        <div class="dashboard-card">
            <h3>Total Products</h3>
            <h2><?= number_format((int)($summary['total_products'] ?? 0)) ?></h2>
        </div>

        <div class="dashboard-card">
            <h3>Available Products</h3>
            <h2><?= number_format((int)($summary['available_products'] ?? 0)) ?></h2>
        </div>

        <div class="dashboard-card">
            <h3>Sold Products</h3>
            <h2><?= number_format((int)($summary['sold_products'] ?? 0)) ?></h2>
        </div>

        <div class="dashboard-card">
            <h3>Total Sales</h3>
            <h2>₱<?= number_format((float)($summary['total_sales'] ?? 0), 2) ?></h2>
        </div>

    </div>

    <!-- Recent Sales -->
    <div class="dashboard-section">
        <h2>Recent Sales</h2>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Product Code</th>
                        <th>Selling Price</th>
                        <th>Date Sold</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($recentSales)): ?>

                        <?php foreach ($recentSales as $sale): ?>
                            <tr>
                                <td><?= htmlspecialchars($sale['product_name']) ?></td>
                                <td><?= htmlspecialchars($sale['product_code']) ?></td>
                                <td>₱<?= number_format((float)$sale['selling_price'], 2) ?></td>
                                <td><?= date('M d, Y h:i A', strtotime($sale['sold_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="4">No sales recorded yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Inventory Movements -->
    <div class="dashboard-section">
        <h2>Recent Inventory Movements</h2>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Movement Type</th>
                        <th>Quantity</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($recentMovements)): ?>

                        <?php foreach ($recentMovements as $movement): ?>
                            <tr>
                                <td><?= htmlspecialchars($movement['product_name']) ?></td>
                                <td><?= htmlspecialchars($movement['movement_type']) ?></td>
                                <td><?= (int)$movement['quantity'] ?></td>
                                <td><?= date('M d, Y h:i A', strtotime($movement['movement_date'])) ?></td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="4">No inventory movements recorded yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>