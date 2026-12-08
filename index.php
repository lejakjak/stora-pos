<!doctype html>
<html lang="id">
<?php require __DIR__ . '/components/head.php'; ?>

<body>

<div class="app">

<?php require __DIR__ . '/components/sidebar.php'; ?>

    <!-- MAIN CONTENT -->
    <main class="main">

<?php require __DIR__ . '/components/topbar.php'; ?>

<?php require __DIR__ . '/pages/dashboard.php'; ?>

<?php require __DIR__ . '/pages/products.php'; ?>

<?php require __DIR__ . '/pages/inventory.php'; ?>

<?php require __DIR__ . '/pages/pos.php'; ?>


<?php require __DIR__ . '/pages/movements.php'; ?>

<?php require __DIR__ . '/pages/transactions.php'; ?>

<?php require __DIR__ . '/pages/reports.php'; ?>

    </main>

</div>

<?php require __DIR__ . '/components/product-modal.php'; ?>
<?php require __DIR__ . '/components/stock-modal.php'; ?>
<?php require __DIR__ . '/components/confirm-popup.php'; ?>
<?php require __DIR__ . '/components/receipt-popup.php'; ?>
<?php require __DIR__ . '/components/toast.php'; ?>

<!-- APPLICATION JAVASCRIPT -->
<script type="module" src="assets/js/app.js"></script>

</body>
</html>
