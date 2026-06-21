<html>

<body>


<?php

include('connection.php');

if(isset($_POST['perkara'])){

	$perkara = $_POST['perkara'];
	$aduan = $_POST['aduan'];

	$insertQuery = "INSERT INTO aduan (perkara,aduan) VALUES
	('$perkara','$aduan')";

	if(mysqli_query($conn,$insertQuery)){

		echo "Sucsessful";
	}
	else{

		echo "Something is wrong".$insertQuery."".mysql_error($conn);
	}

	mysqli_error($conn);

}

?>

</body>
</html>