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


  
 


<div class="container text-center py-5">

    <!-- Logo -->
    <div class="mb-5">
        <img src="./img/logo_amiu.jpg"
             alt="Logo"
             class="img-fluid w-100">
    </div>

    <!-- Titolo -->
    <h1 class="display-4 fw-bold mt-5">
        PASSARE IL BADGE
    </h1>

</div>
<?php 
require_once('req_bottom.php');
?>




</body>

</html>