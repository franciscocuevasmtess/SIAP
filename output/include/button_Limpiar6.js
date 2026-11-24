Runner.buttonEvents["Limpiar6"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Limpiar6';
	
	if ( !pageObj.buttonEventBefore['Limpiar6'] ) {
		pageObj.buttonEventBefore['Limpiar6'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
			var ajax = ctrl;

		}
	}
	
	if ( !pageObj.buttonEventAfter['Limpiar6'] ) {
		pageObj.buttonEventAfter['Limpiar6'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
//Enviamos a la pagina con los paramatros de busqueda 
location.href="observaciones_comisionamiento_list.php";


		}
	}
	
	$('a[id="Limpiar6"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Limpiar6" + "_" + Runner.genId();
		
		// create object
		var button_Limpiar6 = new Runner.form.Button({
			id: this.id ,
			btnName: "Limpiar6"
		});
		
		// init
		button_Limpiar6.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

