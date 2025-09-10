<?php include 'connect.php' ;
// if ($_GET['modif']) {
//   $allusers=mysqli_query($con,'SELECT * FROM client WHERE id_client='.$_GET['modif'].'');
//   $user=mysqli_fetch_array($allusers);
// }
  
   
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="shortcut icon" href="assets/images/favicon.svg" type="image/x-icon" />
  <title>Facturation</title>

  <!-- ========== All CSS files linkup ========= -->
  <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="assets/css/lineicons.css" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="assets/css/materialdesignicons.min.css" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="assets/css/fullcalendar.css" />
  <link rel="stylesheet" href="assets/css/fullcalendar.css" />
  <link rel="stylesheet" href="assets/css/main.css" />
  <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="assets/css/jquery.dataTables.min.css">
  <script src="assets/js/jquery-3.7.1.min.js"></script>
</head>
<body>
  <!-- ======== Preloader =========== -->
  <div id="preloader">
    <div class="spinner"></div>
  </div>

<!-- debut page contenant le menu -->
  <?php include 'menu.php'; ?>
<!-- fin page contenant le menu -->

<!-- ======== main-wrapper start =========== -->
<main class="main-wrapper">

  <!-- debut page contenant le header -->
  <?php include 'header.php'; ?>
  <!-- fin page contenant le header-->

<!-- ========== section start ========== -->
<section class="section">
  <div class="container-fluid">
    <!-- ========== title-wrapper start ========== -->
    <div class="title-wrapper pt-30">
      <div class="row align-items-center">
        <div class="col-md-6">
          <div class="title">
            <h2>Facturation du client</h2>
          </div>
        </div>
      </div>
      <!-- end row -->
    </div>


    <!-- End Row -->
    <div class="row">
       <!-- Bouton pour ouvrir le modal -->
      <div class="col-md-11">
        <!-- <a href="Gestion_client.php" style="float: right;" class="btn btn-primary">Nouveau</a> -->
      </div>
    </div><hr>
            <div class="row col-md-12">
              <div class="col-md-6">
                <label>Client</label>
                <select name="id_client" id="id_client" class="form-control" required select2>
                  <option value="">--Sélétionner--</option>
                  <?php
                  $allusers=mysqli_query($con,'SELECT * FROM client');
                  while($user=mysqli_fetch_array($allusers)){?>
                    <option value="<?=$user['id_client']?>"><?=$user['nom'].' '.$user['prenom']?></option>
                  <?php }
                  ?>
                  
                </select>
                <span id="error_id_client" style="color:red;"></span>
              </div>
              
            <div class="col-md-6">
              <br>
              <button name="" class="btn btn-primary" onclick="save()">Facturer</button>
            </div>
                             
          </div>
        </div>
      </div>
    </div>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha2/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
</div>
  <!-- end container -->
</section>
<!-- ========== section end ========== -->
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
<script>
  function save() 
  {
    var id_client=document.getElementById('id_client').value;
    document.getElementById('error_id_client').textContent="";
    var stat=1;
    if (id_client=='')
    {          
      document.getElementById('error_id_client').textContent="Ce champ est obligatoire";
      stat=2;
    }
    
    if (stat == 1) 
    {
      var url = "facture.php?action=" + id_client; // URL de la requête Ajax
      window.location.href = url;
    }
    
  }  
</script>