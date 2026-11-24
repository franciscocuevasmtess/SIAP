Runner.buttonEvents["Limpiar4"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Limpiar4';
	
	if ( !pageObj.buttonEventBefore['Limpiar4'] ) {
		pageObj.buttonEventBefore['Limpiar4'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
			var ajax = ctrl;

		}
	}
	
	if ( !pageObj.buttonEventAfter['Limpiar4'] ) {
		pageObj.buttonEventAfter['Limpiar4'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
location.href="observaciones_list.php";
		}
	}
	
	$('a[id="Limpiar4"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Limpiar4" + "_" + Runner.genId();
		
		// create object
		var button_Limpiar4 = new Runner.form.Button({
			id: this.id ,
			btnName: "Limpiar4"
		});
		
		// init
		button_Limpiar4.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

