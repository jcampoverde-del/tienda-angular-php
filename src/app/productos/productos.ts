import { Component, computed, signal } from '@angular/core';
import { ServicioTienda } from '../servicio-tienda';
import { Producto } from '../model/producto';
import { Carrusel } from '../carrusel/carrusel';
import { RespuestaCarrito } from '../model/carrito';

@Component({
  imports: [Carrusel],
  selector: 'app-productos',
  styleUrl: './productos.css',
  templateUrl: './productos.html',
})
export class Productos {

  Producto = signal<Producto[]>([]);

  // Texto del buscador y lista filtrada (se recalcula sola al cambiar cualquiera de los dos)
  busqueda = signal('');
  productosFiltrados = computed(() => {
    const texto = this.normalizar(this.busqueda());
    if (texto === '') return this.Producto();
    return this.Producto().filter(p =>
      this.normalizar([p.nombre, p.descripcion, p.marca, p.categoria].join(' ')).includes(texto)
    );
  });

  constructor(private servicioTienda: ServicioTienda) { }

  ngOnInit() {
    this.servicioTienda.obtenerProducto().subscribe(res => this.listarProducto(res))
  }

  listarProducto(res: Producto[]): void {
    //codigo para mostrar los productos
    this.Producto.set(res)
  }

  buscar(evento: Event) {
    this.busqueda.set((evento.target as HTMLInputElement).value)
  }

  // El PHP devuelve los numeros como texto ("0"), por eso se convierte con Number
  hayStock(p: Producto): boolean {
    return Number(p.stock) > 0
  }

  // Minusculas y sin tildes, para que "proteina" encuentre "Proteína"
  private normalizar(texto: string): string {
    return texto.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').trim()
  }

  agregarAlCarrito(id: number | undefined, inputCantidad: HTMLInputElement) {
    if (id === undefined) return
    const cantidad = Math.floor(inputCantidad.valueAsNumber)
    if (!(cantidad >= 1)) {
      this.servicioTienda.mostrarAviso("Indica una cantidad de 1 o más.", false)
      return
    }
    this.servicioTienda.agregarProductoCarrito(id, cantidad).subscribe({
      next: res => this.respuestaCarrito(res, inputCantidad),
      error: () => this.servicioTienda.mostrarAviso("No se pudo conectar con el servidor.", false)
    })
  }

  respuestaCarrito(res: RespuestaCarrito, inputCantidad: HTMLInputElement) {
    this.servicioTienda.mostrarAviso(res.mensaje, res.ok)
    if (res.ok) inputCantidad.value = "1"
  }

  // Rutas de las imagenes del producto para el carrusel
  rutasImagenes(p: Producto): string[] {
    return (p.imagenes ?? []).map(img => this.servicioTienda.rutaImagen(img))
  }
}
