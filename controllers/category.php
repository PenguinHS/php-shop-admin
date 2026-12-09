<?php

include('../models/category.php');

$newcategory = new Category();

$res = $newcategory->create($_POST['title'],$_POST['image']);

var_dump($res);

?>