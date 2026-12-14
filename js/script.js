const checkboxes = document.querySelectorAll(".chk-servicio");
const spanSubtotal = document.getElementById("cot-subtotal");
const spanDescuento = document.getElementById("cot-descuento");
const spanTotal = document.getElementById("cot-total");
const btnGuardarPaquete = document.getElementById("btn-guardar-paquete");
const btnLimpiarCotizador = document.getElementById("btn-limpiar-cotizador");
const msgCotizador = document.getElementById("msg-cotizador");


function calcularCotizacion() {
 let subtotal = 0;
 const elegidos = [];


 checkboxes.forEach((chk) => {
   if (chk.checked) {
     subtotal += Number(chk.dataset.precio);
     elegidos.push(chk.dataset.nombre);
   }
 });


 // 10% de descuento si supera $250
 const descuento = subtotal > 250 ? subtotal * 0.10 : 0;
 const total = subtotal - descuento;


 if (spanSubtotal) spanSubtotal.textContent = subtotal.toFixed(2);
 if (spanDescuento) spanDescuento.textContent = descuento.toFixed(2);
 if (spanTotal) spanTotal.textContent = total.toFixed(2);


 return { elegidos, total };
}


if (checkboxes.length > 0) {
 checkboxes.forEach((chk) => chk.addEventListener("change", calcularCotizacion));


 if (btnGuardarPaquete) {
   btnGuardarPaquete.addEventListener("click", () => {
     const { elegidos, total } = calcularCotizacion();
     if (elegidos.length === 0) {
       msgCotizador.textContent = "Selecciona al menos un servicio antes de continuar.";
       return;
     }
     // Guardamos en localStorage para precargar agendar.html
     localStorage.setItem("barberia_paquete", JSON.stringify({
       descripcion: elegidos.join(" + "),
       total: total.toFixed(2)
     }));
     window.location.href = "agendar.html";
   });
 }


 if (btnLimpiarCotizador) {
   btnLimpiarCotizador.addEventListener("click", () => {
     checkboxes.forEach((chk) => (chk.checked = false));
     localStorage.removeItem("barberia_paquete");
     msgCotizador.textContent = "";
     calcularCotizacion();
   });
 }
}


// --- 2. LÓGICA DE AGENDAR CITA (agendar.html) ---
const formAgendar = document.getElementById("form-agendar");
const selectorServicio = document.getElementById("selector-servicio");
const inputServicio = document.getElementById("servicio");
const inputPrecio = document.getElementById("precio");
const inputFecha = document.getElementById("fecha");


if (formAgendar) {
 // Evitar fechas pasadas en el calendario
 const hoy = new Date().toISOString().split("T")[0];
 if (inputFecha) inputFecha.min = hoy;


 // Mostrar mensajes si PHP redirigió con error
 const params = new URLSearchParams(window.location.search);
 const alertaUrl = document.getElementById("alerta-url");
 if (params.get("error") === "datos_invalidos" && alertaUrl) {
   alertaUrl.innerHTML = '<p class="alerta-error">Revisa que todos los campos estén completos y el teléfono tenga 10 dígitos.</p>';
 }


 // Recuperar paquete desde localStorage si el usuario viene de servicios.html
 const paqueteGuardado = localStorage.getItem("barberia_paquete");
 if (paqueteGuardado) {
   const datos = JSON.parse(paqueteGuardado);
   const opcionPersonalizada = document.getElementById("opcion-personalizada");
   if (opcionPersonalizada) {
     opcionPersonalizada.hidden = false;
     opcionPersonalizada.value = datos.descripcion;
     opcionPersonalizada.dataset.precio = datos.total;
     opcionPersonalizada.textContent = `${datos.descripcion} ($${datos.total})`;
     selectorServicio.value = datos.descripcion;
     inputServicio.value = datos.descripcion;
     inputPrecio.value = datos.total;
   }
 }


 // Actualizar precio al cambiar el selector manualmente
 if (selectorServicio) {
   selectorServicio.addEventListener("change", () => {
     const opcion = selectorServicio.options[selectorServicio.selectedIndex];
     inputServicio.value = opcion.value;
     inputPrecio.value = Number(opcion.dataset.precio).toFixed(2);
   });
 }


 // Validación previa al envío POST
 formAgendar.addEventListener("submit", (e) => {
   const cliente = document.getElementById("cliente").value.trim();
   const telefono = document.getElementById("telefono").value.trim();
   const errorAgendar = document.getElementById("error-agendar");


   if (cliente.length < 3) {
     e.preventDefault();
     errorAgendar.textContent = "Escribe un nombre válido de al menos 3 caracteres.";
     return;
   }
   if (!/^[0-9]{10}$/.test(telefono)) {
     e.preventDefault();
     errorAgendar.textContent = "El teléfono debe tener exactamente 10 números.";
     return;
   }


   // Limpiamos el paquete temporal al confirmar envío
   localStorage.removeItem("barberia_paquete");
 });
}


// --- 3. FORMULARIO DE CONTACTO (contacto.html) ---
const formContacto = document.getElementById("form-contacto");
if (formContacto) {
 formContacto.addEventListener("submit", (e) => {
   e.preventDefault();
   const nombre = document.getElementById("contacto-nombre").value.trim();
   const resp = document.getElementById("respuesta-contacto");
   resp.textContent = `¡Gracias ${nombre}! Tu mensaje fue recibido. Te responderemos pronto.`;
   formContacto.reset();
 });
}

