<?php
function conectar() {
    $conexion = pg_connect("host=dpg-d4iuvengi27c73esvb60-a.oregon-postgres.render.com port=5432 dbname=mi_app_crud user=mi_app_crud_user password=HchVpAZYmXQndv4UpY735KBRGKNSj6ee sslmode=require");
    if (!$conexion) {
        die("Algo anda mal" . pg_last_error());
    }
    return $conexion;
}
?>