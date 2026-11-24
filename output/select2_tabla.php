<?php
// Configurar las cabeceras HTTP para indicar que la página utiliza UTF-8
header('Content-Type: text/html; charset=utf-8');

// También puedes configurar otras cabeceras para evitar problemas de caché
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
include("include/dbcommon.php");

    //recibimos los datos de la tabla y el id
    $tabla       = $_GET['tabla'];
    $id          = $_GET['id'];
    $descripcion = $_GET['descripcion'];


$server_name = $_SERVER['SERVER_NAME'];

if ($server_name == 'localhost') {
    $host = "localhost";
    $dbname = "dbtalentos";
    $user = "root";
    $password = "";
}
else
{
    $host = "192.168.70.223";
    $dbname = "dbtalentos";
    $user ="talentos";
    $password = "kTkhjVMdBpzPgaIgmeLEBTJA";
}

//conexion base de datos a mariadb 
$connection = mysqli_connect($host, $user, $password, $dbname);

if (!$connection) {
    die('Error al conectar con la base de datos: ' . mysqli_connect_error());
}
else
{
    //echo "conexion exitosa";
}



// Obtener el número de página y el término de búsqueda desde el cliente
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$searchTerm = isset($_GET['term']) ? $_GET['term'] : '';
$records_per_page = 10;

// Calcular el offset para la consulta
$offset = ($page - 1) * $records_per_page;

// Construir la parte de búsqueda de la consulta SQL si hay un término de búsqueda
$searchCondition = '';
if (!empty($searchTerm)) {
    $searchCondition = "WHERE $descripcion LIKE '%$searchTerm%'";
}

// Consulta para obtener el total de registros (para la paginación)
$totalRecordsQuery = "SELECT COUNT(*) AS total FROM $tabla $searchCondition";
$totalRecordsResult = mysqli_query($connection, $totalRecordsQuery);
$totalRecords = mysqli_fetch_assoc($totalRecordsResult)['total'];

// Calcular el número total de páginas
$totalPages = ceil($totalRecords / $records_per_page);

// Consulta para obtener los datos paginados y filtrados por búsqueda si corresponde
$query = "SELECT $id as id, $descripcion as text FROM $tabla $searchCondition ORDER BY $id LIMIT $records_per_page OFFSET $offset";
$result = mysqli_query($connection, $query);

// Procesar los resultados
$response = array();
while ($row = mysqli_fetch_assoc($result)) {
    $response[] = array(
        'id' => $row['id'],
        'text' => $row['text'] // Usamos 'text' para mostrar el nombre en Select2
    );
}


// Devolver los datos y la información de paginación en formato JSON
echo json_encode(array('results' => $response, 'pagination' => array('more' => ($page < $totalPages))));


// Cerrar la conexión a la base de datos
mysqli_close($connection);



?>