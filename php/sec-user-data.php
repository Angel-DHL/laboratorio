<?php session_start(); ?>
<?php include '../include/sqlsrv.php';
error_reporting(0);
         $sql = "SELECT * from [dbo].[CatUsuarios]  WHERE username = '".$_SESSION['username']."'";
         $result = sqlsrv_query($con, $sql);
       $row = sqlsrv_fetch_array($result);
       $IdUsuario = $row['IdUsuario'];
       $UserName = $row['username'];
   ?>