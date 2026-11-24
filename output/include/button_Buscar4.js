Runner.buttonEvents["Buscar4"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Buscar4';
	
	if ( !pageObj.buttonEventBefore['Buscar4'] ) {
		pageObj.buttonEventBefore['Buscar4'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
			var ajax = ctrl;
//Capturamos el valor del input select2 
	var codPersonal = $("#personales").val();
  if (!codPersonal) {
      Swal.fire({
          icon: 'warning',
          title: 'Advertencia',
          text: 'Debes seleccionar un funcionario para buscar',
      });
      return false; // Evita que el formulario se envíe
  }else{
		params['cod_personal']= codPersonal;
	}
		}
	}
	
	if ( !pageObj.buttonEventAfter['Buscar4'] ) {
		pageObj.buttonEventAfter['Buscar4'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
location.href="observaciones_list.php?q=(obs_cod_personal~equal~"+result['cod_personal']+")&load=true";
		}
	}
	
	$('a[id="Buscar4"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Buscar4" + "_" + Runner.genId();
		
		// create object
		var button_Buscar4 = new Runner.form.Button({
			id: this.id ,
			btnName: "Buscar4"
		});
		
		// init
		button_Buscar4.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

