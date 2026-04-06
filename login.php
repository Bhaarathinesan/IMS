<?php
require_once("include/connection.php");
?>
<!DOCTYPE html>
<html lang="en" dir="ltr" data-nav-layout="vertical" data-vertical-style="overlay" class="light" data-header-styles="light" data-menu-styles="light" data-toggled="close">
    
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>

        <!-- META DATA -->
		<meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="Author" content="">
        <meta name="Description" content="">
        <meta name="keywords" content="">
        
        <!-- TITLE -->
        <title>Santenobrothers - AUTH</title>

        <!-- FAVICON -->
        <link rel="icon" href="assets/Star-logo-PNG.png" type="image/x-icon">
        <!-- ICONS CSS -->
        <link href="assets/css/icons.css" rel="stylesheet">
        <!-- STYLE CSS -->
        <link rel="stylesheet" href="assets/css/style.css">
        <!-- MAIN JS -->
        <script src="assets/js/authentication-main.js"></script>



	</head>

    <body>

    

        <div class="container">
            <div class="flex justify-center authentication authentication-basic items-center h-full text-defaultsize text-defaulttextcolor">
              <div class="grid grid-cols-12">
                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-4 md:col-span-3 sm:col-span-2"></div>
                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-4 md:col-span-6 sm:col-span-8 col-span-12">
                    <div class="my-[2.5rem] flex justify-center">
                        <a href="index.php">
                            <img src="assets/logo.png" alt="logo" class="desktop-logo">
                            <img src="assets/logo.png" alt="logo" class="desktop-dark">
                        </a>
                    </div>
                    <form  id="AuthenticationForm" class="box">
                        <div class="box-body !p-[3rem]">
                            <p class="h5 font-semibold mb-2 text-center">Sign In</p>
                            <p class="mb-4 text-[#8c9097] dark:text-white/50 opacity-[0.7] font-normal text-center">Welcome back User !</p>
                            <div class="grid grid-cols-12 gap-y-4">
                                <div class="xl:col-span-12 col-span-12">
                                    <label for="signin-username" class="form-label text-default">User Name</label>
                                    <input type="text" class="form-control form-control-lg w-full !rounded-md"id="email" value="<?php if (isset($_COOKIE['username'])) echo $_COOKIE['username'] ?>" name="email-username" placeholder="Enter your email or username" >
                                </div>
                                <div class="xl:col-span-12 col-span-12 mb-2">
                                    <label for="signin-password" class="form-label text-default block">Password
                                      <!-- <a href="resetpassword-basic.html" class="ltr:float-right rtl:float-left text-danger">Forget password ?</a> -->
                                    </label>
                                    <div class="input-group">
                                        <input type="password" class="form-control form-control-lg !rounded-s-md" id="signin-password" value="<?php if (isset($_COOKIE['password'])) echo $_COOKIE['password'] ?>" name="password" placeholder="password">
                                        <button aria-label="button" class="ti-btn ti-btn-light !rounded-s-none !mb-0" type="button" onclick="createpassword('signin-password',this)" id="button-addon2"><i class="ri-eye-off-line align-middle"></i></button>
                                    </div>
                                    <div class="mt-2">
                                        <div class="form-check !ps-0">
                                            <input class="form-check-input"  value="" type="checkbox" <?php if (isset($_COOKIE['password'])) echo "checked"  ?> name="rememberme"  id="defaultCheck1">
                                            <label class="form-check-label text-[#8c9097] dark:text-white/50 font-normal" for="defaultCheck1">
                                                Remember password ?
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="xl:col-span-12 col-span-12 grid mt-2">
                                    <button type="submit" class="ti-btn ti-btn-primary !bg-primary !text-white !font-medium">Sign In</button>
                                </div>
                            </div>
                            
                        </div>
                    </form>
                </div>
                <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-4 md:col-span-3 sm:col-span-2"></div>
              </div>
            </div>
        </div>
        


        
        <!-- SCRIPTS -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <!-- Show Password JS -->
        <script src="assets/js/show-password.js"></script>
        <script src="assets/main.js"></script>

        <!-- END SCRIPTS -->

	</body>


</html>

