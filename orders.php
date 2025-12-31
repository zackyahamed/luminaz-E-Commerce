<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders | LUMINAZ</title>

    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="icon" href="resourses/logo.png" />

</head>

<body>
    <div class="col-12 container-fluid">
        <div class="row">
            <div class="col-12">
                <?php include "header.php";
                include "connection.php" ?>
            </div>
            <hr />
            <?php
            if (isset($_SESSION["u"])) {
                $mail = $_SESSION["u"]["email"];
                $invoice_rs = Database::search("SELECT * FROM `invoice` WHERE `user_email`='" . $mail . "'");
                $invoice_num = $invoice_rs->num_rows;
            }
            ?>
            <div class="col-12">
                <div class="row">
                    <div class="col-2 ">
                        <h2 style="font-weight: bold;">Orders</h2>
                    </div>
                    <div class="col-6 offset-1">
                        <div class="row d-flex justify-content-center align-items-center">
                            <div class="col-10">
                                <input type="text" class=" form-control" style="border-radius: 2px;" placeholder="Search Orders" />
                            </div>
                            <div class="col-2">
                                <button class=" btn btn-outline-primary  " style="border-radius: 2px;">Search</button>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
            <hr class="mt-2" />

            <?php
            if ($invoice_num == 0) {
            ?>
                <div class="col-12 text-center bg-body" style="height: 450px;">
                    <span class="fs-1 fw-bold text-black-50 d-block" style="margin-top: 200px;">
                        You have not purchased any item yet...
                    </span>
                </div>
                <?php

            } else {
                for ($x = 0; $x < $invoice_num; $x++) {
                    $invoice_data = $invoice_rs->fetch_assoc();
                ?>

                    <div class="col-10 offset-1 mt-3 mb-2" style="border: solid; border-width: 1px;border-color: black; height: fit-content; ">
                        <div class="row">
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-md-6 col-4 mt-4">
                                        <h5 style="font-weight: bold;">Completed</h3>
                                    </div>
                                    <div class="col-8 col-md-6 mt-4">
                                        <div class="row">
                                            <p class="col-6">Order Date: <?php echo $invoice_data["date"]; ?></p>
                                            <p class="col-6">Order Id: <?php echo $invoice_data["order_id"]; ?></p>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr />
                            <?php

                            $details_rs = Database::search("SELECT * FROM `product` INNER JOIN `product_img` ON 
                                                        product.id=product_img.product_id INNER JOIN `user` ON product.user_email=user.email 
                                                        WHERE `id`='" . $invoice_data["product_id"] . "'");

                            $product_data = $details_rs->fetch_assoc();

                            ?>
                            <div class="col-2">
                                <img src="<?php echo $product_data["img_path"]; ?>" style="height: 150px; width: 110px;">
                            </div>
                            <div class="col-4 offset-2 offset-md-0">
                                <div class="row">
                                    <span><?php echo $product_data["title"]; ?></span>
                                    <span>X <?php echo $invoice_data["qty"]; ?></span>
                                    <span><?php echo $invoice_data["total"]; ?>.00 LKR (Delevery Fee Included)</span>
                                </div>

                            </div>
                            <div class="col-4 offset-md-2">
                                <div class="row">
                                    <a href='<?php echo "singleProductView.php?id=" . ($product_data["id"]); ?>' class="col-10 btn btn-outline-primary" style="border-radius: 2px;">Buy Again</a>
                                    <a class="col-10 btn btn-outline-dark" style="border-radius: 2px;" onclick="addFeedback(<?php echo $invoice_data['product_id']; ?>);"> <i class="bi bi-info-circle-fill"></i> Feedback</a>
                                    <a class="col-10 btn btn-outline-danger" style="border-radius: 2px;" onclick="removeFromOrders(<?php echo $invoice_data['invoice_id']; ?>);"> <i class="bi bi-trash3-fill"></i> Remove</a>

                                     </div>
                            </div>

                            <!-- model -->
                            <div class="modal" tabindex="-1" id="feedbackmodal<?php echo $invoice_data['product_id']; ?>">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Add New Feedback</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="col-12">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="row">
                                                            <div class="col-3">
                                                                <label class="form-label fw-bold">Type</label>
                                                            </div>
                                                            <div class="col-3">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="type" id="type1" />
                                                                    <label class="form-check-label text-success fw-bold" for="type1">
                                                                        Positive
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            <div class="col-3">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="type" id="type2" checked />
                                                                    <label class="form-check-label text-warning fw-bold" for="type2">
                                                                        Neutral
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            <div class="col-3">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="type" id="type3" />
                                                                    <label class="form-check-label text-danger fw-bold" for="type3">
                                                                        Negative
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="row">
                                                            <div class="col-3">
                                                                <label class="form-label fw-bold">User's Email</label>
                                                            </div>
                                                            <div class="col-9">
                                                                <input type="text" class="form-control" disabled id="mail" value="<?php echo $mail; ?>" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 mt-2">
                                                        <div class="row">
                                                            <div class="col-3">
                                                                <label class="form-label fw-bold">Feedback</label>
                                                            </div>
                                                            <div class="col-9">
                                                                <textarea class="form-control" cols="50" rows="8" id="feed"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="button" class="btn btn-outline-primary" onclick="saveFeedback(<?php echo $invoice_data['product_id']; ?>);">Save Feedback</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- model -->
                        </div>
                    </div>
            <?php
                }
            }

            ?>


        </div>
        
    </div>
    <?php include "footer.php"  ?>
    <script src="script.js"></script>
    <script src="bootstrap.bundle.js"></script>
</body>

</html>