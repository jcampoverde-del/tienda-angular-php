import { Producto } from './producto';

// Un elemento del carrito tal y como lo devuelve obtener-productos-carrito.php
export interface ElementoCarrito {
  producto: Producto & { imagen?: string | null };
  cantidad: number;
}

// Respuesta de los PHP que modifican el carrito
export interface RespuestaCarrito {
  ok: boolean;
  mensaje: string;
  unidades: number;   // total de unidades que hay en el carrito
}
