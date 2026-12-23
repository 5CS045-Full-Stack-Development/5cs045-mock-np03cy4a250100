<?php
	require_once __DIR__ . "/connect.php";

	if ($_SERVER["REQUEST_METHOD"] == "POST") {

		$title = trim($_POST["title"] ?? '');
		$rating = $_POST["rating"] ?? '';

		if ($title == '' || $rating == '') {
			echo "<span>Invalid title/rating provided!<span>";
			exit();
		}

		$sql = "INSERT INTO exam_movies (title, rating) VALUES (?, ?)";
		$params = [$title, $rating];

		$stmt = $pdo->prepare($sql);
		$result = $stmt->execute($params);

		if ($result) {
			header("Location: index.php");
			exit();
		}

		echo "<span>An error occured while inserting into the DATABASE!</span>";
	}

	$select_sql = "SELECT * FROM exam_movies";
	$results = $pdo->query($select_sql);
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="style.css">
	<title>Movie Page</title>
</head>
<body>
	<h1>Movie Ratings</h1>
	<form method="post" action="index.php">
		<label>Movie Title:</label>
		<input type="text" name="title" rqeuired>

		<label>Rating:</label>
		<select name="rating" required>
			<option value="">--SELECT A RATING--</option>
			<option value="1">1 Star</option>
			<option value="2">2 Star</option>
			<option value="3">3 Star</option>
			<option value="4">4 Star</option>
			<option value="5">5 Star</option>
		</select>

		<button type="submit">Submit Rating</button>
	</form>


	<div class="card-group">
		
		<?php 
			if ($results->rowCount() > 0) {
			    while($row = $results->fetch()) {
			      
			    	echo "<div class='card'>";
			    	echo "<h2>Title: " . htmlspecialchars($row["title"]) . "</h2>";
			    	echo "<h3>Rating: " . htmlspecialchars($row["rating"]) . "</h3>";
			    	echo "</div>";

			    }
			    unset($results);
			  } else {
			    echo "No records found.";
			  }
		?>

	</div>

</body>
</html>
