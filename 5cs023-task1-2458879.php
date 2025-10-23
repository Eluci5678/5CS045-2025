<!doctype html>
<html lang="en">
  <head>
  <title>Movies</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
	</head>
  <body>
<h1>Movies</h1>

<?php
	// Connect to database
	$mysqli = new mysqli("localhost","2458879","61uhz3","db2458879");
	if ($mysqli -> connect_errno) {
		echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
	exit();
	}
	
	//Run SQL Query
	$sql = "SELECT * FROM movies ORDER BY Movie_name ASC";
	$results = mysqli_query($mysqli, $sql);	
?>
<table>
<th>Movie Name</th>
<th>Genre</th>
<th>Price</th>
<th>Date of Release</th>
<?php while($a_row = mysqli_fetch_assoc($results)):?>
<tr>
<td><?=$a_row['Movie_name']?></td>
<td><?=$a_row['Genre']?></td>
<td><?="£".$a_row['Price']?></td>
<td><?=$a_row['Date_of_Release']?></td>
</tr>
<?php endwhile;?>
</table>

</body>
</html>