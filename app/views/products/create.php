
<?php
$productCode = $data['product_code'] ?? $productCode;
?>

<div class="welcome-card">

    <div class="form-heading">
        <div>
            <h1>Add New Product</h1>
            <p>Enter the details of your thrift product.</p>
        </div>

        <a href="<?= BASE_URL ?>/index.php?page=products" class="btn-secondary">
            Back to Products
        </a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST"
          action="<?= BASE_URL ?>/index.php?page=products&action=create"
          enctype="multipart/form-data">

        <div class="form-grid">

            <div class="form-group">
                <label>Product Code</label>

                <div class="generated-code">
                    <?= htmlspecialchars($productCode) ?>
                </div>

                <input type="hidden"
                       name="product_code"
                       value="<?= htmlspecialchars($productCode) ?>">
            </div>

            <div class="form-group">
                <label for="product_name">Product Name</label>

                <input type="text"
                       id="product_name"
                       name="product_name"
                       value="<?= htmlspecialchars($data['product_name'] ?? '') ?>"
                       placeholder="Enter product name"
                       required>
            </div>

            <div class="form-group">
                <label for="category_id">Category</label>

                <select name="category_id" id="category_id" required>
                    <option value="">Select Category</option>

                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['id'] ?>"
                            <?= (int) ($data['category_id'] ?? 0) === (int) $category['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($category['category_name']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="form-group">
                <label for="stock">Stock</label>

                <input type="number"
                       id="stock"
                       name="stock"
                       min="0"
                       value="<?= htmlspecialchars((string) ($data['stock'] ?? 1)) ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="purchase_cost">Purchase Cost (₱)</label>

                <input type="number"
                       id="purchase_cost"
                       name="purchase_cost"
                       min="0"
                       step="0.01"
                       value="<?= htmlspecialchars((string) ($data['purchase_cost'] ?? '')) ?>"
                       placeholder="0.00"
                       required>
            </div>

            <div class="form-group">
                <label for="price">Selling Price (₱)</label>

                <input type="number"
                       id="price"
                       name="price"
                       min="0"
                       step="0.01"
                       value="<?= htmlspecialchars((string) ($data['price'] ?? '')) ?>"
                       placeholder="0.00"
                       required>
            </div>

            <div class="form-group full-width">
                <label for="product_image">Product Image</label>

                <input type="file"
                       id="product_image"
                       name="product_image"
                       accept=".jpg,.jpeg,.png,.webp">

                <small>Accepted formats: JPG, PNG, WEBP. Maximum size: 5MB.</small>
            </div>

        </div>

        <div class="form-actions">
            <a href="<?= BASE_URL ?>/index.php?page=products" class="btn-secondary">
                Cancel
            </a>

            <button type="submit" class="btn-primary">
                Save Product
            </button>
        </div>

    </form>

</div>
