<?php

/**
 * controla os cursos em destaque
 *
 * @author Rafael Kintschner
 * @copyright 2013, Desize
 * @package curso
 */
class CursoDestaque {
    static public function getHome($pdo, $subsecao = 0){
        $sql  = " SELECT DISTINCT C.* ";
        $sql .= "   FROM ".Curso::TABLE." C ";
        $sql .= "   LEFT OUTER JOIN ".  CursoSubsecao::TABLE . " S ON (C.id = S.curso_id) ";
        $sql .= "  WHERE ativo = 1  AND home = 1 ";
        #$sql .= "    AND data_inicio >= '".date('Y-m-d')."'";
        $sql .= "    AND data_final >= '".date('Y-m-d')."'";
        if($subsecao > 0){
            $sql .= "   AND S.site_id = $subsecao ";
        }
        $sql .= "  ORDER BY data_inicio DESC, id ";
        
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_CLASS|PDO::FETCH_PROPS_LATE, 'Curso', array($pdo));
    }
    static public function getHomeESA($pdo){
        $dados = array();
        $sql  = " SELECT DISTINCT C.id, C.internet, G.id realizacao_id, G.nome realizacao_nome";
        $sql .= "   FROM ".Curso::TABLE." C ";
        $sql .= "   LEFT OUTER JOIN ". CursoSite::TABLE . " S ON (C.id = S.curso_id) ";
        $sql .= "   LEFT OUTER JOIN ".Curso::TABLE_GRUPO. " G ON (C.realizacao_id = G.id) ";
        $sql .= "  WHERE C.ativo = 1  AND C.home = 1 AND G.ativo = 1 ";
        $sql .= "    AND data_final >= '".date('Y-m-d')."'";
        $sql .= "   AND S.site_id = ".SITE_ESA;
        
        $sql .= "  ORDER BY G.ordem, data_inicio DESC, id "; 
        #echo $sql;
        $stmt = $pdo->query($sql);
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
            $curso = new Curso($pdo);
            $curso->setDados($row['id']);
            $dados[$row['realizacao_id']]['realizacao'] = $row['realizacao_nome'];
            $dados[$row['realizacao_id']]['cursos'][] = $curso; 
        }
        return $dados;
    }
}

?>
