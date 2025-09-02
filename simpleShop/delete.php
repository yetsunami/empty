<?php

include 'config.php';
echo "dd";

$ID=$_GET['id'];

$sql = "DELETE FROM PRODUCTS WHERE id = '$ID'";

mysqli_query($conn,$sql);
header("location:products.php");

