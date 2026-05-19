<?php 

if (isset($_SESSION['user']) && $_SESSION['user']->role == 'superAdmin') {
   header('Location: /?url=superAdmin/dashboard');
   exit;
}

?>