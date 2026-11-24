Runner.buttonEvents["Buscar11"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Buscar11';
	
	if ( !pageObj.buttonEventBefore['Buscar11'] ) {
		pageObj.buttonEventBefore['Buscar11'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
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
	
	if ( !pageObj.buttonEventAfter['Buscar11'] ) {
		pageObj.buttonEventAfter['Buscar11'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
//Enviamos a la pagina con los paramatros de busqueda 
location.href="turnos_list.php?q=(tur_cod_personal~equal~"+result['cod_personal']+")&load=true";
		}
	}
	
	$('a[id="Buscar11"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Buscar11" + "_" + Runner.genId();
		
		// create object
		var button_Buscar11 = new Runner.form.Button({
			id: this.id ,
			btnName: "Buscar11"
		});
		
		// init
		button_Buscar11.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

