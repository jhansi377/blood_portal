<?php
// ============================================================
// FILE: blood/update.php
// ============================================================
require_once '../includes/auth_check.php';
require_once '../config/db.php';

if (!in_array($_SESSION['role'], ['admin','hospital'])) {
    $_SESSION['message']      = 'Access denied.';
    $_SESSION['message_type'] = 'error';
    header('Location: ' . $base . '/hospital/inventory.php');
    exit();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inventory_id    = intval($_POST['inventory_id'] ?? 0);
    $units_available = intval($_POST['units_available'] ?? 0);

    if ($inventory_id < 1)      $errors[] = 'Invalid inventory record.';
    if ($units_available < 0)   $errors[] = 'Units cannot be negative.';

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn,
            "UPDATE BloodInventory SET units_available = ? WHERE inventory_id = ?"
        );
        mysqli_stmt_bind_param($stmt, 'ii', $units_available, $inventory_id);
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['message']      = 'Inventory updated successfully!';
            $_SESSION['message_type'] = 'success';
            header('Location: ' . $base . '/hospital/inventory.php');
            exit();
        } else {
            $errors[] = 'Update failed: ' . mysqli_error($conn);
        }
    }
}

// Fetch all inventory records
$sql = "SELECT bi.inventory_id, bi.blood_group, bi.units_available,
               bb.name AS bank_name, h.name AS hospital_name
        FROM BloodInventory bi
        JOIN BloodBank bb ON bb.bank_id = bi.bank_id
        JOIN Hospital h   ON h.hospital_id = bb.hospital_id
        ORDER BY h.name, bi.blood_group";
$result   = mysqli_query($conn, $sql);
$records  = [];
while ($row = mysqli_fetch_assoc($result)) {
    $records[] = $row;
}

include '../includes/header.php';
?>

<div class="page-container">
    <div class="page-header">
        <h1>Update Blood Stock</h1>
        <p class="text-muted">Update available units for any blood group</p>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="card table-card">
        <table class="table">
            <thead>
                <tr><th>Hospital</th><th>Blood Bank</th><th>Blood Group</th><th>Current Units</th><th>Update</th></tr>
            </thead>
            <tbody>
                <?php foreach ($records as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['hospital_name']) ?></td>
                        <td><?= htmlspecialchars($r['bank_name']) ?></td>
                        <td><span class="badge badge-blood"><?= htmlspecialchars($r['blood_group']) ?></span></td>
                        <td><?= htmlspecialchars($r['units_available']) ?></td>
                        <td>
                            <form method="POST" action="" style="display:flex;gap:0.5rem;align-items:center;">
                                <input type="hidden" name="inventory_id" value="<?= $r['inventory_id'] ?>">
                                <input type="number" name="units_available"
                                       value="<?= htmlspecialchars($r['units_available']) ?>"
                                       min="0" style="width:80px;" class="inline-input">
                                <button type="submit" class="btn btn-sm btn-primary">Update</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
