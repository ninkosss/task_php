<?php
// This file is kept for backward compatibility but routes to 404 via main router
$_SERVER['REQUEST_URI'] = '/nonexistent';
include 'index.php';
?>


