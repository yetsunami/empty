<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <title>Online Shoping</title>
</head>

<body>
    <center>
        <div class="main">
            <form action="insert.php" method="post" enctype="multipart/form-data">
                <div class="logoo">
                    <H2>Online Shoping</H2>
                    <img class="imag" src="logo.png" alt="logo" width="100">
                </div>

                <div class="container">
                    <div>
                        <label for="name">name</label>
                        <input type="text" name="name" id="name">
                    </div>

                    <!-- <div>
                        <label for="pass">password</label>
                        <input class="pass" type="password" name="pass" >
                    </div> -->

                    <div>
                        <label for="price">price</label>
                        <input type="text" name="price" id="price">

                    </div>

                    <input type="file" id="image" name="image" style="display: none;">
                    <label for="image"> Upload Photo</label>

                    <input type="submit" name="submit" value="upload">
                </div>

            </form>
            <a href="products.php">Show products</a>
        </div>
    </center>
</body>

</html>