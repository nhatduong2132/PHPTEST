<?php
include "db.php";

$id = $_GET['id'] ?? 0;

// ==========================
// UPDATE
// ==========================
if ($_POST) {
    $stmt = $conn->prepare(
        "UPDATE item_sale 
         SET item_code=?, item_name=?, quantity=?, expired_date=?, note=? 
         WHERE id=?"
    );
    $stmt->bind_param(
        "ssdssi",
        $_POST['item_code'],
        $_POST['item_name'],
        $_POST['quantity'],
        $_POST['expired_date'],
        $_POST['note'],
        $id
    );
    $stmt->execute();
    header("Location: index.php");
    exit;
}

// ==========================
// FETCH ITEM
// ==========================
$item = $conn->query("SELECT * FROM item_sale WHERE id=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>V_Store | Edit Item</title>

    <!-- BOOTSTRAP 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- LUXURY CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container-xl py-5">
    <div class="lux-form-card">

        <!-- HEADER -->
        <div class="mb-4">
            <h1 class="mb-1">Edit Item</h1>
            <div class="text-muted">Update sale item information</div>
        </div>

        <!-- FORM -->
        <form method="post" class="row g-3">

            <div class="col-md-6">
                <label class="form-label">Item Code</label>
                <input 
                    name="item_code"
                    value="<?= htmlspecialchars($item['item_code']) ?>"
                    class="form-control lux-input"
                    required
                >
            </div>

            <div class="col-md-6">
                <label class="form-label">Item Name</label>
                <input 
                    name="item_name"
                    value="<?= htmlspecialchars($item['item_name']) ?>"
                    class="form-control lux-input"
                    required
                >
            </div>

            <div class="col-md-4">
                <label class="form-label">Quantity</label>
                <input 
                    type="number"
                    name="quantity"
                    value="<?= $item['quantity'] ?>"
                    class="form-control lux-input"
                >
            </div>

            <div class="col-md-4">
                <label class="form-label">Expired Date</label>
                <input 
                    type="date"
                    name="expired_date"
                    value="<?= $item['expired_date'] ?>"
                    class="form-control lux-input"
                >
            </div>

            <div class="col-md-4">
                <label class="form-label">Note</label>
                <input 
                    name="note"
                    value="<?= htmlspecialchars($item['note']) ?>"
                    class="form-control lux-input"
                >
            </div>

            <!-- ACTION -->
            <div class="col-12 d-flex justify-content-between mt-4">
                <a href="index.php" class="btn btn-outline-secondary lux-btn-back">
                    ← Back
                </a>
                <button class="btn btn-primary lux-btn-save">
                    Update Item
                </button>
            </div>

        </form>

    </div>
</div>

</body>
</html>
