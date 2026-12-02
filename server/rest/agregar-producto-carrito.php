<?php
//vamos a gurdar los productos en sesion
//para usar la sesion en php antes de mandar nada 
//al usuario tiene que estar esto:
session_start();

//voy a meter 4en sesion el carrito
if( ! isset($_SESSION["carrito"]) ){
    $_SESSION["carrito"] = array ();
}
if ( isset($_GET["idProducto"]) ){
    echo "meter en el carrito el producto del id: " .$_GET["idProducto"];
}