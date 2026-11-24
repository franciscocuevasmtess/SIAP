<?php
@ini_set("display_errors", "1");
@ini_set("display_startup_errors", "1");


require_once("include/dbcommon.php");
add_nocache_headers();

// fecha hora del servidor
$fecha_hora = date("Y-m-d H:i:s");
$conn = db_connect();

// vista materializada update
$vista_marcaciones = "REFRESH MATERIALIZED VIEW public.vista_marcaciones_completas";
$rs = db_query($vista_marcaciones, $conn);

// verificar si se ejecuto correctamente
if (!$rs) {
    echo "Error al ejecutar la vista materializada - $fecha_hora";
} else {
    $compemsaciones = "select actualizar_detalles_compensaciones_todos();";
    $rs_compemsaciones = db_query($compemsaciones, $conn);
    // verificar si se ejecuto correctamente
    if (!$rs_compemsaciones) {
        echo "Error al ejecutar la funcion - $fecha_hora";
    } else {
        echo "Vista materializada y tabla actualizadas correctamente - $fecha_hora";
    }
}

die();
?>