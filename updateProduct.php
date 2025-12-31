<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Update Product | LUMINAZ</title>
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resourses/logo.png" />

</head>

<body>

    <div class="container-fluid">
        <div class="row gy-3">

            <?php include "header.php";

            if (isset($_SESSION["au"])) {
                if (isset($_SESSION["p"])) {

                    include "connection.php";
                    $product = $_SESSION["p"];

            ?>

                    <div class="col-12">
                        <div class="row">

                            <div class="col-12 text-center">
                                <h2 class="h2 text-primary fw-bold">Update Product</h2>
                            </div>

                            <div class="col-12">
                                <div class="row">

                                    <div class="col-12 col-lg-4 border-end border-success">
                                        <div class="row">

                                            <div class="col-12">
                                                <label class="form-label fw-bold" style="font-size: 20px;">Product Category</label>
                                            </div>

                                            <div class="col-12">
                                                <select class="form-select text-center" disabled>
                                                    <?php
                                                    $category_rs = Database::search("SELECT * FROM `category` WHERE `cat_id`='" . $product["category_cat_id"] . "'");
                                                    $category_data = $category_rs->fetch_assoc();
                                                    ?>
                                                    <option><?php echo $category_data["cat_name"]; ?></option>
                                                </select>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-12 col-lg-4 border-end border-success">
                                        <div class="row">

                                            <div class="col-12">
                                                <label class="form-label fw-bold" style="font-size: 20px;">Product Brand</label>
                                            </div>

                                            <div class="col-12">
                                                <select class="form-select text-center" disabled>
                                                    <?php

                                                    $brand_rs = Database::search("SELECT * FROM `brand` WHERE `brand_id`='".$product["brand_id"]."'");
                                                    $brand_data = $brand_rs->fetch_assoc();
                                                    ?>
                                                    <option><?php echo $brand_data["brand_name"]; ?></option>
                                                </select>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-12 col-lg-4 border-end border-success">
                                        <div class="row">

                                            <div class="col-12">
                                                <label class="form-label fw-bold" style="font-size: 20px;">Product Size</label>
                                            </div>

                                            <div class="col-12">
                                                <select class="form-select text-center" disabled>
                                                    <?php
                                                    $size_rs = Database::search("SELECT * FROM `size` WHERE `id`='".$product["size_id"]."'");
                                                    $size_data = $size_rs->fetch_assoc();
                                                    ?>
                                                    <option><?php echo $size_data["size"]; ?></option>
                                                </select>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <hr class="border-success" />
                                    </div>

                                    <div class="col-12 col-md-6 ">
                                        <div class="row">
                                            <div class="col-12 col-md-3 ">
                                                <label class="form-label fw-bold" style="font-size: 20px;">
                                                    Product Title
                                                </label>
                                            </div>
                                            <div class="offset-0  col-12 col-md-8">
                                                <input type="text" class="form-control" value="<?php echo $product["title"]; ?>" id="t"/>
                                            </div>
                                        </div>
                                    </div>

                                   
                                    <div class="col-12 col-md-6 ">
                                        <div class="row">

                                            <!--  -->

                                            <div class="col-12 col-lg-10">
                                                <div class="row">
                                                    <div class="col-12 col-md-5">
                                                        <label class="form-label fw-bold" style="font-size: 20px;">Product Quantity</label>
                                                    </div>
                                                    <div class="col-12 col-md-7">
                                                        <input type="number" class="form-control" min="0" value="<?php echo $product["qty"]; ?>" id="q"/>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <hr class="border-success" />
                                    </div>

                                    <div class="col-12">
                                        <div class="row">

                                            <div class="col-6 border-end border-success">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <label class="form-label fw-bold" style="font-size: 20px;">Cost Per Item</label>
                                                    </div>
                                                    <div class="offset-0 offset-lg-2 col-12 col-lg-8">
                                                        <div class="input-group mb-2 mt-2">
                                                            <span class="input-group-text fc-span">Rs.</span>
                                                            <input type="text" class="form-control fc-input mt-4 " disabled value="<?php echo $product["price"]; ?>" />
                                                            <span class="input-group-text fc-span">.00</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-6">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <label class="form-label fw-bold" style="font-size: 20px;">Approved Payment Methods</label>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="row">
                                                            <div class="offset-0 offset-lg-2 col-2 pm pm1"></div>
                                                            <div class="col-2 pm pm2"></div>
                                                            <div class="col-2 pm pm3"></div>
                                                            <div class="col-2 pm pm4"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <hr class="border-success" />
                                    </div>

                                    <div class="col-12">
                                        <div class="row">
                                            <div class="col-12">
                                                <label class="form-label fw-bold" style="font-size: 20px;">Delivery Cost</label>
                                            </div>
                                            <div class="col-12 col-lg-6 border-end border-success">
                                                <div class="row">
                                                    <div class="col-12 offset-lg-1 col-lg-3">
                                                        <label class="form-label">Delivery cost Within Colombo</label>
                                                    </div>
                                                    <div class="col-12 col-lg-8">
                                                        <div class="input-group mb-2 mt-2">
                                                            <span class="input-group-text fc-span">Rs.</span>
                                                            <input type="text" class="form-control fc-input mt-4 " value="<?php echo $product["delivery_fee_colombo"]; ?>" id="dwc"/>
                                                            <span class="input-group-text fc-span">.00</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <div class="row">
                                                    <div class="col-12 offset-lg-1 col-lg-3">
                                                        <label class="form-label">Delivery cost out of Colombo</label>
                                                    </div>
                                                    <div class="col-12 col-lg-8">
                                                        <div class="input-group mb-2 mt-2">
                                                            <span class="input-group-text fc-span">Rs.</span>
                                                            <input type="text" class="form-control mt-4 fc-input" value="<?php echo $product["delivery_fee_other"]; ?>" id="doc"/>
                                                            <span class="input-group-text fc-span">.00</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <hr class="border-success" />
                                    </div>

                                    <div class="col-12">
                                        <div class="row">
                                            <div class="col-12">
                                                <label class="form-label fw-bold" style="font-size: 20px;">Product Description</label>
                                            </div>
                                            <div class="col-12">
                                                <textarea cols="30" rows="15" class="form-control" id="d"><?php echo $product["description"]; ?></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <hr class="border-success" />
                                    </div>

                                    <div class="col-12">
                                        <div class="row">
                                            <div class="col-12">
                                                <label class="form-label fw-bold" style="font-size: 20px;">Add Product Images</label>
                                            </div>
                                            <div class="offset-lg-3 col-12 col-lg-6">

                                            <?php

                                            $img = array();

                                            $img [0] = "resourses/addproductimg.svg";
                                            $img [1] = "resourses/addproductimg.svg";
                                            $img [2] = "resourses/addproductimg.svg";

                                            $product_img_rs = Database::search("SELECT * FROM `product_img` WHERE `product_id`='".$product["id"]."'");
                                            $product_img_num = $product_img_rs->num_rows;

                                            for($x = 0;$x < $product_img_num;$x++){
                                                $product_img_data = $product_img_rs->fetch_assoc();

                                                $img [$x] = $product_img_data["img_path"];
                                            }
                                            
                                            ?>

                                                <div class="row">
                                                    <div class="col-4 border border-primary rounded">
                                                        <img id="i0" src="<?php echo $img[0]; ?>" class="img-fluid" style="width: 250px;" />
                                                    </div>
                                                    <div class="col-4 border border-primary rounded">
                                                        <img id="i1" src="<?php echo $img[1]; ?>" class="img-fluid" style="width: 250px;" />
                                                    </div>
                                                    <div class="col-4 border border-primary rounded">
                                                        <img id="i2" src="<?php echo $img[2]; ?>" class="img-fluid" style="width: 250px;" />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="offset-lg-3 col-12 col-lg-6 d-grid mt-3">
                                                <input type="file" class="d-none" id="imageuploader" multiple />
                                                <label for="imageuploader" class="col-12 btn btn-primary" onclick="changeProductImage()">Upload Images</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <hr class="border-success" />
                                    </div>

                                    <div class="offset-lg-4 col-12 col-lg-4 d-grid mt-3 mb-3">
                                        <button class="btn btn-dark" onclick="updateProduct();">Update Product</button>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>

                <?php
                } else {
                ?>
                    <script>
                        alert("Please select a product to update.");
                        window.location = "myProducts.php";
                    </script>
                <?php
                }
            } else {
                ?>
                <script>
                    alert("You have to signin to the system for access this function.");
                    window.location = "home.php";
                </script>
            <?php
            }

            include "footer.php";
            ?>
        </div>
    </div>

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>

</html>