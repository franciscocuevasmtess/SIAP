Runner.buttonEvents["Atras"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Atras';
	
	if ( !pageObj.buttonEventBefore['Atras'] ) {
		pageObj.buttonEventBefore['Atras'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
			var ajax = ctrl;

		}
	}
	
	if ( !pageObj.buttonEventAfter['Atras'] ) {
		pageObj.buttonEventAfter['Atras'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
window.location.href="marcaciones_mensuales_list.php";
		}
	}
	
	$('a[id="Atras"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Atras" + "_" + Runner.genId();
		
		// create object
		var button_Atras = new Runner.form.Button({
			id: this.id ,
			btnName: "Atras"
		});
		
		// init
		button_Atras.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

