<?php

class CursoSubsecao extends CursoPermissao {
    
    const TABLE = 'curso_subsecoes';
    
    public function __construct(PDO $pdo) {
        parent::__construct($pdo, self::TABLE);
    }
    public function excluir($curso_id) {
        $sql = " DELETE FROM " . self::TABLE . " WHERE curso_id ={$curso_id}";
        if(Login::getSubsecao_id()>1){
            $sql .= " AND site_id = " .Login::getSubsecao_id();
        }
        
        $count = $this->getPdo()->exec($sql);
        if ($count) {
            return true;
        } else {
            return false;
        }
    }
    
}

?>
