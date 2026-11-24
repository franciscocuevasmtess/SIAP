Runner.buttonEvents["Buscar3"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Buscar3';
	
	if ( !pageObj.buttonEventBefore['Buscar3'] ) {
		pageObj.buttonEventBefore['Buscar3'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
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
	
	if ( !pageObj.buttonEventAfter['Buscar3'] ) {
		pageObj.buttonEventAfter['Buscar3'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
//Enviamos a la pagina con los paramatros de busqueda 
location.href="contratos_list.php?q=(con_cod_personal~equal~"+result['cod_personal']+")&load=true";




		}
	}
	
	$('a[id="Buscar3"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Buscar3" + "_" + Runner.genId();
		
		// create object
		var button_Buscar3 = new Runner.form.Button({
			id: this.id ,
			btnName: "Buscar3"
		});
		
		// init
		button_Buscar3.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

