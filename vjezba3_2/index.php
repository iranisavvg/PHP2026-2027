<?php
	session_start();

	$MySQL = mysqli_connect("localhost", "root", "", "vjezba3_2") or die('Error connecting to MySQL server.');

	if (!isset($_POST['_action_'])) { $_POST['_action_'] = FALSE; }

print '
<!DOCTYPE html>
<html>
	<head>
		<link rel="stylesheet" href="style.css">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="content-type" content="text/html; charset=utf-8">
		<link href="https://fonts.googleapis.com/css?family=Oswald" rel="stylesheet">
		<title>Registration Form</title>
	</head>
<body>
	<main>
	<h1>Registration Form</h1>
	<div id="register">';

	if ($_POST['_action_'] == FALSE) {
		print '
		<form action="" id="registration_form" name="registration_form" method="POST">
			<input type="hidden" id="_action_" name="_action_" value="TRUE">

			<label for="fname">First Name *</label>
			<input type="text" id="fname" name="firstname" placeholder="Your name.." required>

			<label for="lname">Last Name *</label>
			<input type="text" id="lname" name="lastname" placeholder="Your last name.." required>

			<label for="email">Your E-mail *</label>
			<input type="email" id="email" name="email" placeholder="Your e-mail.." required>

			<label for="username">Username:* <small>(Username must have min 5 and max 10 char)</small></label>
			<input type="text" id="username" name="username" pattern=".{5,10}" placeholder="Username.." required><br>

			<label for="password">Password:* <small>(Password must have min 4 char)</small></label>
			<input type="password" id="password" name="password" placeholder="Password.." pattern=".{4,}" required>

			<label for="country">Country:</label>
			<select name="country" id="country">
				<option value="">molimo odaberite</option>';
				$query  = "SELECT * FROM countries";
				$result = @mysqli_query($MySQL, $query);
				while ($row = @mysqli_fetch_array($result)) {
					print '<option value="' . htmlspecialchars($row['country_code']) . '">' . htmlspecialchars($row['country_name']) . '</option>';
				}
			print '
			</select>

			<input type="submit" value="Submit">
		</form>';
	}
	else if ($_POST['_action_'] == TRUE) {
		$firstname = $_POST['firstname'];
		$lastname  = $_POST['lastname'];
		$email     = $_POST['email'];
		$username  = $_POST['username'];
		$password  = $_POST['password'];
		$country   = $_POST['country'];

		$check = mysqli_prepare($MySQL, "SELECT id FROM users WHERE email = ? OR username = ?");
		mysqli_stmt_bind_param($check, "ss", $email, $username);
		mysqli_stmt_execute($check);
		mysqli_stmt_store_result($check);

		if (mysqli_stmt_num_rows($check) == 0) {
			$pass_hash = password_hash($password, PASSWORD_DEFAULT, ['cost' => 12]);

			$stmt = mysqli_prepare($MySQL, "INSERT INTO users (firstname, lastname, email, username, password, country) VALUES (?, ?, ?, ?, ?, ?)");
			mysqli_stmt_bind_param($stmt, "ssssss", $firstname, $lastname, $email, $username, $pass_hash, $country);
			mysqli_stmt_execute($stmt);
			mysqli_stmt_close($stmt);

			echo '<p>' . htmlspecialchars(ucfirst(strtolower($firstname))) . ' ' . htmlspecialchars(ucfirst(strtolower($lastname))) . ', thank you for registration </p><hr>';
		}
		else {
			echo '<p>User with this email or username already exist!</p>';
		}
		mysqli_stmt_close($check);
	}

	mysqli_close($MySQL);

	print '
	</div>
	</main>
</body>
</html>';
?>