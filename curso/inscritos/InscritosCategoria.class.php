<?php

/**
 * Classe que controla as categorias de inscritos (advogados, estagiários, estudantes...)
 *
 * @author Rafael Kintschner
 */
class InscritosCategoria
{
    const Inscricao_em_Grupo = 19;
    const Reserva_Quartos = 44;
    const TABLE = 'curso_categoria_inscrito';
    private $id;
    private $nome;
    private $ativo;
    private $pdo;

    function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
    }

    public function getAtivo()
    {
        return $this->ativo;
    }

    public function setAtivo($ativo)
    {
        $this->ativo = $ativo;
    }

    public function setDados($id)
    {
        $sql = " SELECT * FROM " . self::TABLE . " WHERE id ={$id}";
        $stmt = $this->pdo->query($sql);
        if ($row = $stmt->fetch()) {
            $this->id = $row['id'];
            $this->nome = $row['nome'];
            $this->ativo = $row['ativo'];
        }
    }
    public function save($id, $nome, $ativo)
    {

        if ($id > 0)
            $dados['id'] = $id;

        $dados['nome'] = "'" . $nome . "'";
        $dados['ativo'] = $ativo;

        return saveBD($dados, self::TABLE, $this->pdo);
    }
    public function excluir($id)
    {
        try {
            $sql = " DELETE FROM " . self::TABLE . " WHERE id ={$id}";
            $count = $this->pdo->exec($sql);
        } catch (PDOException $e) {
            if ($e->getCode() == 'HY000')
                Msg::add(MSG_REGISTRO_DEPENDENTE, Msg::ERROR);
        }
        if ($count) {
            return true;
        } else {
            return false;
        }
    }
    /**
     * Retorna uma lista das fontes de noticias.
     * Passe como parametro NULL para retornar ativos e inativos
     * return array
     */
    static public function getLista(PDO $pdo, array $categoria_ids = NULL, $ativo = 1, $order = 'nome')
    {
        $dados = array();
        $sql = " SELECT * FROM " . self::TABLE;
        if (!is_null($ativo)) {
            $sql .= " WHERE ativo = $ativo";
        }
        if ($categoria_ids) {


            $and = " AND id = ";
            $and .= join(" OR id = ", $categoria_ids);
            $sql .= $and;
        }

        $sql .= " ORDER BY $order";

        $stmt = $pdo->query($sql);
        while ($row = $stmt->fetch()) {
            $dados[] = $row;
        }        
        return $dados;
    }

    static function getCategoriaIdInscricaoIndividual(PDO $pdo, $cursoId)
    {
        $d = new \DateTime('NOW');
        $data = $d->format("Y-m-d");

        $sql = " SELECT categoria_id FROM " . Pagamento::TABLE . " WHERE curso_id = " . $cursoId;
        $sql .= "  AND '$data' BETWEEN data_de AND data_ate ";

        $categoriaIds = array();
        foreach ($pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC) as $categoria_id) {
            foreach ((explode(',', $categoria_id['categoria_id'])) as $c) {
                if (!in_array($c, $categoriaIds)) {
                    if ((int) $c !== self::Inscricao_em_Grupo) {
                        if ((int) $c !== self::Reserva_Quartos) {
                            $categoriaIds[] = $c;
                        }
                    }
                }
            }
        }
        return $categoriaIds;
    }

    static function getCategoriaIdInscricaoGrupo(PDO $pdo, $cursoId)
    {
        $d = new \DateTime('NOW');
        $data = $d->format("Y-m-d");

        $sql = " SELECT categoria_id FROM " . Pagamento::TABLE . " WHERE curso_id = " . $cursoId;
        $sql .= "  AND '$data' BETWEEN data_de AND data_ate ";

        $categoriaIds = array();
        foreach ($pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC) as $categoria_id) {
            foreach ((explode(',', $categoria_id['categoria_id'])) as $c) {
                if (!in_array($c, $categoriaIds)) {
                    if ((int) $c === self::Inscricao_em_Grupo) {
                        $categoriaIds[] = $c;
                    }
                }
            }
        }
        return $categoriaIds;
    }

    /**
     * Undocumented function
     *
     * @param \Curso $Curso
     * @return boolean
     */
    static function isInscricaoGrupo(\Curso $Curso)
    {
        $d = new \DateTime('NOW');
        $data = date('Y-m-d', strtotime($d->format("Y-m-d")));

        $getDataFinal = date('Y-m-d', strtotime($Curso->getData_final()));

        // Inscrições Encerradas
        if ($data > $getDataFinal) {
            return false;
        }


        // Inscrições Encerradas
        if ($Curso->getEncerrar()) {
            return false;
        }

        $categoriaIds = InscritosCategoria::getCategoriaIdInscricaoGrupo(
            $Curso->getPdo(),
            $Curso->getId()
        );

        // exixte pagamento
        if (!$categoriaIds) {
            return false;
        }

        return true;
    }

    /**
     * Undocumented function
     *
     * @param \Curso $Curso
     * @return boolean
     */
    static function isInscricaoIndividual(\Curso $Curso)
    {
        $d = new \DateTime('NOW');
        $data = date('Y-m-d', strtotime($d->format("Y-m-d")));

        $getDataFinal = date('Y-m-d', strtotime($Curso->getData_final()));

        // Inscrições Encerradas
        if ($data > $getDataFinal) {
            return false;
        }

        // Inscrições Encerradas
        if ($Curso->getEncerrar()) {
            return false;
        }

        $categoriaIds = InscritosCategoria::getCategoriaIdInscricaoIndividual(
            $Curso->getPdo(),
            $Curso->getId()
        );

        // exixte pagamento
        if (!$categoriaIds) {
            return false;
        }

        return true;
    }

    /**
     * Undocumented function
     *
     * @param \Curso $Curso
     * @return boolean
     */
    static function isInscricaoReservaQuartos(\Curso $Curso)
    {
        ### até janeiro não vai ter reserva... só a inscrição normal
        return false;

        $d = new \DateTime('NOW');
        $data = date('Y-m-d', strtotime($d->format("Y-m-d")));

        $getDataFinal = date('Y-m-d', strtotime($Curso->getData_final()));

        // Inscrições Encerradas
        if ($data > $getDataFinal) {
            return false;
        }


        // Inscrições Encerradas
        if ($Curso->getEncerrar()) {
            return false;
        }

        $categoriaIds = InscritosCategoria::getCategoriaIdReservaQuartos(
            $Curso->getPdo(),
            $Curso->getId()
        );

        // exixte pagamento
        if (!$categoriaIds) {
            return false;
        }

        return true;
    }

    static function getCategoriaIdReservaQuartos(PDO $pdo, $cursoId)
    {
        $categoriaIds = array();
        /*
        $d = new \DateTime('NOW');
        $data = $d->format("Y-m-d");

        $sql = " SELECT categoria_id FROM " . Pagamento::TABLE . " WHERE curso_id = " . $cursoId;
        $sql .= "  AND '$data' BETWEEN data_de AND data_ate ";        

        $categoriaIds = array();
        foreach ($pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC) as $categoria_id) {
            foreach ((explode(',', $categoria_id['categoria_id'])) as $c) {
                if (!in_array($c, $categoriaIds)) {
                    if ((int) $c === self::Reserva_Quartos) {
                        $categoriaIds[] = $c;
                    }
                }
            }
        }
        */
        if ($cursoId === AjustaInteiroGravar(3864)) {
            $categoriaIds[] = self::Reserva_Quartos;
        }

        return $categoriaIds;
    }
}
