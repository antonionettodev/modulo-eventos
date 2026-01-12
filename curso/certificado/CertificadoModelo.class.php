<?php
/**
 * Description of CertificadoModelo
 *
 * @author Rafael
 */
class CertificadoModelo {
    const TABLE = 'curso_certificado_modelo';
    private $id;
    private $nome;
    private $arquivo;
    private $arquivo_salvo;
    private $ativo = 1;
    private $user_id;
    private $data;
    private $hora;
    private $pdo;
    
    public function __construct(PDO $pdo){
        $this->pdo = $pdo;
    }
    public function getId() {
        return $this->id;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getArquivo() {
        return $this->arquivo;
    }

    public function getArquivo_salvo() {
        return $this->arquivo_salvo;
    }
    public function getArquivo_absoluto(){
        $url = MyLibs\FileUtils\FilePath::getArquivoPath($this->arquivo_salvo);
        $file_name = PROJECT_PATH.'arquivo/'.basename($url);        
        if (!file_exists($file_name)) {
            file_put_contents($file_name, file_get_contents($url));
        }        
        return $file_name;
    }
    
    public function getAtivo() {
        return $this->ativo;
    }

    public function getUser_id() {
        return $this->user_id;
    }

    public function getData() {
        return $this->data;
    }

    public function getHora() {
        return $this->hora;
    }
    
    public function getPdo() {
        return $this->pdo;
    }
    
    public function setDados($id){
        $sql = " SELECT * FROM " . self::TABLE . " WHERE id = " . $id;
        $stmt = $this->pdo->query($sql);
        if($row = $stmt->fetch(PDO::FETCH_ASSOC)){
            foreach($row as $key => $val){
                $this->$key = $val;
            }
        }
    }
    
    public function save($id, $nome, $arquivo, $arquivo_salvo, $ativo){
        $data = date('Y-m-d');
        $hora = date('H:i:s');
        $userId = Login::getUserId();
        if($id){
            //Update
            $dados['id'] = $id;
        }else{
            //Insert
            $dados['user_id'] = $userId;
            $dados['data'] = "'$data'";
            $dados['hora'] = "'$hora'";
        }
        $dados['nome'] = "'$nome'";
        $dados['arquivo'] = "'$arquivo'";
        $dados['arquivo_salvo'] = "'$arquivo_salvo'";
        $dados['ativo'] = $ativo;
        
        return saveBD($dados, self::TABLE, $this->pdo);
    }
    
    public function delete($id){
        $sql = " DELETE FROM " . self::TABLE . " WHERE id = " . $id;
        return $this->pdo->exec($sql);
    }
    
    static public function getLista(PDO $pdo, $ativo = null, $ordem = 'id ASC'){
        $sql = " SELECT * FROM " . self::TABLE . " WHERE 1=1 ";
        if(!is_null($ativo)){
            " AND ativo = " . $ativo;
        }        
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'CertificadoModelo', array($pdo));
    } 

}
