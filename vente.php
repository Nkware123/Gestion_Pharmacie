<?php 
include('connect.php');
$produitPharma=mysqli_query($con,"SELECT * from produit where qte>0 and date_expiration>date(now())");
$produitPharma1=mysqli_query($con,"SELECT * from produit where qte>0 and date_expiration>date(now())");
$produitPharma2=mysqli_query($con,"SELECT * from produit where qte>0 and date_expiration>date(now())");
$produitPharma3=mysqli_query($con,"SELECT * from produit where qte>0 and date_expiration>date(now())");
$produitPharma4=mysqli_query($con,"SELECT * from produit where qte>0 and date_expiration>date(now())");
$Afficher=mysqli_query($con,"SELECT * FROM client");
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

		<!-- ========== section start ========== -->
		<section class="section">
			<div class="container-fluid">
				<!-- ========== title-wrapper start ========== -->
				<div class="title-wrapper pt-30">
					<div class="row align-items-center">
						<div class="col-md-6">
							<div class="title">
								<h2>Nouvelle vente</h2>
							</div>
						</div>

					</div>
					<!-- end row -->
				</div>

				<!-- End Row -->
				<div class="row">
					<!-- Bouton pour ouvrir le modal -->
					<div class="col-md-11">
						<a href="listevente.php" style="float: right;" type="button" class="btn btn-primary">Liste</a>
					</div>
				</div><hr>
				<div class="row">
					<div class="col-md-4">
						<label>Client</label>
						<select  name="nom" id="nom" value="" class="form-control">
							<option value="">---</option>
							<?php
							while ($client=mysqli_fetch_array($Afficher)) {
								echo "<option value=".$client[id_client].">$client[nom] $client[prenom]</option>";
							}
						?><br>
					</select><br>
					<span id="error_nom" style="color:red;"></span>
					</div>
					<div class="col-md-4">
						<label>Produit</label>
						<select  name="medicament" id="medicament" value="" class="form-control">
							<option value="">---</option>
							<?php
							while ($produit=mysqli_fetch_array($produitPharma)) {
								echo "<option value=".$produit[id_produit].">$produit[nom]</option>";
							}
						?><br>
					</select>
					<span id="error_medicament" style="color:red;"></span><br>
					<select  name="medicament1" id="medicament1" value="" class="form-control">
						<option value="">---</option>
						<?php
						while ($produit=mysqli_fetch_array($produitPharma1)) {
							echo "<option value=".$produit[id_produit].">$produit[nom]</option>";
						}
						?>
					</select>
					<span id="error_medicament1" style="color:red;"></span><br>
					<select  name="medicament2" id="medicament2" value="" class="form-control">
						<option value="">---</option>
						<?php
						while ($produit=mysqli_fetch_array($produitPharma2)) {
							echo "<option value=".$produit[id_produit].">$produit[nom]</option>";
						}
						?>
					</select><span id="error_medicament2" style="color:red;"></span><br>
					<select  name="medicament3" id="medicament3" value="" class="form-control">
						<option value="">---</option>
						<?php
						while ($produit=mysqli_fetch_array($produitPharma3)) {
							echo "<option value=".$produit[id_produit].">$produit[nom]</option>";
						}
						?>
					</select><span id="error_medicament3" style="color:red;"></span><br>
					<select  name="medicament4" id="medicament4" value="" class="form-control">
						<option value="">---</option>
						<?php
						while ($produit=mysqli_fetch_array($produitPharma4)) {
							echo "<option value=".$produit[id_produit].">$produit[nom]</option>";
						}
					?><br>
				</select><span id="error_medicament4" style="color:red;"></span></div><br>
				<div class="col-md-4">
					<label>quantité</label>
					<input type="number" name="qte" id="qte" class="form-control">
					<span id="error_qte" style="color:red;"></span><br>
					<input type="number" name="qte1" id="qte1" class="form-control">
					<span id="error_qte1" style="color:red;"></span><br>
					<input type="number" name="qte2" id="qte2" class="form-control">
					<span id="error_qte2" style="color:red;"></span><br>
					<input type="number" name="qte3" id="qte3" class="form-control">
					<span id="error_qte3" style="color:red;"></span><br>
					<input type="number" name="qte4" id="qte4" class="form-control">
					<span id="error_qte4" style="color:red;"></span><br>
					<br></div>
					<button type="button" name="" onclick="save()" value="" class="btn btn-primary">Sauvegarder</button>
				</div>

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
		var medicament=document.getElementById('medicament').value;
		var medicament1=document.getElementById('medicament1').value;
		var medicament2=document.getElementById('medicament2').value;
		var medicament3=document.getElementById('medicament3').value;
		var medicament4=document.getElementById('medicament4').value;

		var qte=document.getElementById('qte').value;
		var qte1=document.getElementById('qte1').value;
		var qte2=document.getElementById('qte2').value;
		var qte3=document.getElementById('qte3').value;
		var qte4=document.getElementById('qte4').value;

		document.getElementById('error_nom').textContent="";
		document.getElementById('error_medicament').textContent="";
		document.getElementById('error_medicament1').textContent="";
		document.getElementById('error_medicament2').textContent="";
		document.getElementById('error_medicament3').textContent="";
		document.getElementById('error_medicament4').textContent="";

		document.getElementById('error_qte').textContent="";
		document.getElementById('error_qte1').textContent="";
		document.getElementById('error_qte2').textContent="";
		document.getElementById('error_qte3').textContent="";
		document.getElementById('error_qte4').textContent="";
		var stat=1;
		if (medicament=='')
		{          
			document.getElementById('error_medicament').textContent="Ce champ est obligatoire";
			stat=2;
		}
		if (medicament!='')
		{
			if (qte=='') {
				document.getElementById('error_qte').textContent="Ce champ est obligatoire";
				stat=2;
			}         
			
		}
		if (medicament2!='')
		{
			if (qte2=='') {
				document.getElementById('error_qte2').textContent="Ce champ est obligatoire";
				stat=2;
			}         
			
		}
		if (medicament3!='')
		{
			if (qte3=='') {
				document.getElementById('error_qte3').textContent="Ce champ est obligatoire";
				stat=2;
			}         
			
		}
		if (medicament1!='')
		{
			if (qte1=='') {
				document.getElementById('error_qte1').textContent="Ce champ est obligatoire";
				stat=2;
			}         
			
		}
		if (medicament4!='')
		{
			if (qte4=='') {
				document.getElementById('error_qte4').textContent="Ce champ est obligatoire";
				stat=2;
			}         
			
		}
		
		if (stat == 1) 
		{
			$.ajax(
          {
            url : "insertion.php?action=insertionvente",
            type : "POST",
            dataType: "JSON",
            cache:false,
            data:
            {
              nom:nom,

              medicament:medicament,
              medicament1:medicament1,
              medicament2:medicament2,
              medicament3:medicament3,
              medicament4:medicament4,

              qte:qte,
              qte1:qte1,
              qte2:qte2,
              qte3:qte3,
              qte4:qte4,
            },
            success:function(data)
            { 
              alert('Vente réussie avec succès')
              window.location.assign('listevente.php');
            }
          }); 
		}
  }  
</script>
</body>
</html>

