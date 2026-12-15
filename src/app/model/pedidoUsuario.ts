export class pedidoUsuario{
    id: number = -1
    nombre_completo: string = ""
    direccion: string = ""
    codigo_postal: string = ""
    pais: string = ""
    tipo_pago: string = ""
    tipo_tarjeta: string | null = null      
    fecha_pedido: string = ""                
    total: number = 0
    estado: 'pendiente' | 'pagado' | 'enviado' | 'entregado' | 'cancelado' | 'reembolsado' = 'pendiente'
}
