Runner.buttonEvents["Limpiar7"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Limpiar7';
	
	if ( !pageObj.buttonEventBefore['Limpiar7'] ) {
		pageObj.buttonEventBefore['Limpiar7'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
			var ajax = ctrl;

		}
	}
	
	if ( !pageObj.buttonEventAfter['Limpiar7'] ) {
		pageObj.buttonEventAfter['Limpiar7'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
location.href="usuarios_list.php";
		}
	}
	
	$('a[id="Limpiar7"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Limpiar7" + "_" + Runner.genId();
		
		// create object
		var button_Limpiar7 = new Runner.form.Button({
			id: this.id ,
			btnName: "Limpiar7"
		});
		
		// init
		button_Limpiar7.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

