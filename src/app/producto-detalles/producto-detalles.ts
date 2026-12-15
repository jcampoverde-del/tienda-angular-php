import { Component, signal } from '@angular/core';
import { Producto } from '../model/producto';
import { ServicioTienda } from '../servicio-tienda';
import { ActivatedRoute, RouterLink } from '@angular/router';
import { Carrusel } from '../carrusel/carrusel';

@Component({
  imports: [Carrusel, RouterLink],
  selector: 'app-producto-detalles',
  styleUrl: './producto-detalles.css',
  templateUrl: './producto-detalles.html',
})
export class ProductoDetalles {

  producto = signal<Producto | null>(null)

  constructor(private servicioTienda:ServicioTienda, private activateRouter:ActivatedRoute){}

  ngOnInit():void{
    const id_producto = Number (this.activateRouter.snapshot.paramMap.get("id"))
    this.servicioTienda.obtenerProductoPorId(id_producto).subscribe(res => this.producto.set(res))
  }

  rutasImagenes(): string[] {
    return (this.producto()?.imagenes ?? []).map(img => this.servicioTienda.rutaImagen(img))
  }
}
