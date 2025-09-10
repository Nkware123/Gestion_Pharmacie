<?php
	$db_host = "localhost";
	$db_user = "root";
	$db_pass = "";
	$db_name = "pharmacie";
	
	$con =  mysqli_connect($db_host,$db_user,$db_pass,$db_name);
	
	if(mysqli_connect_error()){
		echo 'la connection à la base de donnee a echouée!';
	}
?>