<?php  
include "connection.php";

if(isset($_GET["id"])){
    $cat_id = $_GET["id"];
    
    Database::iud("DELETE FROM `category` WHERE  `cat_id`='".$cat_id."';");
    echo("Success");


}else{
    echo("some thing went wrong.... Please Try Again Later...");
}



?>