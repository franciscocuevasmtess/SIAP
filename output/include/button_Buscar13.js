Runner.buttonEvents["Buscar13"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Buscar13';
	
	if ( !pageObj.buttonEventBefore['Buscar13'] ) {
		pageObj.buttonEventBefore['Buscar13'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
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
	
	if ( !pageObj.buttonEventAfter['Buscar13'] ) {
		pageObj.buttonEventAfter['Buscar13'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
location.href="designaciones_list.php?q=(des_cod_personal~equal~"+result['cod_personal']+")&load=true";
		}
	}
	
	$('a[id="Buscar13"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Buscar13" + "_" + Runner.genId();
		
		// create object
		var button_Buscar13 = new Runner.form.Button({
			id: this.id ,
			btnName: "Buscar13"
		});
		
		// init
		button_Buscar13.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

