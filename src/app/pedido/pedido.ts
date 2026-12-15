import { Component } from '@angular/core';
import { pedidoUsuario } from '../model/pedidoUsuario';
import { FormsModule } from '@angular/forms';
import { ServicioTienda } from '../servicio-tienda';
import { Router } from '@angular/router';

@Component({
  imports: [FormsModule],
  selector: 'app-pedido',
  styleUrl: './pedido.css',
  templateUrl: './pedido.html',
})
export class Pedido {

  pedidoUsuario:pedidoUsuario = new pedidoUsuario()

  // Datos de pago: solo se usan para comprobarlos aqui, NO se envian al servidor
  // ni se guardan en la base de datos (un numero de tarjeta o un CVV nunca se guardan)
  datosPago = {
    titular: "",
    numero_tarjeta: "",
    caducidad: "",        // el input type="month" lo da como "2027-05"
    cvv: "",
    email_paypal: "",
    telefono: ""
  }

  ibanTienda = "ES12 3456 7890 1234 5678 9012 (cuenta de ejemplo)"

  error = ""

  constructor(private servicioTinda:ServicioTienda, private router:Router){

  }

  registrarPedido(){
    this.error = this.validar()
    if (this.error != "") {
      return
    }
    console.log(this.pedidoUsuario)
    this.servicioTinda.regitrarPedido(this.pedidoUsuario).subscribe(res => this.respuestaRegistrarPedido(res))
  }

  respuestaRegistrarPedido(res:string){
    alert(res)
    // solo se sale del formulario si el pedido se ha guardado
    if (res.startsWith("Pedido registrado")) {
      this.router.navigate(["productos"])
    }
  }

  // Devuelve el primer error que encuentre, o "" si todo esta bien
  validar(): string {
    const p = this.pedidoUsuario
    const d = this.datosPago

    // Mismas reglas que comprueba registrar-pedido.php
    if (p.nombre_completo.trim().length < 3) return "Escribe tu nombre completo (mínimo 3 letras)."
    if (p.direccion.trim().length < 5) return "Escribe la dirección de envío (mínimo 5 caracteres)."
    if (!/^[A-Za-z0-9 -]{3,15}$/.test(p.codigo_postal.trim())) return "El código postal no es válido."
    if (p.pais.trim().length < 2) return "Escribe el país."
    if (p.tipo_pago == "") return "Elige una forma de pago."

    // Con tarjeta solo se pide elegir el tipo (el servidor lo necesita).
    // Los datos de la tarjeta (numero, caducidad, cvv) no se validan.
    if (p.tipo_pago == "tarjeta") {
      if (!p.tipo_tarjeta) return "Elige el tipo de tarjeta."
    }

    if (p.tipo_pago == "paypal") {
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(d.email_paypal)) return "Escribe un email de PayPal válido."
    }

    if (p.tipo_pago == "transferencia") {
      if (d.titular.trim() == "") return "Escribe el titular de la cuenta desde la que harás la transferencia."
    }

    if (p.tipo_pago == "contrareembolso") {
      if (!/^\d{9}$/.test(d.telefono.replace(/\s/g, ""))) return "El teléfono debe tener 9 cifras."
    }

    // Si no se paga con tarjeta, no se manda tipo de tarjeta
    if (p.tipo_pago != "tarjeta") p.tipo_tarjeta = null

    return ""
  }
}
