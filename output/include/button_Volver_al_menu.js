Runner.buttonEvents["Volver_al_menu"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Volver_al_menu';
	
	if ( !pageObj.buttonEventBefore['Volver_al_menu'] ) {
		pageObj.buttonEventBefore['Volver_al_menu'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
			var ajax = ctrl;
location.href="menu.php";
		}
	}
	
	if ( !pageObj.buttonEventAfter['Volver_al_menu'] ) {
		pageObj.buttonEventAfter['Volver_al_menu'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;

		}
	}
	
	$('a[id="Volver_al_menu"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Volver_al_menu" + "_" + Runner.genId();
		
		// create object
		var button_Volver_al_menu = new Runner.form.Button({
			id: this.id ,
			btnName: "Volver_al_menu"
		});
		
		// init
		button_Volver_al_menu.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

