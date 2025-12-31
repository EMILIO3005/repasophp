<?php

require_once "../models/Mascota.php";

$mascota = new Mascota();

header("Content-Type: application/json; charset=utf-8");
//Al controlador le llega peticiones

if(isset($_POST['operacion'])){

  switch ($_POST['operacion']){
    case 'listar':
      echo json_encode($mascota->listar());
      break;

    case 'eliminar':
      $afectados = $mascota->eliminar($_POST['id']);
      echo json_encode(["afectados" => $afectados]);
      break;
    
    case 'registrar':
      $nuevoRegistro = [
        "nombre" => $_POST['nombre'],
        "tipo" => $_POST['tipo'],
        "color" => $_POST['color'],
        "fechanac" => $_POST['fechanac'] 
      ];

      $idGenerada = $mascota->registrar($nuevoRegistro);
      echo json_encode(["id" => $idGenerada]);
      break;

    case 'buscarId':
      echo json_encode($mascota->buscarId($_POST['id']));
      break;
  }
}