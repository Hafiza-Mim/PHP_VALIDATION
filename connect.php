<?php
	$name = $_POST['name'];
	$email = $_POST['email'];
	$password = $_POST['password'];
	$dateofbirth = $_POST['dateofbirth'];
	$gender = $_POST['gender'];
	$phn = $_POST['phn'];

	// Database connection
	$conn = new mysqli('localhost','root','','testt');
	if($conn->connect_error){
		echo "$conn->connect_error";
		die("Connection Failed : ". $conn->connect_error);
	} else {
		$stmt = $conn->prepare("insert into registration(name, email, password,dateofbirth,gender,phn) values(?, ?, ?, ?, ?, ?)");
		$stmt->bind_param("ssssi", $name, $email, $password, $dateofbirth, $gender, $phn);
		$execval = $stmt->execute();
		echo $execval;
		echo "Registration successfully...";
		$stmt->close();
		$conn->close();
	}
?>