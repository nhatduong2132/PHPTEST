<?php
include "db.php";
$error = "";

if ($_POST) {
    $code = $_POST['item_code'];
    $name = $_POST['item_name'];

    if (!preg_match("/^[a-zA-Z0-9]+$/", $code) ||
        !preg_match("/^[a-zA-Z0-9 ]+$/", $name)) {
        $error = "No special characters allowed!";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO item_sale(item_code,item_name,quantity,expired_date,note)
             VALUES (?,?,?,?,?)"
        );
        $stmt->bind_param(
            "ssdss",
            $code, $name,
            $_POST['quantity'],
            $_POST['expired_date'],
            $_POST['note']
        );
        $stmt->execute();
        header("Location: index.php");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>V_Store | Add Item</title>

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
            <h1 class="mb-1">Add New Item</h1>
            <div class="text-muted">Create a new sale item</div>
        </div>

        <!-- ERROR -->
        <?php if ($error): ?>
            <div class="alert alert-danger lux-alert">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <!-- FORM -->
        <form method="post" class="row g-3">

            <div class="col-md-6">
                <label class="form-label">Item Code</label>
                <input required name="item_code" class="form-control lux-input">
            </div>

            <div class="col-md-6">
                <label class="form-label">Item Name</label>
                <input required name="item_name" class="form-control lux-input">
            </div>

            <div class="col-md-4">
                <label class="form-label">Quantity</label>
                <input type="number" name="quantity" class="form-control lux-input">
            </div>

            <div class="col-md-4">
                <label class="form-label">Expired Date</label>
                <input type="date" name="expired_date" class="form-control lux-input">
            </div>

            <div class="col-md-4">
                <label class="form-label">Note</label>
                <input name="note" class="form-control lux-input">
            </div>

            <!-- ACTION -->
            <div class="col-12 d-flex justify-content-between mt-4">
                <a href="index.php" class="btn btn-outline-secondary lux-btn-back">
                    ← Back
                </a>
                <button class="btn btn-primary lux-btn-save">
                    Save Item
                </button>
            </div>

        </form>
    </div>
</div>

</body>
</html>
