<?php

/**
 * Interface dos  agendas
 *
 * @author Rafael Kintschner
 * @copyright 2012, Desize
 * @package agenda
 */
class Agenda {
    const TABLE = 'oab_cidadao_agenda';
    const TABLE_GRUPO = 'oab_cidadao_agenda_grupo';
    
    private $id;
    private $grupo_id;
    private $nome;
    private $data;
    private $periodo;    
    private $foto;
    private $foto_salva;
    private $texto;
    private $ativo = 1;
    private $pdo;
    private $path;
    
    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
        $this->data = date("Y-m-d");
        $this->path = PROJECT_IMAGES;
    }
    
    public function getId() {
        return $this->id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function getGrupo_id() {
        return $this->grupo_id;
    }

    public function setGrupo_id($grupo_id) {
        $this->grupo_id = $grupo_id;
    }

    public function getNome() {
        return $this->nome;
    }

    public function setNome($nome) {
        $this->nome = $nome;
    }

    public function getData() {
        return $this->data;
    }

    public function setData($data) {
        $this->data = $data;
    }

    public function getPeriodo() {
        return $this->periodo;
    }

    public function setPeriodo($periodo) {
        $this->periodo = $periodo;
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

    public function getTexto() {
        return $this->texto;
    }

    public function setTexto($texto) {
        $this->texto = $texto;
    }

    public function getAtivo() {
        return $this->ativo;
    }

    public function setAtivo($ativo) {
        $this->ativo = $ativo;
    }

    public function getPath() {
        return $this->path;
    }

    public function setPath($path) {
        $this->path = $path;
    }

    
    public function setDados($id){
        $sql = " SELECT * FROM " . self::TABLE . " WHERE id = $id ";
        $stmt = $this->pdo->query($sql);
        if($row = $stmt->fetch(PDO::FETCH_ASSOC)){
            $this->id = $row['id'];
            $this->grupo_id = $row['grupo_id'];
            $this->nome = $row['nome'];
            $this->data = $row['data'];
            $this->periodo = $row['periodo'];
            $this->foto = $row['foto'];
            $this->foto_salva = $row['foto_salva'];
            $this->texto = $row['texto'];
            $this->ativo = $row['ativo'];
        }
    }
    
    public function save($id, $grupo_id, $nome, $data, $periodo, $foto, 
            $foto_salva, $texto, $ativo){
        if($id > 0)
            $dados['id'] = $id;
        
        $dados['grupo_id'] = $grupo_id;
        $dados['nome'] = "'".$nome."'";
        $dados['data'] = "'".$data."'";
        $dados['periodo'] = "'".$periodo."'";
        if(!is_null($foto_salva)){
            $dados['foto'] = "'".$foto."'";
            $dados['foto_salva'] = "'".$foto_salva."'";
        }
        $dados['texto'] = "'".$texto."'";        
        $dados['ativo'] = $ativo;          
        
        return saveBD($dados, self::TABLE, $this->pdo);
    }
    
    public function excluir($id){
        $sql = " DELETE FROM ".self::TABLE." WHERE id ={$id}";
        $count = $this->pdo->exec($sql);
        if($count){
            return true;
        }else{
            return false;
        }
        
    }
    /**
     * Retorna uma lista dos agendas.
     * Passe como parametro NULL para retornar ativos e inativos
     * return array
     */
    static public function getLista(PDO $pdo, $grupo = 0, $ativo = 1, $ano = 0, $order = 'data DESC '){

        $sql = " SELECT * FROM ".self::TABLE;
        if(!is_null($ativo)){
            $sql .= " WHERE ativo = $ativo";
        }         
        if($grupo){
            $sql .= " AND grupo_id = $grupo";
        }
        if($ano)
            $sql .= " AND YEAR(data) =  $ano";
        
        
        $sql .= " ORDER BY $order ";
        #echo $sql;
        #exit;
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_CLASS|PDO::FETCH_PROPS_LATE, 'agenda', array($pdo));

      
    }
    
        static public function getListaHome(PDO $pdo, $grupo, $ativo = 1, $order = 'data', $limite= ''){

        $sql = " SELECT * FROM ".self::TABLE;
        if(!is_null($ativo)){
            $sql .= " WHERE ativo = $ativo";
        } 
        $sql .= " AND grupo_id $grupo";
        
        $sql .= " ORDER BY $order $limite ";
#        echo $sql;
 #       exit;
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_CLASS|PDO::FETCH_PROPS_LATE, 'agenda', array($pdo));

      
    }
    

       static public function getListaCadastro(PDO $pdo, $ativo = 1, $order = 'nome'){
        $dados = array();
        $sql = " SELECT * FROM ".self::TABLE;
        if(!is_null($ativo)){
            $sql .= " WHERE ativo = $ativo";
        }
        $sql .= " ORDER BY $order";
        $stmt = $pdo->query($sql);
        while($row = $stmt->fetch()){
            $dados[] = $row;
        } 
        return $dados;
    }

    
    
       static public function getListaAno(PDO $pdo, $grupo = 0, $ativo = 1, $order = ' YEAR(data) desc '){
        $dados = array();
        $sql = " SELECT DISTINCT YEAR(data) id, YEAR(data) nome FROM ".self::TABLE;
        if(!is_null($ativo)){
            $sql .= " WHERE ativo = $ativo ";
        }
          if($grupo)
            $sql .= " AND grupo_id = $grupo";
        
        $sql .= " GROUP BY YEAR(data) ORDER BY $order";
        #echo $sql;
        $stmt = $pdo->query($sql);
        while($row = $stmt->fetch()){
            $dados[] = $row;
        } 
        return $dados;
    }


    
    /**
    *
    * @param PDO $pdo
    * @param type $grupo_id
    * @param type $ativo
    * @param type $order
    * @return type 
    */

    static public function getListaGrupo(PDO $pdo, $ativo = 1, $id = 0, $order = 'nome'){
        $dados = array();
        $sql = " SELECT * FROM ".self::TABLE_GRUPO;
        $sql .= " WHERE 1 = 1 ";
        if($id){
            $sql .= " AND id = $id";
        }
        
        if(!is_null($ativo)){
            $sql .= " AND ativo = $ativo";
        }
        $sql .= " ORDER BY $order ";
        #echo $sql;
        $stmt = $pdo->query($sql);
        while($row = $stmt->fetch()){
            $dados[] = $row;
        } 
        return $dados;
    }
   
    /**
    *
    * @param PDO $pdo
    * @param type $fonte_id
    * @param type $ativo
    * @param type $order
    * @return type 
    */

    static public function getListaFonte(PDO $pdo, $ativo = 1, $order = 'nome'){
        $dados = array();
        $sql = " SELECT * FROM ".self::TABLE_FONTE;
        $sql .= " WHERE 1 = 1 ";
        if(!is_null($ativo)){
            $sql .= " AND ativo = $ativo";
        }
        $sql .= " ORDER BY $order  ";
        
        $stmt = $pdo->query($sql);
        while($row = $stmt->fetch()){
            $dados[] = $row;
        } 
        return $dados;
    }

    
    
}

?>
