Runner.buttonEvents["Buscar"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Buscar';
	
	if ( !pageObj.buttonEventBefore['Buscar'] ) {
		pageObj.buttonEventBefore['Buscar'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
			var ajax = ctrl;
// Boton Buscar

// Capturamos el valor del input select2 
var codPersonal = $("#personales").val();
//console.log("Boton-Buscar.Client-Before.codPersonal: " + codPersonal);

if (!codPersonal) {
	//console.log("Boton-Buscar.Client-Before.if: " + codPersonal);
	
	Swal.fire({
		icon: 'warning',
		title: 'Advertencia',
		text: 'Debes seleccionar un funcionario para buscar',
	});
	
	return false; // Evita que el formulario se envíe
	
} else {
	//console.log("Boton-Buscar.Client-Before.else: " + codPersonal);
	params['cod_personal'] = codPersonal;
}


		}
	}
	
	if ( !pageObj.buttonEventAfter['Buscar'] ) {
		pageObj.buttonEventAfter['Buscar'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
// console.log("Boton-Buscar.Client-After.location.href: " + "legajos_list.php?q=(leg_cod_personal~equal~"+result['cod_personal']+")&load=true");

// Enviamos a la página con los parámetros de búsqueda 
location.href = "legajos_list.php?q=(leg_cod_personal~equal~"+result['cod_personal']+")&load=true";


		}
	}
	
	$('a[id="Buscar"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Buscar" + "_" + Runner.genId();
		
		// create object
		var button_Buscar = new Runner.form.Button({
			id: this.id ,
			btnName: "Buscar"
		});
		
		// init
		button_Buscar.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

