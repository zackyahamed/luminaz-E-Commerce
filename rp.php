<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>reset Password</title>
    <link rel="stylesheet" href="bootstrap.css">
</head>
<body>



<?php
// Check if the email parameter exists in the URL
if(isset($_GET['e'])) {
    // Retrieve the email value from the URL parameter
    $email5 = $_GET['e'];

} else {
    
    echo "Unexpected Error try again Later";
}
?>

 <!-- modal -->
     <div class="form-controll"  id="fpmodl">
                <div class="row d-flex justify-content-center  align-items-center p-5 ">
                    <div class="col-6">
                        <div class="row">
                            <h5 class="col-6">Forgot Password</h5>
                            <input type="hidden" class="form-control" value="<?php echo $email5; ?>" disabled id="email5"/>
                            <button type="button" class="btn-close col-6 offset-5 " data-bs-dismiss="modal" aria-label="Close"></button>
                            
                        </div>
                        <div class="">

                            <div class="row g-3">

                                <div class="col-6">
                                    <label class="form-label">New Password</label>
                                    <div class="input-group mb-3">
                                        <input type="password" class="form-control" id="np"/>
                                        <button id="npb" class="btn btn-outline-secondary" type="button" onclick="showPassword1();">Show</button>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <label class="form-label">Re-type Password</label>
                                    <div class="input-group mb-3">
                                        <input type="password" class="form-control" id="rnp"/>
                                        <button id="rnpb" class="btn btn-outline-secondary" type="button" onclick="showPassword2();">Show</button>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Verification Code</label>
                                    <input type="text" class="form-control" id="vcode"/>
                                </div>

                            </div>

                        </div>
                        <div class="">
                            <a href="index.php" type="button" class="btn btn-secondary" >Close</a>
                            <button type="button" class="btn btn-primary" onclick="resetPassword();">Reset</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- modal -->




<script src="script.js"></script>
<script src="bootstrap.js"></script>
</body>
</html>