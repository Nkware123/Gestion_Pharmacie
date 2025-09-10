<?php
include 'connect.php';
session_start();


	if ($_GET['action']) 
 	{
 		$id_client = $_GET['action'];
		//$a=mysqli_query($con,"SELECT * ,(client.prenom) as prenomclient,(produit.nom) as nomproduit FROM produit_sortie JOIN produit ON produit.id_produit=produit_sortie.id_produit join client on client.id_client=produit_sortie.id_client where id_client='".$id_client."' ");

 		$a=mysqli_query($con,"SELECT Montant_tot,client.prenom ,produit.nom,produit_sortie.date_insertion,produit_sortie.Qte,prix_vente FROM produit_sortie JOIN produit ON produit.id_produit=produit_sortie.id_produit join client on client.id_client=produit_sortie.id_client where produit_sortie.id_client=".$id_client);
 		$b=mysqli_fetch_array($a);


?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
	<title></title>
	<style type="">
		body{

		}
	</style>
</head>
<body>
<center>
<table id="myTable" border="1">
	
<label>Id: <?php echo $id_client ?></label><br>
<label>Nom:<?php echo $b["prenom"]; ?></label><br>
<label style="position:left;">Date:<?php echo $b["date_insertion"] ?></label>

	<tr>
	<th>Produit</th>
	<th>Quantité</th>
	<th>PU</th>
	<th>PT</th>

	</tr>	
	<?php
	foreach ($a as $key)
	{
		?>
		<tr><td><?php echo $key["nom"] ?></td><td><?php echo $key["Qte"] ?></td><td><?php echo $key["prix_vente"] ?></td><td><?php echo $key["Montant_tot"] ?></td></tr>
		<?php
	}
	$mon=mysqli_query($con,"SELECT SUM(Montant_tot) AS totalvente FROM produit_sortie where produit_sortie.id_client='".$id_client."'");
	$montant=mysqli_fetch_array($mon);

	?>
	<tr colspan="">
		<td >total</td>
		<td colspan="4"><center><?php echo $montant["totalvente"] ?></center></td>
	</tr>
		<?php	}?>
</table>
<br><br>
<input type="submit" id="im" onclick="imprimer()" value="Imprimer">
<button class="btn btn"><a style="text-decoration: none;color: black;" href="facturation.php">Retour</a></button>
<br>
</center>
</body>
</html>
<script>
    function imprimer() {
      var table = document.getElementById("myTable");
      var printWindow = window.open('', '', 'height=500,width=800');
      printWindow.document.write('<html><head><title>Facture à imprimer</title></head><body>');
      printWindow.document.write(table.outerHTML);
      printWindow.document.write('</body></html>');
      printWindow.document.close();
      printWindow.print();
    }
  </script>