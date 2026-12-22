<?php
/*
Full Name: MUHAMMAD ANIQ AKMAL BIN MUHAMAD SHABANI
Student Reg. Number: 18DIT25F1107
Class: SW4_G1
Track & Group: SOFTWARE
Course: DFP40443 - Full Stack Web Development
Assessment: Practical Work 1
Academic Session: II:2026/2027
*/

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_index'])) {
    $removeIndex = filter_input(INPUT_POST, 'remove_index', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    if ($removeIndex !== false && $removeIndex !== null && isset($_SESSION['cart'][$removeIndex])) {
        unset($_SESSION['cart'][$removeIndex]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    header('Location: cart.php');
    exit;
}

require_once __DIR__ . '/includes/header.php';

$cart = $_SESSION['cart'] ?? [];
$totalFee = 0.0;
foreach ($cart as $item) {
    $totalFee += (float) $item['fee'];
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Booking Cart</h1>
    <a href="booking_form.php" class="btn btn-primary btn-sm">Add Another Booking</a>
</div>

<?php if ($cart === []): ?>
    <div class="alert alert-secondary">Your booking cart is currently empty.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Court</th>
                    <th>Date</th>
                    <th>Start Time</th>
                    <th>Hours</th>
                    <th class="text-end">Fee (RM)</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart as $index => $item): ?>
                    <tr>
                        <td><?= e((string) ($index + 1)) ?></td>
                        <td><?= e((string) $item['court_name']) ?></td>
                        <td><?= e((string) $item['date']) ?></td>
                        <td><?= e((string) $item['start_time']) ?></td>
                        <td><?= e((string) $item['hours']) ?></td>
                        <td class="text-end"><?= e(number_format((float) $item['fee'], 2)) ?></td>
                        <td class="text-center">
                            <form method="post" action="cart.php" class="d-inline">
                                <input type="hidden" name="remove_index" value="<?= e((string) $index) ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="5" class="text-end">Total Fee</th>
                    <th class="text-end">RM <?= e(number_format($totalFee, 2)) ?></th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
    </div>
<?php endif; ?>

<?php
require_once __DIR__ . '/includes/footer.php';