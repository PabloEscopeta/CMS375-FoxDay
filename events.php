<!DOCTYPE html>

<head>
	<title>Events for Fox Day!</title>
	<link rel="stylesheet" href = "style.css">
</head>
<body>

<header>
	<h1> Fox Day Events</h1>
	<nav>
		<a href = "index.html">Fox Day Events Homepage</a> |
		<a href = "register.html">Register for Fox Day</a>
	</nav>
</header>

<main>
<?php
$events = [
	[
		"Title" => "Morning Fireworks",
		"Datetime" => "7:01 AM",
		"Location" => "Mills Lawn",
		"Description" => "Run & get to Mills Lawn ASAP to throw firecrackers to commence Fox Day celebrations!"
	], 
	[
		"Title" => "All You Can Eat Breakfast Contest",
		"Datetime" => "7:30 AM",
		"Location" => "Cornell Campus Center Dining Hall",
		"Description" => "Cornell Dining Hall has turned into a brawl of guts & cuisine as students, faculty and professors must eat as much as they can or risk getting dunked in pure-hydrolized water."
	], 
	[
		"Title" => "All You Can Eat Luncheon",
		"Datetime" => "11:59 AM",
		"Location" => "Cornell Dining Hall",
		"Description" => "Cornell Campus Center Dining Hall has, once again, turned into a brawl of guts & cuisine! Students, faculty and professors must eat as much as they can for lunch or risk getting dunked in concentrated cranberry flavoured lemonade."
	], 
	[
		"Title" => "FINAL FEAST: DINNER",
		"Datetime" => "7:11 PM",
		"Location" => "Cornell Campus Center Dining Hall",
		"Description" => "To conclude a day of celebration, students, faculty and professors are invited to compete in the final showdown Fox-Day eating contest. All that's on the line is a $20 starbucks giftcard. How much are you willing you eat to take that giftcard home?"
	],
	[
		"Title" => "Laketime Kite Flying",
		"Datetime" => "10:00 AM",
		"Location" => "Alfond Boathouse",
		"Description" => "Get together with friends & fly kites by the docks! (Kite not included)"
	],
	[
		"Title" => "Fox Day Boat Ride",
		"Datetime" => "10:03 AM",
		"Location" => "Alfond Boathouse",
		"Description" => "Go on a relaxed tour across the lake with mascot & river fox pals!"
	],
	[
		"Title" => "Fox Day 1956: A Historical Re-Enactment",
		"Datetime" => "12:30 PM",
		"Location" => "Annie Russell Theatre",
		"Description" => "Come on down to Russell Annie Theatre for a 100% Historically & Politically accurate retelling of the original Fox Day on that fateful morning of May 17th, 1956."
	],
	[
		"Title" => "Unleash the Mustela Furo",
		"Datetime" => "1:15 PM",
		"Location" => "Annie Russell Theatre",
		"Description" => "We thought it'd be really funny to grab a bunch of friendly ferrets and let them loose in the theatre in the middle of the play. (Don't tell security... shush...)"
	], 
	[
		"Title" => "FireFoxFlight",
		"Datetime" => "3:33 PM",
		"Location" => "Bush Hall",
		"Description" => "We're gonna launch you off a catapult while wearing a Fox Day helmet & wingsuit. Everybody knows that foxes can glide, and in memory of the original Fox Day, we too must glide with nothing but grit and Fox themed apparel. (If you are allergic to injury, consider watching from Mills Lawn)"
	], 
	[
		"Title" => "Flying Fox Watching",
		"Datetime" => "3:20 PM",
		"Location" => "Mills Lawn",
		"Description" => "Bring a chair and sit back at Mills Lawn with complementary popcorn, popsickles, and poprocks. Relax and watch Foxes Fly from bush across the campus with front row seats!"
	], 
	[
		"Title" => "Bring your Fox to Campus Hour!",
		"Datetime" => "5:00 PM",
		"Location" => "Library, 1st Floor",
		"Description" => "For those of you unique pet owners, you can finally bring your Fox to campus today! Fox owners may show their adorable pet in the library, 1st floor! NOTE: If you bring a Fox on campus you are legally liable and responsible for any potential damage and in accordance with FOXDAY-CLAUSE-33, agree that, should you be arrested for illegal ownership of a wild animal, are not affiliated with Rollins College in any way."
	]
];

foreach ($events as $event) {
	echo "<div class = 'event-card'>";
	echo "<h2>{$event['Title']}</h2>";
	echo "<p><strong>Time:</strong> {$event['Datetime']}</p>";
	echo "<p><strong>Location:</strong> {$event['Location']}</p>";
	echo "<p>{$event['Description']}</p>";
	echo "</div>";
}
?>

</main>

<footer>
	<p>If you don't see an event that interests you, don't be afraid to walk around campus & ask! You'll find that a lot of Rollin's community will have plans for Fox Day. </p>
</footer>

</body>
</html>