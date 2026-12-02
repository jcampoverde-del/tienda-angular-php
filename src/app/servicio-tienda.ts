import { HttpClient } from '@angular/common/http';
import { inject, Injectable, isDevMode } from '@angular/core';
import { Observable } from 'rxjs';
import { Producto } from './model/producto';

@Injectable({ providedIn: 'root' })
export class ServicioTienda {

    ruta_server_local = "/server/"
    ruta_server_hosting = "tienda-angular-php/server/"


    // Con "ng serve" (desarrollo) se usa la ruta local que redirige el proxy;
    // con "ng build" (produccion, lo que se sube al hosting) la del hosting
    ruta_server = isDevMode() ? this.ruta_server_local : this.ruta_server_hosting
    private http = inject(HttpClient);

    obtenerProducto():Observable<Producto[]>{
        return this.http.get<Producto[]>(this.ruta_server + "rest/obtener-productos.php")

    }

    agregarProductoCarrito(id: number): Observable<string> {
        // responseType 'text' porque el PHP responde texto plano, no JSON
        return this.http.get(this.ruta_server + "rest/agregar-producto-carrito.php?idProducto=" + id,
            { responseType: 'text' })
    }

}
