<?php
include '../include/sqlsrv.php';

if (isset($_POST['IdMaterial'])) {
    $idMaterial = $_POST['IdMaterial'];

    $sql = "SELECT Proveedor FROM [dbo].[CatProveedores] WHERE IdMaterial = ?";
    $stmt = sqlsrv_query($con, $sql, array($idMaterial));

    echo '<option selected disabled value="">Seleccione un proveedor:</option>';
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        echo '<option value="' . $row['Proveedor'] . '">' . $row['Proveedor'] . '</option>';
    }
}
?>
