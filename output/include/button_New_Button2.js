Runner.buttonEvents["New_Button2"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'New_Button2';
	
	if ( !pageObj.buttonEventBefore['New_Button2'] ) {
		pageObj.buttonEventBefore['New_Button2'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
			var ajax = ctrl;
// ============================================================
// OBTENER CONTROLES DEL FORMULARIO
// ============================================================

var decisionRRHH = Runner.getControl(pageid, 'rrhh_resultado_decision');
var nombre_completo = Runner.getControl(pageid, 'nombre_completo');
var fecha_desde = Runner.getControl(pageid, 'fecha_desde');
var fecha_hasta = Runner.getControl(pageid, 'fecha_hasta');
var hora_desde = Runner.getControl(pageid, 'hora_desde');
var hora_hasta = Runner.getControl(pageid, 'hora_hasta');
var rrhh_motivo_rechazo = Runner.getControl(pageid, 'rrhh_motivo_rechazo');
var per_ci = Runner.getControl(pageid, 'per_ci');

var valorDecision = decisionRRHH ? decisionRRHH.getValue() : "";


// ============================================================
// VALIDAR QUE RRHH HAYA TOMADO UNA DECISIÓN
// ============================================================
if (!valorDecision || valorDecision === "PENDIENTE") {

    Swal.fire({
        title: "Atención",
        text: "Debe seleccionar si APRUEBA o RECHAZA el permiso antes de continuar.",
        icon: "warning",
        confirmButtonText: "Entendido"
    });

    return false;
}


// ============================================================
// ENVIAR LA DECISIÓN AL EVENTO SERVER DEL BOTÓN
// ============================================================
//
// IMPORTANTE:
// Todavía NO guardamos.
// Primero el servidor verificará el correo si se trata
// de un rechazo.
//
params["decision_rrhh"] = valorDecision;


// ============================================================
// PREPARAR RESUMEN
// ============================================================

params["resumen_html"] = `
<div style="text-align:left">
    <b>Número Documento:</b>
    ${per_ci ? per_ci.getValue() : ''}
    <br>
    <b>Funcionario:</b>
    ${nombre_completo ? nombre_completo.getValue() : ''}
    <br>
    <b>Desde:</b>
    ${fecha_desde ? fecha_desde.getValue() : ''}
    ${hora_desde ? hora_desde.getValue() : ''}
    <br>
    <b>Hasta:</b>
    ${fecha_hasta ? fecha_hasta.getValue() : ''}
    ${hora_hasta ? hora_hasta.getValue() : ''}
    <br>
    <hr>
    <b>Decisión RRHH:</b>
    ${valorDecision}
    <br>
    <b>Motivo del rechazo RRHH:</b>
    ${rrhh_motivo_rechazo ? rrhh_motivo_rechazo.getValue() : ''}
    <br>
</div>
`;


// ============================================================
// IMPORTANTE
// ============================================================
//
// TRUE permite que PHPRunner ejecute ahora:
//
//     Client Before
//          ↓
//     Server
//          ↓
//     Client After
//
//
return true;

		}
	}
	
	if ( !pageObj.buttonEventAfter['New_Button2'] ) {
		pageObj.buttonEventAfter['New_Button2'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
// ============================================================
// DATOS DEVUELTOS POR EL SERVIDOR
// ============================================================
var decision = params["decision_rrhh"];

var esRechazo = (decision === "❌ Rechazar" || decision === "RECHAZADO");


// ============================================================
// RECHAZO SIN CORREO INSTITUCIONAL
// ============================================================
//if (esRechazo && result["requiere_email"] && !result["tiene_email"]) {
if (result["requiere_email"] && !result["tiene_email"]) {
	var nombreFuncionario = result["nombre_funcionario"] ? result["nombre_funcionario"] : "el funcionario";
	var codigoFuncionario = result["per_cod"] ? result["per_cod"] : "";
	var emailActual = result["email"] ? result["email"] : "No registrado";
	
	var accionSeleccionada = esRechazo ? "rechazar" : "aprobar";
	
	Swal.fire({
		title: "Correo institucional requerido",
		/*
		html: `
			<div style="text-align:left; line-height:1.6;">
				<p>
					No es posible <b>rechazar esta solicitud</b>
					porque el funcionario:
				</p>
				<div style="
                    padding:15px;
                    margin:15px 0;
                    background:#fff3cd;
                    border:1px solid #ffe69c;
                    border-radius:6px;
                ">
					<b>Funcionario:</b>
					${nombreFuncionario}
					<br>
					<b>ID Funcionario:</b>
               ${codigoFuncionario}
               <br>
					<b>Correo institucional:</b>
					${emailActual}
				</div>
				<p>
					Para poder rechazar la solicitud es necesario
					que el funcionario tenga registrado un
					<b>correo electrónico institucional válido</b>
					en el SIAP.
				</p>
				<p>
					El personal de Recursos Humanos debe actualizar
					primeramente el correo institucional del funcionario
					desde el sistema y luego volver a procesar esta
					solicitud.
				</p>
				<p style="margin-bottom:0;">
					<b>La solicitud no ha sido modificada ni rechazada.</b>
            </p>
            </div>
        `,
			*/
			html: `
			<div style="text-align:left; line-height:1.6;">
				<p>
					No es posible
					<b>${accionSeleccionada} esta solicitud</b>
					porque el funcionario no posee un
					correo electrónico institucional válido
					registrado en el SIAP.
			  </p>
			  <div style="
					padding:15px;
					margin:15px 0;
					background:#fff3cd;
					border:1px solid #ffe69c;
					border-radius:6px;
			  ">
					<b>Funcionario:</b>
					${nombreFuncionario}
					<br>
					<b>ID Funcionario:</b>
					${codigoFuncionario}
					<br>
					<b>Correo institucional:</b>
					${emailActual}
			  </div>
			  <p>
					Para procesar la solicitud es necesario
					actualizar primeramente el correo
					institucional del funcionario.
			  </p>
			  <p>
					Luego de actualizarlo, vuelva a procesar
					esta solicitud.
			  </p>
			  <p style="margin-bottom:0;">
					<b>
						 La solicitud no ha sido modificada.
					</b>
			  </p>
		 </div>
		`,
        icon: "warning",
        confirmButtonColor: "#198754",
        confirmButtonText: "Entendido",
        allowOutsideClick: false,
        allowEscapeKey: false
	});
	
	// ========================================================
   // MUY IMPORTANTE:
   // NO ejecutamos saveButton1.
   // ========================================================

   return;
}


// ============================================================
// SI LLEGAMOS HASTA ACÁ:
//
// - Es una APROBACIÓN
//
// o
//
// - Es un RECHAZO y el funcionario SÍ tiene email.
//
// Ahora mostramos la confirmación normal.
// ============================================================

Swal.fire({
    title: "Confirmar Resolución",
    html: params["resumen_html"],
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#198754",
    cancelButtonColor: "#d33",
    confirmButtonText: "Sí, Confirmar",
    cancelButtonText: "Cancelar"
}).then((resultConfirmacion) => {
	
	if (resultConfirmacion.isConfirmed) {
		Swal.fire({
			title: "Procesando...",
			text: "Guardando resolución...",
			icon: "info",
			showConfirmButton: false,
			allowOutsideClick: false
		});
		
		// ====================================================
      // RECIÉN AHORA GUARDAMOS
      // ====================================================
		$("#saveButton1").click();
	}
});

		}
	}
	
	$('a[id="New_Button2"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "New_Button2" + "_" + Runner.genId();
		
		// create object
		var button_New_Button2 = new Runner.form.Button({
			id: this.id ,
			btnName: "New_Button2"
		});
		
		// init
		button_New_Button2.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

