<?php

include('../models/product.php');
if(isset($_POST['add_product'])){
	$newproduct = new Product();
	$res = $newproduct->create(
		addslashes($_POST['productname']),
	addslashes($_POST['productimage']),
	addslashes($_POST['productprice']),
	addslashes($_POST['productdescription']));
	header("Location: /views/products.php");

}else if(isset($_POST['update_product'])){
	$upd = Product::update($_POST['id'],addslashes($_POST['productname']),addslashes($_POST['productimage']),addslashes($_POST['productprice']),addslashes($_POST['productdescription']));

if ($upd) {
	header("Location: /views/products.php");
}else{
	header("Location: /views/updateproduct.php");
}
}

?>