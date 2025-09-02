<!-- Vue/logout.php -->
<?php
session_start();
session_destroy();
header('Location: ../Vue/Authentification.php');
exit();
?>