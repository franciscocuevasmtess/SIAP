Runner.buttonEvents["Buscar7"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Buscar7';
	
	if ( !pageObj.buttonEventBefore['Buscar7'] ) {
		pageObj.buttonEventBefore['Buscar7'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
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
	
	if ( !pageObj.buttonEventAfter['Buscar7'] ) {
		pageObj.buttonEventAfter['Buscar7'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
//Enviamos a la pagina con los paramatros de busqueda 
location.href="usuarios_list.php?q=(usu_personal~equal~"+result['cod_personal']+")&load=true";



		}
	}
	
	$('a[id="Buscar7"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Buscar7" + "_" + Runner.genId();
		
		// create object
		var button_Buscar7 = new Runner.form.Button({
			id: this.id ,
			btnName: "Buscar7"
		});
		
		// init
		button_Buscar7.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

