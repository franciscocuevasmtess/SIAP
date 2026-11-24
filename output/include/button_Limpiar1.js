Runner.buttonEvents["Limpiar1"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Limpiar1';
	
	if ( !pageObj.buttonEventBefore['Limpiar1'] ) {
		pageObj.buttonEventBefore['Limpiar1'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
			var ajax = ctrl;

		}
	}
	
	if ( !pageObj.buttonEventAfter['Limpiar1'] ) {
		pageObj.buttonEventAfter['Limpiar1'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
location.href="idiomas_list.php";
		}
	}
	
	$('a[id="Limpiar1"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Limpiar1" + "_" + Runner.genId();
		
		// create object
		var button_Limpiar1 = new Runner.form.Button({
			id: this.id ,
			btnName: "Limpiar1"
		});
		
		// init
		button_Limpiar1.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

