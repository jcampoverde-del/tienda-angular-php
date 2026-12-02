<?php
// Vacia el carrito entero
require "carrito_comun.php";

$_SESSION["carrito"] = array();
responder(true, "Cesta vaciada.");
