<?php

class Certificado_log
{

    const TABLE = 'curso_inscritos_log';

    private $id, $curso_inscrito_id, $curso_id, $numero_acesso, $user_id, $tipo, $data, $hora, $pdo;

    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function getCurso_inscrito_id()
    {
        return $this->curso_inscrito_id;
    }

    public function setCurso_inscrito_id($curso_inscrito_id)
    {
        $this->curso_inscrito_id = $curso_inscrito_id;
    }

    public function getCurso_id()
    {
        return $this->curso_id;
    }

    public function setCurso_id($curso_id)
    {
        $this->curso_id = $curso_id;
    }

    public function getNumero_acesso()
    {
        return $this->numero_acesso;
    }

    public function setNumero_acesso($numero_acesso)
    {
        $this->numero_acesso = $numero_acesso;
    }

    public function getUser_id()
    {
        return $this->user_id;
    }

    public function setUser_id($user_id)
    {
        $this->user_id = $user_id;
    }

    public function getTipo()
    {
        return $this->tipo;
    }

    public function setTipo($tipo)
    {
        $this->tipo = $tipo;
    }

    public function getData()
    {
        return $this->data;
    }

    public function setData($data)
    {
        $this->data = $data;
    }

    public function getHora()
    {
        return $this->hora;
    }

    public function setHora($hora)
    {
        $this->hora = $hora;
    }

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function setDados($id = 0, $curso_inscrito_id, $curso_id = 0, $tipo = 0)
    {
        $sql = " SELECT * FROM " . self::TABLE . " ";
        $sql .= "  WHERE 1=1 ";
        if ($id > 0) {
            $sql .= "   AND id = {$id} ";
        }
        if ($curso_inscrito_id > 0) {
            $sql .= "   AND curso_inscrito_id = {$curso_inscrito_id} ";
        }
        if ($curso_id > 0) {
            $sql .= "   AND curso_id = {$curso_id} ";
        }
        if ($tipo > 0) {
            $sql .= "   AND tipo = {$tipo} ";
        }
        $stmt = $this->pdo->query($sql);
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $this->id = $row['id'];
            $this->curso_inscrito_id = $row['curso_inscrito_id'];
            $this->curso_id = $row['curso_id'];
            #$this->numero_acesso = $row['numero_acesso'];
            $this->user_id = $row['user_id'];
            $this->tipo = $row['tipo'];
            $this->data = $row['data'];
            $this->hora = $row['hora'];
        }
    }

    static function saveAcesso($id, $curso_inscrito_id, $curso_id, $numero_acesso, $tipo, $data, $hora, $pdo)
    {

        if ($id > 0) {
            $dados['id'] = $id;
        }

        $dados['curso_inscrito_id'] = $curso_inscrito_id;
        $dados['curso_id'] = $curso_id;
        #$dados['numero_acesso'] = ($numero_acesso > 0) ? $numero_acesso + 1 : 1;
        if ((Login::getUserId() > 0) && ($tipo == 1)) {
            $dados['user_id'] = Login::getUserId();
        }
        $dados['tipo'] = $tipo;
        $dados['data'] = "'" . $data . "'";
        $dados['hora'] = "'" . $hora . "'";

        saveBD($dados, self::TABLE, $pdo);
    }

    static public function getListaStmt(PDO $pdo, $curso_inscrito_id = 0, $curso_id = 0)
    {

        $sql = " SELECT L.id, L.curso_inscrito_id, L.curso_id, L.numero_acesso, L.user_id, L.tipo, L.data, L.hora ";
        $sql .= " ,U.login ";
        $sql .= " FROM curso_inscritos_log L ";
        $sql .= " LEFT OUTER JOIN usuarios U ON (L.user_id=U.id) ";
        $sql .= " WHERE 1=1 ";
        if ($curso_inscrito_id > 0) {
            $sql .= " AND L.curso_inscrito_id = {$curso_inscrito_id}  ";
        }
        if ($curso_id > 0) {
            $sql .= " AND L.curso_id = {$curso_id} ";
        }

        $sql .= " ORDER BY L.data DESC, L.hora DESC ";

        #echo $sql;
        return $pdo->query($sql);
    }

    /**
     * @param PDO $pdo
     * @param $curso_inscrito_id
     * @param $curso_id
     * @return stdClass
     */
    static public function getUltimoEnvio(PDO $pdo, $cursoInscritoId, $cursoId)
    {
        $cursoInscritoId = AjustaInteiroGravar($cursoInscritoId);
        $cursoId = AjustaInteiroGravar($cursoId);

        $sql = " SELECT L.id, L.curso_inscrito_id, L.curso_id, L.numero_acesso, L.user_id, L.tipo, L.data, L.hora ";
        $sql .= " ,U.login ";
        $sql .= " FROM curso_inscritos_log L ";
        $sql .= " LEFT OUTER JOIN usuarios U ON (L.user_id=U.id) ";
        $sql .= " WHERE L.curso_inscrito_id = {$cursoInscritoId}  ";
        $sql .= " AND L.curso_id = {$cursoId} ";
        $sql .= " AND L.user_id = 1 ";
        $sql .= " ORDER BY L.data DESC, L.hora DESC ";
        if ($obj = $pdo->query($sql)->fetch(PDO::FETCH_OBJ)) {
            return $obj;
        }
        return false;
    }
}
