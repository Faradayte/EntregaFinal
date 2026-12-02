<?php
session_start();
require_once 'conexion.php';

if (isset($_SESSION['idUsuario'])) {
    header("Location: index.php");
    exit();
}

$mensaje = "";
$registroCorrecto = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $contrasenia = $_POST['contrasenia'] ?? '';
    $fechaNacimiento = $_POST['fechaNacimiento'] ?? '';
    $numTarjeta = trim($_POST['numTarjeta'] ?? '');
    $direccionPostal = trim($_POST['direccionPostal'] ?? '');

    if ($nombre === '' || $correo === '' || $contrasenia === '' || $fechaNacimiento === '' || $numTarjeta === '' || $direccionPostal === '') {
        $mensaje = "All fields are required.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "Please enter a valid email address.";
    } elseif (strlen($contrasenia) < 6) {
        $mensaje = "Your password must contain at least 6 characters.";
    } else {
        $check = mysqli_prepare($con, "SELECT id FROM Usuarios WHERE Correo = ?");
        mysqli_stmt_bind_param($check, "s", $correo);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $mensaje = "This email address is already registered.";
        } else {
            $passwordHash = password_hash($contrasenia, PASSWORD_DEFAULT);
            $insert = mysqli_prepare($con, "INSERT INTO Usuarios (Nombre, Correo, Contrasenia, FechaNacimiento, NumTarjeta, DireccionPostal) VALUES (?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($insert, "ssssss", $nombre, $correo, $passwordHash, $fechaNacimiento, $numTarjeta, $direccionPostal);

            if (mysqli_stmt_execute($insert)) {
                $mensaje = "Your account has been created successfully. You can now log in.";
                $registroCorrecto = true;
            } else {
                $mensaje = "We could not create your account. Please try again.";
            }
            mysqli_stmt_close($insert);
        }
        mysqli_stmt_close($check);
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Create Account | Shopkeeper Spells Store</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="manifest" href="site.webmanifest">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">

    <!-- CSS here -->
        <link rel="stylesheet" href="assets/css/bootstrap.min.css">
        <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
        <link rel="stylesheet" href="assets/css/flaticon.css">
        <link rel="stylesheet" href="assets/css/slicknav.css">
        <link rel="stylesheet" href="assets/css/animate.min.css">
        <link rel="stylesheet" href="assets/css/magnific-popup.css">
        <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
        <link rel="stylesheet" href="assets/css/themify-icons.css">
        <link rel="stylesheet" href="assets/css/slick.css">
        <link rel="stylesheet" href="assets/css/nice-select.css">
        <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    
    <header>
        <!-- Header Start -->
       <div class="header-area">
            <div class="main-header ">
                <div class="header-top top-bg d-none d-lg-block">
                   <div class="container-fluid">
                       <div class="col-xl-12">
                            <div class="row d-flex justify-content-between align-items-center">
                                <div class="header-info-left d-flex">
                                    <div class="flag">
                                        <img src="assets/img/icon/header_icon.png" alt="">
                                    </div>
                                    <div class="select-this">
                                        <form action="#">
                                            <div class="select-itms">
                                                <select name="select" id="select1">
                                                    <option value="">USA</option>
                                                    <option value="">SPN</option>
                                                    <option value="">CDA</option>
                                                    <option value="">USD</option>
                                                </select>
                                            </div>
                                        </form>
                                    </div>
                                    <ul class="contact-now">     
                                        <li>+777 2345 7886</li>
                                    </ul>
                                </div>
                                <div class="header-info-right">
                                   <ul>                                          
                                       <li><a href="login.php">My Account</a></li>
                                       <li><a href="product_list.php">Wish List  </a></li>
                                       <li><a href="cart.php">Shopping</a></li>
                                       <li><a href="cart.php">Cart</a></li>
                                       <li><a href="cart.php">Checkout</a></li>
                                   </ul>
                                </div>
                            </div>
                       </div>
                   </div>
                </div>
               <div class="header-bottom  header-sticky">
                    <div class="container-fluid">
                        <div class="row align-items-center">
                            <!-- Logo -->
                            <div class="col-xl-1 col-lg-1 col-md-1 col-sm-3">
                                <div class="logo">
                                  <a href="index.php"><span class="brand-logo">Shopkeeper Spells Store</span></a>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-8 col-md-7 col-sm-5">
                                <!-- Main-menu -->
                                <div class="main-menu f-right d-none d-lg-block">
                                    <nav>
  <ul id="navigation">
    <li><a href="index.php">Home</a></li>
    <li><a href="Catagori.php">Categories</a></li>
    <li><a href="product_list.php">Products</a></li>
    <li><a href="about.html">About</a></li>
    <li><a href="contact.html">Contact</a></li>
  </ul>
</nav>
                                </div>
                            </div> 
                            <div class="col-xl-5 col-lg-3 col-md-3 col-sm-3 fix-card">
                                <ul class="header-right f-right d-none d-lg-block d-flex justify-content-between">
                                    <li class="d-none d-xl-block">
                                        <div class="form-box f-right ">
                                            <input type="text" name="Search" placeholder="Search spells">
                                            <div class="search-icon">
                                                <i class="fas fa-search special-tag"></i>
                                            </div>
                                        </div>
                                     </li>
                                    <li class=" d-none d-xl-block">
                                        <div class="favorit-items">
                                            <i class="far fa-heart"></i>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="shopping-card">
                                            <a href="cart.php"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                    </li>
                                   <li class="d-none d-lg-block"> <?php if (isset($_SESSION['idUsuario'])) { ?>
                                        <a href="profile.php" class="btn header-btn"><?php echo htmlspecialchars($_SESSION['nombreUsuario']); ?></a>
                                        <a href="cerrar_sesion.php" class="btn header-btn">Log Out</a>
                                   <?php } else { ?>
                                        <a href="login.php" class="btn header-btn">Log In</a>
                                   <?php } ?></li>
                                </ul>
                            </div>
                            <!-- Mobile Menu -->
                            <div class="col-12">
                                <div class="mobile_menu d-block d-lg-none"></div>
                            </div>
                        </div>
                    </div>
               </div>
            </div>
       </div>
        <!-- Header End -->
    </header>

    <!-- slider Area Start-->
    <div class="slider-area ">
        <!-- Mobile Menu -->
        <div class="single-slider slider-height2 d-flex align-items-center" style="background-image: none; background-color: #f4f0e8;">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="hero-cap text-center">
                            <h2 style="color: #333;">Create Account</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- slider Area End-->

    <!--================login_part Area =================-->
    <section class="login_part section_padding ">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-6">
                    <div class="login_part_text text-center">
                        <div class="login_part_text_iner">
                            <h2>Already Have an Account?</h2>
                            <p>Log in to access your account and continue shopping.</p>
                            <a href="login.php" class="btn_3">Log In</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="login_part_form">
                        <div class="login_part_form_iner">
                            <h3>Create Your Account</h3>
                            <?php if ($mensaje !== "") { ?>
                                <div class="alert <?php echo $registroCorrecto ? 'alert-success' : 'alert-danger'; ?>" role="alert">
                                    <?php echo htmlspecialchars($mensaje); ?>
                                    <?php if ($registroCorrecto) { ?> <a href="login.php">Log in here</a>.<?php } ?>
                                </div>
                            <?php } ?>
                            <form class="row contact_form" action="registro.php" method="post">
                                <div class="col-md-12 form-group p_star">
                                    <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Full Name" required>
                                </div>
                                <div class="col-md-12 form-group p_star">
                                    <input type="email" class="form-control" id="correo" name="correo" placeholder="Email Address" required>
                                </div>
                                <div class="col-md-12 form-group p_star">
                                    <input type="password" class="form-control" id="contrasenia" name="contrasenia" placeholder="Password (at least 6 characters)" minlength="6" required>
                                </div>
                                <div class="col-md-12 form-group p_star">
                                    <label for="fechaNacimiento">Date of Birth</label>
                                    <input type="date" class="form-control" id="fechaNacimiento" name="fechaNacimiento" required>
                                </div>
                                <div class="col-md-12 form-group p_star">
                                    <input type="text" class="form-control" id="numTarjeta" name="numTarjeta" placeholder="Card Number" required>
                                </div>
                                <div class="col-md-12 form-group p_star">
                                    <input type="text" class="form-control" id="direccionPostal" name="direccionPostal" placeholder="Mailing Address" required>
                                </div>
                                <div class="col-md-12 form-group">
                                    <button type="submit" class="btn_3">Create Account</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--================login_part end =================-->
<!-- JS here -->

    <!-- All JS Custom Plugins Link Here here -->
    <script src="./assets/js/vendor/modernizr-3.5.0.min.js"></script>
    
    <!-- Jquery, Popper, Bootstrap -->
    <script src="./assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="./assets/js/popper.min.js"></script>
    <script src="./assets/js/bootstrap.min.js"></script>
    <!-- Jquery Mobile Menu -->
    <script src="./assets/js/jquery.slicknav.min.js"></script>

    <!-- Jquery Slick , Owl-Carousel Plugins -->
    <script src="./assets/js/owl.carousel.min.js"></script>
    <script src="./assets/js/slick.min.js"></script>

    <!-- One Page, Animated-HeadLin -->
    <script src="./assets/js/wow.min.js"></script>
    <script src="./assets/js/animated.headline.js"></script>
    
    <!-- Scrollup, nice-select, sticky -->
    <script src="./assets/js/jquery.scrollUp.min.js"></script>
    <script src="./assets/js/jquery.nice-select.min.js"></script>
    <script src="./assets/js/jquery.sticky.js"></script>
    <script src="./assets/js/jquery.magnific-popup.js"></script>

    <!-- contact js -->
    <script src="./assets/js/contact.js"></script>
    <script src="./assets/js/jquery.form.js"></script>
    <script src="./assets/js/jquery.validate.min.js"></script>
    <script src="./assets/js/mail-script.js"></script>
    <script src="./assets/js/jquery.ajaxchimp.min.js"></script>
    
    <!-- Jquery Plugins, main Jquery -->	
    <script src="./assets/js/plugins.js"></script>
    <script src="./assets/js/main.js"></script>

</body>
    
</html>