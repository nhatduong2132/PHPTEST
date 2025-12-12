<?php include "db.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>V_Store | Sale Items</title>

    <!-- BOOTSTRAP 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- LUXURY DQN CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container-xl py-5">

    <!-- HEADER -->
    <div class="lux-header mb-4">
        <div>
            <h1 class="mb-1">V_Store</h1>
            <div class="text-muted">Sale Items Management</div>
        </div>

        <div class="lux-header-actions">
            <a href="add.php" class="btn btn-primary lux-btn-add">
                + Add New Item
            </a>
        </div>
    </div>

    

    <!-- TABLE CARD -->
    <div class="lux-table-card">
        <div class="table-responsive">
            <table class="table lux-table align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Item Code</th>
                        <th>Item Name</th>
                        <th class="text-end">Qty</th>
                        <th>Expired</th>
                        <th>Note</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $result = $conn->query("SELECT * FROM item_sale");
                if ($result->num_rows === 0):
                ?>
                    <tr>
                        <td colspan="7" class="empty">
                            No sale items found.
                        </td>
                    </tr>
                <?php
                endif;
                while ($row = $result->fetch_assoc()):
                ?>
                    <tr>
                        <td class="text-muted"><?= $row['id'] ?></td>
                        <td class="mono"><?= htmlspecialchars($row['item_code']) ?></td>
                        <td><?= htmlspecialchars($row['item_name']) ?></td>
                        <td class="text-end fw-medium"><?= $row['quantity'] ?></td>
                        <td><?= $row['expired_date'] ?></td>
                        <td class="text-muted"><?= htmlspecialchars($row['note']) ?></td>
                        <td class="text-center">
                            <a href="edit.php?id=<?= $row['id'] ?>" class="lux-action edit" title="Edit">
                                ✏️
                            </a>
                            <a href="delete.php?id=<?= $row['id'] ?>"
                               class="lux-action delete"
                               title="Delete"
                               onclick="return confirm('Delete this item?')">
                                🗑
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

<div class="container">
    <div class="lux-address mb-4 mx-auto">
        Số 8, Tôn Thất Thuyết, Cầu Giấy, Hà Nội
    </div>
</div>

</div>

<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
