
<?php
$formData = array_merge($product, $data);
?>

<div class="welcome-card">

    <div class="form-heading">
        <div>
            <h1>Edit Product</h1>
            <p>Update your product information.</p>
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
          action="<?= BASE_URL ?>/index.php?page=products&action=edit&id=<?= (int) $product['id'] ?>"
          enctype="multipart/form-data">

        <div class="form-grid">

            <div class="form-group">
                <label>Product Code</label>

                <div class="generated-code">
                    <?= htmlspecialchars($product['product_code']) ?>
                </div>
            </div>

            <div class="form-group">
                <label for="product_name">Product Name</label>

                <input type="text"
                       id="product_name"
                       name="product_name"
                       value="<?= htmlspecialchars($formData['product_name']) ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="category_id">Category</label>

                <select name="category_id" id="category_id" required>
                    <option value="">Select Category</option>

                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['id'] ?>"
                            <?= (int) $formData['category_id'] === (int) $category['id'] ? 'selected' : '' ?>>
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
                       value="<?= (int) $formData['stock'] ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="purchase_cost">Purchase Cost (₱)</label>

                <input type="number"
                       id="purchase_cost"
                       name="purchase_cost"
                       min="0"
                       step="0.01"
                       value="<?= htmlspecialchars((string) $formData['purchase_cost']) ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="price">Selling Price (₱)</label>

                <input type="number"
                       id="price"
                       name="price"
                       min="0"
                       step="0.01"
                       value="<?= htmlspecialchars((string) $formData['price']) ?>"
                       required>
            </div>

            <div class="form-group full-width">
                <label for="product_image">Replace Product Image</label>

                <?php if (!empty($product['image'])): ?>
                    <div class="current-image">
                        <img
                            src="<?= BASE_URL ?>/uploads/products/<?= rawurlencode($product['image']) ?>"
                            alt="Current product image"
                        >
                        <span>Current Image</span>
                    </div>
                <?php endif; ?>

                <input type="file"
                       id="product_image"
                       name="product_image"
                       accept=".jpg,.jpeg,.png,.webp">

                <small>Leave empty to keep the current image. Maximum size: 5MB.</small>
            </div>

        </div>

        <div class="form-actions">
            <a href="<?= BASE_URL ?>/index.php?page=products" class="btn-secondary">
                Cancel
            </a>

            <button type="submit" class="btn-primary">
                Update Product
            </button>
        </div>

    </form>

</div>
