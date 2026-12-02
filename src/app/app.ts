import { Component, signal } from '@angular/core';
import { RouterOutlet, RouterLinkWithHref, RouterLinkActive, Router } from '@angular/router';
import { ServicioTienda } from './servicio-tienda';

@Component({
  imports: [RouterOutlet, RouterLinkWithHref, RouterLinkActive],
  selector: 'app-root',
  styleUrl: './app.css',
  templateUrl: './app.html',
})
export class App {
  
  constructor(private router:Router, public servicioTienda: ServicioTienda){}
  ngOnInit(){
    this.router.navigate(['/productos']);
    // Cargar el carrito al entrar para que el contador de la cabecera salga bien
    this.servicioTienda.obtenerProductosCarrito().subscribe()
  }

}
