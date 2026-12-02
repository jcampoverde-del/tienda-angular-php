import { Component, computed, input, signal } from '@angular/core';

/**
 * Muestra una imagen; si recibe varias, las muestra como carrusel
 * con botones anterior/siguiente y puntos de navegación.
 */
@Component({
  selector: 'app-carrusel',
  templateUrl: './carrusel.html',
  styleUrl: './carrusel.css',
})
export class Carrusel {
  imagenes = input<string[]>([]);
  alt = input('');

  indice = signal(0);
  actual = computed(() => this.imagenes()[this.indice()] ?? '');

  anterior() {
    const n = this.imagenes().length;
    this.indice.set((this.indice() - 1 + n) % n);
  }

  siguiente() {
    this.indice.set((this.indice() + 1) % this.imagenes().length);
  }
}
