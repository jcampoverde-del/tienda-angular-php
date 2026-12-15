import { Routes } from '@angular/router';
import { Productos } from './productos/productos';
import { ProductoDetalles } from './producto-detalles/producto-detalles';
import { Carrito } from './carrito/carrito';
import { Pedido } from './pedido/pedido';

export const routes: Routes = [
    {path : "productos", component: Productos},
    {path : "productos-detalles/:id", component: ProductoDetalles},
    {path : "carrito", component: Carrito},
    {path : "pedido", component: Pedido}

];
