<?php
$conn = mysqli_connect('localhost','root','','baza');

$id = $_POST['id'];

$sql= "DELETE FROM uczniowie WHERE id = $id";
$res = mysqli_query($conn,$sql);