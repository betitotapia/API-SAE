<?php
session_start();
include_once "../conexion.php";

//require '../vendor/autoload.php';

$id_usuario=session_id();
$FECHA_DOCU=$_GET['fecha'];
$formato_fecha = date_create($FECHA_DOCU);
$FECHA_DOCU_FORMAT=date_format($formato_fecha, 'Y-d-m H:i:s');

$DOCUMENTO=$_GET['documento'];
$ORIGEN=$_GET['origen'];
$DESTINO=$_GET['destino'];
$ENTRADA=7;
$SALIDA=58;
$TIPO_DOC="M";
$VACIOS=NULL;
$CEROS=0;
$UNI_VENTA="pz";
$TIPO_PROD="p";
$FACTOR_CONT=1;
$SIGNO_N=-1;
$SIGNO_P=1;
$COSTEADO="S";

$base_de_datos->beginTransaction();
$sql_control32 =$base_de_datos->prepare("SELECT ID_TABLA, ULT_CVE FROM TBLCONTROL01 WHERE  ID_TABLA=32");
    $sql_control32->execute();
    $row5=$sql_control32->fetch(PDO::FETCH_ASSOC);
    $CVE_FOLIO=$row5['ULT_CVE'];
    $CVE_FOLIO_SALIDA=$CVE_FOLIO+1;
    echo "<script>console.log('CVE_FOLIO=".$CVE_FOLIO."  ')</script>"; 


$sql_stock =$base_de_datos->prepare("SELECT * FROM TRASP01 WHERE SESSION_ID = :SESSION_ID ");
$sql_stock->bindParam(':SESSION_ID', $id_usuario);
$sql_stock->execute();



while($row=$sql_stock->fetch(PDO::FETCH_ASSOC)){

    $CVE_ART=$row['CVE_ART'];
    $CVE_ALM=$row['ALMACEN'];
    $LOTE=$row['LOTE'];
    $EXIST=$row['EXIST'];
    $CANTIDAD=floatval($row['CANTIDAD']);
    $REG_LTPD=$row['REG_LTPD'];
 

   //  RECUPERA CANTIDADES QUE SE VAN A ACTUALIZAR DE SALIDA
    $sql_multi_destino =$base_de_datos->prepare("SELECT CVE_ART, EXIST, CVE_ALM,  STATUS FROM MULT01  WHERE CVE_ART = :CVE_ART AND CVE_ALM =:CVE_ALM AND STATUS = 'A'");
    $sql_multi_destino->bindParam(':CVE_ART', $CVE_ART);
    $sql_multi_destino->bindParam(':CVE_ALM', $CVE_ALM);
    $sql_multi_destino->execute();
    $row2=$sql_multi_destino->fetch(PDO::FETCH_ASSOC);
    $EXIST_MULTI = $row2['EXIST'];
    $nueva_cantidad = ($EXIST_MULTI - $CANTIDAD);

    $sql_inve_destino =$base_de_datos->prepare("SELECT CVE_ART, EXIST, COSTO_PROM,STATUS FROM INVE01  WHERE CVE_ART = :CVE_ART AND STATUS = 'A'");
    $sql_inve_destino->bindParam(':CVE_ART', $CVE_ART);
    $sql_inve_destino->execute();
    $row3=$sql_inve_destino->fetch(PDO::FETCH_ASSOC);
    $COSTO=$row3['COSTO_PROM'];
    $EXIST_INVE=$row3['EXIST'];

    $sql_ltpd_destino =$base_de_datos->prepare("SELECT CVE_ART,LOTE, CVE_ALM,REG_LTPD, CANTIDAD FROM LTPD01  WHERE  REG_LTPD = :REG_LTPD");
    //$sql_ltpd_destino->bindParam(':CVE_ART', $CVE_ART);
    $sql_ltpd_destino->bindParam(':REG_LTPD', $REG_LTPD);
    $sql_ltpd_destino->execute();
    $row88=$sql_ltpd_destino->fetch(PDO::FETCH_ASSOC);
    $EXIST_LTPD_SALIDA=$row88['CANTIDAD'];
    $nueva_cantidad_ltpd= $EXIST_LTPD_SALIDA - $CANTIDAD;

    //RECUPERA DATOS DE TABLA DE CONTROL

    
    
    $sql_control44 =$base_de_datos->prepare("SELECT ID_TABLA, ULT_CVE FROM TBLCONTROL01 WHERE  ID_TABLA=44");
    $sql_control44->execute();
    $row6=$sql_control44->fetch(PDO::FETCH_ASSOC);
    $NUM_MOV=$row6['ULT_CVE'];
    $NUM_MOV_SALIDA=$NUM_MOV+1;
    

    $sql_control67 =$base_de_datos->prepare("SELECT ID_TABLA, ULT_CVE FROM TBLCONTROL01 WHERE  ID_TABLA=67");
    $sql_control67->execute();
    $row7=$sql_control67->fetch(PDO::FETCH_ASSOC);
    $ELTPD=$row7['ULT_CVE'];
    $ELTPD_SALIDA=$ELTPD+1;

    //obtiene fecha
    // $date=date('Y-m-d H:i:s');
    // $fecha_obj_hoy = new DateTime($date); 
    // $formato_fecha_hoy = $fecha_obj_hoy->format("Y-m-d H:i:s");
    $formato_fecha_hoy=date('Y-d-m H:i:s');


    echo "<script>console.log('ELTPD SALIDA =".$nueva_cantidad_ltpd." ')</script>";


    $insert=$base_de_datos->prepare("INSERT INTO MINVE01 (CVE_ART, ALMACEN, NUM_MOV, CVE_CPTO, FECHA_DOCU,TIPO_DOC, REFER, 
    CLAVE_CLPV, VEND,CANT,CANT_COST,PRECIO,COSTO,AFEC_COI,CVE_OBS,REG_SERIE,UNI_VENTA,E_LTPD,EXIST_G,EXISTENCIA,TIPO_PROD,FACTOR_CON,
    FECHAELAB,CTLPOL,CVE_FOLIO,SIGNO,COSTEADO,COSTO_PROM_INI,COSTO_PROM_FIN,COSTO_PROM_GRAL,DESDE_INVE,MOV_ENLAZADO) VALUES 
    (:CVE_ART, :ALMACEN, :NUM_MOV, :CVE_CPTO,:FECHA_DOCU, :TIPO_DOC, :REFER, :CLAVE,:VEND,:CANT, :CANT_COST, :PRECIO, 
    :COSTO, :AFEC_COI, :CVE_OBS, :REG_SERIE, :UNI_VENTA, :E_LTPD, :EXIST_G, :EXISTENCIA, :TIPO_PROD, :FACTOR_CON,:FECHAELAB,:CTLPOL,
    :CVE_FOLIO, :SIGNO, :COSTEADO, :COSTO_PROM_INI, :COSTO_PROM_FIN, :COSTO_PROM_GRAL, :DESDE_INVE, :MOV_ENLAZADO)");
    $insert->bindParam(':CVE_ART', $CVE_ART);
    $insert->bindParam(':ALMACEN', $CVE_ALM);
    $insert->bindParam(':NUM_MOV', $NUM_MOV_SALIDA);
    $insert->bindParam(':CVE_CPTO', $SALIDA);
    $insert->bindParam(':FECHA_DOCU', $FECHA_DOCU_FORMAT);
    $insert->bindParam(':TIPO_DOC', $TIPO_DOC);
    $insert->bindParam(':REFER', $DOCUMENTO);
    $insert->bindParam(':CLAVE', $VACIOS);
    $insert->bindParam(':VEND', $VACIOS);
    $insert->bindParam(':CANT', $CANTIDAD);
    $insert->bindParam(':CANT_COST', $CEROS);
    $insert->bindParam(':PRECIO', $CEROS);
    $insert->bindParam(':COSTO', $COSTO);
    $insert->bindParam(':AFEC_COI', $VACIOS);
    $insert->bindParam(':CVE_OBS', $VACIOS);
    $insert->bindParam(':REG_SERIE', $CEROS);
    $insert->bindParam(':UNI_VENTA', $UNI_VENTA);
    $insert->bindParam(':E_LTPD', $ELTPD_SALIDA);
    $insert->bindParam(':EXIST_G', $EXIST_INVE);//--->AQUI VAMOS
    $insert->bindParam(':EXISTENCIA', $EXIST_MULTI);
    $insert->bindParam(':TIPO_PROD', $TIPO_PROD);
    $insert->bindParam(':FACTOR_CON', $FACTOR_CONT);
    $insert->bindParam(':FECHAELAB', $formato_fecha_hoy);//-->crear fecha
    $insert->bindParam(':CTLPOL', $VACIOS);
    $insert->bindParam(':CVE_FOLIO', $CVE_FOLIO_SALIDA);
    $insert->bindParam(':SIGNO', $SIGNO_N);
    $insert->bindParam(':COSTEADO', $COSTEADO);
    $insert->bindParam(':COSTO_PROM_INI', $COSTO);
    $insert->bindParam(':COSTO_PROM_FIN', $COSTO);
    $insert->bindParam(':COSTO_PROM_GRAL', $COSTO);
    $insert->bindParam(':DESDE_INVE',$COSTEADO);
    $insert->bindParam(':MOV_ENLAZADO', $CEROS);
    $insert->execute();

    
    // //ACTUALIZA EXISTENCIA DE MULTIALMACEN

    $sentencia=$base_de_datos->prepare("UPDATE MULT01 SET EXIST = :EXIST WHERE CVE_ART = :CVE_ART AND  CVE_ALM = :CVE_ALM ");
    $sentencia->bindParam(':EXIST', $nueva_cantidad);
    $sentencia->bindParam(':CVE_ART', $CVE_ART);
    $sentencia->bindParam(':CVE_ALM', $CVE_ALM);
    $sentencia->execute();
   
    // //ACTUALIZA EXISTENCIA DE LOTES

    $sentencia2=$base_de_datos->prepare("UPDATE LTPD01 SET CANTIDAD = :CANTIDAD WHERE REG_LTPD = :REG_LTPD ");
    $sentencia2->bindParam(':CANTIDAD', $nueva_cantidad_ltpd);
    $sentencia2->bindParam(':REG_LTPD', $REG_LTPD);
    $sentencia2->execute();

    // //INSERTA ELTPD EN ENLACE
    $sentencia6=$base_de_datos->prepare("INSERT INTO ENLACE_LTPD01 (E_LTPD, REG_LTPD, CANTIDAD, PXRS) VALUES(:E_LTPD,:REG_LTPD,:CANTIDAD,:PXRS) ");
    $sentencia6->bindParam(':E_LTPD', $ELTPD_SALIDA);
    $sentencia6->bindParam(':REG_LTPD', $REG_LTPD);
    $sentencia6->bindParam(':CANTIDAD', $CANTIDAD);
    $sentencia6->bindParam(':PXRS', $CANTIDAD);
    $sentencia6->execute();

    // //ACTUALIZA TABLA DE CONTROL


    $sentencia4=$base_de_datos->prepare("UPDATE TBLCONTROL01 SET ULT_CVE = :ULT_CVE  WHERE ID_TABLA = 44");
    $sentencia4->bindParam(':ULT_CVE', $NUM_MOV_SALIDA);
    $sentencia4->execute();
    
    $sentencia5=$base_de_datos->prepare("UPDATE TBLCONTROL01 SET ULT_CVE = :ULT_CVE  WHERE ID_TABLA = 67");
    $sentencia5->bindParam(':ULT_CVE', $ELTPD_SALIDA);
    $sentencia5->execute();

    

    //RECUPERA CANTIDADES PARA ACTUALIZAR DE ENTRADA
    $sql_multi_destino =$base_de_datos->prepare("SELECT CVE_ART, EXIST, CVE_ALM,  STATUS FROM MULT01  WHERE CVE_ART = :CVE_ART AND CVE_ALM =:CVE_ALM AND STATUS = 'A'");
    $sql_multi_destino->bindParam(':CVE_ART', $CVE_ART);
    $sql_multi_destino->bindParam(':CVE_ALM', $DESTINO);
    $sql_multi_destino->execute();
    $row22=$sql_multi_destino->fetch(PDO::FETCH_ASSOC);
    $EXIST_MULTI_DESTINO=$row22['EXIST'];
    $nueva_cantidad_destino = ($EXIST_MULTI_DESTINO + $CANTIDAD);


    $verificacion=$base_de_datos->prepare("SELECT  COUNT(*) FROM LTPD01 WHERE  CVE_ART=:CVE_ART AND LOTE = :LOTE AND CVE_ALM=:CVE_ALM ");
    $verificacion->bindParam(':CVE_ART', $CVE_ART);
    $verificacion->bindParam(':LOTE', $LOTE);
    $verificacion->bindParam(':CVE_ALM', $DESTINO);
    $verificacion->execute();



    $sql_ltpd_destino =$base_de_datos->prepare("SELECT CVE_ART,LOTE, CVE_ALM,REG_LTPD, CANTIDAD FROM LTPD01  WHERE CVE_ART=:CVE_ART AND LOTE = :LOTE AND CVE_ALM=:CVE_ALM AND STATUS = 'A'");
    $sql_ltpd_destino->bindParam(':LOTE', $LOTE);
    $sql_ltpd_destino->bindParam(':CVE_ALM', $DESTINO);
    $sql_ltpd_destino->bindParam(':CVE_ART', $CVE_ART);
    $sql_ltpd_destino->execute();
    $row44=$sql_ltpd_destino->fetch(PDO::FETCH_ASSOC);
    $CVE_ART_LOTE=$row44['CVE_ART'];
    $REG_LTPD_DESTINO=$row44['REG_LTPD'];
    $LOTE_ENTRADA=$row44['LOTE'];
    $ALMACEN_ENTRADA=$row44['CVE_ALM'];
    $CANTIDAD_DESTINO=$row44['CANTIDAD'];
    $nueva_cantidad_ltpd_destino = ($CANTIDAD_DESTINO + $CANTIDAD);

   
        //RECUPERA DATOS DE TABLA DE CONTROL

    
        
        $sql_control88 =$base_de_datos->prepare("SELECT ID_TABLA, ULT_CVE FROM TBLCONTROL01 WHERE  ID_TABLA=44");
        $sql_control88->execute();
        $row12=$sql_control88->fetch(PDO::FETCH_ASSOC);
        $NUM_MOV=$row12['ULT_CVE'];
        $NUM_MOV_ENTRADA=$NUM_MOV+1;
        
        //echo "<script>console.log('NUM_MOV=".$NUM_MOV." ')</script>";  
    
        $sql_control97 =$base_de_datos->prepare("SELECT ID_TABLA, ULT_CVE FROM TBLCONTROL01 WHERE  ID_TABLA=67");
        $sql_control97->execute();
        $row14=$sql_control97->fetch(PDO::FETCH_ASSOC);
        $ELTPD=$row14['ULT_CVE'];
        $ELTPD_ENTRADA=$ELTPD+1;

        

    
    $insert_entrada=$base_de_datos->prepare("INSERT INTO MINVE01 (CVE_ART, ALMACEN, NUM_MOV, CVE_CPTO, FECHA_DOCU,TIPO_DOC, REFER, 
    CLAVE_CLPV, VEND,CANT,CANT_COST,PRECIO,COSTO,AFEC_COI,CVE_OBS,REG_SERIE,UNI_VENTA,E_LTPD,EXIST_G,EXISTENCIA,TIPO_PROD,FACTOR_CON,
    FECHAELAB,CTLPOL,CVE_FOLIO,SIGNO,COSTEADO,COSTO_PROM_INI,COSTO_PROM_FIN,COSTO_PROM_GRAL,DESDE_INVE,MOV_ENLAZADO) VALUES 
    (:CVE_ART, :ALMACEN, :NUM_MOV, :CVE_CPTO,:FECHA_DOCU, :TIPO_DOC, :REFER, :CLAVE,:VEND,:CANT, :CANT_COST, :PRECIO, 
    :COSTO, :AFEC_COI, :CVE_OBS, :REG_SERIE, :UNI_VENTA, :E_LTPD, :EXIST_G, :EXISTENCIA, :TIPO_PROD, :FACTOR_CON,:FECHAELAB, :CTLPOL,
    :CVE_FOLIO, :SIGNO, :COSTEADO, :COSTO_PROM_INI, :COSTO_PROM_FIN, :COSTO_PROM_GRAL, :DESDE_INVE, :MOV_ENLAZADO)");
    $insert_entrada->bindParam(':CVE_ART', $CVE_ART);
    $insert_entrada->bindParam(':ALMACEN', $DESTINO);
    $insert_entrada->bindParam(':NUM_MOV', $NUM_MOV_ENTRADA);
    $insert_entrada->bindParam(':CVE_CPTO', $ENTRADA);
    $insert_entrada->bindParam(':FECHA_DOCU', $FECHA_DOCU_FORMAT);
    $insert_entrada->bindParam(':TIPO_DOC', $TIPO_DOC);
    $insert_entrada->bindParam(':REFER', $DOCUMENTO);
    $insert_entrada->bindParam(':CLAVE', $VACIOS);
    $insert_entrada->bindParam(':VEND', $VACIOS);
    $insert_entrada->bindParam(':CANT', $CANTIDAD);
    $insert_entrada->bindParam(':CANT_COST', $CEROS);
    $insert_entrada->bindParam(':PRECIO', $CEROS);
    $insert_entrada->bindParam(':COSTO', $COSTO);
    $insert_entrada->bindParam(':AFEC_COI', $VACIOS);
    $insert_entrada->bindParam(':CVE_OBS', $VACIOS);
    $insert_entrada->bindParam(':REG_SERIE', $CEROS);
    $insert_entrada->bindParam(':UNI_VENTA', $UNI_VENTA);
    $insert_entrada->bindParam(':E_LTPD', $ELTPD_ENTRADA);
    $insert_entrada->bindParam(':EXIST_G', $EXIST_INVE);
    $insert_entrada->bindParam(':EXISTENCIA', $EXIST_MULTI_DESTINO);
    $insert_entrada->bindParam(':TIPO_PROD', $TIPO_PROD);
    $insert_entrada->bindParam(':FACTOR_CON', $FACTOR_CONT);
    $insert_entrada->bindParam(':FECHAELAB', $formato_fecha_hoy);//-->crear fecha
    $insert_entrada->bindParam(':CTLPOL', $VACIOS);
    $insert_entrada->bindParam(':CVE_FOLIO', $CVE_FOLIO_SALIDA);
    $insert_entrada->bindParam(':SIGNO', $SIGNO_P);
    $insert_entrada->bindParam(':COSTEADO',$COSTEADO);
    $insert_entrada->bindParam(':COSTO_PROM_INI', $COSTO);
    $insert_entrada->bindParam(':COSTO_PROM_FIN', $COSTO);
    $insert_entrada->bindParam(':COSTO_PROM_GRAL', $COSTO);
    $insert_entrada->bindParam(':DESDE_INVE', $COSTEADO);
    $insert_entrada->bindParam(':MOV_ENLAZADO', $NUM_MOV);
    $insert_entrada->execute();
    
    // //ACTUALIZA EXISTENCIA DE MULTIALMACEN
    $sentencia7=$base_de_datos->prepare("UPDATE MULT01 SET EXIST = :EXIST WHERE CVE_ART = :CVE_ART AND  CVE_ALM = :CVE_ALM ");
    $sentencia7->bindParam(':EXIST', $nueva_cantidad_ltpd_destino); 
    $sentencia7->bindParam(':CVE_ART', $CVE_ART);
    $sentencia7->bindParam(':CVE_ALM', $DESTINO);
    $sentencia7->execute();
   
    // //ACTUALIZA EXISTENCIA DE LOTES

    $sentencia8=$base_de_datos->prepare("UPDATE LTPD01 SET CANTIDAD = :CANTIDAD WHERE REG_LTPD=:REG_LTPD");
    $sentencia8->bindParam(':CANTIDAD', $nueva_cantidad_ltpd_destino);
    $sentencia8->bindParam(':REG_LTPD', $REG_LTPD_DESTINO);
    $sentencia8->execute();
    
    echo "<script>console.log('cantidad de destino= ".$nueva_cantidad_ltpd_destino." ')</script>";

    //INSERTA ELTPD EN ENLACE
    $sentencia6=$base_de_datos->prepare("INSERT INTO ENLACE_LTPD01 (E_LTPD, REG_LTPD, CANTIDAD, PXRS) VALUES (:E_LTPD,:REG_LTPD,:CANTIDAD,:PXRS) ");
    $sentencia6->bindParam(':E_LTPD', $ELTPD_ENTRADA);
    $sentencia6->bindParam(':REG_LTPD', $REG_LTPD_DESTINO);
    $sentencia6->bindParam(':CANTIDAD', $CANTIDAD);
    $sentencia6->bindParam(':PXRS', $CANTIDAD);
    $sentencia6->execute();

    
    echo "<script>console.log('cantidad de destino= ".$nueva_cantidad_ltpd_destino." ')</script>";
    //ACTUALIZA TABLA DE CONTROL


    $sentencia4=$base_de_datos->prepare("UPDATE TBLCONTROL01 SET ULT_CVE = :ULT_CVE  WHERE ID_TABLA = 44");
    $sentencia4->bindParam(':ULT_CVE', $NUM_MOV_ENTRADA);
    $sentencia4->execute();
    
    $sentencia5=$base_de_datos->prepare("UPDATE TBLCONTROL01 SET ULT_CVE = :ULT_CVE  WHERE ID_TABLA = 67");
    $sentencia5->bindParam(':ULT_CVE', $ELTPD_ENTRADA);
    $sentencia5->execute();

   

    
}

$sentencia3=$base_de_datos->prepare("UPDATE TBLCONTROL01 SET ULT_CVE = :ULT_CVE  WHERE ID_TABLA = 32");
$sentencia3->bindParam(':ULT_CVE', $CVE_FOLIO_SALIDA);
$sentencia3->execute();

$delete=$base_de_datos->prepare("DELETE FROM TRASP01 WHERE SESSION_ID = :SESSION_ID");
$delete->bindParam(':SESSION_ID', $id_usuario);
$delete->execute();
$base_de_datos->commit();
echo "<script>console.log('registro borrado con exito, session id = ".$id_usuario." ')</script>";

echo "<script>console.log('FOLIO SALIDA= ".$CVE_FOLIO_SALIDA." ')</script>";
include('traspaso_html.php');

?>
