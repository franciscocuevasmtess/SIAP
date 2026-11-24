Runner.buttonEvents["Buscar1"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Buscar1';
	
	if ( !pageObj.buttonEventBefore['Buscar1'] ) {
		pageObj.buttonEventBefore['Buscar1'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
			var ajax = ctrl;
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
	
	if ( !pageObj.buttonEventAfter['Buscar1'] ) {
		pageObj.buttonEventAfter['Buscar1'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
location.href="idiomas_list.php?q=(personales_per_cod~equal~"+result['cod_personal']+")&load=true";
		}
	}
	
	$('a[id="Buscar1"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Buscar1" + "_" + Runner.genId();
		
		// create object
		var button_Buscar1 = new Runner.form.Button({
			id: this.id ,
			btnName: "Buscar1"
		});
		
		// init
		button_Buscar1.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

