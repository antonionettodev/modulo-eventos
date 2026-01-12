<?php




class CursoRealizacao {
    
    const TABLE = 'curso_realizacao';

    private $pdo;
    
    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }
    
    static public function getLista($pdo) {
        $sql = " SELECT * FROM ".self::TABLE;
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
                
    }
    
}

?>
