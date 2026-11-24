<?php 
    @ini_set("display_errors","1");
    @ini_set("display_startup_errors","1");
    
    
    require_once("include/dbcommon.php");
    add_nocache_headers();

    //Recibimos los parametros enviados por POST
    $tipo_ocurrencia = $_POST['tipo_ocurrencia'];

    $conn = db_connect();
    
    $tipo_ocuSQL = "SELECT tip_compensacion FROM public.tipos_ocurrencias 
    WHERE tip_cod = $tipo_ocurrencia";
    
    $tipo_ocu = db_query($tipo_ocuSQL);
    $tipo_ocu = db_fetch_array($tipo_ocu);
   
    echo $tipo_ocu['tip_compensacion']; 

    die();




?>