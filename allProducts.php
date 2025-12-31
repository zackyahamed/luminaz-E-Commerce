<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products | LUMINAZ</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" />
    <link rel="icon" href="resourses/logo.png" />
</head>

<body>
<div class="preloder" id="preloder"></div>


    <div class="container-fluid ">
        <div class="row">
            <?php

            include "header.php"; ?>
            <div class="col-12">
                <hr class="border-success" />
            </div>

            <div class="col-12 text-center ">
                <h1>All Products</h1>

            </div>
            <div class="col-12">
                <hr class="border-success " />
            </div>
            <div class="col-12 mb-3">
                <div class="row border border-primary">

                    <div class="col-12">
                        <div class="row justify-content-center  gap-2">

                            <?php
                            include "connection.php";


                            if (isset($_GET["page"])) {
                                $pageno = $_GET["page"];
                            } else {
                                $pageno = 1;
                            }

                            $product_rs = Database::search("SELECT * FROM `product` WHERE `status_status_id`='1' ORDER BY `datetime_added` DESC");
                            $product_num = $product_rs->num_rows;

                            $results_per_page = 5;
                            $number_of_pages = ceil($product_num / $results_per_page);



                            for ($x = 0; $x < $product_num; $x++) {
                                $product_data = $product_rs->fetch_assoc();
                            ?>


                                <div class="card col-6 col-lg-2 mt-2 mb-2" style="width: 18rem;">


                                    <?php
                                    $img_rs = Database::search("SELECT * FROM `product_img` WHERE `product_id`='" . $product_data["id"] . "'");
                                    $img_data = $img_rs->fetch_assoc();
                                    ?>

                                    <img src="<?php echo $img_data["img_path"]; ?>" class="card-img-top img-thumbnail mt-2" style="height: 180px;" />
                                    <div class="card-body ms-0 m-0 text-center">
                                        <h5 class="card-title fw-bold fs-6"><?php echo $product_data["title"]; ?></h5>
                                        <span class="badge rounded-pill text-bg-info">New</span><br />
                                        <span class="card-text text-primary">Rs. <?php echo $product_data["price"]; ?> .00</span><br />

                                        <?php
                                        if ($product_data["qty"] > 0) {

                                        ?>
                                            <span class="card-text text-warning fw-bold">In Stock</span><br />
                                            <span class="card-text text-success fw-bold"><?php echo $product_data["qty"]; ?> Items Available</span><br /><br />
                                            <a href='<?php echo "singleProductView.php?id=" . ($product_data["id"]); ?>' class="col-12 btn btn-outline-dark  text-success ">
                                                Buy Now
                                            </a>
                                            <button class="col-5 btn btn-dark mt-2  m-auto ">
                                                <i class="bi bi-cart-plus-fill text-white fs-8 " onclick="addToCart(<?php echo $product_data['id']; ?>);"></i>
                                            </button>
                                        <?php

                                        } else {
                                        ?>
                                            <span class="card-text text-danger fw-bold">Out Of Stock</span><br />
                                            <span class="card-text text-danger fw-bold">00 Items Available</span><br /><br />
                                            <a href='#' class="col-12 btn btn-success disabled">
                                                Buy Now
                                            </a>
                                            <button class="col-4 btn btn-dark mt-2 disabled">
                                                <i class="bi bi-cart-plus-fill text-white fs-5"></i>
                                            </button>
                                            <?php
                                        }

                                        if (isset($_SESSION["u"])) {

                                            $watchlist_rs = Database::search("SELECT * FROM `watchlist` WHERE `user_email`='" . $_SESSION["u"]["email"] . "' 
                                                            AND `product_id`='" . $product_data["id"] . "'");
                                            $watchlist_num = $watchlist_rs->num_rows;

                                            if ($watchlist_num == 1) {
                                            ?>
                                                <button class="col-4  btn btn-outline-light border border-primary " onclick='addToWatchlist(<?php echo $product_data["id"]; ?>);'>
                                                    watch list<i class="bi bi-heart-fill text-danger fs-5" id="heart<?php echo $product_data["id"]; ?>"></i>
                                                </button>
                                            <?php
                                            } else {
                                            ?>
                                                <button class="col-5 btn btn-outline-light mt-2 border border-dark m-auto  ms-4" onclick='addToWatchlist(<?php echo $product_data["id"]; ?>);'>
                                                    <i class="bi bi-heart-fill text-dark fs-8" id="heart<?php echo $product_data["id"]; ?>"></i>
                                                </button>
                                        <?php
                                            }
                                        }


                                        ?>



                                    </div>
                                </div>

                            <?php
                            }

                            ?>



                        </div>
                    </div>


                    <!-- <> -->

                    <!-- <> -->
                </div>
            </div>

        </div>

        <div class="col-12  mt-3 mb-3 bg-white">
            <div class="row" id="sort">



                <div class="offset-2 offset-lg-3 col-8 col-lg-6 text-center mb-3">
                    <nav aria-label="Page navigation example">
                        <ul class="pagination pagination-lg justify-content-center">
                            <li class="page-item">
                                <a class="page-link" href="
                                                <?php if ($pageno <= 1) {
                                                    echo ("#");
                                                } else {
                                                    echo "?page=" . ($pageno - 1);
                                                } ?>
                                                " aria-label="Previous">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>

                            <?php
                            for ($x = 1; $x <= $number_of_pages; $x++) {
                                if ($x == $pageno) {
                            ?>
                                    <li class="page-item active">
                                        <a class="page-link" href="<?php echo "?page=" . ($x); ?>"><?php echo $x; ?></a>
                                    </li>
                                <?php
                                } else {
                                ?>
                                    <li class="page-item">
                                        <a class="page-link" href="<?php echo "?page=" . ($x); ?>"><?php echo $x; ?></a>
                                    </li>
                            <?php
                                }
                            }
                            ?>

                            <li class="page-item">
                                <a class="page-link" href="
                                                <?php if ($pageno >= $number_of_pages) {
                                                    echo ("#");
                                                } else {
                                                    echo "?page=" . ($pageno + 1);
                                                } ?>
                                                " aria-label="Next">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>

            </div>
        </div>
    </div>

    <br />
    <?php
    include "footer.php";
    ?>


<script>
    var loader = document.getElementById("preloder");

    window.addEventListener("load", function(){
        loader.style.display = "none";
    })
</script>

    <script src="script.js"></script>
</body>

</html>