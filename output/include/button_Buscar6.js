Runner.buttonEvents["Buscar6"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Buscar6';
	
	if ( !pageObj.buttonEventBefore['Buscar6'] ) {
		pageObj.buttonEventBefore['Buscar6'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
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
	
	if ( !pageObj.buttonEventAfter['Buscar6'] ) {
		pageObj.buttonEventAfter['Buscar6'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
//Enviamos a la pagina con los paramatros de busqueda 
location.href="observaciones_comisionamiento_list.php?q=(obs_funcionario~equal~"+result['cod_personal']+")&load=true";


		}
	}
	
	$('a[id="Buscar6"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Buscar6" + "_" + Runner.genId();
		
		// create object
		var button_Buscar6 = new Runner.form.Button({
			id: this.id ,
			btnName: "Buscar6"
		});
		
		// init
		button_Buscar6.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

