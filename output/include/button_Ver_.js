Runner.buttonEvents["Ver_"] = function( pageObj, proxy, pageid ) {
	//register a new button
	pageObj.buttonNames[ pageObj.buttonNames.length ] = 'Ver_';
	
	if ( !pageObj.buttonEventBefore['Ver_'] ) {
		pageObj.buttonEventBefore['Ver_'] = function( params, ctrl, pageObj, proxy, pageid, rowData, row, submit ) {		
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
	
	if ( !pageObj.buttonEventAfter['Ver_'] ) {
		pageObj.buttonEventAfter['Ver_'] = function( result, ctrl, pageObj, proxy, pageid, rowData, row, params ) {
			var ajax = ctrl;
window.location.href="registro_entrada_salida_usuarios_list.php";
		}
	}
	
	$('a[id="Ver_"]').each( function() {
		if ( $(this).closest('.gridRowAdd').length ) {
			return;
		}
		
		this.id = "Ver_" + "_" + Runner.genId();
		
		// create object
		var button_Ver_ = new Runner.form.Button({
			id: this.id ,
			btnName: "Ver_"
		});
		
		// init
		button_Ver_.init( {args: [ pageObj, proxy, pageid ]} );
	});
};

