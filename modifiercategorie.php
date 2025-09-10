<?php
include 'connect.php' ;
if (isset($_GET['modif'])) 
{
$getUser=mysqli_query($con,"SELECT * FROM categorie where id_categorie='".$_GET['modif']."'");
$user=mysqli_fetch_array($getUser);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="shortcut icon" href="assets/images/favicon.svg" type="image/x-icon" />
  <title>Gestion categorie</title>

  <!-- ========== All CSS files linkup ========= -->
  <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="assets/css/lineicons.css" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="assets/css/materialdesignicons.min.css" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="assets/css/fullcalendar.css" />
  <link rel="stylesheet" href="assets/css/fullcalendar.css" />
  <link rel="stylesheet" href="assets/css/main.css" />
  <!-- <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css"> -->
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
            <h2>Modification de la catégorie</h2>
          </div>
        </div>
      </div>
      <!-- end row -->
    </div>


    <!-- End Row -->
    <div class="row">
       <!-- Bouton pour ouvrir le modal -->
      <div class="col-md-11">
        <a href="Gestion_categorie.php" id="" style="float: right;" class="btn btn-primary">Liste</a>
      </div>
    </div><hr>
    <div class="row">
      <div class="col-md-12">
            <div class="row col-md-12">
              <input type="hidden" name="id_categorie" id="id_categorie" value="<?=$user['id_categorie']?>">
              <div class="col-md-6">
                <label>Description</label>
                <input type="text" name="descr_categorie" value="<?=$user['descr_categorie']?>" id="descr_categorie" class="form-control">
                <span id="error_descr_categorie" style="color:red;"></span>
              </div>
              <div class="col-md-6">
                <label>Statut</label>
                <select name="Statut" id="Statut" class="form-control">
                  <?php if($user['Statut']==1){?>
                  <option value="1" selected>Activer</option>
                  <option value="0">Désactiver</option>
                  <?php } ?>
                  <?php if($user['Statut']==0){?>
                  <option value="1" >Activer</option>
                  <option value="0" selected>Désactiver</option>
                  <?php } ?>
                </select>
                <span id="error_Statut" style="color:red;"></span>
              </div>
             
            
</div><div class="col-md-12" >
            <a style="float:left;" type="button" class="btn btn-primary" onclick="save()">Modifier</a>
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


<script>
    function save() 
    {
      var descr_categorie=document.getElementById('descr_categorie').value;
      var Statut=document.getElementById('Statut').value;
      var id_categorie=document.getElementById('id_categorie').value;
      
      document.getElementById('error_descr_categorie').textContent="";
      document.getElementById('error_Statut').textContent="";
      var stat=1;
      if (descr_categorie=='')
      {          
        document.getElementById('error_descr_categorie').textContent="Ce champ est obligatoire";
        stat=2;
      }
      if (Statut=='')
      {          
        document.getElementById('error_Statut').textContent="Ce champ est obligatoire";
        stat=2;
      }
      
      //alert(stat)
      if (stat == 1) 
      {
        $.ajax(
        {
          url : "insertion.php?action=modifiercategorie",
          type : "POST",
          dataType: "JSON",
          cache:false,
          data:
          {
            descr_categorie:descr_categorie,
            Statut:Statut,
            id_categorie:id_categorie
          },
          success:function(data)
          { alert('Modification réussie avec succès')  
            window.location.assign('Gestion_categorie.php');
          }
        });                
      } 
    } 
</script>
    </body>
    </html>
 