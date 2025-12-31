<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>L U M I N A Z Fashion House</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />
    <link rel="icon" href="resourses/logo.png" />
</head>

<body>
    <div class="preloder" id="preloder"></div>
    <div class="container-fluid ">
        <div class="row">
            <?php

            include "header.php"; ?>

            <hr />

            <div class="col-12 justify-content-center">
                <div class="row mb-3">

                    <div class="offset-4 offset-lg-1 col-4 col-lg-1 logo" style="height: 60px;"></div>

                    <div class="col-12 col-lg-6">

                        <div class="input-group mt-3 mb-3" >
                            <input type="text" class="form-control"style="border-radius: 2px;" aria-label="Text input with dropdown button" id="basic_search_txt">

                            <select class="form-select" style="max-width: 250px; border-radius: 2px;" id="basic_search_select">
                                <option value="0">All Categories</option>

                                <?php
                                include "connection.php";
                                $category_rs = Database::search("SELECT * FROM `category`");
                                $category_num = $category_rs->num_rows;

                                for ($x = 0; $x < $category_num; $x++) {
                                    $category_data = $category_rs->fetch_assoc();
                                ?>
                                    <option value="<?php echo $category_data["cat_id"]; ?>">
                                        <?php echo $category_data["cat_name"]; ?>
                                    </option>
                                <?php
                                }

                                ?>
                            </select>

                        </div>

                    </div>

                    <div class="col-6 col-lg-2 d-grid">
                        <button class="btn btn-primary mt-3 mb-3" onclick="basicSearch(0);"style="border-radius: 2px;">Search</button>
                    </div>

                    <div class="col-6 col-lg-2 mt-3 mt-lg-4 text-center text-lg-start">
                        <a href="advancedSearch.php" class="text-decoration-none link-secondary fw-bold">Advanced</a>
                    </div>

                </div>
            </div>
            <hr />
            <div id="basicSearchResult">
                <div class="row">



                    <div class="col-12     justify-content-center align-content-center  wel-come">
                        <div class="row mb-3 ">
                            <div class="col-12 text-center">
                                <h3 style="font-size: 30px; color: gray;">welcome to</h3>
                                <h5 style="font-size: 45px; color: white; font-family: 'Times New Roman';">LUMINAZ Fashion House &trade;</h5>

                                <p style="font-style: 20px; letter-spacing: 8px; color: gray;" class="text-center">"Where Fashion Meets Elegance"</p>
                            </div>

                            <div class="col-3 mt-5 offset-3  ">
                                <a href="#new-ar" type="button" class="btn btn-light col-12" style="border-radius: 2px;">Shop Now</a>

                            </div>
                            <div class="col-3 mt-5">

                                <a href="#end" type="button" class="btn btn-outline-light col-12" style="border-radius: 2px;">Contact Us</a>


                            </div>

                        </div>
                    </div>

                    <div class="col-12 mt-3 mb-3">
                        <a href="#" class="text-decoration-none text-dark fs-3 fw-bold">
                            New Arrivels...
                        </a> &nbsp;&nbsp;
                        <a href="allProducts.php" class="text-decoration-none text-dark fs-6">See All &nbsp;&rarr;</a>
                    </div>

                    <!-- new arr -->
                    <div class="col-12 mb-3" id="new-ar">
                        <div class="row border border-primary">

                            <div class="col-12">
                                <div class="row justify-content-center gap-2">

                                    <?php


                                    $product_rs = Database::search("SELECT * FROM `product` WHERE `status_status_id`='1' ORDER BY `datetime_added` DESC LIMIT 8 OFFSET 0");

                                    $product_num = $product_rs->num_rows;

                                    for ($z = 0; $z < $product_num; $z++) {
                                        $product_data = $product_rs->fetch_assoc();
                                    ?>

                                        <div class="card col-6 col-lg-2 mt-2 mb-2" style="width: 18rem;">

                                            <?php
                                            $img_rs = Database::search("SELECT * FROM `product_img` WHERE `product_id`='" . $product_data["id"] . "'");
                                            $img_data = $img_rs->fetch_assoc();
                                            ?>

                                            <img src="<?php echo $img_data["img_path"]; ?>" class="card-img-top img-thumbnail mt-2" style="height: 250px;" />
                                            <div class="card-body ms-0 m-0 text-center">
                                                <h5 class="card-title fw-bold fs-6"><?php echo $product_data["title"]; ?></h5>
                                                <span class="badge rounded-pill text-bg-info">New</span><br />
                                                <span class="card-text text-primary">Rs. <?php echo $product_data["price"]; ?> .00</span><br />

                                                <?php
                                                if ($product_data["qty"] > 0) {

                                                ?>
                                                    <span class="card-text text-warning fw-bold">In Stock</span><br />
                                                    <span class="card-text text-success fw-bold"><?php echo $product_data["qty"]; ?> Items Available</span><br /><br />
                                                    <a style="border-radius: 2px;" href='<?php echo "singleProductView.php?id=" . ($product_data["id"]); ?>' class="col-12 btn  btn-outline-dark text-success  fw-bold ">
                                                        Buy Now
                                                    </a>
                                                    <button class="col-5   btn btn-dark mt-2" style="border-radius: 2px;"  onclick="addToCart(<?php echo $product_data['id']; ?>);">
                                                        <i class="bi bi-cart-plus-fill text-white fs-8"></i>
                                                    </button>
                                                <?php

                                                } else {
                                                ?>
                                                    <span class="card-text text-danger fw-bold">Out Of Stock</span><br />
                                                    <span class="card-text text-danger fw-bold">00 Items Available</span><br /><br />
                                                    <a href='#' class="col-12 btn btn-success disabled" style="border-radius: 2px;">
                                                        Buy Now
                                                    </a>
                                                    <button class="col-6 btn btn-dark mt-2 disabled" style="border-radius: 2px;">
                                                        <i class="bi bi-cart-plus-fill text-white fs-8"></i>
                                                    </button>
                                                    <?php
                                                }

                                                if (isset($_SESSION["u"])) {

                                                    $watchlist_rs = Database::search("SELECT * FROM `watchlist` WHERE `user_email`='" . $_SESSION["u"]["email"] . "' 
                                                            AND `product_id`='" . $product_data["id"] . "'");
                                                    $watchlist_num = $watchlist_rs->num_rows;

                                                    if ($watchlist_num == 1) {
                                                    ?>
                                                        <button class="col-5 btn btn-outline-light mt-2 border border-black " style="border-radius: 2px;" onclick='addToWatchlist(<?php echo $product_data["id"]; ?>);'>
                                                            <i class="bi bi-heart-fill text-danger fs-8" id="heart<?php echo $product_data["id"]; ?>"></i>
                                                        </button>
                                                    <?php
                                                    } else {
                                                    ?>
                                                        <button class="col-5  ms-4  btn btn-outline-dark mt-2 border border-dark "style="border-radius: 2px;" onclick='addToWatchlist(<?php echo $product_data["id"]; ?>);'>
                                                            <i class="bi bi-heart-fill text-dark fs-8" id="heart<?php echo $product_data["id"]; ?>"></i>
                                                        </button>
                                                <?php
                                                    }
                                                }else{
                                                    ?>
                                                    <button class="col-5  ms-4  btn btn-outline-dark mt-2 border border-dark " style="border-radius: 2px;"onclick='alert("Plese SignIn to Youe Account"); window.location = "index.php";'>
                                                    <i class="bi bi-heart-fill text-dark fs-8" ></i>
                                                </button>
                                                <?php
                                                }


                                                ?>



                                            </div>
                                        </div>

                                    <?php
                                    }

                                    ?>



                                </div>
                            </div>

                        </div>
                    </div>
                    <!--new  arr /  -->

                    <hr />
                    <!-- catagery -->
                    <?php
                    $category_rs2 = Database::search("SELECT * FROM `category`");
                    $category_num2 = $category_rs2->num_rows;

                    for ($y = 0; $y < $category_num2; $y++) {
                        $category_data2 = $category_rs2->fetch_assoc();
                        $cat_id =  $category_data2["cat_id"];


                    ?>


                        <div class="   col-4 col-md-2 ms-5  ">
                            <div class="row">
                                <div class="col-10 cat-img offset-1 ">
                                    <?php
                                    $img_rs = Database::search("SELECT * FROM product_img INNER JOIN product ON product_img.product_id=product.id INNER JOIN category ON product.category_cat_id=category.cat_id WHERE category.cat_id='" . $cat_id . "' LIMIT 1;");
                                    $img_num = $img_rs->num_rows;
                                    $img_data = $img_rs->fetch_assoc();
                                    ?>

                                    <img src="<?php if ($img_num > 0) {
                                                    echo $img_data["img_path"];
                                                } else {
                                                    echo ("resourses/logo.png");
                                                } ?>" class="card-img-top img-thumbnail mt-2" style="height: 180px;" />

                                </div>
                                <a href="productsForCategory.php?cid=<?php echo $cat_id ?>" type="button" class="btn btn-outline-primary col-12"><?php echo $category_data2["cat_name"]; ?></a>
                            </div>
                        </div>

                    <?php
                    }
                    ?>

                    <!-- catagery -->
                </div>
            </div>
            <div id="end"></div>
            <?php
            include "footer.php";
            ?>


        </div>
    </div>
    <script>
        var loader = document.getElementById("preloder");

        window.addEventListener("load", function() {
            loader.style.display = "none";
        })
    </script>
    <script src="script.js"></script>
    <script src="bootstrap.bundle.js"></script>
</body>

</html>