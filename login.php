<!DOCTYPE html>
<html>
<head>
	<title>Login Page</title>
	<style>
		body {
			font-family: Arial, sans-serif;
		}
		.container {
			width: 300px;
			margin: 40px auto;
			background-color: #f9f9f9;
			padding: 20px;
			border: 1px solid #ddd;
			box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
		}
		input[type="text"], input[type="password"] {
			width: 100%;
			margin-bottom: 10px;
			padding: 8px;
			border: 1px solid #ccc;
			font-size: 16px;
		}
		label {
			display: block;
			margin-top: 5px;
		}
	button[type="submit"] {
			background-color: #4CAF50;
			color: white;
			padding: 8px 20px;
			border: none;
			border-radius: 5px;
			cursor: pointer;
		}
		button[type="submit"]:hover {
			background-color: #3e8e41;
		}
	</style>
</head>
<body>
	<div class="container">
		<h2>Login</h2>
		<form action="#" method="post">
			<label for="username">Username:</label>
			<input type="text" id="username" name="username"><br><br>
			<label for="password">Password:</label>
			<input type="password" id="password" name="password"><br><br>
			<button type="submit">Login</button>
		</form>
	</div>
</body>
</html>