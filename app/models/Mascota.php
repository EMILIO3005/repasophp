<?php

require_once "Conexion.php";

//BD -> Tabla: Mascota
class Mascota extends Conexion{


  private $pdo;

  public function __construct(){
    $this->pdo = parent::getConexion();
  }


  public function hacerAlgo(){
    try{
     // $sql = "CONSULTA SQL";
     // $consulta = $this->pdo->prepare($sql);
      //$consulta->execute();

     // return
    }
    catch(Exception $e){
      return[];
    }
  }
  public function listar(): array{
     try {
      $listaMascota = [
          [
            "id" => 1,
            "nombre" => "Firulais",
            "tipo" => "perro",
            "color" => "negro",
            "fechanac" => "2024-10-02"
          ],
          [
            "id" => 2,
            "nombre" => "Minino",
            "tipo" => "Gato",
            "color" => "Blanco",
            "fechanac" => "2025-10-02"
          ],
          [
            "id" => 3,
            "nombre" => "Garfild",
            "tipo" => "Gato",
            "color" => "negro",
            "fechanac" => "2024-10-02"
          ],
          [
            "id" => 4,
            "nombre" => "Goofy",
            "tipo" => "perro",
            "color" => "marron",
            "fechanac" => "2023-10-02"
          ],
          [
            "id" => 5,
            "nombre" => "Scooby",
            "tipo" => "perro",
            "color" => "blanco",
            "fechanac" => "2024-11-04"
          ]
      ];

      return $listaMascota;

    } catch (Exception $e) {
      return [];
     }
  }
  public function eliminar($id){
    try{
      $sql = "DELETE FROM tabla WHERE id = ?";
      return 1;
    }catch(Exception $e){
      return -1;
    }

  }
  public function registrar($registro = []){
    try{
      $sql = "INSERT INTO mascotas (nombre, tipo, color, fechanac) VALUES (?,?,?,?)";
      return 7;
    }catch(Exception $e){
      return -1;
    }
  }

  public function buscarId($id): array{
    try{
      $datos = $this->listar();
      return $datos[$id - 1];
    }catch(Exception $e){
      return [];
    }
  }

}