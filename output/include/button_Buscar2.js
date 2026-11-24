Runner.buttonEvents["Buscar2"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Buscar2';
	
	if ( !pageObj.buttonEventBefore['Buscar2'] ) {
		pageObj.buttonEventBefore['Buscar2'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
			var ajax = ctrl;
var codPersonal = $("#personales").val();

if (!codPersonal) {
	Swal.fire({
		icon: 'warning',
		title: 'Advertencia',
		text: 'Debes seleccionar un funcionario para buscar',
	});
	
	return false; // Evita que el formulario se envíe
} else {
	params['cod_personal'] = codPersonal;
}

		}
	}
	
	if ( !pageObj.buttonEventAfter['Buscar2'] ) {
		pageObj.buttonEventAfter['Buscar2'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
location.href = "vacaciones_list.php?q=(vac_cod_personal~equal~"+result['cod_personal']+")&load=true";

		}
	}
	
	$('a[id="Buscar2"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Buscar2" + "_" + Runner.genId();
		
		// create object
		var button_Buscar2 = new Runner.form.Button({
			id: this.id ,
			btnName: "Buscar2"
		});
		
		// init
		button_Buscar2.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

