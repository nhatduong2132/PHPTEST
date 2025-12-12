<?php
include "db.php";
$conn->query("DELETE FROM item_sale WHERE id=".$_GET['id']);
header("Location: index.php");
