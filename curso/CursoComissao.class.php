<?php


class CursoComissao extends CursoPermissao {
    
    const TABLE = 'curso_comissoes';
    
    public function __construct(PDO $pdo) {
        parent::__construct($pdo, self::TABLE);
    }
    
}

?>
