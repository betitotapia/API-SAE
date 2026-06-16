<?php
include_once "conexion.php";
    // Conexión a la base de datos con PDO
    
    // Ruta al archivo CSV
    $csvFile = 'sku.csv';
      $outputFile = 'resultado.csv';
  
      // Abrir el archivo CSV de entrada y el de salida
      if (($handle = fopen($csvFile, 'r')) !== FALSE && ($outputHandle = fopen($outputFile, 'w')) !== FALSE) {
          // Leer la primera fila del CSV (cabeceras)
          $header = fgetcsv($handle, 1000, ',');
  
          // Escribir la cabecera en el archivo de salida
          fputcsv($outputHandle, ['Referencia', 'CVE_GENERADO']);
  
          // Preparar las consultas SQL
          $sqlCheckCvesAlter = "SELECT COUNT(*) FROM CVES_ALTER01 WHERE CVE_ALTER = :CVE_ALTER";
          $stmtCheckCvesAlter = $base_de_datos->prepare($sqlCheckCvesAlter);
  
          $sqlGetProvClave = "SELECT CLAVE FROM PROV01 WHERE NOMBRE = :NOMBRE";
          $stmtGetProvClave = $base_de_datos->prepare($sqlGetProvClave);
  
          $sqlCheckInve01 = "SELECT COUNT(*) FROM INVE01 WHERE CVE_ART = :CVE_ART";
          $stmtCheckInve01 = $base_de_datos->prepare($sqlCheckInve01);
  
          // Leer cada fila del CSV
          while (($data = fgetcsv($handle, 1000, ',')) !== FALSE) {
              $referencia = $data[0];
              $proveedor = $data[1];
              $descripcion = $data[2];
  
              // Verificar si la referencia no existe en CVES_ALTER01
              $stmtCheckCvesAlter->execute([':CVE_ALTER' => $referencia]);
              if ($stmtCheckCvesAlter->fetchColumn() == 0) {
                  // Obtener la CLAVE del proveedor de la tabla PROV01
                  $stmtGetProvClave->execute([':NOMBRE' => $proveedor]);
                  $clave = $stmtGetProvClave->fetchColumn();
  
                  if ($clave !== false) {
                      // Formar el string con el formato especificado
                      $clavePadded = str_pad($clave, 3, '0', STR_PAD_LEFT);
                      $descripcionShort = strtoupper(substr($descripcion, 0, 2));
                      $baseString = "SM{$clavePadded}{$descripcionShort}";
  
                      // Buscar el siguiente valor en la tabla INVE01
                      $suffix = 1;
                      do {
                          $cveArt = $baseString . str_pad($suffix, 3, '0', STR_PAD_LEFT);
                          $stmtCheckInve01->execute([':CVE_ART' => $cveArt]);
                          $exists = $stmtCheckInve01->fetchColumn();
                          $suffix++;
                      } while ($exists > 0);
  
                      // Escribir la referencia y el string generado en el archivo de salida
                      fputcsv($outputHandle, [$referencia, $cveArt]);
                  }
              }
          }
  
          // Cerrar los archivos
          fclose($handle);
          fclose($outputHandle);
  
          echo "Proceso completado. Datos guardados en $outputFile";
      } else {
          echo "Error al abrir el archivo CSV.";
      }
 
  ?>
