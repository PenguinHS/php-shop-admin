<?php

include('../models/user.php');

$newuser = new User();

$res = $newuser->create($_POST['firstname'],$_POST['lastname'],$_POST['email'],$_POST['password']);

var_dump($res);

?>