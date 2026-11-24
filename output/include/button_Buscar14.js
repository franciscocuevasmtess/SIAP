Runner.buttonEvents["Buscar14"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Buscar14';
	
	if ( !pageObj.buttonEventBefore['Buscar14'] ) {
		pageObj.buttonEventBefore['Buscar14'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
			var ajax = ctrl;
//boton buscar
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
	
	if ( !pageObj.buttonEventAfter['Buscar14'] ) {
		pageObj.buttonEventAfter['Buscar14'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
//Enviamos a la pagina con los paramatros de busqueda 
location.href="ocurrencias_list.php?q=(ocu_cod_persona~equal~"+result['cod_personal']+")&load=true";


		}
	}
	
	$('a[id="Buscar14"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Buscar14" + "_" + Runner.genId();
		
		// create object
		var button_Buscar14 = new Runner.form.Button({
			id: this.id ,
			btnName: "Buscar14"
		});
		
		// init
		button_Buscar14.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

