<?php include 'connect.php' ;
  $allusers=mysqli_query($con,'SELECT * FROM categorie ORDER BY id_categorie DESC');
//    if(isset($_POST["Envoyer"])){
    
// }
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
            <h2>Liste des catégories</h2>
          </div>
        </div>
      </div>
      <!-- end row -->
    </div>


    <!-- End Row -->
    <div class="row">
       <!-- Bouton pour ouvrir le modal -->
      <div class="col-md-11">
        <button id="openModalButton" style="float: right;" type="button" class="btn btn-primary">Nouveau</button>
      </div>
    </div><hr>
    <div class="row">
      <div class="col-md-12">
        <div class="table-wrapper table-responsive">
                    <table id="myTable" class="table">
                      <thead>
                        <tr>
                          <th>
                            <h6>#</h6>
                          </th>
                          <th class="lead-email">
                            <h6>Description de la categorie</h6>
                          </th>
                          <th>
                            <h6>Statut</h6>
                          </th>
                          <th>
                            <h6>Action</h6>
                          </th>
                        </tr>
                        <!-- end table row-->
                      </thead>
                      <tbody>
                        <?php
                          $u=1;
                          while ($user=mysqli_fetch_array($allusers)) {        
                        ?>
                        <tr>
                          <td class="min-width">
                            <div class="lead">
                              <div class="lead-text">
                                <p><?php echo $u++;?></p>
                              </div>
                            </div>
                          </td>
                          <td class="min-width">
                            <p><?php echo $user["descr_categorie"]; ?></p>
                          </td>
                          <td class="min-width">
                            <p><?php if ($user["Statut"]==0) {
                              echo "Désactiver";
                            } else {
                              echo "Activer"; 
                            } ?></p>
                          </td>
                          <td>
                            <div class="action">
                              <button class="text-danger">
                                <a title="Modifier" onclick="return confirm('etes-vous sur de vouloir modifier <?php echo $user["descr_categorie"]  ;?>')" href="modifiercategorie.php?modif=<?php echo $user['id_categorie'];?> "><i class="lni lni-write"></i></a>
                              </button>
                            </div>
                          </td>
                        </tr>
                        <!-- end table row -->
                        <?php 
                          }
                        ?>
          </tbody>
        </table>
      </div>
    </div><!-- <input type="text" name="" id="resultat"> -->
      <!-- Modal -->
        <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Nouvelle catégorie</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
          </div>
          <div class="modal-body">
            <div class="row col-md-12">
              <div class="col-md-6">
                <label>Description</label>
                <input type="text" name="descr_categorie" id="descr_categorie" class="form-control">
                <span id="error_descr_categorie" style="color:red;"></span>
              </div>
              <div class="col-md-6">
                <label>Statut</label>
                <select name="Statut" id="Statut" class="form-control">
                  <option value="">Sélectionner</option>
                  <option value="1">Activer</option>
                  <option value="0">Désactiver</option>
                </select>
                <span id="error_Statut" style="color:red;"></span>
              </div>
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            <a type="button" class="btn btn-primary" onclick="save()">Sauvegarder</a>
          

          
          </div>
        </div>
      </div>
    </div>
   <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha2/js/bootstrap.bundle.min.js"></script>
   <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
<script>
  $(document).ready(function() {
    $('#myTable').DataTable({
      columnDefs: [
          { targets: [3], orderable: false } // Désactiver la possibilité de trier la colonne d'action
        ],
        
     dom: 'Bfrtlip',
      language: {
      "sProcessing":     "Traitement en cours...",
      "sSearch":         "Rechercher&nbsp;:",
      "sLengthMenu":     "Afficher _MENU_ &eacute;l&eacute;ments",
      "sInfo":           "Affichage de l'&eacute;l&eacute;ment _START_ &agrave; _END_ sur _TOTAL_ &eacute;l&eacute;ments",
      "sInfoEmpty":      "Affichage de l'&eacute;l&eacute;ment 0 &agrave; 0 sur 0 &eacute;l&eacute;ment",
      "sInfoFiltered":   "(filtr&eacute; de _MAX_ &eacute;l&eacute;ments au total)",
      "sInfoPostFix":    "",
      "sLoadingRecords": "Chargement en cours...",
      "sZeroRecords":    "Aucun &eacute;l&eacute;ment &agrave; afficher",
      "sEmptyTable":     "Aucune donn&eacute;e disponible dans le tableau",
      "oPaginate": {
        "sFirst":      "Premier",
        "sPrevious":   "Pr&eacute;c&eacute;dent",
        "sNext":       "Suivant",
        "sLast":       "Dernier"
      },
      "oAria": {
        "sSortAscending":  ": activer pour trier la colonne par ordre croissant",
        "sSortDescending": ": activer pour trier la colonne par ordre d&eacute;croissant"
      }
    }
    });

  });
</script>
<script>//fonction pour ouvrir le modal
    function ouvrirModal() {
      var myModal = new bootstrap.Modal(document.getElementById('myModal'));
      myModal.show();
    }

    // Ajouter un gestionnaire d'événements au bouton d'ouverture du modal
    document.getElementById('openModalButton').addEventListener('click', ouvrirModal);
  </script>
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
          url : "insertion.php?action=insertion",
          type : "POST",
          dataType: "JSON",
          cache:false,
          data:
          {
            descr_categorie:descr_categorie,
            Statut:Statut
          },
          success:function(data)
          { alert('insertion réussie avec succès')  
            window.location.assign('Gestion_categorie.php');
          }
        });                
      } 
    } 
</script>
    </body>
    </html>
 