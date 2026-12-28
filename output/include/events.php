<?php
class eventsBase
{
	var $events = array();
	var $maps = array();
	function exists($event, $table = "")
	{
		if($table == "")
			return (array_key_exists($event,$this->events)!==FALSE);
		else
			return isset($this->events[$event]) && isset($this->events[$event][$table]);
	}

	function existsMap($page)
	{
		return (array_key_exists($page,$this->maps)!==FALSE);
	}
}

class class_GlobalEvents extends eventsBase
{
	function __construct()
	{
	// fill list of events
		$this->events["AfterSuccessfulLogin"]=true;


		$this->events["BeforeLogin"]=true;


		$this->events["ModifyMenuItem"]=true;


//	onscreen events
		$this->events["public_personales_snippet"] = true;
		$this->events["public_personales_snippet1"] = true;
		$this->events["public_legajos_snippet"] = true;
		$this->events["public_idiomas_snippet"] = true;
		$this->events["public_ocurrencias_snippet"] = true;
		$this->events["public_tolerancias_especiales_snippet"] = true;
		$this->events["public_vacaciones_snippet"] = true;
		$this->events["public_contratos_snippet"] = true;
		$this->events["public_observaciones_snippet"] = true;
		$this->events["public_tolerancias_especiales_snippet1"] = true;
		$this->events["public_observaciones_comisionamiento_snippet"] = true;
		$this->events["public_usuarios_snippet"] = true;
		$this->events["marcaciones_mensuales_snippet"] = true;
		$this->events["marcaciones_snippet"] = true;
		$this->events["tabla"] = true;
		$this->events["marcaciones_informe_diario_snippet"] = true;
		$this->events["tabla1"] = true;
		$this->events["marcaciones_fechas_snippet"] = true;
		$this->events["tabla2"] = true;
		$this->events["marcaciones_funcionarios_snippet"] = true;
		$this->events["tabla3"] = true;
		$this->events["public_registro_entrada_salida_usuarios_snippet"] = true;
		$this->events["public_personales_snippet2"] = true;
		$this->events["funcionarios_snippet"] = true;
		$this->events["public_turnos_snippet"] = true;
		$this->events["public_turnos_snippet1"] = true;
		$this->events["public_turnos_snippet2"] = true;
		$this->events["public_tolerancias_especiales_snippet2"] = true;
		$this->events["ocurrencias_reporte_snippet"] = true;
		$this->events["marcaciones_resumen_general_snippet"] = true;
		$this->events["public_designaciones_snippet"] = true;
		$this->events["public_registro_entrada_salida_usuarios_snippet1"] = true;
		$this->events["_global__snippet"] = true;
		$this->events["_global__snippet1"] = true;
		$this->events["_global__snippet2"] = true;
		$this->events["public_legajos_snippet1"] = true;
		$this->events["public_legajos_snippet2"] = true;
		$this->events["vacacion_snippet"] = true;



		}

//	handlers

		
		
		
		
		
		
				// After successful login
function AfterSuccessfulLogin($username, $password, &$data, $pageObject)
{

		/*
$consulta_personal = "SELECT usu_personal 
												FROM usuarios 
												WHERE usu_usuario = '$username'";
$_SESSION["consulta"] = $consulta_personal;
$resultado_personal = CustomQuery($consulta_personal);
$personal = db_fetch_array($resultado_personal);
$_SESSION["id_usuario"] = $personal["usu_personal"];


$consulta_nombre = "SELECT usu_nombre, 
															CONCAT(usu_nombre, ' (', usu_usuario, ')') AS usu_usuario_concatenado 
											FROM usuarios 
											WHERE usu_usuario = '$username'";
$_SESSION["consulta_nombre"] = $consulta_nombre;
$resultado_nombre = CustomQuery($consulta_nombre);
$personal_nombre = db_fetch_array($resultado_nombre);
$_SESSION['UserName'] = $personal_nombre['usu_usuario_concatenado'];
*/

$sql_usuarios = "SELECT usu_personal,
													usu_nombre,
													CONCAT(usu_nombre, ' (', usu_usuario, ')') AS usu_usuario_concatenado
									FROM public.usuarios 
									WHERE usu_usuario = '$username'";
$result_usuarios = DB::Query($sql_usuarios);
$data_usuarios = $result_usuarios->fetchAssoc();
$_SESSION["id_usuario"] = $data_usuarios["usu_personal"];
$_SESSION["UserName"] = $data_usuarios["usu_usuario_concatenado"];


if ($_SESSION['UserData']['rol'] == 1) {
	header("Location: personales_list.php");
	exit();
} else {
	header("Location: registro_entrada_salida_usuarios_list.php");
	exit();
}

;		
} // function AfterSuccessfulLogin

		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		

		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		

		
		
		
		
		
				// Before login
function BeforeLogin(&$username, &$password, &$message, $pageObject, &$values)
{

		if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$loginType = $_POST['loginType'];
	$username = pg_escape_string($_POST['username']); 
	$password = $_POST['password']; 
	
	if ($loginType == "normal") {
		return true; 
	} elseif ($loginType == "correo") {
		// Extraer solo el nombre de usuario sin el dominio
		$cleanUsername = explode('@', $username)[0]; 
		
		// Iniciar conexión y autenticación con LDAP usando el usuario y la contraseña ingresados
		$ldap_host = "ldap://192.168.14.252";
		$ldap_port = 389;
		$ldap_user = "uid=" . $cleanUsername . ",ou=people,dc=mtess,dc=gov,dc=py"; 
		$ldap_password = $password; 
		
		// Conectar al servidor LDAP
		$ldap_conn = ldap_connect($ldap_host, $ldap_port);
		if (!$ldap_conn) {
			$message = "Error: No se pudo conectar al servidor.";
		}
		
		// Configurar opciones LDAP
		ldap_set_option($ldap_conn, LDAP_OPT_PROTOCOL_VERSION, 3);
		ldap_set_option($ldap_conn, LDAP_OPT_REFERRALS, 0);
		
		// Autenticar el usuario
		if (@ldap_bind($ldap_conn, $ldap_user, $ldap_password)) {
			// Si la autenticación es exitosa, realizar la consulta SQL
			$consulta_correo = "SELECT TRIM(usu_usuario) AS usu_usuario, 
																			TRIM(usu_contrasenha) AS usu_contrasenha 
															FROM usuarios 
															WHERE TRIM(usu_correo) = '$username'";
			$resultado_correo = CustomQuery($consulta_correo);
     $personal = db_fetch_array($resultado_correo);
			
			if ($personal) {
				// Asignar los valores obtenidos a las variables $username y $password
				$username = $personal['usu_usuario'];
				$password = $personal['usu_contrasenha'];
				ldap_close($ldap_conn); 
				$_SESSION['error_ldap']	= false;
				return true; 
     } else {
				$message = "Error: No se encontró el correo en la base de datos.";
				$_SESSION['error_ldap']	= true; 
				ldap_close($ldap_conn);
				return false;
			}
		} else {
			$message = "Error al iniciar sesión con su correo y contraseña, verifique.";
			$_SESSION['error_ldap']	= true; 
			ldap_close($ldap_conn);
			return false;
		}
	}
}

;		
} // function BeforeLogin

		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		

		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		

		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
				// Menu item: Modify
function ModifyMenuItem(&$menuItem)
{

		
/*
 * Ocultar el menú RE/RA a usuarios sin permiso.
 */
$url = $menuItem->getUrl();
$titulo = $menuItem->getTitle();

if ($url === 're_ra_configuracion.php' || $url === 're_ra_operacion.php' || $titulo === 'RE/RA') {
    $permisosReRa = Security::getPermissions('siap_calculo.version_reglas');
    if (empty($permisosReRa['S'])) {
        return false;
    }
}

return true;
;		
} // function ModifyMenuItem

		
		
		
		
		
		
		

//	onscreen events
	function event_public_personales_snippet(&$params)
	{
	echo "<pre>";
print_r($_SESSION);
	;
}
	function event_public_personales_snippet1(&$params)
	{
	$selectedValue = '';
if (isset($_GET['q'])) {
    $query = $_GET['q'];
    // Usar explode para obtener el valor después de '~~'
    $parts = explode('~~', $query);
    if (count($parts) > 1) {
        $selectedValue = $parts[1];
        $selectedValue = preg_replace('/[^\d]/', '', $selectedValue);
    }
}

// text
$text = isset($_GET["text"]) ? $_GET["text"] : '';

$str = '<link rel="stylesheet" href="plugins/controles/select2/css/select2.min.css" type="text/css">
<link rel="stylesheet" href="plugins/controles/select2/css/select2-bootstrap.min.css" type="text/css">
<script type="text/javascript" src="templates_c/select2-es.min.js?40957"></script>';

$str .= '<div class="form-group">
            <label for="funcionarios">Funcionario</label>
            <select class="form-control funcionarios" id="funcionarios" name="funcionarios">
            </select>
						
        </div>
			<button id="resetButton" class="btn btn-default">Limpiar</button>
<script>
    $(document).ready(function() {
        $("#funcionarios").select2({
            tags: false,
            placeholder: "Seleccionar",
            allowClear: true,
            multiple: false,
            language: "es",
            theme: "bootstrap",
            ajax: {
                url: "select2_personales.php",
                dataType: "json",
                delay: 250,
                data: function (params) {
                    return {
                        page: params.page || 1,
                        term: params.term
                    };
                },
                processResults: function (data, params) {
                    return {
                        results: data.results,
                        pagination: {
                            more: data.pagination.more // Indicamos si hay más resultados
                        }
                    };
                },
                cache: true
            },
            minimumInputLength: 0
        });

        // Si hay un valor seleccionado previamente
        var selectedValue = "' . $selectedValue . '";
        var text = "' . $text . '";
        
        if (selectedValue && text) {
            setTimeout(function() {
                $("#funcionarios").select2("open");
								 $("#funcionarios").select2("close");
            }, 1000);

            // Asigna el valor y texto seleccionados
            $("#funcionarios").append($("<option>", {
                value: selectedValue,
                text: text,
                selected: true
            })).trigger("change");
        }

        $("#funcionarios").on("change", function() {
            var selectedValue = $(this).val(); // ID seleccionado
            var selectedText = $("#funcionarios option:selected").text(); // Texto seleccionado
            if (selectedValue) {
                window.location.href = "personales_list.php?q=(per_cod~between~" + selectedValue + "~~" + selectedValue + ")&text=" + encodeURIComponent(selectedText);
            }
        });

				// Maneja el clic en el botón de reset
        $("#resetButton").on("click", function() {
            window.location.href = "personales_list.php";
        });
    });
</script>';

echo $str;
	;
}
	function event_public_legajos_snippet(&$params)
	{
	//function debug_to_console($data, $context = 'Debug in Console') {
//	ob_start();
//	$output  = 'console.info(\'' . $context . ':\');';
//	$output .= 'console.log(' . json_encode($data) . ');';
//	$output  = sprintf('<script>%s</script>', $output);
//	echo $output;
//}

//debug_to_console("GroupID: " . $_SESSION['GroupID']);
//debug_to_console("id_usuario: " . $_SESSION['id_usuario']);

// Si es rol 3 asigna codigo de funcionario al where
if ($_SESSION['GroupID'] == 3) {
	$where = "WHERE (per_estado = 1) and per_cod = " . $_SESSION["id_usuario"];
} else {
	$where = "WHERE (per_estado = 1)";
}
//debug_to_console("where: " . $where);

$str = '<link rel="stylesheet" href="plugins/controles/select2/css/select2.min.css" type="text/css"><link rel="stylesheet" href="plugins/controles/select2/css/select2-bootstrap.min.css" type="text/css"><script type="text/javascript" src="templates_c/select2-es.min.js?40957"></script>';
$str .= '<label for="personales">Funcionario</label>'; 
$str .= "<select class='form-control' id='personales' name='personales'><option></option>";

$strSQL = "SELECT per_cod, 
										per_nombre || ' ' || per_apellido || ' (' || per_cod || ') ' || '(' || per_ci || ')' AS full_details 
						FROM personales 
						$where 
						ORDER BY per_cod";
//debug_to_console("strSQL: " . $strSQL);
$rs = CustomQuery($strSQL);

while ($data = db_fetch_array($rs)) {
	$selected = ($data["per_cod"] == $_SESSION["id_usuario"]) ? 'selected' : '';
	$str .= "<option value='" . $data["per_cod"] . "' $selected>" . $data["full_details"] . "</option>";
}

$str .= "</select>";

$str .= "<input type='hidden' id='id_usuario' name='id_usuario' value='" . $_SESSION["id_usuario"] . "'>";
$str .= "<input type='hidden' id='group_id' name='group_id' value='" . $_SESSION['GroupID'] . "'>";

$str .= "
	<script>
		$.fn.modal.Constructor.prototype.enforceFocus = function() {};
		$.fn.select2.defaults.set( 'theme', 'bootstrap' );
		$('#personales').select2({
			tags: false,
			placeholder: 'Seleccionar Funcionario',
			allowClear: true,
			multiple: false,
			language: 'es',
		}); 
	</script>";

echo $str;

	;
}
	function event_public_idiomas_snippet(&$params)
	{
	
if(empty($_GET['load'])){
    $_SESSION["cod_personal"] = '';	
}


$str = '<link rel="stylesheet" href="plugins/controles/select2/css/select2.min.css" type="text/css"><link rel="stylesheet" href="plugins/controles/select2/css/select2-bootstrap.min.css" type="text/css"><script type="text/javascript" src="templates_c/select2-es.min.js?40957"></script>';
$str .= '<label for="personales">Funcionario</label>'; 
$str .= "<select class='form-control' id='personales' name='personales'><option></option>";
	
$strSQL = "SELECT per_cod,
				  per_nombre || ' ' || per_apellido || ' (' || per_cod || ') ' || '(' || per_ci || ')' AS full_details
				  FROM personales
				 WHERE (per_estado = 1)
				ORDER BY per_cod";

$rs = CustomQuery($strSQL);

while ($data = db_fetch_array($rs)) {
  $selected = ($data["per_cod"] == $_SESSION["cod_personal"]) ? 'selected' : '';
  $str .= "<option value='" . $data["per_cod"] . "' $selected>" . $data["full_details"] . "</option>";
}

$str .= "</select>";

$str .= "<script>
	$.fn.modal.Constructor.prototype.enforceFocus = function() {};
	$.fn.select2.defaults.set( 'theme', 'bootstrap' );


$('#personales').select2({
			 tags: false,
		   placeholder: 'Seleccionar Funcionario',
		   allowClear: true,
		   multiple: false,
		   language: 'es',
			 }); 
</script>";


echo $str;

	;
}
	function event_public_ocurrencias_snippet(&$params)
	{
	if(empty($_GET['load'])){
    $_SESSION["cod_personal"] = '';	
}


$str = '<link rel="stylesheet" href="plugins/controles/select2/css/select2.min.css" type="text/css"><link rel="stylesheet" href="plugins/controles/select2/css/select2-bootstrap.min.css" type="text/css"><script type="text/javascript" src="templates_c/select2-es.min.js?40957"></script>';
$str = '<link rel="stylesheet" href="plugins/controles/select2/css/select2.min.css" type="text/css"><link rel="stylesheet" href="plugins/controles/select2/css/select2-bootstrap.min.css" type="text/css"><script type="text/javascript" src="templates_c/select2-es.min.js?40957"></script>';
$str .= '<div class="row">';
$str .= '<div class="col-md-8">';
$str .= '<div class="form-group">';
$str .= '<label for="personales">Funcionario</label>'; 
$str .= "<select class='form-control' id='personales' name='personales'><option></option>";
	
$strSQL = "SELECT per_cod,
				  per_nombre || ' ' || per_apellido || ' (' || per_cod || ') ' || '(' || per_ci || ')' AS full_details
				  FROM personales
				 WHERE (per_estado = 1)
				ORDER BY per_cod";

$rs = CustomQuery($strSQL);

while ($data = db_fetch_array($rs)) {
  $selected = ($data["per_cod"] == $_SESSION["cod_personal"]) ? 'selected' : '';
  $str .= "<option value='" . $data["per_cod"] . "' $selected>" . $data["full_details"] . "</option>";
}

$str .= "</select>";
$str .= "</div>";
$str .= "</div>";
$str .= "</div>";
  
$str .='
<script>
   /* $(document).ready(function() {
        $("#personales").change(function() {
            var personales = $(this).val();
            location.href = "ocurrencias_list.php?q=(ocu_cod_persona~equal~" + personales + ")&load=true";
        });
    });*/


	$.fn.modal.Constructor.prototype.enforceFocus = function() {};
	$.fn.select2.defaults.set( "theme", "bootstrap" );


$("#personales").select2({
			 tags: false,
		   placeholder: "Seleccionar Funcionario",
		   allowClear: true,
		   multiple: false,
		   language: "es",
			 }); 

</script>';

echo $str;

	;
}
	function event_public_tolerancias_especiales_snippet(&$params)
	{
	$str = '<link rel="stylesheet" href="plugins/controles/select2/css/select2.min.css" type="text/css"><link rel="stylesheet" href="plugins/controles/select2/css/select2-bootstrap.min.css" type="text/css"><script type="text/javascript" src="templates_c/select2-es.min.js?40957"></script>';
echo $str;
	;
}
	function event_public_vacaciones_snippet(&$params)
	{
	if (empty($_GET['load'])) {
	$_SESSION["cod_personal"] = '';	
}

$str = '<link rel="stylesheet" href="plugins/controles/select2/css/select2.min.css" type="text/css"><link rel="stylesheet" href="plugins/controles/select2/css/select2-bootstrap.min.css" type="text/css"><script type="text/javascript" src="templates_c/select2-es.min.js?40957"></script>';
$str .= '<label for="personales">Funcionario</label>';
$str .= "<select class='form-control' id='personales' name='personales'><option></option>";
$strSQL = "SELECT per_cod,
											per_nombre || ' ' || per_apellido || ' (' || per_cod || ') ' || '(' || per_ci || ')' AS full_details
							FROM personales
							WHERE (per_estado = 1)
							ORDER BY per_cod";
$rs = CustomQuery($strSQL);

while ($data = db_fetch_array($rs)) {
	$selected = ($data["per_cod"] == $_SESSION["cod_personal"]) ? 'selected' : '';
	$str .= "<option value='" . $data["per_cod"] . "' $selected>" . $data["full_details"] . "</option>";
}
$str .= "</select>";

$str .= "
<script>
	$.fn.modal.Constructor.prototype.enforceFocus = function() {};
	$.fn.select2.defaults.set( 'theme', 'bootstrap' );
	
	$('#personales').select2({
		tags: false,
		placeholder: 'Seleccionar Funcionario',
		allowClear: true,
		multiple: false,
		language: 'es',
	});
</script>";

echo $str;
	;
}
	function event_public_contratos_snippet(&$params)
	{
	if(empty($_GET['load'])){
    $_SESSION["cod_personal"] = '';	
}


$str = '<link rel="stylesheet" href="plugins/controles/select2/css/select2.min.css" type="text/css"><link rel="stylesheet" href="plugins/controles/select2/css/select2-bootstrap.min.css" type="text/css"><script type="text/javascript" src="templates_c/select2-es.min.js?40957"></script>';
$str .= '<label for="personales">Funcionario</label>'; 
$str .= "<select class='form-control' id='personales' name='personales'><option></option>";
	
$strSQL = "SELECT
							per_cod,
							per_nombre || ' ' || per_apellido || ' (' || per_cod || ') ' || '(' || per_ci || ')' AS full_details
					  FROM personales
						WHERE (per_estado = 1)
						ORDER BY per_cod";

$rs = CustomQuery($strSQL);

while ($data = db_fetch_array($rs)) {
  $selected = ($data["per_cod"] == $_SESSION["cod_personal"]) ? 'selected' : '';
  $str .= "<option value='" . $data["per_cod"] . "' $selected>" . $data["full_details"] . "</option>";
}

$str .= "</select>";

$str .= "<script>
	$.fn.modal.Constructor.prototype.enforceFocus = function() {};
	$.fn.select2.defaults.set( 'theme', 'bootstrap' );


$('#personales').select2({
			 tags: false,
		   placeholder: 'Seleccionar Funcionario',
		   allowClear: true,
		   multiple: false,
		   language: 'es',
			 }); 
</script>";


echo $str;


	;
}
	function event_public_observaciones_snippet(&$params)
	{
	
if(empty($_GET['load'])){
    $_SESSION["cod_personal"] = '';	
}


$str = '<link rel="stylesheet" href="plugins/controles/select2/css/select2.min.css" type="text/css"><link rel="stylesheet" href="plugins/controles/select2/css/select2-bootstrap.min.css" type="text/css"><script type="text/javascript" src="templates_c/select2-es.min.js?40957"></script>';
$str .= '<label for="personales">Funcionario</label>'; 
$str .= "<select class='form-control' id='personales' name='personales'><option></option>";
	
$strSQL = "SELECT per_cod,
				  per_nombre || ' ' || per_apellido || ' (' || per_cod || ') ' || '(' || per_ci || ')' AS full_details
				  FROM personales
				 WHERE (per_estado = 1)
				ORDER BY per_cod";

$rs = CustomQuery($strSQL);

while ($data = db_fetch_array($rs)) {
  $selected = ($data["per_cod"] == $_SESSION["cod_personal"]) ? 'selected' : '';
  $str .= "<option value='" . $data["per_cod"] . "' $selected>" . $data["full_details"] . "</option>";
}

$str .= "</select>";

$str .= "<script>
	$.fn.modal.Constructor.prototype.enforceFocus = function() {};
	$.fn.select2.defaults.set( 'theme', 'bootstrap' );


$('#personales').select2({
			 tags: false,
		   placeholder: 'Seleccionar Funcionario',
		   allowClear: true,
		   multiple: false,
		   language: 'es',
			 }); 
</script>";


echo $str;
	;
}
	function event_public_tolerancias_especiales_snippet1(&$params)
	{
	if(empty($_GET['load'])){
    $_SESSION["cod_personal"] = '';	
}

$str = '<link rel="stylesheet" href="plugins/controles/select2/css/select2.min.css" type="text/css"><link rel="stylesheet" href="plugins/controles/select2/css/select2-bootstrap.min.css" type="text/css"><script type="text/javascript" src="templates_c/select2-es.min.js?40957"></script>';
$str .= '<div class="row">'; 
$str .= '<div class="col-md-6">';
$str .= '<label for="personales">Funcionario</label>'; 
$str .= "<select class='form-control' id='personales' name='personales'><option></option>";
$strSQL = "SELECT per_cod,
				  per_nombre || ' ' || per_apellido || ' (' || per_cod || ') ' || '(' || per_ci || ')' AS full_details
				FROM personales
				WHERE (per_estado = 1)
				ORDER BY per_cod";
$rs = CustomQuery($strSQL);
while ($data = db_fetch_array($rs)) {
  $selected = ($data["per_cod"] == $_SESSION["cod_personal"]) ? 'selected' : '';
  $str .= "<option value='" . $data["per_cod"] . "' $selected>" . $data["full_details"] . "</option>";
}
$str .= "</select>";
$str .= '</div>';
$str .= '<div class="col-md-6">';
$str .= '<label for="grupo">Grupo</label>';
$str .= '<select id="grupo" name="grupo" class="form-control">';
$str .= '<option value="">Seleccionar Tipo</option>';
$str .= '<option value="G">GENERAL</option>';
$str .= '<option value="I">INDIVIDUAL</option>';
$str .= '</select>';
$str .= '</div>';
$str .= '</div>';


$str .= "<script>
	$.fn.modal.Constructor.prototype.enforceFocus = function() {};
	$.fn.select2.defaults.set( 'theme', 'bootstrap' );


    $('#personales').select2({
                tags: false,
            placeholder: 'Seleccionar Funcionario',
            allowClear: true,
            multiple: false,
            language: 'es',
                }); 

    $('#grupo').change(function() {
        var grupo = $(this).val();
            location.href = 'tolerancias_especiales_list.php?q=(tol_tipo~equal~' + grupo + ')&load=true';
            });             
</script>";


echo $str;
	;
}
	function event_public_observaciones_comisionamiento_snippet(&$params)
	{
	
if(empty($_GET['load'])){
    $_SESSION["cod_personal"] = '';	
}


$str = '<link rel="stylesheet" href="plugins/controles/select2/css/select2.min.css" type="text/css"><link rel="stylesheet" href="plugins/controles/select2/css/select2-bootstrap.min.css" type="text/css"><script type="text/javascript" src="templates_c/select2-es.min.js?40957"></script>';
$str .= '<label for="personales">Funcionario</label>'; 
$str .= "<select class='form-control' id='personales' name='personales'><option></option>";
	
$strSQL = "SELECT per_cod,
				  per_nombre || ' ' || per_apellido || ' (' || per_cod || ') ' || '(' || per_ci || ')' AS full_details
				  FROM personales
				 WHERE (per_estado = 1)
				ORDER BY per_cod";

$rs = CustomQuery($strSQL);

while ($data = db_fetch_array($rs)) {
  $selected = ($data["per_cod"] == $_SESSION["cod_personal"]) ? 'selected' : '';
  $str .= "<option value='" . $data["per_cod"] . "' $selected>" . $data["full_details"] . "</option>";
}

$str .= "</select>";

$str .= "<script>
	$.fn.modal.Constructor.prototype.enforceFocus = function() {};
	$.fn.select2.defaults.set( 'theme', 'bootstrap' );


$('#personales').select2({
			 tags: false,
		   placeholder: 'Seleccionar Funcionario',
		   allowClear: true,
		   multiple: false,
		   language: 'es',
			 }); 
</script>";


echo $str;
	;
}
	function event_public_usuarios_snippet(&$params)
	{
	if(empty($_GET['load'])){
    $_SESSION["cod_personal"] = '';	
}


$str = '<link rel="stylesheet" href="plugins/controles/select2/css/select2.min.css" type="text/css"><link rel="stylesheet" href="plugins/controles/select2/css/select2-bootstrap.min.css" type="text/css"><script type="text/javascript" src="templates_c/select2-es.min.js?40957"></script>';
$str .= '<label for="personales">Funcionario</label>'; 
$str .= "<select class='form-control' id='personales' name='personales'><option></option>";
	
$strSQL = "SELECT per_cod,
				  per_nombre || ' ' || per_apellido || ' (' || per_cod || ') ' || '(' || per_ci || ')' AS full_details
				  FROM personales
				 WHERE (per_estado = 1)
				ORDER BY per_cod";

$rs = CustomQuery($strSQL);

while ($data = db_fetch_array($rs)) {
  $selected = ($data["per_cod"] == $_SESSION["cod_personal"]) ? 'selected' : '';
  $str .= "<option value='" . $data["per_cod"] . "' $selected>" . $data["full_details"] . "</option>";
}

$str .= "</select>";

$str .= "<script>
	$.fn.modal.Constructor.prototype.enforceFocus = function() {};
	$.fn.select2.defaults.set( 'theme', 'bootstrap' );


$('#personales').select2({
			 tags: false,
		   placeholder: 'Seleccionar Funcionario',
		   allowClear: true,
		   multiple: false,
		   language: 'es',
			 }); 
</script>";


echo $str;
	;
}
	function event_marcaciones_mensuales_snippet(&$params)
	{
	
if(empty($_GET['load'])){
    $_SESSION["cod_personal"] = '';    
}

$str = '<link rel="stylesheet" href="plugins/controles/select2/css/select2.min.css" type="text/css"><link rel="stylesheet" href="plugins/controles/select2/css/select2-bootstrap.min.css" type="text/css"><script type="text/javascript" src="templates_c/select2-es.min.js?40957"></script>';
$str .= '<div class="row">'; 
$str .= '<div class="col-md-4 col-sm-4 col-lg-6">';
$str .= '<label for="personales">Funcionario</label>'; 
$str .= "<select class='form-control' id='personales' name='personales'><option></option>";
$strSQL = "SELECT per_cod,
                  per_nombre || ' ' || per_apellido || ' (' || per_cod || ') ' || '(' || per_ci || ')' AS full_details
                FROM personales
                WHERE (per_estado = 1)
                ORDER BY per_cod";
$rs = CustomQuery($strSQL);
while ($data = db_fetch_array($rs)) {
  $selected = ($data["per_cod"] == $_SESSION["funcionario_mensual"]) ? 'selected' : '';
  $str .= "<option value='" . $data["per_cod"] . "' $selected>" . $data["full_details"] . "</option>";
}
$str .= "</select>";
$str .= '</div>';

$str .= '<div class="col-md-4 col-sm-4 col-lg-3">';
$str .= '<label for="mes" class="mr-2">Mes</label>';
$str .= '<select id="mes" name="mes" class="form-control"><option>Seleccione Mes</option>';
$strSQL = "SELECT mes_cod, mes_letras FROM meses ORDER BY mes_cod";
$rs = CustomQuery($strSQL);
while ($data = db_fetch_array($rs)) {
	$selected = ($data["mes_cod"] == $_SESSION["mes_mensual"]) ? 'selected' : '';
  $str .= "<option value='" . $data["mes_cod"] . "' $selected>" . $data["mes_letras"] . "</option>";
}
$str .= '</select>';
$str .= '</div>';

$str .= '<div class="col-md-4 col-sm-4 col-lg-3">';
$str .= '<label for="anho" class="mr-2">Año</label>';
$str .= '<select id="anho" name="anho" class="form-control"><option>Seleccione Año</option>';
$strSQL = "SELECT cod, numero FROM anhos ORDER BY numero";
$rs = CustomQuery($strSQL);
while ($data = db_fetch_array($rs)) {
  $selected = ($data["numero"] == $_SESSION["anho_mensual"]) ? 'selected' : '';
  $str .= "<option value='" . $data["numero"] . "' $selected>" . $data["numero"] . "</option>";
}
$str .= '</select>';
$str .= '</div>';

$str .= '</div>';

$str .= "<script>
    $.fn.modal.Constructor.prototype.enforceFocus = function() {};
    $.fn.select2.defaults.set( 'theme', 'bootstrap' );

    $('#personales').select2({
                tags: false,
            placeholder: 'Seleccionar Funcionario',
            allowClear: true,
            multiple: false,
            language: 'es',
                }); 

    
</script>";

echo $str;
	;
}
	function event_marcaciones_snippet(&$params)
	{
	// Incluir las librerías de Select2 y datatables
$str ='';
ob_start();
include 'include_select2.php';
$str = ob_get_clean();

ob_start();
include 'include_datatables.php'; 
$str .= ob_get_clean();

$str .= '<div class="row">'; 
$str .= '<div class="col-md-4 col-sm-4 col-lg-6">';
$str .= '<label for="personales">Funcionario</label>'; 
$str .= "<select class='form-control' id='personales' name='personales'><option></option>";
$strSQL = "SELECT per_cod,
                  per_nombre || ' ' || per_apellido || ' (' || per_cod || ') ' || '(' || per_ci || ')' AS full_details
                FROM personales
                WHERE (per_estado = 1)
                ORDER BY per_cod";
$rs = CustomQuery($strSQL);
while ($data = db_fetch_array($rs)) {
  $selected = ($data["per_cod"] == $_SESSION["funcionario_mensual"]) ? 'selected' : '';
  $str .= "<option value='" . $data["per_cod"] . "' $selected>" . $data["full_details"] . "</option>";
}
$str .= "</select>";
$str .= '</div>';

$str .= '<div class="col-md-4 col-sm-4 col-lg-3">';
$str .= '<label for="mes" class="mr-2">Mes</label>';
$str .= '<select id="mes" name="mes" class="form-control">
	<option value="">Seleccione Mes</option>';
$strSQL = "SELECT mes_cod, mes_letras FROM meses ORDER BY mes_cod";
$rs = CustomQuery($strSQL);
while ($data = db_fetch_array($rs)) {
	$selected = ($data["mes_cod"] == $_SESSION["mes_mensual"]) ? 'selected' : '';
  $str .= "<option value='" . $data["mes_cod"] . "' $selected>" . $data["mes_letras"] . "</option>";
}
$str .= '</select>';
$str .= '</div>';

$str .= '<div class="col-md-4 col-sm-4 col-lg-3">';
$str .= '<label for="anho" class="mr-2">Año</label>';
$str .= '<select id="anho" name="anho" class="form-control"><option value="">Seleccione Año</option>';
$strSQL = "SELECT cod, numero FROM anhos ORDER BY numero";
$rs = CustomQuery($strSQL);
while ($data = db_fetch_array($rs)) {
  $selected = ($data["numero"] == $_SESSION["anho_mensual"]) ? 'selected' : '';
  $str .= "<option value='" . $data["numero"] . "' $selected>" . $data["numero"] . "</option>";
}
$str .= '</select>';
$str .= '</div>';

$str .= '</div>';

$str .= '<div class="row">';
$str .= '<div class="col-md-12">';
$str .= '<button type="button" id="buscar" class="btn btn-primary">Buscar</button>';
$str .= '</div>';
$str .= '</div>';

$str .= "<script>
    $.fn.modal.Constructor.prototype.enforceFocus = function() {};
    $.fn.select2.defaults.set( 'theme', 'bootstrap' );

    $('#personales').select2({
                tags: false,
            placeholder: 'Seleccionar Funcionario',
            allowClear: true,
            multiple: false,
            language: 'es',
                }); 

		//funcion busqueda ajax
		$('#buscar').on('click', function() {
        var personales = $('#personales').val();
        var mes = $('#mes').val();
        var anho = $('#anho').val();
	
		if (!personales) {
				Swal.fire({
					 icon: 'warning',
					 title: 'Advertencia',
					 text: 'Debes seleccionar un funcionario para buscar',
					 didClose: () => { $('#personales').focus(); }
				});
				return false; 
		  }

		if (!mes) {
				Swal.fire({
					 icon: 'warning',
					 title: 'Advertencia',
					 text: 'Debes seleccionar un mes',
					 didClose: () => { $('#mes').focus(); }
				});
				return false; 
		  }

		if (!anho) {
				Swal.fire({
					 icon: 'warning',
					 title: 'Advertencia',
					 text: 'Debes seleccionar un año',
					 didClose: () => { $('#anho').focus(); }
				});
				return false; 
		  }
		
     $.ajax({
            type: 'POST',
            url: 'marcaciones_list_ajax.php', 
            data: { personales: personales, mes: mes, anho: anho },
            success: function(data) {
                $('#tablaResultados').html(data);
            }
        });
    });
    
</script>";

echo $str;
	;
}
	function event_tabla(&$params)
	{
	
$tabla = '<div class="row">';
$tabla .= '<div class="col-md-12">';
$tabla .='
		<div id="loadingBar" class="progress" style="display:none; margin-top: 20px;">
			<div id="progressBar" class="progress-bar progress-bar-striped active" role="progressbar"
         aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%;">
   
    </div>
	 </div>';
$tabla .= '<div id="tablaResultados">';
$tabla .= '</div>';
$tabla .= '</div>';
$tabla .= '</div>';

echo $tabla;

	;
}
	function event_marcaciones_informe_diario_snippet(&$params)
	{
	// Incluir las librerías de Select2 y datatables
$str ='';
ob_start();
include 'include_select2.php';
$str = ob_get_clean();

ob_start();
include 'include_datatables.php'; 
$str .= ob_get_clean();

$str .= '<div class="row">'; 
$str .= '<div class="col-md-4 col-sm-4 col-lg-6">';
$str .= '<label for="personales">Funcionario</label>'; 
$str .= "<select class='form-control' id='personales' name='personales'><option></option>";
$strSQL = "SELECT per_cod,
                  per_nombre || ' ' || per_apellido || ' (' || per_cod || ') ' || '(' || per_ci || ')' AS full_details
                FROM personales
                WHERE (per_estado = 1)
                ORDER BY per_cod";
$rs = CustomQuery($strSQL);
while ($data = db_fetch_array($rs)) {
  $selected = ($data["per_cod"] == $_SESSION["funcionario_mensual"]) ? 'selected' : '';
  $str .= "<option value='" . $data["per_cod"] . "' $selected>" . $data["full_details"] . "</option>";
}
$str .= "</select>";
$str .= '</div>';

$hoy = date("Y-m-d");

$str .= '<div class="col-md-4 col-sm-4 col-lg-3">';
$str .= '<label for="fecha" class="mr-2">Fecha</label>';
$str .= '<input type="date" id="fecha" name="fecha" class="form-control" value="' . $hoy . '">';
$str .= '</div>';


$str .= '</div>';

$str .= '<div class="row">';
$str .= '<div class="col-md-12">';
$str .= '<button type="button" id="buscar" class="btn btn-primary">Buscar</button>';
$str .= '</div>';
$str .= '</div>';

$str .= "<script>
    $.fn.modal.Constructor.prototype.enforceFocus = function() {};
    $.fn.select2.defaults.set( 'theme', 'bootstrap' );

    $('#personales').select2({
                tags: false,
            placeholder: 'Seleccionar Funcionario',
            allowClear: true,
            multiple: false,
            language: 'es',
                }); 

		//FUNCION DE BUSQUEDA AJAX
		$('#buscar').on('click', function() {
        var personales = $('#personales').val();
        var fecha = $('#fecha').val();
        
	
		if (!personales) {
				Swal.fire({
					 icon: 'warning',
					 title: 'Advertencia',
					 text: 'Debes seleccionar un funcionario para buscar',
					 didClose: () => { $('#personales').focus(); }
				});
				return false; // Evita que el formulario se envíe
		  }

		if (!fecha) {
				Swal.fire({
					 icon: 'warning',
					 title: 'Advertencia',
					 text: 'Debes seleccionar una fecha',
					 didClose: () => { $('#fecha').focus(); }
				});

				return false; // Evita que el formulario se envíe
		  }

			
     $.ajax({
            type: 'POST',
            url: 'marcaciones_informe_diario_ajax.php', 
            data: { personales: personales, fecha: fecha},
            success: function(data) {
                $('#tablaResultados').html(data);
            }
        });
    });
    
</script>";

echo $str;
	;
}
	function event_tabla1(&$params)
	{
	$tabla = '<div class="row">';
$tabla .= '<div class="col-md-12">';
$tabla .= '<div id="tablaResultados" class="table-responsive">';
$tabla .= '</div>';
$tabla .= '</div>';
$tabla .= '</div>';

echo $tabla;

	;
}
	function event_marcaciones_fechas_snippet(&$params)
	{
	// Incluir las librerías de Select2 y datatables
$str ='';
ob_start();
include 'include_select2.php';
$str = ob_get_clean();

ob_start();
include 'include_datatables.php'; 
$str .= ob_get_clean();

$str .= '<div class="row">'; 
$str .= '<div class="col-md-4 col-sm-4 col-lg-6">';
$str .= '<label for="personales">Funcionario</label>'; 
$str .= "<select class='form-control' id='personales' name='personales'><option></option>";
$strSQL = "SELECT per_cod,
                  per_nombre || ' ' || per_apellido || ' (' || per_cod || ') ' || '(' || per_ci || ')' AS full_details
                FROM personales
                WHERE (per_estado = 1)
                ORDER BY per_cod";
$rs = CustomQuery($strSQL);
while ($data = db_fetch_array($rs)) {
  $selected = ($data["per_cod"] == $_SESSION["funcionario_mensual"]) ? 'selected' : '';
  $str .= "<option value='" . $data["per_cod"] . "' $selected>" . $data["full_details"] . "</option>";
}
$str .= "</select>";
$str .= '</div>';


$str .= '<div class="col-md-4 col-sm-4 col-lg-3">';
$str .= '<label for="fecha_inicio" class="mr-2">Fecha Inicio</label>';
$str .= '<input type="date" id="fecha_inicio" name="fecha_inicio" class="form-control" value="">';
$str .= '</div>';

$str .= '<div class="col-md-4 col-sm-4 col-lg-3">';
$str .= '<label for="fecha_fin" class="mr-2">Fecha Fin</label>';
$str .= '<input type="date" id="fecha_fin" name="fecha_fin" class="form-control" value="">';
$str .= '</div>';


$str .= '</div>';

$str .= '<div class="row">';
$str .= '<div class="col-md-12">';
$str .= '<button type="button" id="buscar" class="btn btn-primary">Buscar</button>';
$str .= '</div>';
$str .= '</div>';

$str .= "<script>
    $.fn.modal.Constructor.prototype.enforceFocus = function() {};
    $.fn.select2.defaults.set( 'theme', 'bootstrap' );

    $('#personales').select2({
                tags: false,
            placeholder: 'Seleccionar Funcionario',
            allowClear: true,
            multiple: false,
            language: 'es',
                }); 

		//funcion de busqueda ajax 
		$('#buscar').on('click', function() {
        var personales = $('#personales').val();
        var fecha_inicio = $('#fecha_inicio').val();
				var fecha_fin = $('#fecha_fin').val();
        
	
		if (!personales) {
				Swal.fire({
					 icon: 'warning',
					 title: 'Advertencia',
					 text: 'Debes seleccionar un funcionario para buscar',
					 didClose: () => { $('#personales').focus(); }
				});
				return false; // Evita que el formulario se envíe
		  }

		if (!fecha_inicio) {
				Swal.fire({
					 icon: 'warning',
					 title: 'Advertencia',
					 text: 'Debes seleccionar una fecha de inicio',
					 didClose: () => { $('#fecha_inicio').focus(); }
				});

				return false; // Evita que el formulario se envíe
		  }


		if (!fecha_fin) {
				Swal.fire({
					 icon: 'warning',
					 title: 'Advertencia',
					 text: 'Debes seleccionar una fecha de fin',
					 didClose: () => { $('#fecha_fin').focus(); }
				});

				return false; // Evita que el formulario se envíe
		  }
			// Validar que la fecha de fin no sea menor que la fecha de inicio
    if (new Date(fecha_fin) < new Date(fecha_inicio)) {
        Swal.fire({
            icon: 'warning',
            title: 'Advertencia',
            text: 'La fecha de fin no puede ser anterior a la fecha de inicio',
            didClose: () => { $('#fecha_fin').focus(); }
        });
        return false; // Evita que el formulario se envíe
    }

    // Validar que las fechas no sean mayores a la fecha actual
    var hoy = new Date();
    if (new Date(fecha_inicio) > hoy || new Date(fecha_fin) > hoy) {
        Swal.fire({
            icon: 'warning',
            title: 'Advertencia',
            text: 'Las fechas no pueden ser mayores a la fecha actual',
            didClose: () => { $('#fecha_inicio').focus(); }
        });
        return false; // Evita que el formulario se envíe
    }
			
     $.ajax({
            type: 'POST',
            url: 'marcaciones_fechas_ajax.php', 
            data: { 
										personales: personales, 
										fecha_inicio: fecha_inicio,
										fecha_fin: fecha_fin,
							},
            success: function(data) {
                $('#tablaResultados').html(data);
            }
        });
    });
    
</script>";

echo $str;
	;
}
	function event_tabla2(&$params)
	{
	
$tabla = '<div class="row">';
$tabla .= '<div class="col-md-12">';
$tabla .= '<div id="tablaResultados" class="table-responsive">';
$tabla .= '</div>';
$tabla .= '</div>';
$tabla .= '</div>';

echo $tabla;

	;
}
	function event_marcaciones_funcionarios_snippet(&$params)
	{
	// Incluir las librerías de Select2 y DataTables
$str ='';
ob_start();
include 'include_select2.php';
$str = ob_get_clean();

ob_start();
include 'include_datatables.php'; 
$str .= ob_get_clean();

$str .= '<div class="row">'; 
$str .= '<div class="col-md-4 col-sm-4 col-lg-6">';
$str .= '<label for="personales">Funcionario</label>'; 
$str .= '<select class="form-control" id="personales" name="personales">';
$strSQL = "SELECT per_cod,
                  per_nombre || ' ' || per_apellido || ' (' || per_cod || ') ' || '(' || per_ci || ')' AS full_details
                FROM personales
                WHERE (per_estado = 1)
                                    and per_cod = " . $_SESSION['id_usuario'] . "
                ORDER BY per_cod";
$rs = CustomQuery($strSQL);
while ($data = db_fetch_array($rs)) {
  $selected = ($data["per_cod"] == $_SESSION["id_usuario"]) ? 'selected' : '';
  $str .= "<option value='" . $data["per_cod"] . "' $selected>" . $data["full_details"] . "</option>";
}
$str .= '</select>';
$str .= '</div>';

$str .= '<div class="col-md-4 col-sm-4 col-lg-3">';
$str .= '<label for="mes" class="mr-2">Mes</label>';
$str .= '<select id="mes" name="mes" class="form-control">
    <option value="">Seleccione Mes</option>';
$strSQL = "SELECT mes_cod, mes_letras FROM meses ORDER BY mes_cod";
$rs = CustomQuery($strSQL);
while ($data = db_fetch_array($rs)) {
    $selected = ($data["mes_cod"] == $_SESSION["mes_mensual"]) ? 'selected' : '';
  $str .= "<option value='" . $data["mes_cod"] . "' $selected>" . $data["mes_letras"] . "</option>";
}
$str .= '</select>';
$str .= '</div>';

$str .= '<div class="col-md-4 col-sm-4 col-lg-3">';
$str .= '<label for="anho" class="mr-2">Año</label>';
$str .= '<select id="anho" name="anho" class="form-control"><option value="">Seleccione Año</option>';
$strSQL = "SELECT cod, numero FROM anhos ORDER BY numero";
$rs = CustomQuery($strSQL);
while ($data = db_fetch_array($rs)) {
  $selected = ($data["numero"] == $_SESSION["anho_mensual"]) ? 'selected' : '';
  $str .= "<option value='" . $data["numero"] . "' $selected>" . $data["numero"] . "</option>";
}
$str .= '</select>';
$str .= '</div>';

$str .= '</div>';

$str .= '<div class="row" style="margin-top: 15px;">';
$str .= '<div class="col-md-12">';
$str .= '<button type="button" id="mostrarMarcacion" class="btn btn-primary">';
$str .= '<span class="glyphicon glyphicon-time" aria-hidden="true"></span> Mostrar Marcación';
$str .= '</button>';
$str .= '</div>';
$str .= '</div>';

$str .= "<script>
    $.fn.modal.Constructor.prototype.enforceFocus = function() {};
    $.fn.select2.defaults.set('theme', 'bootstrap');

   //funcion busqueda ajax
    $('#mostrarMarcacion').on('click', function() {
        var personales = $('#personales').val();
        var mes = $('#mes').val();
        var anho = $('#anho').val();
    
						 if (!personales) {
									Swal.fire({
										  icon: 'warning',
										  title: 'Advertencia',
										  text: 'Debes seleccionar un funcionario para buscar',
										  didClose: () => { $('#personales').focus(); }
									});
									return false; 
          }

						 if (!mes) {
									Swal.fire({
										  icon: 'warning',
										  title: 'Advertencia',
										  text: 'Debes seleccionar un mes',
										  didClose: () => { $('#mes').focus(); }
									});
									return false; 
								 }

						 if (!anho) {
									Swal.fire({
										  icon: 'warning',
										  title: 'Advertencia',
										  text: 'Debes seleccionar un año',
										  didClose: () => { $('#anho').focus(); }
									});
									return false; 
								 }
        
							  $.ajax({
										type: 'POST',
										url: 'marcaciones_funcionarios_ajax.php', 
										data: { personales: personales, mes: mes, anho: anho },
										success: function(data) {
											 $('#tablaResultados').html(data);
										}
					});
    });
    
</script>";

echo $str;


	;
}
	function event_tabla3(&$params)
	{
	
$tabla = '<div class="row">';
$tabla .= '<div class="col-md-12">';
$tabla .= '<div id="tablaResultados" class="table-responsive">';
$tabla .= '</div>';
$tabla .= '</div>';
$tabla .= '</div>';

echo $tabla;

	;
}
	function event_public_registro_entrada_salida_usuarios_snippet(&$params)
	{
	$_SESSION["anho_mensual"] = date('Y');
$_SESSION["mes_mensual"] = date('m');

$str = '';
ob_start();
include 'include_select2.php';
$str = ob_get_clean();

ob_start();
include 'include_datatables.php'; 
$str .= ob_get_clean();

$str .= '<link rel="stylesheet" href="plugins/controles/select2/css/select2.min.css" type="text/css"><link rel="stylesheet" href="plugins/controles/select2/css/select2-bootstrap.min.css" type="text/css"><script type="text/javascript" src="templates_c/select2-es.min.js?40957"></script>';
$str .= '<div class="row">'; 
$str .= '<div class="col-md-4 col-sm-4 col-lg-6">';
$str .= '<label for="personales">Funcionario</label>'; 
$str .= "<select class='form-control' id='personales' name='personales'>";
$strSQL = "SELECT per_cod,
                  per_nombre || ' ' || per_apellido || ' (' || per_cod || ') ' || '(' || per_ci || ')' AS full_details
                FROM personales
                WHERE (per_estado = 1)and per_cod = '".$_SESSION["id_usuario"]."' ORDER BY per_cod";
$rs = CustomQuery($strSQL);
while ($data = db_fetch_array($rs)) {
  $selected = ($data["per_cod"] == $_SESSION["id_usuario"]) ? 'selected' : '';
  $str .= "<option value='" . $data["per_cod"] . "' $selected>" . $data["full_details"] . "</option>";
}
$str .= "</select>";
$str .= '</div>';

$str .= '<div class="col-md-4 col-sm-4 col-lg-3">';
$str .= '<label for="mes" class="mr-2">Mes</label>';
$str .= '<select id="mes" name="mes" class="form-control"><option></option>';
$strSQL = "SELECT mes_cod, mes_letras FROM meses ORDER BY mes_cod";
$rs = CustomQuery($strSQL);
while ($data = db_fetch_array($rs)) {
	$selected = ($data["mes_cod"] == $_SESSION["mes_mensual"]) ? 'selected' : '';
  $str .= "<option value='" . $data["mes_cod"] . "' $selected>" . $data["mes_letras"] . "</option>";
}
$str .= '</select>';
$str .= '</div>';

$str .= '<div class="col-md-4 col-sm-4 col-lg-3">';
$str .= '<label for="anho" class="mr-2">Año</label>';
$str .= '<select id="anho" name="anho" class="form-control"><option></option>';
$strSQL = "SELECT cod, numero FROM anhos ORDER BY numero";
$rs = CustomQuery($strSQL);
while ($data = db_fetch_array($rs)) {
  $selected = ($data["numero"] == $_SESSION["anho_mensual"]) ? 'selected' : '';
  $str .= "<option value='" . $data["numero"] . "' $selected>" . $data["numero"] . "</option>";
}
$str .= '</select>';
$str .= '</div>';
$str .= '</div>';
$str .= '<div class="row" style="margin-top: 15px;">';
$str .= '<div class="col-md-12">';
$str .= '<button type="button" id="mostrarMarcacion" class="btn btn-primary">';
$str .= '<span class="glyphicon glyphicon-time" aria-hidden="true"></span> Mostrar Marcación';
$str .= '</button>';
$str .= '</div>';
$str .= '</div>';

$str .= "<script>	
	// trigger click al cargar la pagina
	$(document).ready(function() {
		$('#mostrarMarcacion').trigger('click');
	});
	$.fn.modal.Constructor.prototype.enforceFocus = function() {};
	$.fn.select2.defaults.set('theme', 'bootstrap');

	// funcion busqueda ajax
	$('#mostrarMarcacion').on('click', function() {
		var personales = $('#personales').val();
		var mes = $('#mes').val();
		var anho = $('#anho').val();
	
		if (!personales) {
			Swal.fire({
				icon: 'warning',
				title: 'Advertencia',
				text: 'Debes seleccionar un funcionario para buscar',
				didClose: () => { $('#personales').focus(); }
			});
			return false; 
		}

		if (!mes) {
			Swal.fire({
				icon: 'warning',
				title: 'Advertencia',
				text: 'Debes seleccionar un mes',
				didClose: () => { $('#mes').focus(); }
			});
			return false; 
		}

		if (!anho) {
			Swal.fire({
				icon: 'warning',
				title: 'Advertencia',
				text: 'Debes seleccionar un año',
				didClose: () => { $('#anho').focus(); }
			});
			return false; 
		}
        
		$.ajax({
			type: 'POST',
			url: 'marcaciones_funcionarios_ajax.php', 
			data: { personales: personales, mes: mes, anho: anho },
			success: function(data) {
				$('#tablaResultados').html(data);
			}
		});
		
	});

</script>";


echo $str;
	;
}
	function event_public_personales_snippet2(&$params)
	{
	echo "<pre>";

print_r($_SESSION);
	;
}
	function event_funcionarios_snippet(&$params)
	{
	// Put your code here.
echo "<pre>";
print_r($_SESSION);
	;
}
	function event_public_turnos_snippet(&$params)
	{
	if(empty($_GET['load'])){
    $_SESSION["cod_personal"] = '';	
}

// Incluir las librerías de Select2 y DataTables
$str ='';
ob_start();
include 'include_select2.php';
$str = ob_get_clean();

ob_start();
include 'include_datatables.php'; 
$str .= ob_get_clean();


$str .= '<label for="personales">Funcionario</label>'; 
$str .= "<select class='form-control' id='personales' name='personales'><option></option>";
	
$strSQL = "SELECT
							per_cod,
							per_nombre || ' ' || per_apellido || ' (' || per_cod || ') ' || '(' || per_ci || ')' AS full_details
					  FROM personales
						WHERE (per_estado = 1)
						ORDER BY per_cod";

$rs = CustomQuery($strSQL);

while ($data = db_fetch_array($rs)) {
  $selected = ($data["per_cod"] == $_SESSION["cod_personal"]) ? 'selected' : '';
  $str .= "<option value='" . $data["per_cod"] . "' $selected>" . $data["full_details"] . "</option>";
}

$str .= "</select>";

$str .= "<script>
	$.fn.modal.Constructor.prototype.enforceFocus = function() {};
	$.fn.select2.defaults.set( 'theme', 'bootstrap' );


$('#personales').select2({
			 tags: false,
		   placeholder: 'Seleccionar Funcionario',
		   allowClear: true,
		   multiple: false,
		   language: 'es',
			 }); 
</script>";


echo $str;


	;
}
	function event_public_turnos_snippet1(&$params)
	{
	// Incluir las librerías de Select2 y DataTables
$str ='';
ob_start();
include 'include_select2.php';
$str = ob_get_clean();
ob_start();
include 'include_datatables.php'; 
$str .= ob_get_clean();
echo $str;
	;
}
	function event_public_turnos_snippet2(&$params)
	{
	
	;
}
	function event_public_tolerancias_especiales_snippet2(&$params)
	{
	$str = '<link rel="stylesheet" href="plugins/controles/select2/css/select2.min.css" type="text/css"><link rel="stylesheet" href="plugins/controles/select2/css/select2-bootstrap.min.css" type="text/css"><script type="text/javascript" src="templates_c/select2-es.min.js?40957"></script>';
echo $str;
	;
}
	function event_ocurrencias_reporte_snippet(&$params)
	{
	if(empty($_GET['load'])){
    $_SESSION["cod_personal"] = '';	
		$_SESSION["tipos_ocurrencias"] = '';	
}


$str = '<link rel="stylesheet" href="plugins/controles/select2/css/select2.min.css" type="text/css"><link rel="stylesheet" href="plugins/controles/select2/css/select2-bootstrap.min.css" type="text/css"><script type="text/javascript" src="templates_c/select2-es.min.js?40957"></script>';
$str .= '<div class="row">';

// Select de funcionarios
$str .= '<div class="col-md-6">';
$str .= '<div class="form-group">';
$str .= '<label for="personales" class="control-label">Funcionario</label>';
$str .= "<select class='form-control' id='personales' name='personales'><option></option>";

$strSQL = "SELECT
                per_cod,
                per_nombre || ' ' || per_apellido || ' (' || per_cod || ') ' || '(' || per_ci || ')' AS full_details
            FROM personales
            WHERE (per_estado = 1)
            ORDER BY per_cod";

$rs = CustomQuery($strSQL);

while ($data = db_fetch_array($rs)) {
    $selected = ($data["per_cod"] == $_SESSION["cod_personal"]) ? 'selected' : '';
    $str .= "<option value='" . $data["per_cod"] . "' $selected>" . $data["full_details"] . "</option>";
}

$str .= "</select>";
$str .= '</div>';
$str .= '</div>';

// Select de tipos de ocurrencia
$str .= '<div class="col-md-6">';
$str .= '<div class="form-group">';
$str .= '<label for="tipos_ocurrencias" class="control-label">Tipo de Ocurrencia</label>';
$str .= "<select class='form-control' id='tipos_ocurrencias' name='tipos_ocurrencias'><option></option>";

$strSQL2 = "SELECT
                tip_cod,
                tip_descripcion
            FROM tipos_ocurrencias
            ORDER BY tip_descripcion";

$rs2 = CustomQuery($strSQL2);

while ($data2 = db_fetch_array($rs2)) {
		$selected = ($data2["tip_cod"] == $_SESSION["tipos_ocurrencias"]) ? 'selected' : '';
		$str .= "<option value='" . $data2["tip_cod"] . "' $selected>" . $data2["tip_descripcion"] . "</option>";
}

$str .= "</select>";
$str .= '</div>';
$str .= '</div>';

$str .= '</div>'; // Cierre del row

$str .= "<script>
	$.fn.modal.Constructor.prototype.enforceFocus = function() {};
	$.fn.select2.defaults.set( 'theme', 'bootstrap' );


$('#personales').select2({
			 tags: false,
		   placeholder: 'Seleccionar Funcionario',
		   allowClear: true,
		   multiple: false,
		   language: 'es',
			 }); 


$('#tipos_ocurrencias').select2({
			 tags: false,
		   placeholder: 'Seleccionar Tipo',
		   allowClear: true,
		   multiple: false,
		   language: 'es',
			 });
</script>";


echo $str;

	;
}
	function event_marcaciones_resumen_general_snippet(&$params)
	{
	// Incluir las librerías de Select2 y datatables
$str ='';
ob_start();
include 'include_select2.php';
$str = ob_get_clean();

ob_start();
include 'include_datatables_select.php'; 
$str .= ob_get_clean();

$str .= '<div class="row">'; 
$str .= '<div class="col-md-4 col-sm-4 col-lg-3">';
$str .= '<label for="mes" class="mr-2">Mes</label>';
$str .= '<select id="mes" name="mes" class="form-control">
	<option value="">Seleccione Mes</option>';
$strSQL = "SELECT mes_cod, mes_letras FROM meses ORDER BY mes_cod";
$rs = CustomQuery($strSQL);
while ($data = db_fetch_array($rs)) {
	$selected = ($data["mes_cod"] == $_SESSION["mes_mensual"]) ? 'selected' : '';
  $str .= "<option value='" . $data["mes_cod"] . "' $selected>" . $data["mes_letras"] . "</option>";
}
$str .= '</select>';
$str .= '</div>';

$str .= '<div class="col-md-4 col-sm-4 col-lg-3">';
$str .= '<label for="anho" class="mr-2">Año</label>';
$str .= '<select id="anho" name="anho" class="form-control"><option value="">Seleccione Año</option>';
$strSQL = "SELECT cod, numero FROM anhos ORDER BY numero";
$rs = CustomQuery($strSQL);
while ($data = db_fetch_array($rs)) {
  $selected = ($data["numero"] == $_SESSION["anho_mensual"]) ? 'selected' : '';
  $str .= "<option value='" . $data["numero"] . "' $selected>" . $data["numero"] . "</option>";
}
$str .= '</select>';
$str .= '</div>';

$str .= '</div>';

$str .= '<div class="row">';
$str .= '<div class="col-md-12" style="margin-top: 15px;">';
$str .= '<button type="button" id="buscar"  class="btn btn-primary">Generar</button>';
$str .= '</div>';
$str .= '</div>';

$str .= "<script>
    $.fn.modal.Constructor.prototype.enforceFocus = function() {};
    $.fn.select2.defaults.set( 'theme', 'bootstrap' );

    

		//funcion busqueda ajax
		$('#buscar').on('click', function() {

			
        $('#tablaResultados').hide();
        var mes = $('#mes').val();
        var anho = $('#anho').val();
	
		

		if (!mes) {
				Swal.fire({
					 icon: 'warning',
					 title: 'Advertencia',
					 text: 'Debes seleccionar un mes',
					 didClose: () => { $('#mes').focus(); }
				});
				return false; 
		  }

   	if (!anho) {
				Swal.fire({
					 icon: 'warning',
					 title: 'Advertencia',
					 text: 'Debes seleccionar un año',
					 didClose: () => { $('#anho').focus(); }
				});
				return false; 
		  }
		
    $('#loadingBar').show();
    $('#progressBar').css('width', '0%');

    // Simulación de progreso
    var progress = 0;
    var interval = setInterval(function() {
        if (progress < 90) {
            progress += 10;
            $('#progressBar').css('width', progress + '%');
        } else {
            clearInterval(interval); // Detenemos la animación cerca del 90% para esperar la respuesta real
        }
    }, 200); 

     $.ajax({
            type: 'POST',
            url: 'marcaciones_resumen_general_list_ajax.php', 
            data: {mes: mes, anho: anho },
            success: function(data) {
                clearInterval(interval); // Detenemos la simulación del progreso

								
										$('#progressBar').css({
											 'width': '100%',
											 'transition': 'width 0.1s ease-in-out'
										});

										setTimeout(function() { 
											 $('#loadingBar').hide(); 
											 $('#progressBar').css('width', '0%'); 
										}, 180); 
										$('#tablaResultados').show();	
										$('#tablaResultados').html(data);
								}
        });
    });
    
</script>";

echo $str;
	;
}
	function event_public_designaciones_snippet(&$params)
	{
	

if(empty($_GET['load'])){
    $_SESSION["cod_personal"] = '';	
}


$str = '<link rel="stylesheet" href="plugins/controles/select2/css/select2.min.css" type="text/css"><link rel="stylesheet" href="plugins/controles/select2/css/select2-bootstrap.min.css" type="text/css"><script type="text/javascript" src="templates_c/select2-es.min.js?40957"></script>';
$str .= '<label for="personales">Funcionario</label>'; 
$str .= "<select class='form-control' id='personales' name='personales'><option></option>";
	
$strSQL = "SELECT per_cod,
				  per_nombre || ' ' || per_apellido || ' (' || per_cod || ') ' || '(' || per_ci || ')' AS full_details
				  FROM personales
				 WHERE (per_estado = 1)
				ORDER BY per_cod";

$rs = CustomQuery($strSQL);

while ($data = db_fetch_array($rs)) {
  $selected = ($data["per_cod"] == $_SESSION["cod_personal"]) ? 'selected' : '';
  $str .= "<option value='" . $data["per_cod"] . "' $selected>" . $data["full_details"] . "</option>";
}

$str .= "</select>";

$str .= "<script>
	$.fn.modal.Constructor.prototype.enforceFocus = function() {};
	$.fn.select2.defaults.set( 'theme', 'bootstrap' );


$('#personales').select2({
			 tags: false,
		   placeholder: 'Seleccionar Funcionario',
		   allowClear: true,
		   multiple: false,
		   language: 'es',
			 }); 
</script>";


echo $str;
	;
}
	function event_public_registro_entrada_salida_usuarios_snippet1(&$params)
	{
	$tabla = '<div class="row">';
$tabla .= '<div class="col-md-12">';
$tabla .= '<div id="tablaResultados" class="table-responsive">';
$tabla .= '</div>';
$tabla .= '</div>';
$tabla .= '</div>';

echo $tabla;

	;
}
	function event__global__snippet(&$params)
	{
	echo '
<div class="form-group">
    <label>Tipo de Inicio de Sesión:</label><br>
    <div class="radio">
        <label>
            <input type="radio" name="loginType" value="normal" checked> Inicio Normal
        </label>
    </div>
    <div class="radio">
        <label>
            <input type="radio" name="loginType" value="correo"> Usuario de Correo
        </label>
    </div>
</div>
';
	;
}
	function event__global__snippet1(&$params)
	{
	echo '
<div class="form-group">
    <label>Tipo de Inicio de Sesión:</label><br>
		<div data-itemtype="radio" data-itemid="normal"  data-pageid="1" >
			 <div class="radio">
				  <label>
						<input type="radio" name="loginType" value="normal" id="normal" checked> Inicio Normal
				  </label>
			 </div>
		</div>
	 <div data-itemtype="radio" data-itemid="correo"  data-pageid="1" >
			 <div class="radio">
				  <label>
						<input type="radio" name="loginType" value="correo" id="corre"> Usuario de Correo
				  </label>
			 </div>
		</div>
</div>
';
	;
}
	function event__global__snippet2(&$params)
	{
	// Si ya valido usuario ya no salen estos inputs
if ($_GET['page'] !== 'login' || $_SESSION['error_ldap']) {
	echo '
		<div class="form-group">
			<label>Tipo de Inicio de Sesión:</label><br>
				<div class="radio">
					<label>
						<input type="radio" name="loginType" value="normal" checked> Inicio Normal
					</label>
				</div>
				<div class="radio">
					<label>
						<input type="radio" name="loginType" value="correo"> Usuario de Correo
					</label>
				</div>
		</div>
		<script>
			$(document).ready(function() {
				// Detectar cambio en los radio buttons
				$("input[name=\'loginType\']").change(function() {
					var loginType = $(this).val();
					
					if (loginType === "normal") {
						// Cambiar a "Inicio Normal"
						$("label[for=\'username\']").text("Nombre de usuario");
						$("#username").attr("type", "text");
						$("#username").removeAttr("required"); 
						$("#username").removeAttr("placeholder");
					} else if (loginType === "correo") {
						// Cambiar a "Usuario de Correo"
						$("label[for=\'username\']").text("E-mail");
						$("#username").attr("type", "email");
						$("#username").attr("required", "required");
						$("#username").attr("placeholder", "tu-correo@mtess.gov.py");
					}
				});
			});
    </script>';
}
	;
}
	function event_public_legajos_snippet1(&$params)
	{
	// Put your code here.
//echo "Your message";

$selectedValue = '';

if (isset($_GET['q'])) {
    $query = $_GET['q'];
    // Usar explode para obtener el valor después de '~~'
    $parts = explode('~~', $query);
    if (count($parts) > 1) {
        $selectedValue = $parts[1];
        $selectedValue = preg_replace('/[^\d]/', '', $selectedValue);
    }
}

// text
$text = isset($_GET["text"]) ? $_GET["text"] : '';

$str = '<link rel="stylesheet" href="plugins/controles/select2/css/select2.min.css" type="text/css">
<link rel="stylesheet" href="plugins/controles/select2/css/select2-bootstrap.min.css" type="text/css">
<script type="text/javascript" src="templates_c/select2-es.min.js?40957"></script>';

$str .= '
	<div class="form-group">
		<label for="funcionarios">Funcionario</label>
		<select class="form-control funcionarios" id="funcionarios" name="funcionarios">
		</select>
	</div>
	<button id="resetButton" class="btn btn-default">Limpiar</button>
	<script>
		$(document).ready(function() {
			$("#funcionarios").select2({
				tags: false,
				placeholder: "Seleccionar",
				allowClear: true,
				multiple: false,
				language: "es",
				theme: "bootstrap",
				ajax: {
					url: "select3_personales.php",
					dataType: "json",
					delay: 250,
					data: function (params) {
						return {
							page: params.page || 1,
							term: params.term
						};
					},
					processResults: function (data, params) {
						return {
							results: data.results,
							pagination: {
								more: data.pagination.more // Indicamos si hay más resultados
							}
						};
					},
					cache: true
				},
				minimumInputLength: 0
			});
			
			// Si hay un valor seleccionado previamente
			var selectedValue = "' . $selectedValue . '";
			var text = "' . $text . '";
			
			if (selectedValue && text) {
				setTimeout(function() {
					$("#funcionarios").select2("open");
					$("#funcionarios").select2("close");
				}, 1000);
				
				// Asigna el valor y texto seleccionados
				$("#funcionarios").append($("<option>", {
					value: selectedValue,
					text: text,
					selected: true
				})).trigger("change");
			}
			
			$("#funcionarios").on("change", function() {
				var selectedValue = $(this).val(); // ID seleccionado
				var selectedText = $("#funcionarios option:selected").text(); // Texto seleccionado
				if (selectedValue) {
					//window.location.href = "personales_list.php?q=(per_cod~between~" + selectedValue + "~~" + selectedValue + ")&text=" + encodeURIComponent(selectedText);
					window.location.href = "legajos_list.php?q=(leg_cod_personal~between~" + selectedValue + "~~" + selectedValue + ")&text=" + encodeURIComponent(selectedText);
				}
			});

			// Maneja el clic en el botón de reset
			$("#resetButton").on("click", function() {
				//window.location.href = "personales_list.php";
				window.location.href = "legajos_list.php";
			});
		});
	</script>';

echo $str;

	;
}
	function event_public_legajos_snippet2(&$params)
	{
	// Put your code here.
//echo "Your message";

function debug_to_console($data, $context = 'Debug in Console') {
	ob_start();
	$output  = 'console.info(\'' . $context . ':\');';
	$output .= 'console.log(' . json_encode($data) . ');';
	$output  = sprintf('<script>%s</script>', $output);
	echo $output;
}

debug_to_console("id_usuario: " . $_SESSION["id_usuario"]);

if (empty($_GET['load'])) {
	//$_SESSION["cod_personal"] = '';
	$_SESSION["id_usuario"] = '';
}

$str = '<link rel="stylesheet" href="plugins/controles/select2/css/select2.min.css" type="text/css">
<link rel="stylesheet" href="plugins/controles/select2/css/select2-bootstrap.min.css" type="text/css">
<script type="text/javascript" src="templates_c/select2-es.min.js?40957"></script>';

$str .= '<label for="personales">Funcionario</label>'; 
$str .= "<select class='form-control' id='personales' name='personales'><option></option>";

$strSQL = "SELECT per_cod,
								per_nombre || ' ' || per_apellido || ' (' || per_cod || ') ' || '(' || per_ci || ')' AS full_details
						FROM personales
						WHERE (per_estado = 1)
						ORDER BY per_cod";
$rs = CustomQuery($strSQL);

while ($data = db_fetch_array($rs)) {
	//$selected = ($data["per_cod"] == $_SESSION["cod_personal"]) ? 'selected' : '';
	$selected = ($data["per_cod"] == $_SESSION["id_usuario"]) ? 'selected' : '';
	$str .= "<option value='" . $data["per_cod"] . "' $selected>" . $data["full_details"] . "</option>";
}

$str .= "</select>";

$str .= "
<script>
	$.fn.modal.Constructor.prototype.enforceFocus = function() {};
	$.fn.select2.defaults.set( 'theme', 'bootstrap' );
	
	$('#personales').select2({
		tags: false,
		placeholder: 'Seleccionar Funcionario',
		allowClear: true,
		multiple: false,
		language: 'es',
	});
</script>";

echo $str;

	;
}
	function event_vacacion_snippet(&$params)
	{
	if (!isset($_SESSION["resumen_historial_vacaciones"]) || !is_array($_SESSION["resumen_historial_vacaciones"])) {
	echo '<div class="alert alert-warning">No se encontró información del historial de vacaciones.</div>';
	return;
}

$resumenHistorialVacaciones = $_SESSION["resumen_historial_vacaciones"];
$resumenPeriodos = $resumenHistorialVacaciones["resumen_periodos"];
$historial = $resumenHistorialVacaciones["historial"];
$saldoDisponible = $resumenHistorialVacaciones["saldo_disponible"];


/* =========================================================
TABLA 1 - RESUMEN DE PERÍODOS
========================================================= */
$tabla = '
<div style="margin-bottom:25px;">
	<h4 style="margin-bottom:15px; font-weight:600;">
		📊 Resumen de períodos de vacaciones
	</h4>
	<table class="table table-striped table-bordered" style="width:100%;">
		<thead>
			<tr>
				<th style="text-align:center;">Período</th>
				<th style="text-align:center;">Días asignados</th>
				<th style="text-align:center;">Días utilizados</th>
				<th style="text-align:center;">Saldo</th>
				<th style="text-align:center;">Estado</th>
			</tr>
   </thead>
		<tbody>';

$hayPeriodos = false;

foreach ($resumenPeriodos as $periodo) {
	/*
	 * Mostrar el resumen de todos los períodos
	 * calculados para el funcionario.
	 *
	 * Se informa para cada período:
	 * - Días asignados
	 * - Días utilizados
	 * - Saldo disponible
	 * - Estado del período
	 */
	
	$hayPeriodos = true;
	
	/* Estado del período */
	if ($periodo["vigente"]) {
		$estado = '<span class="label label-success">Vigente</span>';
	} else {
		$estado = '<span class="label label-default">Histórico</span>';
	}
	
	/* Presentación del saldo */
	if ((int)$periodo["saldo_dias"] > 0) {
		$saldo = '<strong style="font-size:14px;">' . htmlspecialchars($periodo["saldo_dias"]) . '</strong>';
	} else {
		$saldo = '<strong style="font-size:14px;">0</strong>';
	}
	
	$tabla .= '<tr>
								<td style="text-align:center;">
									<strong>' . htmlspecialchars($periodo["periodo"]) . '</strong>
								</td>
								<td style="text-align:center;">
									' . htmlspecialchars($periodo["dias_permitidos"]) . '
								</td>
								<td style="text-align:center;">
									' . htmlspecialchars($periodo["dias_comprometidos"]) . '
								</td>
								<td style="text-align:center;">
									' . $saldo . '
								</td>
								<td style="text-align:center;">
									' . $estado . '
								</td>
							</tr>';
}

/*
 * Si no encontramos ningún período para mostrar,
 * recién aquí mostramos el mensaje.
 */
if (!$hayPeriodos) {
    $tabla .= '
        <tr>
            <td colspan="5" style="text-align:center;">
                No hay información de períodos para mostrar.
            </td>
        </tr>';
}

$tabla .= '</tbody></table></div>';

echo $tabla;




/* =========================================================
SALDO DISPONIBLE DE VACACIONES
========================================================= */

$totalDisponible = 0;

if (isset($saldoDisponible["total"])) {
	$totalDisponible = (int)$saldoDisponible["total"];
}

$tablaSaldo = '
<div style="margin-bottom:25px;">
	<h4 style="margin-bottom:15px; font-weight:600;">
		🏖️ Saldo disponible de vacaciones
	</h4>
	
	<div style="
		padding:15px;
		border:1px solid #ddd;
		border-radius:4px;
		background:#f9f9f9;
		margin-bottom:10px;
	">
		<div style="font-size:16px;">
			<strong>Total disponible:</strong>
			<span style="font-size:20px; margin-left:8px;">
				' . htmlspecialchars($totalDisponible) . ' días
			</span>
		</div>
	</div>
';

if (!empty($saldoDisponible["periodos"])) {
	$tablaSaldo .= '
	<table class="table table-striped table-bordered" style="width:100%;">
		<thead>
			<tr>
				<th style="text-align:center;">Período</th>
				<th style="text-align:center;">Días disponibles</th>
			</tr>
		</thead>
		<tbody>';

	foreach ($saldoDisponible["periodos"] as $periodoDisponible) {
		$tablaSaldo .= '
			<tr>
				<td style="text-align:center;">
					<strong>' . htmlspecialchars($periodoDisponible["periodo"]) . '</strong>
				</td>
				<td style="text-align:center;">
					<strong style="font-size:14px;">
						' . htmlspecialchars($periodoDisponible["saldo_dias"]) . '
					</strong>
				</td>
			</tr>';
	}

	$tablaSaldo .= '
		</tbody>
	</table>';
}

$tablaSaldo .= '</div>';

echo $tablaSaldo;





/* =========================================================
TABLA 2 - HISTORIAL DE SOLICITUDES
========================================================= */
$tablaHistorial = '
<div style="margin-bottom:25px;">
	<h4 style="margin-bottom:15px; font-weight:600;">
		📋 Historial de solicitudes de vacaciones
  </h4>
	
	<table class="table table-striped table-bordered" style="width:100%;">
		<thead>
			<tr>
				<th style="text-align:center;">ID</th>
       <th style="text-align:center;">Desde</th>
       <th style="text-align:center;">Hasta</th>
       <th style="text-align:center;">Días pedidos</th>
       <th style="text-align:center;">Período</th>
     </tr>
   </thead>
		<tbody>';

if (!empty($historial)) {
	foreach ($historial as $vacacion) {
		
		/* Formatear fecha desde */
		$fechaDesde = '';
		if (!empty($vacacion["vac_fecha_desde"])) {
			$fecha = DateTime::createFromFormat('Y-m-d', $vacacion["vac_fecha_desde"]);
			if ($fecha !== false) {
				$fechaDesde = $fecha->format('d/m/Y');
			} else {
				$fechaDesde = $vacacion["vac_fecha_desde"];
			}
		}
		
		/* Formatear fecha hasta */
		$fechaHasta = '';
		if (!empty($vacacion["vac_fecha_hasta"])) {
			$fecha = DateTime::createFromFormat('Y-m-d', $vacacion["vac_fecha_hasta"]);
			if ($fecha !== false) {
				$fechaHasta = $fecha->format('d/m/Y');
			} else {
				$fechaHasta = $vacacion["vac_fecha_hasta"];
			}
		}
		
		$tablaHistorial .= '<tr>
				<td style="text-align:center;">
					' . htmlspecialchars($vacacion["vac_cod"]) . '
				</td>
				<td style="text-align:center;">
					' . htmlspecialchars($fechaDesde) . '
				</td>
				<td style="text-align:center;">
					' . htmlspecialchars($fechaHasta) . '
				</td>
				<td style="text-align:center;">
					<strong>' . htmlspecialchars($vacacion["vac_dias_pedidos"]) . '</strong>
				</td>
				<td style="text-align:center;">
					<span class="label label-default">' . htmlspecialchars($vacacion["vac_periodo"]) . '</span>
				</td>
			</tr>';
	} // END foreach
} else {
	$tablaHistorial .= '<tr>
                <td colspan="5" style="text-align:center;">
                    No existen solicitudes de vacaciones registradas.
                </td>
            </tr>';
}

$tablaHistorial .= '</tbody></table></div>';
echo $tablaHistorial;




	;
}




}
?>
