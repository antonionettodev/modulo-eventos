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
class Palestrante {

  const TABLE = 'curso_palestrante';

  private $id = 0;
  private $nome = '';
  private $foto = '';
  private $foto_salva = '';
  private $curriculo = '';
  private $ativo = 1;
  private $pdo;

  public function __construct(PDO $pdo) {
    $this->pdo = $pdo;
  }

  public function getId() {
    return $this->id;
  }

  public function setId($id) {
    $this->id = $id;
  }

  public function getNome() {
    return $this->nome;
  }

  public function setNome($nome) {
    $this->nome = $nome;
  }

  public function getFoto() {
    return $this->foto;
  }

  public function setFoto($foto) {
    $this->foto = $foto;
  }

  public function getFoto_salva() {
    return $this->foto_salva;
  }

  public function setFoto_salva($foto_salva) {
    $this->foto_salva = $foto_salva;
  }

  public function getCurriculo() {
    return $this->curriculo;
  }

  public function setCurriculo($curriculo) {
    $this->curriculo = $curriculo;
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
      $this->nome = $row['nome'];
      $this->foto = $row['foto'];
      $this->foto_salva = $row['foto_salva'];
      $this->curriculo = $row['curriculo'];
      $this->ativo = $row['ativo'];
    }
  }

  public function save($id, $nome, $foto = '', $foto_salva = '', $curriculo = '', $ativo) {

    if ($id > 0)
      $dados['id'] = $id;

    $dados['nome'] = "'" . $nome . "'";
    $dados['foto'] = "'" . $foto . "'";
    $dados['foto_salva'] = "'" . $foto_salva . "'";
    $dados['curriculo'] = "'" . $curriculo . "'";
    $dados['ativo'] = "'" . $ativo . "'";

    return saveBD($dados, self::TABLE, $this->pdo);
  }

  public function excluir($id) {
    $sql = " DELETE FROM " . self::TABLE . " WHERE id = {$id}";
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
  static public function getLista(PDO $pdo, $ativo = 1) {
    $sql = " SELECT D.* FROM " . self::TABLE . " D ";
    $sql .= " WHERE 1 = 1 ";
    if (!is_null($ativo)) {
      $sql .= " AND D.ativo = $ativo";
    }
    $sql .= " ORDER BY nome";
    #echo $sql;
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  /**
   * ORGANIZA GRUPOS
   * @param type $ids 
   */
  public function ordenar($ids) {
    if (is_array($ids)) {
      $sql = 'UPDATE ' . self::TABLE . ' SET ordem = 999';
      $count = $this->pdo->exec($sql);
      foreach ($ids as $i => $id) {
        $sql = 'UPDATE ' . self::TABLE . ' SET ordem = ' . $i . ' WHERE id = ' . $id;
        #echo $sql;
        $count = $this->pdo->exec($sql);
      }
    }
  }

}

?>