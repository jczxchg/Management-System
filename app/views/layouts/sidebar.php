
<?php
$currentPage = $_GET['page'] ?? 'dashboard';

$menuItems = [
    'dashboard' => 'Dashboard',
    'inventory' => 'Inventory',
    'products' => 'Products',
    'categories' => 'Categories',
    'sales' => 'Sales',
    'reports' => 'Reports',
    'settings' => 'Settings'
];
?>

<aside class="sidebar">

    <div class="brand">
        <h2>Thrift_6109</h2>
        <span>INVENTORY MANAGEMENT</span>
    </div>

    <nav class="sidebar-nav">

        <?php foreach ($menuItems as $page => $label): ?>

            <a
                href="<?= BASE_URL ?>/index.php?page=<?= $page ?>"
                class="<?= $currentPage === $page ? 'active' : '' ?>"
            >
                <?= htmlspecialchars($label) ?>
            </a>

        <?php endforeach; ?>

    </nav>

</aside>

<main class="main-content">

    <header class="topbar">
        <h3><?= htmlspecialchars($pageTitle) ?></h3>
    </header>

    <section class="content">
