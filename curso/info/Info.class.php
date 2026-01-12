<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of usuario
 *
 * @author Gregor
 */
class Info {

  const TABLE = 'curso_info';

  private $id = 0;
  private $curso_id;
  private $data;
  private $hora;
  private $palestrante_id;
  private $tipo_palestrante;
  private $tema;
  private $ativo = 1;
  private $coordenador = 1;
  private $pdo;

  public function __construct(PDO $pdo) {
    $this->setData(date("d-m-Y"));
    $this->pdo = $pdo;
  }

  public function getCoordenador() {
    return $this->coordenador;
  }

  public function setCoordenador($coordenador) {
    $this->coordenador = $coordenador;
  }

  public function getId() {
    return $this->id;
  }

  public function setId($id) {
    $this->id = $id;
  }

  public function getCurso_id() {
    return $this->curso_id;
  }

  public function setCurso_id($curso_id) {
    $this->curso_id = $curso_id;
  }

  public function getData() {
    return $this->data;
  }

  public function setData($data) {
    $this->data = $data;
  }

  public function getHora() {
    return $this->hora;
  }

  public function setHora($hora) {
    $this->hora = $hora;
  }

  public function getPalestrante_id() {
    return $this->palestrante_id;
  }

  public function setPalestrante_id($palestrante_id) {
    $this->palestrante_id = $palestrante_id;
  }

  public function getTipo_palestrante() {
    return $this->tipo_palestrante;
  }

  public function setTipo_palestrante($tipo_palestrante) {
    $this->tipo_palestrante = $tipo_palestrante;
  }

  public function getTema() {
    return $this->tema;
  }

  public function setTema($tema) {
    $this->tema = $tema;
  }

  public function getAtivo() {
    return $this->ativo;
  }

  public function setAtivo($ativo) {
    $this->ativo = $ativo;
  }

  public function getPdo() {
    return $this->pdo;
  }

  public function setPdo($pdo) {
    $this->pdo = $pdo;
  }

  public function setDados($id) {
    $sql = " SELECT * FROM " . self::TABLE . " WHERE id ={$id}";

    $stmt = $this->pdo->query($sql);
    if ($row = $stmt->fetch()) {
      $this->id = $row['id'];
      $this->curso_id = $row['curso_id'];
      $this->data = $row['data'];
      $this->hora = $row['hora'];
      $this->palestrante_id = $row['palestrante_id'];
      $this->tipo_palestrante = $row['tipo_palestrante'];
      $this->tema = $row['tema'];
      $this->ativo = $row['ativo'];
      $this->coordenador = $row['coordenador'];
    }
  }

  public function update() {
    $dados['id'] = $this->id;
    $dados['curso_id'] = $this->curso_id;
    $dados['data'] = "'" . $this->data . "'";
    $dados['hora'] = "'" . $this->hora . "'";
    $dados['palestrante_id'] = $this->palestrante_id;
    $dados['tipo_palestrante'] = "'" . $this->tipo_palestrante . "'";
    $dados['tema'] = "'" . $this->tema . "'";
    $dados['ativo'] = $this->ativo;
    $dados['coordenador'] = $this->coordenador;

    return saveBD($dados, self::TABLE, $this->pdo);
  }

  public function save($id, $curso_id, $data, $hora, $palestrante_id, $tipo_palestrante, $tema, $ativo, $coordenador) {

    if ($id > 0)
      $dados['id'] = $id;

    $dados['curso_id'] = $curso_id;
    $dados['data'] = "'" . $data . "'";
    $dados['hora'] = "'" . $hora . "'";
    $dados['palestrante_id'] = $palestrante_id;
    $dados['tipo_palestrante'] = "'" . $tipo_palestrante . "'";
    $dados['tema'] = "'" . $tema . "'";
    $dados['ativo'] = $ativo;
    $dados['coordenador'] = $coordenador;

    return saveBD($dados, self::TABLE, $this->pdo);
  }

  public function excluir($id) {
    $sql = " DELETE FROM " . self::TABLE . " WHERE id ={$id}";

    $count = $this->pdo->exec($sql);
    if ($count) {
      return true;
    } else {
      return false;
    }
  }

  /**
   * Retorna uma lista dos tipos .
   * Passe como parametro NULL para retornar todos os a lista do grupo
   * Passe como parametro NULL para retornar ativos e inativos
   *  
   * return array
   */
  static public function getLista(PDO $pdo, $curso_id = 0, $ativo = 1) {

    $sql = " SELECT S.* FROM " . self::TABLE . " S ";
    $sql .= " WHERE 1 = 1 ";
    if ($curso_id)
      $sql .= "   AND S.curso_id = $curso_id ";
    if (!is_null($ativo)) {
      $sql .= " AND S.ativo = $ativo";
    }

    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
  }

  public function ordenar($ids) {
    if (is_array($ids)) {
      //$sql = 'UPDATE '.self::TABLE.' SET ordem = 999';
      //$count = $this->pdo->exec($sql);
      foreach ($ids as $i => $id) {
        $sql = 'UPDATE ' . self::TABLE . ' SET ordem = ' . $i . ' WHERE id = ' . $id;
        #echo $sql;
        $count = $this->pdo->exec($sql);
      }
    }
  }

}

?>