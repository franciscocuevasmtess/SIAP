Runner.buttonEvents["New_Button3"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'New_Button3';
	
	if ( !pageObj.buttonEventBefore['New_Button3'] ) {
		pageObj.buttonEventBefore['New_Button3'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
			var ajax = ctrl;
//// Put your code here.
//params["txt"] = "Hello";
//ajax.setMessage("Sending request to server...");
// // Uncomment the following line to prevent execution of "Server" and "Client After" events.
// // return false;


// Capturamos el valor del input select2 
var codPersonal = $("#personales").val();

if (!codPersonal) {
	Swal.fire({
		icon: 'warning',
		title: 'Advertencia',
		text: 'Debes seleccionar un funcionario para buscar',
	});
    
	return false; // Evita que el formulario se envíe
} else {
	params['cod_personal'] = codPersonal;
}
		}
	}
	
	if ( !pageObj.buttonEventAfter['New_Button3'] ) {
		pageObj.buttonEventAfter['New_Button3'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
//// Put your code here.
//var message = result["txt"] + " !!!";
//ajax.setMessage(message);


location.href="legajos_list.php?q=(leg_cod_personal~equal~"+result['cod_personal']+")&load=true";

		}
	}
	
	$('a[id="New_Button3"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "New_Button3" + "_" + Runner.genId();
		
		// create object
		var button_New_Button3 = new Runner.form.Button({
			id: this.id ,
			btnName: "New_Button3"
		});
		
		// init
		button_New_Button3.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

