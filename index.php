<?php
  require('connect.php');

 
session_start();
//Si lutilisateur est connecte, on le deconecte
 

if(isset($_POST['submit'])){
$username = $_POST['username'];
$password = $_POST['password'];
$Status = 1;

$NiveauSecurite = '2';

//pour session start taper:

//fin pour session start taper:

$query = mysqli_query($con,"SELECT * FROM utilisateur join categorie on categorie.id_categorie=utilisateur.categorie WHERE username='".$username."' AND password='".$password."' AND utilisateur.statut='".$Status."'");
if(mysqli_num_rows($query)>0){

  $_SESSION["username"]=$username;
  $row = mysqli_fetch_assoc($query);
  $_SESSION['categorie'] = $row['categorie'];
  $_SESSION['id_utilisateur'] = $row['id_utilisateur'];
  $_SESSION['nom'] = $row['nom'];
  $_SESSION['descr_categorie'] = $row['descr_categorie'];
    
    echo '<script>alert("Connexion avec succès.");window.location.assign("dashbord.php");</script>';
    
}
else{
  echo '<script>alert("Nom d\'utilisateur ou Mot de passe incorrect!!");window.location.assign("index.php");</script>';
}
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="shortcut icon" href="assets/images/favicon.svg" type="image/x-icon" />
    <title>Connexion</title>

    <!-- ========== All CSS files linkup ========= -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/lineicons.css" />
    <link rel="stylesheet" href="assets/css/materialdesignicons.min.css" />
    <link rel="stylesheet" href="assets/css/fullcalendar.css" />
    <link rel="stylesheet" href="assets/css/main.css" />
  </head>
  <body>
    <!-- ======== Preloader =========== -->
    <div id="preloader">
      <div class="spinner"></div>
    </div>
    <!-- ======== Preloader =========== -->

    <!-- ======== main-wrapper start =========== -->
    <main style="margin-left: 30%;" class="main-wrapper">

      <!-- ========== signin-section start ========== -->
      <section class="signin-section">
        <div class="container-fluid">

          <div class="row ">
            
            <!-- end col -->
            <div class="col-lg-8">
              <div class="signin-wrapper">
                <div class="form-wrapper">
                  <center><h1>Connexion</h1></center>
                  <div class="navbar-logo"class="col-md-1" >
                      <center><img style="height:200px" src="assets/images/logopharma.jpg" alt="logo" class="img-fluid">
                      <h2><font color="red">H.P.N.B</font></h2></center>
                  </div>
                  <form method="POST" action="">
                    <div class="row">
                      <div class="col-12">
                        <div class="input-style-1">
                          <label>Nom de l'utilisateur</label>
                          <input type="text" name="username" placeholder="Nom de l'utilisateur" />
                        </div>
                      </div>
                      <!-- end col -->
                      <div class="col-12">
                        <div class="input-style-1">
                          <label>Mot de passe</label>
                          <input type="password" name="password" placeholder="Mot de passe" />
                        </div>
                      </div>
                      <!-- end col -->
                      <div class="col-12">
                        <div class="button-group d-flex justify-content-center flex-wrap">
                          <button name="submit" class="main-btn primary-btn btn-hover w-100 text-center">
                            Connexion
                          </button>
                        </div>
                      </div>
                    </div>
                    <!-- end row -->
                  </form>
                </div>
              </div>
            </div>
            <!-- end col -->
          </div>
          <!-- end row -->
        </div>
      </section>
      <!-- ========== signin-section end ========== -->
    </main>
    <!-- ======== main-wrapper end =========== -->

    <!-- ========= All Javascript files linkup ======== -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/Chart.min.js"></script>
    <script src="assets/js/dynamic-pie-chart.js"></script>
    <script src="assets/js/moment.min.js"></script>
    <script src="assets/js/fullcalendar.js"></script>
    <script src="assets/js/jvectormap.min.js"></script>
    <script src="assets/js/world-merc.js"></script>
    <script src="assets/js/polyfill.js"></script>
    <script src="assets/js/main.js"></script>
  </body>
</html>
