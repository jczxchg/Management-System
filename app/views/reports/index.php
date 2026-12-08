
<?php
$success = $_SESSION['success'] ?? '';
$error = $_SESSION['error'] ?? '';

unset($_SESSION['success'], $_SESSION['error']);

$currentPage = (int) ($currentPage ?? 1);
$perPage = (int) ($perPage ?? 10);
$totalPages = (int) ($totalPages ?? 1);
$totalRecords = (int) ($totalRecords ?? 0);

$money = function ($amount) {
    return '₱' . number_format((float) $amount, 2);
};
?>

<div class="page-content">

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h2>Reports & Financial Overview</h2>
            <p>Monitor your sales, capital, profit, and savings.</p>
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

    <!-- Financial Summary -->
    <div class="reports-summary-grid">

        <div class="reports-summary-card">
            <div class="reports-summary-icon">
                <i class="bi bi-cash-stack"></i>
            </div>
            <div>
                <p>Total Sales</p>
                <h3><?= $money($summary['total_sales'] ?? 0) ?></h3>
            </div>
        </div>

        <div class="reports-summary-card">
            <div class="reports-summary-icon">
                <i class="bi bi-wallet2"></i>
            </div>
            <div>
                <p>Total Capital</p>
                <h3><?= $money($summary['total_capital'] ?? 0) ?></h3>
            </div>
        </div>

        <div class="reports-summary-card">
            <div class="reports-summary-icon">
                <i class="bi bi-graph-up-arrow"></i>
            </div>
            <div>
                <p>Total Profit</p>
                <h3><?= $money($summary['total_profit'] ?? 0) ?></h3>
            </div>
        </div>

        <div class="reports-summary-card">
            <div class="reports-summary-icon">
                <i class="bi bi-piggy-bank"></i>
            </div>
            <div>
                <p>Total Savings</p>
                <h3><?= $money($summary['total_savings'] ?? 0) ?></h3>
            </div>
        </div>

    </div>

    <!-- Savings Management -->
    <div class="reports-section">

        <div class="reports-section-header">
            <div>
                <h3>Savings Management</h3>
                <p>Add and monitor your savings records.</p>
            </div>
        </div>

        <form
            action="<?= BASE_URL ?>/index.php?page=reports&action=add_savings"
            method="POST"
            class="reports-savings-form"
        >

            <div class="reports-form-field">
                <label for="amount">Savings Amount (₱)</label>

                <input
                    type="number"
                    name="amount"
                    id="amount"
                    class="form-control"
                    min="0.01"
                    step="0.01"
                    placeholder="Enter amount"
                    required
                >
            </div>

            <div class="reports-form-field">
                <label for="description">Description</label>

                <input
                    type="text"
                    name="description"
                    id="description"
                    class="form-control"
                    maxlength="255"
                    placeholder="e.g. Monthly savings"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary reports-submit-btn">
                <i class="bi bi-plus-circle"></i>
                Add Savings
            </button>

        </form>

        <!-- Savings History -->
        <div class="reports-table-heading">
            <h4>Savings History</h4>
        </div>

        <div class="table-responsive">

            <table class="table reports-table align-middle">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Description</th>
                        <th>Amount</th>
                        <th>Date Added</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($savings)): ?>

                        <tr>
                            <td colspan="4" class="text-center py-4">
                                No savings records found.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($savings as $index => $saving): ?>

                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <?= htmlspecialchars($saving['description']) ?>
                                </td>

                                <td class="reports-savings-amount">
                                    <?= $money($saving['amount']) ?>
                                </td>

                                <td>
                                    <?= $saving['created_at']
                                        ? date('M d, Y h:i A', strtotime($saving['created_at']))
                                        : '—' ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

    <!-- Sales Report -->
    <div class="reports-section">

        <div class="reports-section-header">
            <div>
                <h3>Sales Report</h3>
                <p>Review your recorded sales and profit.</p>
            </div>
        </div>

        <div class="table-responsive">

            <table class="table reports-table align-middle">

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
                                    <?= ($currentPage - 1) * $perPage + $index + 1 ?>
                                </td>

                                <td class="reports-product-code">
                                    <?= htmlspecialchars($sale['product_code']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($sale['product_name']) ?>
                                </td>

                                <td>
                                    <?= $money($sale['selling_price']) ?>
                                </td>

                                <td>
                                    <?= $money($sale['purchase_cost']) ?>
                                </td>

                                <td class="reports-profit">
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

        <!-- Sales Pagination -->
        <?php if ($totalPages > 1): ?>

            <div class="reports-pagination">

                <div class="reports-pagination-info">
                    Page <?= $currentPage ?> of <?= $totalPages ?>
                    (<?= $totalRecords ?> records)
                </div>

                <div class="reports-pagination-links">

                    <?php if ($currentPage > 1): ?>
                        <a
                            href="<?= BASE_URL ?>/index.php?<?= http_build_query([
                                'page' => 'reports',
                                'page_number' => $currentPage - 1
                            ]) ?>"
                            class="btn btn-outline-primary"
                        >
                            Previous
                        </a>
                    <?php endif; ?>

                    <?php if ($currentPage < $totalPages): ?>
                        <a
                            href="<?= BASE_URL ?>/index.php?<?= http_build_query([
                                'page' => 'reports',
                                'page_number' => $currentPage + 1
                            ]) ?>"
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
