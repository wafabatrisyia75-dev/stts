<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>PERTANDINGAN</title>
</head>
<body>

	<?php

	if(isset($_POST['submit'])){

		$noic = $_POST['noic'];
		$nama = $_POST['nama'];
		$kelas = $_POST['kelas'];
		$jenisPertandingan = $_POST['jenisPertandingan'];

		$insertQuery = "INSERT INTO peserta (noic,nama,kelas,jenisPertandingan)
		VALUES('$noic','$nama','$kelas','jenisPertandingan')";

		if (mysqli_query($conn,$insertQuery)){

			echo "Sucsessful";
		}
		else{

			echo "Something is wrong".$insertQuery."".mysqli_error($conn);
		}

		mysqli_error($conn)

	}
	?>

</body>
</html>