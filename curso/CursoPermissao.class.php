<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of CursoSite
 *
 * @author Camila
 */
class CursoPermissao {

    private $table;
    private $curso_id;
    private $site_id;
    private $pdo;

    public function __construct(PDO $pdo, $table) {
        $this->pdo = $pdo;
        $this->table = $table;
    }

    public function getTable() {
        return $this->table;
    }

    public function setTable($table) {
        $this->table = $table;
    }

    public function getCurso_id() {
        return $this->curso_id;
    }

    public function setCurso_id($curso_id) {
        $this->curso_id = $curso_id;
    }

    public function getSite_id() {
        return $this->site_id;
    }

    public function setSite_id($site_id) {
        $this->site_id = $site_id;
    }

    public function getPdo() {
        return $this->pdo;
    }

    public function setPdo($pdo) {
        $this->pdo = $pdo;
    }
    
    public function setDados($id) {
        $sql = " SELECT * FROM " . $this->table . " WHERE id ={$id}";

        $stmt = $this->pdo->query($sql);
        if ($row = $stmt->fetch()) {
            $this->curso_id = $row['curso_id'];
            $this->site_id = $row['site_id'];
        }
    }

    public function save($id, $curso_id, $site_id) {
        if ($id > 0)
            $dados['id'] = $id;

        $dados['curso_id'] = $curso_id;
        $dados['site_id'] = $site_id;
        //print_r2($dados); exit;
        return saveBD($dados, $this->table, $this->pdo);
    }

    public function excluir($curso_id) {
        $sql = " DELETE FROM " . $this->table . " WHERE curso_id ={$curso_id}";
        $count = $this->pdo->exec($sql);
        if ($count) {
            return true;
        } else {
            return false;
        }
    }

    public function getSitesMarcados(PDO $pdo, $curso_id) {
        $sql = " SELECT * FROM " . $this->table;
        $sql .= " WHERE curso_id = $curso_id ";
        //print_r2($sql);
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    }

}

?>