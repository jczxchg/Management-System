<?php
$successMessages = [
    'movement_recorded' => 'Stock movement recorded successfully.'
];

$errorMessages = [
    'invalid_request' => 'Invalid request.',
    'invalid_input' => 'Please select a product, movement type, and valid quantity.',
    'insufficient_stock' => 'You cannot remove more stock than the product currently has.',
    'product_not_found' => 'The selected product could not be found.',
    'movement_failed' => 'Unable to record the stock movement.'
];

$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';
?>

<div class="page-header">
    <div>
        <h2>Inventory Management</h2>
        <p>Monitor product stock and record stock movements.</p>
    </div>
</div>

<?php if (isset($successMessages[$success])): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($successMessages[$success]) ?>
    </div>
<?php endif; ?>

<?php if (isset($errorMessages[$error])): ?>
    <div class="alert alert-error">
        <?= htmlspecialchars($errorMessages[$error]) ?>
    </div>
<?php endif; ?>

<!-- Inventory Summary -->
<div class="inventory-summary">

    <div class="inventory-card">
        <span>Total Products</span>
        <h3><?= (int) $summary['total_products'] ?></h3>
    </div>

    <div class="inventory-card">
        <span>Total Stock</span>
        <h3><?= (int) $summary['total_stock'] ?></h3>
    </div>

    <div class="inventory-card">
        <span>Available Products</span>
        <h3><?= (int) $summary['available_products'] ?></h3>
    </div>

    <div class="inventory-card">
        <span>Out of Stock</span>
        <h3><?= (int) $summary['out_of_stock'] ?></h3>
    </div>

</div>

<!-- Stock Movement Form -->
<div class="inventory-section">

    <div class="section-heading">
        <h3>Record Stock Movement</h3>
        <p>Add or remove stock from an existing product.</p>
    </div>

    <form method="POST" action="<?= BASE_URL ?>/index.php?page=inventory&action=movement" class="movement-form">

        <div class="form-group">
            <label for="product_id">Select Product</label>

            <select id="product_id" name="product_id" required>
                <option value="">Choose a product</option>

                <?php foreach ($products as $product): ?>
                    <option value="<?= (int) $product['id'] ?>">
                        <?= htmlspecialchars(
                            $product['product_code'] . ' - ' . $product['product_name']
                        ) ?>
                        (Stock: <?= (int) $product['stock'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="movement_type">Movement Type</label>

            <select id="movement_type" name="movement_type" required>
                <option value="">Choose movement</option>
                <option value="IN">Stock IN - Add</option>
                <option value="OUT">Stock OUT - Remove</option>
            </select>
        </div>

        <div class="form-group">
            <label for="quantity">Quantity</label>

            <input type="number" id="quantity" name="quantity" min="1" step="1" placeholder="Enter quantity" required>
        </div>

        <button type="submit" class="btn-primary">
            Save Movement
        </button>

    </form>
</div>

<!-- Product Inventory Table -->
<div class="inventory-section">

    <div class="section-heading">
        <h3>Product Inventory</h3>
    </div>

    <form method="GET" class="inventory-filters">
        <input type="hidden" name="page" value="inventory">

        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
            placeholder="Search product name or code">

        <select name="filter">
            <option value="all" <?= $filter === 'all' ? 'selected' : '' ?>>
                All Products
            </option>

            <option value="available" <?= $filter === 'available' ? 'selected' : '' ?>>
                Available
            </option>

            <option value="out_of_stock" <?= $filter === 'out_of_stock' ? 'selected' : '' ?>>
                Out of Stock
            </option>
        </select>

        <button type="submit" class="btn-primary">
            Search
        </button>

        <a href="<?= BASE_URL ?>/index.php?page=inventory" class="btn-secondary">
            Reset
        </a>
    </form>

    <div class="table-container">

        <?php if (!empty($products)): ?>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>Product Code</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Stock</th>
                        <th>Selling Price</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($product['product_code']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($product['product_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($product['category_name'] ?? 'Uncategorized') ?>
                            </td>

                            <td>
                                <?= (int) $product['stock'] ?>
                            </td>

                            <td>
                                ₱<?= number_format((float) $product['price'], 2) ?>
                            </td>

                            <td>
                                <?php if ((int) $product['stock'] > 0): ?>
                                    <span class="inventory-status available">
                                        Available
                                    </span>
                                <?php else: ?>
                                    <span class="inventory-status unavailable">
                                        Out of Stock
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php else: ?>

            <div class="empty-message">
                No matching products found.
            </div>

        <?php endif; ?>

    </div>
</div>
<!-- Inventory Pagination -->
<?php if ($totalPages > 1): ?>
    <?php
    $currentPage = (int) ($currentPage ?? 1);
    $totalPages = (int) ($totalPages ?? 1);
    $totalProducts = (int) ($totalProducts ?? 0);
    $perPage = (int) ($perPage ?? 10);
    ?>

    <div class="pagination-container">

        <div class="pagination-info">
            <?php
            $startItem = ($currentPage - 1) * $perPage + 1;
            $endItem = min($currentPage * $perPage, $totalProducts);
            ?>

            Showing <?= $startItem ?>–<?= $endItem ?>
            of <?= $totalProducts ?> products
        </div>

        <div class="pagination">

            <?php if ($currentPage > 1): ?>
                <a href="<?= BASE_URL ?>/index.php?<?= htmlspecialchars(http_build_query([
                      'page' => 'inventory',
                      'search' => $search,
                      'filter' => $filter,
                      'page_number' => $currentPage - 1
                  ])) ?>" class="page-link">
                    Previous
                </a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                <a href="<?= BASE_URL ?>/index.php?<?= htmlspecialchars(http_build_query([
                      'page' => 'inventory',
                      'search' => $search,
                      'filter' => $filter,
                      'page_number' => $i
                  ])) ?>" class="page-link <?= $currentPage === $i ? 'active' : '' ?>">

                    <?= $i ?>

                </a>

            <?php endfor; ?>

            <?php if ($currentPage < $totalPages): ?>
                <a href="<?= BASE_URL ?>/index.php?<?= htmlspecialchars(http_build_query([
                      'page' => 'inventory',
                      'search' => $search,
                      'filter' => $filter,
                      'page_number' => $currentPage + 1
                  ])) ?>" class="page-link">
                    Next
                </a>
            <?php endif; ?>

        </div>

    </div>

<?php endif; ?>

<!-- Recent Stock Movements -->
<div class="inventory-section">

    <div class="section-heading">
        <h3>Recent Stock Movements</h3>
        <p>Latest 20 recorded stock changes.</p>
    </div>

    <div class="table-container">

        <?php if (!empty($movements)): ?>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>Product Code</th>
                        <th>Product Name</th>
                        <th>Movement</th>
                        <th>Quantity</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($movements as $movement): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($movement['product_code']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($movement['product_name']) ?>
                            </td>

                            <td>
                                <?php if ($movement['movement_type'] === 'IN'): ?>
                                    <span class="inventory-status available">
                                        Stock IN
                                    </span>
                                <?php else: ?>
                                    <span class="inventory-status unavailable">
                                        Stock OUT
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= (int) $movement['quantity'] ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($movement['movement_date']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php else: ?>

            <div class="empty-message">
                No stock movements recorded yet.
            </div>

        <?php endif; ?>

    </div>
</div>