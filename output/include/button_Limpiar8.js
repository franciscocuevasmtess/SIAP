Runner.buttonEvents["Limpiar8"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Limpiar8';
	
	if ( !pageObj.buttonEventBefore['Limpiar8'] ) {
		pageObj.buttonEventBefore['Limpiar8'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
			var ajax = ctrl;

		}
	}
	
	if ( !pageObj.buttonEventAfter['Limpiar8'] ) {
		pageObj.buttonEventAfter['Limpiar8'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
location.href="ocurrencias_reporte_list.php";
		}
	}
	
	$('a[id="Limpiar8"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Limpiar8" + "_" + Runner.genId();
		
		// create object
		var button_Limpiar8 = new Runner.form.Button({
			id: this.id ,
			btnName: "Limpiar8"
		});
		
		// init
		button_Limpiar8.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

