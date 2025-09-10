<?php include 'connect.php' ;
  $allusers=mysqli_query($con,'SELECT * FROM produit ORDER BY id_produit DESC');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="shortcut icon" href="assets/images/favicon.svg" type="image/x-icon" />
  <title>Gestion produit</title>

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
            <h2>Liste des produits</h2>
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
                            <h6>Description du produit</h6>
                          </th>
                          <th class="">
                            <h6>Quantité</h6>
                          </th>
                          <th class="">
                            <h6>Prix unitaire</h6>
                          </th>
                          <th class="">
                            <h6>Prix total</h6>
                          </th>
                          <th class="">
                            <h6>Date d'expiration</h6>
                          </th>
                          <th class="">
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
                            <p><?php echo $user["nom"]; ?></p>
                          </td>
                          <td class="min-width">
                            <p><?php echo $user["qte"]; ?></p>
                          </td>
                          <td class="min-width">
                            <p><?php echo $user["prix_achat"]; ?></p>
                          </td>
                          <td class="min-width">
                            <p><?php echo $user["prix_vente"]; ?></p>
                          </td>
                          <td class="min-width">
                            <p><?php echo $user["date_expiration"]; ?></p>
                          </td>
                          <td>
                            <div class="action">
                              <button class="text-danger">
                                <a title="Modifier" onclick="return confirm('etes-vous sur de vouloir modifier <?php echo $user["nom"]  ;?>')" href="modifierproduit.php?modif=<?php echo $user['id_produit'];?> "><i class="lni lni-write"></i></a>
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
            <h5 class="modal-title" id="exampleModalLabel">Nouveau produit</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
          </div>
          <div class="modal-body">
            <div class="row col-md-12">
              <div class="col-md-6">
                <label>Description</label>
                <input type="text" name="nom" id="nom" class="form-control">
                <span id="error_nom" style="color:red;"></span>
              </div>
              <div class="col-md-6">
                <label>Quantité</label>
                <input type="text" name="qte" id="qte" class="form-control">
                <span id="error_qte" style="color:red;"></span>
              </div>
            </div>
            <div class="row col-md-12">
              <div class="col-md-6">
                <label>Prix d'achat</label>
                <input type="" name="prix_achat" id="prix_achat" class="form-control">
                <span id="error_prix_achat" style="color:red;"></span>
              </div>
              <div class="col-md-6">
                <label>Prix de vente</label>
                <input type="" name="prix_vente" id="prix_vente" class="form-control">
                <span id="error_prix_vente" style="color:red;"></span>
              </div>
            </div>
            <div class="row col-md-12">
              <div class="col-md-6">
                <label>Date d'expiration</label>
                <input type="date" min="<?=date('Y-m-d')?>" name="date_expiration" id="date_expiration" class="form-control">
                <span id="error_date_expiration" style="color:red;"></span>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            <button name="Envoyer" class="btn btn-primary" onclick="save()">Sauvegarder</button>
          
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
      // columnDefs: [
      //     { targets: [3], orderable: false } // Désactiver la possibilité de trier la colonne d'action
      //   ],
        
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
    function save() {
        var nom=document.getElementById('nom').value;
        var qte=document.getElementById('qte').value;
        var prix_achat=document.getElementById('prix_achat').value;
        var prix_vente=document.getElementById('prix_vente').value;
        var date_expiration=document.getElementById('date_expiration').value;
        
        document.getElementById('nom').textContent="";
        document.getElementById('error_qte').textContent="";
        document.getElementById('error_prix_achat').textContent="";
        document.getElementById('error_prix_vente').textContent="";
        document.getElementById('error_date_expiration').textContent="";
        
        var stat=1;
        if (nom=='')
        {          
          document.getElementById('error_nom').textContent="Ce champ est obligatoire";
          stat=2;
        }
        if (qte=='')
        {          
          document.getElementById('error_qte').textContent="Ce champ est obligatoire";
          stat=2;
        }
        if (prix_achat=='')
        {          
          document.getElementById('error_prix_achat').textContent="Ce champ est obligatoire";
          stat=2;
        }
        if (prix_vente=='')
        {          
          document.getElementById('error_prix_vente').textContent="Ce champ est obligatoire";
          stat=2;
        }
        if (date_expiration=='')
        {          
          document.getElementById('error_date_expiration').textContent="Ce champ est obligatoire";
          stat=2;
        }
        
        
        if (stat == 1) {
          $.ajax(
          {
            url : "insertion.php?action=insertionproduit",
            type : "POST",
            dataType: "JSON",
            cache:false,
            data:
            {
              nom:nom,
              qte:qte,
              prix_achat:prix_achat,
              prix_vente:prix_vente,
              date_expiration:date_expiration
            },
            success:function(data)
            { 
              alert('Insertion réussie avec succès')
              window.location.assign('Gestion_produit.php');
            }
          }); 
        }
        
      }  
</script>
    </body>
    </html>
