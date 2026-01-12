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
class CursoSite extends CursoPermissao {
    
    const TABLE = 'curso_sites';
    
    public function __construct(PDO $pdo) {
        parent::__construct($pdo, self::TABLE);
    }
    
}

?>
