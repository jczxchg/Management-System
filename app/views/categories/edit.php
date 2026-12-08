<div class="page-header">
    <div>
        <h2>Edit Category</h2>
        <p>Update the category name.</p>
    </div>
</div>

<div class="form-container">

    <?php if (!empty($error)): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form
        method="POST"
        action="<?= BASE_URL ?>/index.php?page=categories&action=edit&id=<?= (int) $category['id'] ?>">

        <div class="form-group">
            <label for="category_name">Category Name</label>

            <input
                type="text"
                id="category_name"
                name="category_name"
                value="<?= htmlspecialchars($categoryName) ?>"
                placeholder="Enter category name"
                required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">
                Update Category
            </button>

            <a href="<?= BASE_URL ?>/index.php?page=categories"
               class="btn-secondary">
                Cancel
            </a>
        </div>

    </form>
</div>