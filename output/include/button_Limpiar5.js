Runner.buttonEvents["Limpiar5"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Limpiar5';
	
	if ( !pageObj.buttonEventBefore['Limpiar5'] ) {
		pageObj.buttonEventBefore['Limpiar5'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
			var ajax = ctrl;

		}
	}
	
	if ( !pageObj.buttonEventAfter['Limpiar5'] ) {
		pageObj.buttonEventAfter['Limpiar5'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
// Enviamos a la pagina con los paramatros de busqueda 
location.href = "legajos_list.php";


		}
	}
	
	$('a[id="Limpiar5"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Limpiar5" + "_" + Runner.genId();
		
		// create object
		var button_Limpiar5 = new Runner.form.Button({
			id: this.id ,
			btnName: "Limpiar5"
		});
		
		// init
		button_Limpiar5.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

