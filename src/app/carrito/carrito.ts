import { Component, computed, signal } from '@angular/core';
import { RouterLink } from '@angular/router';
import { ServicioTienda } from '../servicio-tienda';
import { ElementoCarrito, RespuestaCarrito } from '../model/carrito';

@Component({
  imports: [RouterLink],
  selector: 'app-carrito',
  styleUrl: './carrito.css',
  templateUrl: './carrito.html',
})
export class Carrito {

  elementos = signal<ElementoCarrito[]>([]);
  cargando = signal(true);

  // Total a pagar: suma de precio x cantidad de cada producto
  total = computed(() =>
    this.elementos().reduce((suma, e) => suma + this.subtotal(e), 0)
  );

  unidades = computed(() =>
    this.elementos().reduce((suma, e) => suma + Number(e.cantidad), 0)
  );

  constructor(private servicioTienda: ServicioTienda) { }

  ngOnInit() {
    this.cargarCarrito()
  }

  cargarCarrito() {
    this.servicioTienda.obtenerProductosCarrito().subscribe({
      next: res => {
        this.elementos.set(res)
        this.cargando.set(false)
      },
      error: () => {
        this.cargando.set(false)
        this.servicioTienda.mostrarAviso("No se pudo cargar la cesta.", false)
      }
    })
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

  // Botones - y +
  sumar(e: ElementoCarrito, cambio: number) {
    this.cambiarCantidad(e, Number(e.cantidad) + cambio)
  }

  // Cuando se escribe la cantidad a mano en el input
  cantidadEscrita(e: ElementoCarrito, input: HTMLInputElement) {
    const cantidad = Math.floor(input.valueAsNumber)
    if (!(cantidad >= 1)) {
      input.value = String(e.cantidad)   // se deja como estaba
      this.servicioTienda.mostrarAviso("La cantidad mínima es 1. Para quitarlo usa el botón Eliminar.", false)
      return
    }
    this.cambiarCantidad(e, cantidad)
  }

  cambiarCantidad(e: ElementoCarrito, cantidad: number) {
    if (cantidad < 1 || cantidad === Number(e.cantidad)) return
    this.servicioTienda.cambiarCantidadCarrito(Number(e.producto.id), cantidad)
      .subscribe(res => this.respuesta(res))
  }

  borrar(e: ElementoCarrito) {
    this.servicioTienda.borrarProductoCarrito(Number(e.producto.id))
      .subscribe(res => this.respuesta(res))
  }

  vaciar() {
    if (!confirm("¿Seguro que quieres vaciar la cesta?")) return
    this.servicioTienda.vaciarCarrito().subscribe(res => this.respuesta(res))
  }

  // Tras cualquier cambio se muestra el mensaje y se recarga la lista
  private respuesta(res: RespuestaCarrito) {
    this.servicioTienda.mostrarAviso(res.mensaje, res.ok)
    this.cargarCarrito()
  }
}
