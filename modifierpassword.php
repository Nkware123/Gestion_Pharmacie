<?php 
include('connect.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link rel="shortcut icon" href="assets/images/favicon.svg" type="image/x-icon" />
	<title>Modifier le Mot de passe</title>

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
	<?php 
	$users=mysqli_query($con,"SELECT * from utilisateur where id_utilisateur=".$_SESSION['id_utilisateur']."");
	$user=mysqli_fetch_array($users);
	?>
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
								<h2>Modifier le mot de passe</h2>
								<span id="error" style="color:red;"></span>
							</div>
						</div>

					</div>
					<!-- end row -->
				</div>

				<!-- End Row -->
				<div class="row">
					<!-- Bouton pour ouvrir le modal -->
					<!-- <div class="col-md-11">
						<a href="listefacturation.php" style="float: right;" type="button" class="btn btn-primary">Liste</a>
					</div> -->
				</div><hr>
				<div class="row">
					<input type="hidden"  name="password" id="password" value="<?=$user['password']?>" class="form-control">
					<input type="hidden"  name="id" id="id" value="<?=$user['id_utilisateur']?>" class="form-control">
					<div class="col-md-8">
						<label>Ancien mot de passe</label>
						<input type="text"  name="password1" id="password1" value="" class="form-control">
						<!-- <br> -->
					<span id="error_password1" style="color:red;"></span>
					</div>
					<div class="col-md-8">
						<label>Nouveau mot de passe</label>
						<input type="password"  name="password2" id="password2" value="" class="form-control">
						<!-- <br> -->
					<span id="error_password2" style="color:red;"></span>
					</div>
					<div class="col-md-8">
						<label>confirmer le nouveau mot de passe</label>
						<input type="password"  name="password3" id="password3" value="" class="form-control">
						<!-- <br> -->
					<span id="error_password3" style="color:red;"></span>
					</div>
					<div class="col-md-11">
						<button onclick="save()" style="float: right;" class="btn btn-primary">Envoyer</button>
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
	function save() {
		var password1=document.getElementById('password1').value;
		var password2=document.getElementById('password2').value;
		var password3=document.getElementById('password3').value;
		var password=document.getElementById('password').value;
		var id=document.getElementById('id').value;

		document.getElementById('error_password1').textContent="";
		document.getElementById('error_password2').textContent="";
		document.getElementById('error_password3').textContent="";
		document.getElementById('error').textContent="";

		var stat=1;
		if (password1=='')
		{          
			document.getElementById('error_password1').textContent="Ce champ est obligatoire";
			stat=2;
		}
		if (password2=='')
		{          
			document.getElementById('error_password2').textContent="Ce champ est obligatoire";
			stat=2;
		}
		if (password3=='')
		{          
			document.getElementById('error_password3').textContent="Ce champ est obligatoire";
			stat=2;
		}	
		if (password!=password1) 
    {
      document.getElementById('error').textContent="Encien mot de passe se trouvant dans le système different de celui saisie";
			stat=2;
    }	
    if (password2!=password3) 
    {
      document.getElementById('error').textContent="Les deux nouveau mot de passe doivent être semblable";
			stat=2;
    }
		
		if (stat == 1) 
		{
			$.ajax(
          {
            url : "insertion.php?action=modifierpassword",
            type : "POST",
            dataType: "JSON",
            cache:false,
            data:
            {
              password1:password1,
              password2:password2,
              password3:password3,
              id:id,
              password:password
            },
            success:function(data)
            { 
              alert('Modification réussie avec succès');
              window.location.assign('logout.php');
            }
          }); 
		}
  }  
</script>
</body>
</html>

