<!DOCTYPE html>

<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="style.css" />
    <link rel="icon" href="resourses/logo.png" />
    
    <link rel="stylesheet" href="font/font-awesome-4.7.0/css/font-awesome.min.css"/>

</head>

<body>

    <div class="col-12">
        <div class="row mt-1 mb-1">

            <div class=" col-6 col-md-5   align-content-between mt-2">
                  
                        <a href="home.php" class="text-dark  "> <img src="resourses/homeicon.png" style="height: 30px;" class="mb-1" alt=""></a>


             

                <?php
                session_start();

                if (isset($_SESSION["u"])) {
                    $data = $_SESSION["u"];
                ?>
                    <span class="text-lg-start text-success"><b>Hi </b><?php echo $data["fname"]; ?></span> |
                    <span class="text-lg-start fw-bold signout" onclick="signout();">Signout</span> 
                <?php

                } else {
                ?>
                    <a href="index.php" class="text-decoration-none fw-bold">Sign In or Register</a> |
                <?php
                }

                ?>

                

            </div>

            <div class="col-6 col-md-7   align-self-end" style="text-align: center;">
                <div class="row ">

                  

                    <div class="col-7 offset-1 col-md-2 offset-md-7 dropdown">
                        <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            More...
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="userProfile.php">My Profile</a></li>
                            
                         
                            <li><a class="dropdown-item" href="watchlist.php">Watchlist</a></li>
                            <li><a class="dropdown-item" href="orders.php">My orders</a></li>
                            <li><a class="dropdown-item" href="#">Notifications</a></li>
                        
                        </ul>
                    </div>
                    <div class="col-1 offset-md-1 mt-2 mt-md-0 cart-icon" onclick="window.location='cart.php';"></div>
                    <div class="col-1   dropdown">
                        <button class="btn btn-light dropdown-toggle help-icon" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            
                        </button>
                        <ul class="dropdown-menu">
                          
                         
                            <li><a class="dropdown-item" href="#">How to Order</a></li>
                            <li><a class="dropdown-item" href="#">About Shipping</a></li>
                            <li><a class="dropdown-item" href="#">About Payment Methods</a></li>
                            <li><a class="dropdown-item"  href="https://wa.me/+94762629336?text=Hello%20there...%21%20I%20have%20a%20question%20about%20your%20clothing%20collection">Chat with WhatsApp  <i class="fa fa-whatsapp fs-20" aria-hidden="true"></i></a></li>
                        </ul>
                    </div>


                </div>
            </div>
            


        </div>
    </div>


    <script src="script.js"></script>
    <script src="bootstrap.bundle.js"></script>
    <script src="bootstrap.js"></script>
</body>

</html>