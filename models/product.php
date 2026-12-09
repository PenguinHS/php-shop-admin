<?php  

class Product {
	public $id;
	public $name;
	public $image;
	public $price;
	public $description;


	public function create($post_name,$post_image,$post_price,$post_description){

	 	$db = mysqli_connect('localhost', 'root','root','hrant_safaryan');

	 	$query = "INSERT INTO `products`(`name`,`image`,`price`,`description`)
	 	 VALUES ('$post_name','$post_image','$post_price','$post_description')";

	    $response = mysqli_query($db,$query);

	 	return $response;
	}

	public static function read($id = null){

			$db = mysqli_connect('localhost', 'root','root','hrant_safaryan');
			if (!$db) {
					return "DB error";
	        }
	        else 

	        	
	        	{
	        		if ($id == null) {
	        	$query = "SELECT * FROM `products`";
	        }
	        else{
				$query = "SELECT * FROM `products` WHERE `id` = $id";
			}
			$result = mysqli_query($db,$query);

			if (!$result){
				return false;
			}
			else if($id == null){
				return mysqli_fetch_all($result, MYSQLI_ASSOC);

			}else if($id != null){
			return mysqli_fetch_assoc($result);
		}
	}
}
	public static function delete($id){
		$db = mysqli_connect('localhost', 'root','root','hrant_safaryan');
		if (!$db) {
			return "DB error";
	    }
	    else{
			$query = "SELECT * FROM `products` WHERE `id` = $id";
			$result = mysqli_query($db,$query);
			if(!$result){
				return false;
			}
			else{
				return true;
			}
	    }
	}
	public static function update($post_id,$post_name,$post_image,$post_price,$post_description){
		$db = mysqli_connect('localhost', 'root','root','hrant_safaryan');
		if (!$db) {
			return "DB error";
	    }
	    else{
	    	$query = "UPDATE `products` SET
	    	`name` = '$post_name',
	    	`image` = '$post_image',
	    	`price` = '$post_price',
	    	`description` = '$post_description'
	    	WHERE `id` = '$post_id'";
	    	$result = mysqli_query($db,$query);
	    				if(!$result){
				return false;
			}
			else{
				return true;
			}
	    }
	}
}
?>