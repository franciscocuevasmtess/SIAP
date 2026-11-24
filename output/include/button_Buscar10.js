Runner.buttonEvents["Buscar10"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Buscar10';
	
	if ( !pageObj.buttonEventBefore['Buscar10'] ) {
		pageObj.buttonEventBefore['Buscar10'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
			var ajax = ctrl;
var reloj=Runner.getControl(pageid,'reg_reloj'); 
if(reloj.getValue()){
	params["reloj"]=reloj.getValue();
	return true;
}else{
	alert("Seleccione un reloj");
	return false;
}
		}
	}
	
	if ( !pageObj.buttonEventAfter['Buscar10'] ) {
		pageObj.buttonEventAfter['Buscar10'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
location.href="importar_marcaciones_import.php?";
		}
	}
	
	$('a[id="Buscar10"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Buscar10" + "_" + Runner.genId();
		
		// create object
		var button_Buscar10 = new Runner.form.Button({
			id: this.id ,
			btnName: "Buscar10"
		});
		
		// init
		button_Buscar10.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

