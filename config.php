<?php
//nome do arquivo config.php
	define ("HOST", "localhost:3306");
	define ("USER", "root");
	define ("PASS", "");
	define ("BASE", "concessionaria2122m");

	$conn = new MySQLi(HOST, USER, PASS, BASE);