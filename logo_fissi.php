<?php

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <meta name="author" content="APTE - Assterritorio">
    <meta name="google" content="notranslate">

    <title>Pagina iniziale totem</title>
<?php 
require_once __DIR__ . '/req.php';

the_page_title();


 

?> 


</head>



<body>


  
 


<div class="container-fluid min-vh-100 d-flex flex-column justify-content-center align-items-center text-center p-4">

    <!-- Logo -->
    <div class="w-100 mb-5">
        <img src="./img/logo_amiu.jpg"
             alt="Logo"
             class="img-fluid w-100">
    </div>

    <!-- Titolo -->
    <h1 class="display-4 fw-bold">
        PASSARE IL BADGE
    </h1>

</div>
<?php 
require_once('req_bottom.php');
?>




</body>

</html>