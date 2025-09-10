<?php include 'connect.php' ;
  $allusers=mysqli_query($con,'SELECT * FROM utilisateur join categorie on categorie.id_categorie=utilisateur.categorie ORDER BY id_utilisateur DESC');
   
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="shortcut icon" href="assets/images/favicon.svg" type="image/x-icon" />
  <title>Gestion Utilisateur</title>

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
  <?php
    $dashbord='text';
    $usermenu='active';
    $categoriemenu='text';
    $produitmenu='text';
    $parametremenu='text';
    $clientmenu='text';
    $infomenu='text';
  ?>

<!-- debut page contenant le menu -->
  <?php include 'menu.php'; ?>
<!-- fin page contenant le menu -->

<!-- ======== main-wrapper start =========== -->
<main class="main-wrapper">

  <!-- debut page contenant le header -->
  <?php include 'header.php'; ?>
  <!-- fin page contenant le header-->
<a href="assets/css/bootstrap.min.css">Test</a>
<!-- ========== section start ========== -->
<section class="section">
  <div class="container-fluid">
    <!-- ========== title-wrapper start ========== -->
    <div class="title-wrapper pt-30">
      <div class="row align-items-center">
        <div class="col-md-6">
          <div class="title">
            <h2>Gestion des utilisateurs</h2>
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
                          <th >
                            <h6>#</h6>
                          </th>
                          <th class="lead-info">
                            <h6>Nom et Prénom</h6>
                          </th>
                          <th class="lead-phone">
                            <h6>Adresse</h6>
                          </th>
                          <th class="lead-company">
                            <h6>Statut</h6>
                          </th>
                          <th>
                            <h6>Categorie</h6>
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
                            <p><a href="#0"><?php echo $user["nom"]." ".$user["prenom"] ;?></a></p>
                          </td>
                          <td class="min-width">
                            <p><?php echo $user["adresse"]; ?></p>
                          </td>
                          <td class="min-width">
                            <p><?php if ($user["Statut"]==0) {
                              echo "Désactiver";
                            } else {
                              echo "Activer"; 
                            } ?></p>
                          </td>
                          <td class="min-width">
                            <p><?php echo $user["descr_categorie"]; ?></p>
                          </td>
                          <td>
                            <div class="action">
                              <button class="text-danger">
                                <a title="Modifier" onclick="return confirm('etes-vous sur de vouloir modifier <?php echo $user["nom"]  ;echo ' ';echo $user["prenom"];?>')" href="modifierutilisateur.php?modif=<?php echo $user['id_utilisateur'];?> "><i class="lni lni-write"></i></a>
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
            <h5 class="modal-title" id="exampleModalLabel">Nouvel utilisateur</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
          </div>
          <div class="modal-body">
            <div class="row col-md-12">
              <div class="col-md-6">
                <label>Nom</label>
                <input type="text" name="nom" id="nom" class="form-control">
                <span id="error_nom" style="color:red;"></span>
              </div>
              <div class="col-md-6">
                <label>Prénom</label>
                <input type="text" name="prenom" id="prenom" class="form-control">
                <span id="error_prenom" style="color:red;"></span>
              </div>
              </div>
              <div class="row">
              <div class="col-md-6">
                <label>Nom d'utilisateur</label>
                <input type="text" name="username" id="username" class="form-control">
                <span id="error_username" style="color:red;"></span>
              </div>
              <div class="col-md-6">
                <label>Mot de passe</label>
                <input type="password" name="password" id="password" class="form-control">
                <span id="error_password" style="color:red;"></span>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6">
                <label>Statut</label>
                <select name="statut" id="statut" class="form-control">
                  <option value="">Sélectionner</option>
                  <option value="1">Activer</option>
                  <option value="0">Désactiver</option>
                </select>
                <span id="error_statut" style="color:red;"></span>
              </div>
               <div class="col-md-6">
                <label>Adresse</label>
                <input type="text" name="adresse" id="adresse" class="form-control">
                <span id="error_adresse" style="color:red;"></span>
              </div>

            </div>
            <div class="row">
              <div class="col-md-6">
                <label>Catégorie</label>
                <select name="categorie" id="categorie" class="form-control">
                  <option value="">--Sélectionner--</option>
                  <?php
                    $cat=mysqli_query($con,'SELECT * FROM categorie ORDER BY descr_categorie ASC');
                    while($value=mysqli_fetch_array($cat))
                    {
                      echo "<option value='".$value[id_categorie ]."'>$value[descr_categorie]</option>";
                    }
                  ?>
                </select>
                <span id="error_categorie" style="color:red;"></span>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            <button class="btn btn-primary" onclick="save()">Sauvegarder</button>
          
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
        var prenom=document.getElementById('prenom').value;
        var username=document.getElementById('username').value;
        var password=document.getElementById('password').value;
        var statut=document.getElementById('statut').value;
        var categorie=document.getElementById('categorie').value;
        var adresse=document.getElementById('adresse').value;
        document.getElementById('error_nom').textContent="";
        document.getElementById('error_prenom').textContent="";
        document.getElementById('error_username').textContent="";
        document.getElementById('error_password').textContent="";
        document.getElementById('error_statut').textContent="";
        document.getElementById('error_categorie').textContent="";
        document.getElementById('error_adresse').textContent="";
        var stat=1;
        if (nom=='')
        {          
          document.getElementById('error_nom').textContent="Ce champ est obligatoire";
          stat=2;
        }
        if (prenom=='')
        {          
          document.getElementById('error_prenom').textContent="Ce champ est obligatoire";
          stat=2;
        }
        if (username=='')
        {          
          document.getElementById('error_username').textContent="Ce champ est obligatoire";
          stat=2;
        }
        if (adresse=='')
        {          
          document.getElementById('error_adresse').textContent="Ce champ est obligatoire";
          stat=2;
        }
        if (password=='')
        {          
          document.getElementById('error_password').textContent="Ce champ est obligatoire";
          stat=2;
        }
        if (statut=='')
        {          
          document.getElementById('error_statut').textContent="Ce champ est obligatoire";
          stat=2;
        }
        if (categorie=='')
        {          
          document.getElementById('error_categorie').textContent="Ce champ est obligatoire";
          stat=2;
        }
        if (stat == 1) 
        {
          $.ajax(
          {
            url : "insertion.php?action=insertionuser",
            type : "POST",
            dataType: "JSON",
            cache:false,
            data:
            {
              nom:nom,
              prenom:prenom,
              username:username,
              statut:statut,
              adresse:adresse,
              password:password,
              categorie:categorie
            },
            success:function(data)
            { 
              alert('Insertion réussie avec succès')
              window.location.assign('Gestion_utilisateur.php');
            }
          }); 
        }
        
      }  
</script>
    </body>
    </html>
