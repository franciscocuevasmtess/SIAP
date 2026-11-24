Runner.buttonEvents["Buscar8"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Buscar8';
	
	if ( !pageObj.buttonEventBefore['Buscar8'] ) {
		pageObj.buttonEventBefore['Buscar8'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
			var ajax = ctrl;
var ctrlFuncionario = Runner.getControl(pageid, 'reg_funcionario_buscar');
params['reg_cod_persona']=ctrlFuncionario.getValue();

var ctrlAnho = Runner.getControl(pageid, 'reg_anho_buscar');
params['reg_anho']=ctrlAnho.getValue();

var ctrlMes = Runner.getControl(pageid, 'reg_mes_buscar');
params['reg_mes']=ctrlMes.getValue();



if(ctrlFuncionario.getValue()==''){
	alert("seleccione un Funcionario");
	return false;
}
if(ctrlAnho.getValue()==''){
	alert("seleccione un Año");
	return false;
}
if(ctrlMes.getValue()==''){
	alert("seleccione un Mes");
	return false;
}





		}
	}
	
	if ( !pageObj.buttonEventAfter['Buscar8'] ) {
		pageObj.buttonEventAfter['Buscar8'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
window.location.href="marcaciones_mensuales_list.php";
		}
	}
	
	$('a[id="Buscar8"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Buscar8" + "_" + Runner.genId();
		
		// create object
		var button_Buscar8 = new Runner.form.Button({
			id: this.id ,
			btnName: "Buscar8"
		});
		
		// init
		button_Buscar8.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

