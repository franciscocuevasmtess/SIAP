Runner.buttonEvents["Limpiar"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Limpiar';
	
	if ( !pageObj.buttonEventBefore['Limpiar'] ) {
		pageObj.buttonEventBefore['Limpiar'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
			var ajax = ctrl;

		}
	}
	
	if ( !pageObj.buttonEventAfter['Limpiar'] ) {
		pageObj.buttonEventAfter['Limpiar'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
location.href="ocurrencias_list.php";
		}
	}
	
	$('a[id="Limpiar"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Limpiar" + "_" + Runner.genId();
		
		// create object
		var button_Limpiar = new Runner.form.Button({
			id: this.id ,
			btnName: "Limpiar"
		});
		
		// init
		button_Limpiar.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

