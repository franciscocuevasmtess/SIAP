Runner.buttonEvents["Regresar_login"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Regresar_login';
	
	if ( !pageObj.buttonEventBefore['Regresar_login'] ) {
		pageObj.buttonEventBefore['Regresar_login'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
			var ajax = ctrl;

		}
	}
	
	if ( !pageObj.buttonEventAfter['Regresar_login'] ) {
		pageObj.buttonEventAfter['Regresar_login'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
url = "login.php";
window.location.replace(url);
		}
	}
	
	$('a[id="Regresar_login"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Regresar_login" + "_" + Runner.genId();
		
		// create object
		var button_Regresar_login = new Runner.form.Button({
			id: this.id ,
			btnName: "Regresar_login"
		});
		
		// init
		button_Regresar_login.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

