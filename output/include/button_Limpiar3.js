Runner.buttonEvents["Limpiar3"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Limpiar3';
	
	if ( !pageObj.buttonEventBefore['Limpiar3'] ) {
		pageObj.buttonEventBefore['Limpiar3'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
			var ajax = ctrl;

		}
	}
	
	if ( !pageObj.buttonEventAfter['Limpiar3'] ) {
		pageObj.buttonEventAfter['Limpiar3'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
location.href="tolerancias_especiales_list.php";

		}
	}
	
	$('a[id="Limpiar3"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Limpiar3" + "_" + Runner.genId();
		
		// create object
		var button_Limpiar3 = new Runner.form.Button({
			id: this.id ,
			btnName: "Limpiar3"
		});
		
		// init
		button_Limpiar3.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

