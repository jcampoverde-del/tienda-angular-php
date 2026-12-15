import { HttpClient } from '@angular/common/http';
import { inject, Injectable, isDevMode, signal } from '@angular/core';
import { Observable, tap } from 'rxjs';
import { Producto } from './model/producto';
import { ElementoCarrito, RespuestaCarrito } from './model/carrito';
import { pedidoUsuario } from './model/pedidoUsuario';

@Injectable({ providedIn: 'root' })
export class ServicioTienda {
    
    

    ruta_server_local = "/server/"
    // Relativa al <base href="/tienda-angular-php/"> que pone "ng build" (ver angular.json)
    ruta_server_hosting = "server/"


    // Con "ng serve" (desarrollo) se usa la ruta local que redirige el proxy;
    // con "ng build" (produccion, lo que se sube al hosting) la del hosting
    ruta_server = isDevMode() ? this.ruta_server_local : this.ruta_server_hosting
    private http = inject(HttpClient);

    // Unidades en el carrito, para el contador de la cabecera
    unidadesCarrito = signal(0);

    // Aviso flotante que se muestra unos segundos (lo pinta app.html)
    aviso = signal<{ texto: string, ok: boolean } | null>(null);
    private temporizadorAviso?: ReturnType<typeof setTimeout>;

    mostrarAviso(texto: string, ok = true) {
        this.aviso.set({ texto, ok })
        clearTimeout(this.temporizadorAviso)
        this.temporizadorAviso = setTimeout(() => this.aviso.set(null), 3000)
    }

    obtenerProducto():Observable<Producto[]>{
        return this.http.get<Producto[]>(this.ruta_server + "rest/obtener-productos.php")

    }

    // ---------- Carrito ----------
    // Los PHP del carrito responden JSON: {ok, mensaje, unidades}

    agregarProductoCarrito(id: number, cantidad: number): Observable<RespuestaCarrito> {
        return this.http.post<RespuestaCarrito>(this.ruta_server + "rest/agregar-producto-carrito.php",
            // 2º parametro: los datos que se envian (el PHP los lee con php://input)
            { "id": id, "cantidad": cantidad }
        ).pipe(tap(res => this.unidadesCarrito.set(res.unidades)))
    }

    obtenerProductosCarrito(): Observable<ElementoCarrito[]> {
        return this.http.get<ElementoCarrito[]>(this.ruta_server + "rest/obtener-productos-carrito.php")
            .pipe(tap(lista => this.unidadesCarrito.set(
                lista.reduce((total, e) => total + Number(e.cantidad), 0)
            )))
    }

    cambiarCantidadCarrito(id: number, cantidad: number): Observable<RespuestaCarrito> {
        return this.http.post<RespuestaCarrito>(this.ruta_server + "rest/cambiar-cantidad-carrito.php",
            { "id": id, "cantidad": cantidad }
        ).pipe(tap(res => this.unidadesCarrito.set(res.unidades)))
    }

    borrarProductoCarrito(id: number): Observable<RespuestaCarrito> {
        return this.http.post<RespuestaCarrito>(this.ruta_server + "rest/borrar-producto-carrito.php",
            { "id": id }
        ).pipe(tap(res => this.unidadesCarrito.set(res.unidades)))
    }

    vaciarCarrito(): Observable<RespuestaCarrito> {
        return this.http.post<RespuestaCarrito>(this.ruta_server + "rest/borrar-carrito.php", {})
            .pipe(tap(res => this.unidadesCarrito.set(res.unidades)))
    }

    // Ruta de una imagen guardada en server/imagenes
    rutaImagen(archivo: string): string {
        return this.ruta_server + "imagenes/" + archivo
    }
    regitrarPedido(pedidoUsuario: pedidoUsuario):Observable<string> {
      return this.http.post<string>(this.ruta_server + "rest/registrar-pedido.php", pedidoUsuario)
    }

    obtenerProductoPorId(id_producto: number):Observable<Producto> {
      return this.http.get<Producto>(this.ruta_server + "rest/obtener-producto-por-id.php?id=" + id_producto)
    }
}
