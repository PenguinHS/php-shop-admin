<?php  

class Category {
	public $id;
	public $title;
	public $image;



public function create($post_title,$post_image){

 	$db = mysqli_connect('localhost', 'root','root','hrant_safaryan');

 	$query = "INSERT INTO `categories`(`title`,`image`)
 	 VALUES ('$post_title','$post_image')";

    $response = mysqli_query($db,$query);

 	return $response;
}
	public static function read(){

		$db = mysqli_connect('localhost', 'root','root','hrant_safaryan');
		if (!$db) {
			return false;
		}else {
			$query = "SELECT * FROM `categories`";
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