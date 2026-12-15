import { Component, computed, signal } from '@angular/core';
import { ServicioTienda } from '../servicio-tienda';
import { Producto } from '../model/producto';
import { Carrusel } from '../carrusel/carrusel';
import { RespuestaCarrito } from '../model/carrito';
import { Router } from '@angular/router';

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

  // Seccion elegida: "" es "Todos los productos"
  seccion = signal('');

  // Secciones: las categorias que hay en los productos, sin repetir y en orden alfabetico
  secciones = computed(() =>
    [...new Set(this.Producto().map(p => p.categoria ?? '').filter(c => c !== ''))].sort()
  );

  productosFiltrados = computed(() => {
    const texto = this.normalizar(this.busqueda());
    return this.Producto().filter(p =>
      (this.seccion() === '' || p.categoria === this.seccion()) &&
      this.normalizar([p.nombre, p.descripcion, p.marca, p.categoria].join(' ')).includes(texto)
    );
  });

  // Cuantos productos hay en una seccion (para el numero de cada boton)
  cuantos(categoria: string): number {
    return this.Producto().filter(p => p.categoria === categoria).length
  }

  constructor(private servicioTienda: ServicioTienda, private router:Router) { }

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
  verDetalles(id:number | undefined){
    if (id === undefined) return
    // el id va en la ruta: /productos-detalles/5 (se lee con paramMap.get("id"))
    this.router.navigate(["productos-detalles", id])
  }
}
