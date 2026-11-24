Runner.buttonEvents["Buscar5"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Buscar5';
	
	if ( !pageObj.buttonEventBefore['Buscar5'] ) {
		pageObj.buttonEventBefore['Buscar5'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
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
	
	if ( !pageObj.buttonEventAfter['Buscar5'] ) {
		pageObj.buttonEventAfter['Buscar5'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
location.href="tolerancias_especiales_list.php?q=(tol_cod_personal~equal~"+result['cod_personal']+")&load=true";
		}
	}
	
	$('a[id="Buscar5"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Buscar5" + "_" + Runner.genId();
		
		// create object
		var button_Buscar5 = new Runner.form.Button({
			id: this.id ,
			btnName: "Buscar5"
		});
		
		// init
		button_Buscar5.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

