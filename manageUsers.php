<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users | Addmin Panel | Luminaz</title>
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resourses/logo.png" />
</head>
<body style="background-image:url('resourses/adbag.jpg');background-repeat: no-repeat; background-size: cover;">
<div class="preloder" id="preloder"></div>

<div class="container-fluid">
        <div class="row">

            <div class="col-12 bg-light text-center">
                <label class="form-label text-primary fw-bold fs-1">Manage All Users</label>
            </div>

            
            <div class="col-12 mt-3 ">
                <div class="row d-flex  justify-content-center align-items-center ">
                    <div class="col-3">
                        <input type="text" class="form-control col-12 " style="border-radius: 2px;"/>
                    </div>
                    <div class="col-5 col-md-2 ">
                        <button class="btn btn-dark col-12 " style="border-radius: 2px;">Search User</button>
                    </div>
                    
                </div>
            </div>

            <div class="col-12 mt-3 mb-3">
                <div class="row">

                    <div class="col-2 d-none d-lg-block bg-light py-2">
                        <span class="fs-4 fw-bold">Profile Image</span>
                    </div>
                    <div class="col-3 col-lg-2  py-2 bg-light">
                        <span class="fs-4 fw-bold ">Name</span>
                    </div>
                    <div class="col-3 col-lg-2 d-lg-block bg-light py-2">
                        <span class="fs-4 fw-bold">Email</span>
                    </div>
                    <div class="col-2 d-none d-lg-block py-2 bg-light">
                        <span class="fs-4 fw-bold ">Mobile</span>
                    </div>
                    <div class="col-2 d-none d-lg-block bg-light py-2">
                        <span class="fs-4 fw-bold">Registered Date</span>
                    </div>

                </div>
            </div>

            <?php
            include "connection.php";

            $query = "SELECT * FROM `user`";
            $pageno;

            if (isset($_GET["page"])) {
                $pageno = $_GET["page"];
            } else {
                $pageno = 1;
            }

            $user_rs = Database::search($query);
            $user_num = $user_rs->num_rows;

            $results_per_page = 20;
            $number_of_pages = ceil($user_num / $results_per_page);

            $page_results = ($pageno - 1) * $results_per_page; // 0 , 20 , 40
            $selected_rs = Database::search($query . " LIMIT " . $results_per_page . " OFFSET " . $page_results . "");

            $selected_num = $selected_rs->num_rows;

            for ($x = 0; $x < $selected_num; $x++) {
                $selected_data = $selected_rs->fetch_assoc();
            ?>

                <div class="col-12 mt-3 mb-3">
                    <div class="row">
                        <div class="col-2 d-none d-lg-block bg-light py-2">
                            <?php
                            $image_rs = Database::search("SELECT * FROM `profile_img` WHERE `user_email`='" . $selected_data["email"] . "'");
                            $image_num = $image_rs->num_rows;

                            if ($image_num == 0) {
                            ?>
                                <img src="resourses/user.png" style="height: 40px;margin-left: 80px;" />
                            <?php
                            } else {
                                $image_data = $image_rs->fetch_assoc();
                            ?>
                                <img src="<?php echo $image_data["path"]; ?>" style="height: 40px;margin-left: 80px;" />
                            <?php
                            }
                            ?>

                        </div>
                        <div class="col-3 col-lg-2  py-2 bg-light"  >
                            <span class="fs-5 fw-bold "><?php echo $selected_data["fname"];echo " "; echo $selected_data["lname"]  ?></span>
                        </div>
                        <div class="col-3 col-lg-2 d-lg-block bg-light py-2 overflow-x-auto"  onclick="viewProductModal('<?php echo $selected_data['email']; ?>');">
                            <span class="fs-8 fw-bold "><?php echo $selected_data["email"]; ?></span>
                        </div>
                        <div class="col-2 d-none d-lg-block py-2 bg-light">
                            <span class="fs-4 fw-bold "><?php echo $selected_data["mobile"]; ?></span>
                        </div>
                        <div class="col-2 d-none d-lg-block bg-light py-2">
                            <span class="fs-5 fw-bold"><?php echo $selected_data["joined_date"]; ?></span>
                        </div>
                        <div class="col-1  py-2  me-5 me-md-0    d-grid ">
                            <button class="btn btn-outline-dark "style="border-radius: 2px;">Update</button>
                        </div>
                        <div class="col-3 col-lg-1    py-2 ">
                            <?php

                            if ($selected_data["status_status_id"] == 1) {
                            ?>
                                <button id="pb<?php echo $selected_data['id']; ?>"style="border-radius: 2px;" onclick="blockProduct('<?php echo $selected_data['id']; ?>');" class="btn btn-danger ">Block</button>
                            <?php
                            } else {
                            ?>
                                <button id="pb<?php echo $selected_data['id']; ?>"style="border-radius: 2px;" onclick="blockProduct('<?php echo $selected_data['id']; ?>');" class="btn btn-success">Unblock</button>
                            <?php
                            }
                            ?>


                        </div>
                    </div>
                </div>

                <!-- modal 01 -->
                <div class="modal" tabindex="-1" id="viewProductModal<?php echo $selected_data['email']; ?>">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title fw-bold text-success"><?php echo $selected_data['fname']; echo " "; echo $selected_data["lname"]; ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"style="border-radius: 2px;"></button>
                            </div>
                            <div class="modal-body">
                                <div class="offset-4 col-4">
                                    <?php
                                    $image_rs1 = Database::search("SELECT * FROM `profile_img` WHERE `user_email`='" . $selected_data["email"] . "'");
                                    $image_num1 = $image_rs1->num_rows;
                                    if ($image_num1 == 0) {
                                    ?>
                                        <img src="resourses/user.png" class="img-fluid" style="height: 150px;" />
                                    <?php
                                    } else {
                                        $image_data1 = $image_rs1->fetch_assoc();
                                    ?>
                                        <img src="<?php echo $image_data1["path"]; ?>" class="img-fluid" style="height: 150px;" />
                                    <?php
                                    }
                                    ?>

                                </div>
                                <div class="col-12">
                                    <span class="fs-5 fw-bold">Mobile :</span>&nbsp;
                                    <span class="fs-5"> <?php echo $selected_data['mobile']; ?> </span><br />
                                    <span class="fs-5 fw-bold">Email :</span>&nbsp;
                                    <span class="fs-5"><?php echo $selected_data['email']; ?></span><br />
                                    <span class="fs-5 fw-bold">Gender :</span>&nbsp;
                                    <?php
                                    $gender_rs = Database::search("SELECT * FROM `gender` WHERE `gender_id`='" . $selected_data['gender_gender_id'] . "'");
                                    $gender_data = $gender_rs->fetch_assoc();
                                    ?>
                                    <span class="fs-5"><?php echo $gender_data["gender_name"] ?></span><br />
                                    <span class="fs-5 fw-bold">Joined Date :</span>&nbsp;
                                    <span class="fs-5"><?php echo $selected_data['joined_date']; ?></span><br />
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- modal 01 -->

            <?php
            }

            ?>

            <!--  -->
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
            <!--  -->

            
         
          

        </div>
    </div>

    <script>
    var loader = document.getElementById("preloder");

    window.addEventListener("load", function(){
        loader.style.display = "none";
    })
</script>
    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
    
</body>
</html>