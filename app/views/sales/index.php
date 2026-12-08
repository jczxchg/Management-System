
<?php
$currentPage = (int) ($currentPage ?? 1);
$perPage = (int) ($perPage ?? 10);
$totalPages = (int) ($totalPages ?? 1);
$totalSales = (int) ($totalSales ?? 0);
$success = $_SESSION['success'] ?? '';
$error = $_SESSION['error'] ?? '';

unset($_SESSION['success'], $_SESSION['error']);

$money = function ($amount) {
    return '₱' . number_format((float) $amount, 2);
};

$baseQuery = [
    'page' => 'sales',
    'search' => $search
];
?>

<div class="page-content">

    <!-- Page Heading -->
    <div class="page-header">
        <div>
            <h2>Sales Management</h2>
            <p>Record product sales and monitor your sales performance.</p>
        </div>
    </div>

    <!-- Notifications -->
    <?php if ($success): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <!-- Sales Summary -->
    <div class="sales-summary-grid">

        <div class="sales-summary-card">
            <div class="sales-summary-icon">
                <i class="bi bi-receipt"></i>
            </div>
            <div>
                <p>Total Transactions</p>
                <h3><?= number_format((int) $summary['total_transactions']) ?></h3>
            </div>
        </div>

        <div class="sales-summary-card">
            <div class="sales-summary-icon">
                <i class="bi bi-cash-stack"></i>
            </div>
            <div>
                <p>Total Sales</p>
                <h3><?= $money($summary['total_sales']) ?></h3>
            </div>
        </div>

        <div class="sales-summary-card">
            <div class="sales-summary-icon">
                <i class="bi bi-wallet2"></i>
            </div>
            <div>
                <p>Total Capital</p>
                <h3><?= $money($summary['total_capital']) ?></h3>
            </div>
        </div>

        <div class="sales-summary-card">
            <div class="sales-summary-icon">
                <i class="bi bi-graph-up-arrow"></i>
            </div>
            <div>
                <p>Total Profit</p>
                <h3><?= $money($summary['total_profit']) ?></h3>
            </div>
        </div>

    </div>

    <!-- Record Sale -->
    <div class="sales-section">

        <div class="sales-section-header">
            <div>
                <h3>Record a Sale</h3>
                <p>Select an available product to record a transaction.</p>
            </div>
        </div>

        <?php if (empty($products)): ?>

            <div class="alert alert-warning">
                There are currently no available products to sell.
            </div>

        <?php else: ?>

            <form
                action="<?= BASE_URL ?>/index.php?page=sales&action=record"
                method="POST"
                class="sales-form"
                onsubmit="return confirm('Are you sure you want to record this sale?');"
            >

                <div class="sales-form-field">
                    <label for="product_id">Select Product</label>

                    <select
                        name="product_id"
                        id="product_id"
                        class="form-select"
                        required
                    >
                        <option value="">Choose a product</option>

                        <?php foreach ($products as $product): ?>
                            <option value="<?= (int) $product['id'] ?>">
                                <?= htmlspecialchars($product['product_code']) ?>
                                -
                                <?= htmlspecialchars($product['product_name']) ?>
                                | Stock: <?= (int) $product['stock'] ?>
                                | <?= $money($product['price']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <button type="submit" class="btn btn-primary sales-submit-btn">
                    <i class="bi bi-check-circle"></i>
                    Record Sale
                </button>

            </form>

        <?php endif; ?>

    </div>

    <!-- Sales History -->
    <div class="sales-section">

        <div class="sales-section-header">
            <div>
                <h3>Sales History</h3>
                <p>Review all recorded product transactions.</p>
            </div>
        </div>

        <!-- Search -->
        <form method="GET" action="<?= BASE_URL ?>/index.php" class="sales-search-form">

            <input type="hidden" name="page" value="sales">

            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search product name or code..."
                value="<?= htmlspecialchars($search) ?>"
            >

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search"></i> Search
            </button>

            <?php if ($search !== ''): ?>
                <a href="<?= BASE_URL ?>/index.php?page=sales" class="btn btn-outline-secondary">
                    Clear
                </a>
            <?php endif; ?>

        </form>

        <!-- Table -->
        <div class="table-responsive">

            <table class="table sales-table align-middle">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product Code</th>
                        <th>Product Name</th>
                        <th>Selling Price</th>
                        <th>Purchase Cost</th>
                        <th>Profit</th>
                        <th>Date Sold</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($sales)): ?>

                        <tr>
                            <td colspan="7" class="text-center py-4">
                                No sales records found.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($sales as $index => $sale): ?>

                            <tr>
                                <td>
                                    <?= ((int) $currentPage - 1) * (int) $perPage + (int) $index + 1 ?>
                                </td>

                                <td>
                                    <span class="sales-product-code">
                                        <?= htmlspecialchars($sale['product_code']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= htmlspecialchars($sale['product_name']) ?>
                                </td>

                                <td><?= $money($sale['selling_price']) ?></td>

                                <td><?= $money($sale['purchase_cost']) ?></td>

                                <td class="sales-profit">
                                    <?= $money($sale['profit']) ?>
                                </td>

                                <td>
                                    <?= $sale['sold_at']
                                        ? date('M d, Y h:i A', strtotime($sale['sold_at']))
                                        : '—' ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>

            <div class="sales-pagination">

                <div class="sales-pagination-info">
                    Page <?= $currentPage ?> of <?= $totalPages ?>
                    (<?= $totalSales ?> records)
                </div>

                <div class="sales-pagination-links">

                    <?php if ($currentPage > 1): ?>
                        <a
                            href="<?= BASE_URL ?>/index.php?<?= http_build_query(array_merge($baseQuery, ['page_number' => $currentPage - 1])) ?>"
                            class="btn btn-outline-primary"
                        >
                            Previous
                        </a>
                    <?php endif; ?>

                    <?php if ($currentPage < $totalPages): ?>
                        <a
                            href="<?= BASE_URL ?>/index.php?<?= http_build_query(array_merge($baseQuery, ['page_number' => $currentPage + 1])) ?>"
                            class="btn btn-outline-primary"
                        >
                            Next
                        </a>
                    <?php endif; ?>

                </div>

            </div>

        <?php endif; ?>

    </div>

</div>
