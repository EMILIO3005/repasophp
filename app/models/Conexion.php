<?php

class Conexion{

  private $atributo = "";



  public function getConexion(){

    try{
      return "conexion exitosa";
    }catch(Exception $e){
      die($e->getMessage());
    }
  }
}