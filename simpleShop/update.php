<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <title>Online Shoping</title>
</head>

<body>
    <?php
        include 'config.php';
        $ID=$_GET['id'];
        $sql = "SELECT * FROM PRODUCTS WHERE id = $ID";
        $result= mysqli_query($conn,$sql);
        $row = mysqli_fetch_array($result);
    ?>
    <center>
        <div class="main">
            <form action="up.php" method="post" enctype="multipart/form-data">
                <div class="logoo">
                    <H2>update products <?php echo $row['name'] ?></H2>
                    <img class="imag" src="logo.png" alt="logo" width="100">
                </div>

                <div class="container">
                    <div>
                       <input type="text" name="id"  value="<?php echo $row['id'] ?>" style="display: none;">
                        <label for="name">name</label>
                        <input type="text" name="name" id="name" value="<?php echo $row['name'] ?>">
                    </div>

                    <div>
                        <label for="price">price</label>
                        <input type="text" name="price" id="price" value="<?php echo $row['price'] ?>">

                    </div>

                    <input type="file" id="image" name="image" >
                    <input type="hidden"  name="oldimage" value="<?php echo $row['image'] ?>">
                    <label for="image"> Upload Photo</label>

                    <input type="submit" name="submit" value="update">
                </div>

            </form>
            <a href="products.php">Show products</a>
        </div>
    </center>
</body>

</html>