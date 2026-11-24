Runner.buttonEvents["Buscar12"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Buscar12';
	
	if ( !pageObj.buttonEventBefore['Buscar12'] ) {
		pageObj.buttonEventBefore['Buscar12'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
			var ajax = ctrl;
//Capturamos el valor del input select2 
var codPersonal = $("#personales").val();
var tipos_ocurrencias = $("#tipos_ocurrencias").val();
  	

params['cod_personal']= codPersonal;
params['tipos_ocurrencias']= tipos_ocurrencias;
	


		}
	}
	
	if ( !pageObj.buttonEventAfter['Buscar12'] ) {
		pageObj.buttonEventAfter['Buscar12'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
if (result['tipos_ocurrencias'] && result['cod_personal']) {
   
    location.href = "ocurrencias_reporte_list.php?q=(ocu_cod_persona~equal~" + result['cod_personal'] + ")(ocu_tipo~equal~" + result['tipos_ocurrencias'] + ")&load=true";
} else if (result['cod_personal']) {
   
    location.href = "ocurrencias_reporte_list.php?q=(ocu_cod_persona~equal~" + result['cod_personal'] + ")&load=true";
} else if (result['tipos_ocurrencias']) {
   
    location.href = "ocurrencias_reporte_list.php?q=(ocu_tipo~equal~" + result['tipos_ocurrencias'] + ")&load=true";
} else {
   
    Swal.fire({
        icon: 'error',
        title: 'Ningún campo seleccionado',
        text: 'Favor seleccionar uno o más campos para buscar',
        confirmButtonText: 'Aceptar'
    });
	return false;
}
		}
	}
	
	$('a[id="Buscar12"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Buscar12" + "_" + Runner.genId();
		
		// create object
		var button_Buscar12 = new Runner.form.Button({
			id: this.id ,
			btnName: "Buscar12"
		});
		
		// init
		button_Buscar12.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

