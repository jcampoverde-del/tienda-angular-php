import { Component, computed, signal } from '@angular/core';
import { Router, RouterLink } from '@angular/router';
import { ServicioTienda } from '../servicio-tienda';
import { ElementoCarrito, RespuestaCarrito } from '../model/carrito';

@Component({
  imports: [RouterLink],
  selector: 'app-carrito',
  styleUrl: './carrito.css',
  templateUrl: './carrito.html',
})
export class Carrito {

  productosCarrito = signal<ElementoCarrito[]>([]);

  // Total a pagar: suma de precio x cantidad de cada producto
  total = computed(() =>
    this.productosCarrito().reduce((suma, e) => suma + this.subtotal(e), 0)
  );

  constructor(private servicioTienda: ServicioTienda, private router: Router) { }

  ngOnInit() {
    this.cargarCarrito()
  }

  cargarCarrito() {
    this.servicioTienda.obtenerProductosCarrito().subscribe(res => this.productosCarrito.set(res))
  }

  subtotal(e: ElementoCarrito): number {
    return Number(e.producto.precio) * Number(e.cantidad)
  }

  stock(e: ElementoCarrito): number {
    return Number(e.producto.stock)
  }

  imagen(e: ElementoCarrito): string | null {
    return e.producto.imagen ? this.servicioTienda.rutaImagen(e.producto.imagen) : null
  }

  // Cuando se cambia la cantidad en el input
  cantidadEscrita(e: ElementoCarrito, input: HTMLInputElement) {
    const cantidad = Math.floor(input.valueAsNumber)
    if (!(cantidad >= 1)) {
      input.value = String(e.cantidad)   // se deja como estaba
      this.servicioTienda.mostrarAviso("La cantidad mínima es 1. Para quitarlo usa el botón Eliminar.", false)
      return
    }
    this.servicioTienda.cambiarCantidadCarrito(Number(e.producto.id), cantidad)
      .subscribe(res => this.respuesta(res))
  }

  borrar(e: ElementoCarrito) {
    this.servicioTienda.borrarProductoCarrito(Number(e.producto.id))
      .subscribe(res => this.respuesta(res))
  }

  vaciar() {
    if (this.productosCarrito().length === 0) {
      this.servicioTienda.mostrarAviso("La cesta ya está vacía.", false)
      return
    }
    if (!confirm("¿Seguro que quieres vaciar la cesta?")) return
    this.servicioTienda.vaciarCarrito().subscribe(res => this.respuesta(res))
  }

  // Tras cualquier cambio se muestra el mensaje y se recarga la lista
  private respuesta(res: RespuestaCarrito) {
    this.servicioTienda.mostrarAviso(res.mensaje, res.ok)
    this.cargarCarrito()
  }
  realizarPedido(){
    if (this.productosCarrito().length === 0){
      alert("Agrega por lo menos un producto al carrito para realizar un pedido")
      return
    } 
    this.router.navigate(["pedido"])
    
  }
}
