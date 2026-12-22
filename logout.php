<?php
	session_start();
	$_SESSION['userDataLenstaxCrm'] = "";
	session_destroy();
	echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=login'>"; 
?>