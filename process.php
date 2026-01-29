<!DOCTYPE html>
<head>
	<title> Fox Day Confirmation!</title>
	<link rel = "stylesheet" href="style.css">
</head>

<body>
	
	<header>
		<h1> Fox Day Registration</h1>
	</header>
	
	<main>
	<?php
	$name  = $_POST['name'] ?? '';
	$email = $_POST['email'] ?? '';
	$event = $_POST['event'] ?? '';
	$year  = $_POST['year'] ?? 'Not specified';
	$message = $_POST['message'] ?? '';

	if (empty($name) || empty($email) || empty($event)) {
	    echo "<h2> Error: Something’s missing </h2>";
	    echo "<p>Please make sure you fill out your name, email, and event.</p>";
	    echo "<a href='register.html'>← Back to Registration</a>";
	} else {
		    echo "<h2> Welcome to Fox Day!</h2>";
		    echo "<p>Your event is officially booked; You should receive a confirmation email within the hour!</p>";
		    echo "<div class='confirmation'>";
		    echo "<p><strong>Name:</strong> $name</p>";
		    echo "<p><strong>Email:</strong> $email</p>";
		    echo "<p><strong>Event:</strong> $event</p>";
		    echo "<p><strong>Year:</strong> $year</p>";
		    echo "<p><strong>Excited About:</strong> $message</p>";
		    echo "</div>";

	}
	?>
	</main>

	<footer>
		<p> Hope your Fox Day is the Funnest Day of the year! </p>
	</footer>
	
</body>