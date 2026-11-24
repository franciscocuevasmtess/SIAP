Runner.buttonEvents["Buscar9"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Buscar9';
	
	if ( !pageObj.buttonEventBefore['Buscar9'] ) {
		pageObj.buttonEventBefore['Buscar9'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
			var ajax = ctrl;
var codPersonal = $("#personales").val();
var codMes = $("#mes").val();
var codAnho = $("#anho").val();

if (!codPersonal) {
      Swal.fire({
          icon: 'warning',
          title: 'Advertencia',
          text: 'Debes seleccionar un funcionario para buscar',
      });
      return false; // Evita que el formulario se envíe
  }

if (!codMes) {
      Swal.fire({
          icon: 'warning',
          title: 'Advertencia',
          text: 'Debes seleccionar un mes',
      });
      return false; // Evita que el formulario se envíe
  }

if (!codAnho) {
      Swal.fire({
          icon: 'warning',
          title: 'Advertencia',
          text: 'Debes seleccionar un año',
      });
      return false; // Evita que el formulario se envíe
  }

//cargamos en la variable params los datos para pasar al session 
params['reg_cod_persona']=codPersonal;
params['reg_anho']=codAnho;
params['reg_mes']=codMes;
		}
	}
	
	if ( !pageObj.buttonEventAfter['Buscar9'] ) {
		pageObj.buttonEventAfter['Buscar9'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
window.location.href="marcaciones_mensuales_list.php";
		}
	}
	
	$('a[id="Buscar9"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Buscar9" + "_" + Runner.genId();
		
		// create object
		var button_Buscar9 = new Runner.form.Button({
			id: this.id ,
			btnName: "Buscar9"
		});
		
		// init
		button_Buscar9.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

