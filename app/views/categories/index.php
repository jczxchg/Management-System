<div class="page-header">
    <div>
        <h2>Categories</h2>
        <p>Manage your product categories.</p>
    </div>

    <a href="<?= BASE_URL ?>/index.php?page=categories&action=create"
       class="btn-primary">
        + Add Category
    </a>
</div>

<?php
$messages = [
    'created' => 'Category successfully added.',
    'updated' => 'Category successfully updated.',
    'deleted' => 'Category successfully deleted.'
];

$errors = [
    'invalid' => 'Invalid category request.',
    'not_found' => 'Category not found.',
    'has_products' => 'This category cannot be deleted because it still has assigned products.',
    'delete_failed' => 'Unable to delete category.'
];

$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';
?>

<?php if (isset($messages[$success])): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($messages[$success]) ?>
    </div>
<?php endif; ?>

<?php if (isset($errors[$error])): ?>
    <div class="alert alert-error">
        <?= htmlspecialchars($errors[$error]) ?>
    </div>
<?php endif; ?>

<div class="table-container">
    <?php if (!empty($categories)): ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                    <th>Products</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?= (int) $category['id'] ?></td>

                        <td>
                            <?= htmlspecialchars($category['category_name']) ?>
                        </td>

                        <td>
                            <?= (int) $category['product_count'] ?>
                        </td>

                        <td>
                            <div class="action-buttons">
                                <a
                                    href="<?= BASE_URL ?>/index.php?page=categories&action=edit&id=<?= (int) $category['id'] ?>"
                                    class="btn-edit">
                                    Edit
                                </a>

                                <form
                                    method="POST"
                                    action="<?= BASE_URL ?>/index.php?page=categories&action=delete"
                                    onsubmit="return confirm('Are you sure you want to delete this category?');">

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int) $category['id'] ?>">

                                    <button type="submit" class="btn-delete">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="empty-message">
            No categories found. Add your first category.
        </div>
    <?php endif; ?>
</div>