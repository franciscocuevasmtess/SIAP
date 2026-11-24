Runner.buttonEvents["Limpiar2"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Limpiar2';
	
	if ( !pageObj.buttonEventBefore['Limpiar2'] ) {
		pageObj.buttonEventBefore['Limpiar2'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
			var ajax = ctrl;

		}
	}
	
	if ( !pageObj.buttonEventAfter['Limpiar2'] ) {
		pageObj.buttonEventAfter['Limpiar2'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
location.href = "vacaciones_list.php";

		}
	}
	
	$('a[id="Limpiar2"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Limpiar2" + "_" + Runner.genId();
		
		// create object
		var button_Limpiar2 = new Runner.form.Button({
			id: this.id ,
			btnName: "Limpiar2"
		});
		
		// init
		button_Limpiar2.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

