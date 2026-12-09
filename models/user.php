<?php  

class User {
	public $id;
	public $firstname;
	public $lastname;
	public $email;
	public $password;


	function create($post_firstname,$post_lastname,$post_email,$post_password){

		$db = mysqli_connect('localhost', 'root','root','hrant_safaryan');

		$query = "INSERT INTO `users`(`firstname`,`lastname`,`email`,`password`)
		VALUES ('$post_firstname','$post_lastname','$post_email','$post_password')";

		$response = mysqli_query($db,$query);

		return $response;

	}

	public static function read(){

		$db = mysqli_connect('localhost', 'root','root','hrant_safaryan');
		if (!$db) {
				return false;
        }else {
			$query = "SELECT * FROM `users`";
			$result = mysqli_query($db, $query);
		}

		if (!$result){
			return false;
		}else {
			return mysqli_fetch_all($result, MYSQLI_ASSOC);
		}
	}
}

?>