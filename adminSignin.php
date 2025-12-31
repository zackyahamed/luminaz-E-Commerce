<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | LUMINAZ</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" />
    <link rel="icon" href="resourses/logo.png" />


</head>

<body>
<div class="preloder" id="preloader"></div>

   
 
        <div class="text-center container-fluid ">
   
     <div class="p-5 bg-image" style="
        background-image: url('resourses/bag.jpg');
        height: 400px;
        ">
        <div class="row d-flex  justify-content-center align-items-center ">
            <div class="logo   "></div>
        
                <h1 style="font-family: 'Times New Roman'; color: white;" class="mt-3 ">L U M I N A Z Fashion House</h1>
            
        </div>
        </div>
       

        <div class="card mx-4 mx-md-5 shadow-5-strong" style="
        margin-top: -170px;
        background: hsla(0, 0%, 100%, 0.8);
        backdrop-filter: blur(30px);
        ">
            <div class="card-body py-5 px-md-5">

                <div class="row d-flex justify-content-center">
                    <div class="col-lg-8">
                        <h2 class="fw-bold mb-5">Sign In as Admin</h2>
                        <form>
                       
                            <div class="form-outline mb-4 col-12 ">
                                <input type="email" placeholder="ex : john@gmail.com" id="e"  class="form-control" />
                                <label class="form-label" for="form3Example3">Email address</label>
                            </div>



                           
                            <div class="col-12">
                                <div class="row d-flex justify-content-center align-items-center ">
                                    <button type="submit" class="btn btn-primary btn-block  me-0 me-md-3  col-12 col-md-5" style="border-radius: 2px;" onclick="adminVerification();">
                                        Send Verification Code
                                    </button>
                                    <button type="submit" class="btn btn-outline-primary  btn-block mt-2 mt-md-0 col-12 col-md-5" style="border-radius: 2px;" onclick="backtosignin();">
                                        Back To Coustomer Login
                                    </button>

                                </div>
                            </div>


                        </form>
                    </div>
                </div>
            </div>
            <!-- sd -->
            <div class="modal" tabindex="-1" id="adminVerificationModal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Admin Verification</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <label class="form-label">Enter Your Verification Code</label>
                            <input type="text" class="form-control" id="vcode">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" onclick="verify();">Verify</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
       
    
 
        <script>
    var loader = document.getElementById("preloader");

    window.addEventListener("load", function(){
        loader.style.display = "none";
    })
</script>
<script src="script.js"></script>
<script src="bootstrap.bundle.js"></script>

</body>

</html>