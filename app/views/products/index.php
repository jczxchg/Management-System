
<div class="welcome-card">

    <div class="form-heading">
        <div>
            <h1>Product Management</h1>
            <p>Manage and organize your thrift clothing products.</p>
        </div>

        <a href="<?= BASE_URL ?>/index.php?page=products&action=create"
           class="btn-primary">
            + Add New Product
        </a>
    </div>

    <?php
    $messages = [
        'added' => 'Product added successfully!',
        'updated' => 'Product updated successfully!',
        'deleted' => 'Product deleted successfully!'
    ];

    $success = $_GET['success'] ?? '';
    $errorCode = $_GET['error'] ?? '';
    ?>

    <?php if (isset($messages[$success])): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($messages[$success]) ?>
        </div>
    <?php endif; ?>

    <?php if ($errorCode === 'delete_failed'): ?>
        <div class="alert alert-error">
            Unable to delete this product. It may be connected to existing stock movement records.
        </div>
    <?php elseif ($errorCode === 'not_found'): ?>
        <div class="alert alert-error">
            Product not found.
        </div>
    <?php endif; ?>

    <div class="table-wrapper">

        <table class="product-table">

            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product Code</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Stock</th>
                    <th>Purchase Cost</th>
                    <th>Selling Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($products)): ?>

                    <?php foreach ($products as $product): ?>

                        <tr>

                            <td>
                                <?php if (!empty($product['image'])): ?>

                                    <img
                                        class="product-thumbnail"
                                        src="<?= BASE_URL ?>/uploads/products/<?= rawurlencode($product['image']) ?>"
                                        alt="<?= htmlspecialchars($product['product_name']) ?>"
                                    >

                                <?php else: ?>

                                    <div class="no-thumbnail">No Image</div>

                                <?php endif; ?>
                            </td>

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
                                ₱<?= number_format((float) $product['purchase_cost'], 2) ?>
                            </td>

                            <td>
                                ₱<?= number_format((float) $product['price'], 2) ?>
                            </td>

                            <td>
                                <?php if ((int) $product['stock'] > 0): ?>
                                    <span class="status-available">Available</span>
                                <?php else: ?>
                                    <span class="status-sold">Sold</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <a
                                        href="<?= BASE_URL ?>/index.php?page=products&action=edit&id=<?= (int) $product['id'] ?>"
                                        class="btn-edit">
                                        Edit
                                    </a>

                                    <form
                                        method="POST"
                                        action="<?= BASE_URL ?>/index.php?page=products&action=delete"
                                        onsubmit="return confirm('Are you sure you want to delete this product?');">

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int) $product['id'] ?>">

                                        <button type="submit" class="btn-delete">
                                            Delete
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="9" class="empty-message">
                            No products found. Add your first product!
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>
