<?php 
include "connection.php";

if(isset($_GET["id"])){
    $inv_id = $_GET["id"];
    
    Database::iud("DELETE FROM `invoice` WHERE  `invoice_id`='".$inv_id."';");
    echo("Success");


}else{
    echo("some thing went wrong.... Please Try Again Later...");
}

?>