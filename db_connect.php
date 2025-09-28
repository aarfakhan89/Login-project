<?php
$conn = new mysqli("127.0.0.1","root","khan","demo_db");
if($conn->connect_error){ die("DB Connection Error: ".$conn->connect_error); }
?>
