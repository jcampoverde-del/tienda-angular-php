export class Producto {
  id?: number = -1;
  nombre?: string = '';
  descripcion?: string = '';
  categoria?: string = '';
  marca?: string = '';
  precio?: number = 0;
  stock?: number = 0;
  peso?: number = 0;
  fecha_creacion?: Date = new Date();
  imagenes?: string[] = [];   // nombres de archivo en server/imagenes/
}
