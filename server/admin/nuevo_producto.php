<?php
// Este archivo se muestra directamente o lo incluye guardar_producto.php
// cuando hay errores ($errores y $old ya vienen definidos).
require_once "funciones_imagen.php";

$modo = "nuevo";
$titulo = "Registrar producto";
$accion = "guardar_producto.php";
$errores = $errores ?? [];
$old = $old ?? [];

require "form_producto.php";
