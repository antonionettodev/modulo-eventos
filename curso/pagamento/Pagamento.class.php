<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

use MyLibs\EloquentModel\PagamentoTipo;
use MyLibs\EloquentModel\PagsegAccountCredential;

/**
 * Description of usuario
 *
 * @author Gregor
 */
class Pagamento
{

    const TABLE = 'curso_pagamento';
    const TIPO_BOLETO = 2;

    static public function isFormadepagamentoBoleto($formaPagamentoId)
    {
        $formaPagamentoIds = PagamentoTipo::query()
            ->credentialBoleto()
            ->get()
            ->pluck('id')
            ->toArray();

        if (in_array($formaPagamentoId, $formaPagamentoIds)) {
            return true;
        }
        return false;
    }


    private $id = 0;
    private $curso_id;
    private $tipo_id;
    private $descricao;
    private $informacao;
    private $data_de;
    private $data_ate;
    private $valor;
    private $categoria_id = '';
    private $instrucao;
    private $ativo = 1;
    private $boleto_sequencial_id = '';
    private $pdo;
    private $msg_pago_sucesso;

    /**
     * @return bool
     */
    static public function isFormadepagamento(\PDO $pdo, $curso_id, $categoria_id)
    {
        $FormaPagamento = self::getFormaPagamento($pdo, $curso_id, date('Y-m-d'));

        foreach ($FormaPagamento as $row) {
            $pagamento = new \Pagamento($pdo);
            $pagamento->setDados($row['id']);
            if ($pagamento->possuiCategoria($categoria_id)) {
                return true;
            }
        }

        return false;
    }


    public function __construct(PDO $pdo)
    {
        $this->setData_de(date("d-m-Y"));
        $this->setData_ate(date("d-m-Y"));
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

    public function getCurso_id()
    {
        return $this->curso_id;
    }

    public function setCurso_id($curso_id)
    {
        $this->curso_id = $curso_id;
    }

    public function getTipo_id()
    {
        return $this->tipo_id;
    }

    public function setTipo_id($tipo_id)
    {
        $this->tipo_id = $tipo_id;
    }

    public function getDescricao()
    {
        return $this->descricao;
    }

    public function setDescricao($descricao)
    {
        $this->descricao = $descricao;
    }

    public function getInformacao()
    {
        return $this->informacao;
    }

    public function setInformacao($informacao)
    {
        $this->informacao = $informacao;
    }

    public function getData_de()
    {
        return $this->data_de;
    }

    public function setData_de($data_de)
    {
        $this->data_de = $data_de;
    }

    public function getData_ate()
    {
        return $this->data_ate;
    }

    public function setData_ate($data_ate)
    {
        $this->data_ate = $data_ate;
    }

    public function getValor()
    {
        return $this->valor;
    }

    public function setValor($valor)
    {
        $this->valor = $valor;
    }

    public function getCategoria_id()
    {
        return $this->categoria_id;
    }

    public function setCategoria_id($categoria_id)
    {
        $this->categoria_id = $categoria_id;
    }

    public function getInstrucao()
    {
        return $this->instrucao;
    }

    public function setInstrucao($instrucao)
    {
        $this->instrucao = $instrucao;
    }

    public function getAtivo()
    {
        return $this->ativo;
    }

    public function setAtivo($ativo)
    {
        $this->ativo = $ativo;
    }

    public function getBoleto_sequencial_id()
    {
        return $this->boleto_sequencial_id;
    }

    public function setBoleto_sequencial_id($boleto_sequencial_id)
    {
        $this->boleto_sequencial_id = $boleto_sequencial_id;
    }

    public function getPdo()
    {
        return $this->pdo;
    }

    public function setPdo($pdo)
    {
        $this->pdo = $pdo;
    }

    public function setDados($id)
    {
        $sql = " SELECT * FROM " . self::TABLE . " WHERE id ={$id}";

        $stmt = $this->pdo->query($sql);
        if ($row = $stmt->fetch()) {

            $this->id = $row['id'];
            $this->curso_id = $row['curso_id'];
            $this->tipo_id = $row['tipo_id'];
            $this->descricao = $row['descricao'];
            $this->informacao = $row['informacao'];
            $this->data_de = $row['data_de'];
            $this->data_ate = $row['data_ate'];
            $this->valor = $row['valor'];
            $this->categoria_id = $row['categoria_id'];
            $this->instrucao = $row['instrucao'];
            $this->ativo = $row['ativo'];
            $this->boleto_sequencial_id = $row['boleto_sequencial_id'];
            $this->msg_pago_sucesso = $row['msg_pago_sucesso'];
        }
    }

    public function setDadosPorCursoMaisTipoData($cursoId, $tipoId, $categoria, $data)
    {
        $sql = " SELECT * FROM " . self::TABLE;
        $sql .= " WHERE curso_id = {$cursoId} AND tipo_id = {$tipoId} ";
        $sql .= " AND FIND_IN_SET('$categoria', categoria_id) != 0 ";
        $sql .= " AND (data_de <= '$data' AND data_ate >= '$data') ";
        $sql .= " ORDER BY id DESC LIMIT 1 ";


        $stmt = $this->pdo->query($sql);
        if ($row = $stmt->fetch()) {
            $this->id = $row['id'];
            $this->curso_id = $row['curso_id'];
            $this->tipo_id = $row['tipo_id'];
            $this->descricao = $row['descricao'];
            $this->informacao = $row['informacao'];
            $this->data_de = $row['data_de'];
            $this->data_ate = $row['data_ate'];
            $this->valor = $row['valor'];
            $this->categoria_id = $row['categoria_id'];
            $this->instrucao = $row['instrucao'];
            $this->ativo = $row['ativo'];
            $this->boleto_sequencial_id = $row['boleto_sequencial_id'];
            $this->msg_pago_sucesso = $row['msg_pago_sucesso'];
        }
    }

    public function setDadosPorCursoMaisTipo($cursoId, $tipoId, $categoria)
    {
        $sql = " SELECT * FROM " . self::TABLE;
        $sql .= " WHERE curso_id ={$cursoId} AND tipo_id ={$tipoId}";
        $sql .= "   AND FIND_IN_SET('$categoria', categoria_id) != 0";
        $sql .= " ORDER BY id DESC LIMIT 1 ";

        #echo $sql;die;

        $stmt = $this->pdo->query($sql);
        if ($row = $stmt->fetch()) {
            $this->id = $row['id'];
            $this->curso_id = $row['curso_id'];
            $this->tipo_id = $row['tipo_id'];
            $this->descricao = $row['descricao'];
            $this->informacao = $row['informacao'];
            $this->data_de = $row['data_de'];
            $this->data_ate = $row['data_ate'];
            $this->valor = $row['valor'];
            $this->categoria_id = $row['categoria_id'];
            $this->instrucao = $row['instrucao'];
            $this->ativo = $row['ativo'];
            $this->boleto_sequencial_id = $row['boleto_sequencial_id'];
            $this->msg_pago_sucesso = $row['msg_pago_sucesso'];
        }
    }

    public function update()
    {
        $dados['id'] = $this->id;
        $dados['curso_id'] = $this->curso_id;
        $dados['tipo_id'] = $this->tipo_id;
        $dados['descricao'] = "'" . $this->descricao . "'";
        $dados['informacao'] = "'" . $this->informacao . "'";
        $dados['data_de'] = "'" . $this->data_de . "'";
        $dados['data_ate'] = "'" . $this->data_ate . "'";
        $dados['valor'] = $this->valor;
        $dados['categoria_id'] = "'" . $this->categoria_id . "'";
        $dados['instrucao'] = "'" . $this->instrucao . "'";
        $dados['boleto_sequencial_id'] = $this->boleto_sequencial_id;
        $dados['ativo'] = $this->ativo;
        $dados['msg_pago_sucesso'] = $this->msg_pago_sucesso;

        return saveBD($dados, self::TABLE, $this->pdo);
    }

    public function save($id, $curso_id, $tipo_id, $descricao, $informacao, $data_de, $data_ate, $valor, $categoria_id, $instrucao, $ativo, $boleto_sequencial_id, $msg_pago_sucesso)
    {

        if ($id > 0)
            $dados['id'] = $id;

        $dados['curso_id'] = $curso_id;
        $dados['tipo_id'] = $tipo_id;
        $dados['descricao'] = "'" . $descricao . "'";
        $dados['informacao'] = "'" . $informacao . "'";
        $dados['data_de'] = "'" . $data_de . "'";
        $dados['data_ate'] = "'" . $data_ate . "'";
        $dados['valor'] = $valor;
        $dados['categoria_id'] = "'" . $categoria_id . "'";
        $dados['instrucao'] = "'" . $instrucao . "'";
        $dados['ativo'] = $ativo;
        $dados['boleto_sequencial_id'] = "'" . $boleto_sequencial_id . "'";
        $dados['msg_pago_sucesso'] = "'" . $msg_pago_sucesso . "'";

        return saveBD($dados, self::TABLE, $this->pdo);
    }

    public function excluir($id)
    {
        $sql = " DELETE FROM " . self::TABLE . " WHERE id ={$id}";
        $count = $this->pdo->exec($sql);
        if ($count) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * Retorna uma lista dos tipo_ids .
     * Passe como parametro NULL para retornar todos os a lista do grupo
     * Passe como parametro NULL para retornar ativos e inativos
     *
     * return array
     */
    static public function getLista(PDO $pdo, $curso_id = 0, $ativo = 1)
    {

        $sql = " SELECT S.* FROM " . self::TABLE . " S ";
        $sql .= " WHERE 1 = 1 ";
        if ($curso_id)
            $sql .= "   AND S.curso_id = $curso_id ";
        if (!is_null($ativo)) {
            $sql .= " AND S.ativo = $ativo";
        }

        #echo $sql;
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    static public function getFormaPagamento(PDO $pdo, $curso_id = 0, $dataSis = '', $curso_pagamento_id = 0)
    {

        $sSql = " SELECT P.id, P.tipo_id, P.valor, T.nome FROM " . self::TABLE . " P";
        $sSql .= " INNER JOIN pagamento_tipo T ON (T.id = P.tipo_id) ";
        $sSql .= " WHERE P.curso_id = " . $curso_id . " AND P.ativo = 1 AND T.ativo = 1 ";
        if ($curso_pagamento_id > 0) {
            $sSql .= " AND T.id = " . $curso_pagamento_id;
        }
        if ($dataSis != '') {
            $sSql .= "  AND '$dataSis' BETWEEN data_de AND data_ate ";
        }

        $stmt = $pdo->query($sSql);

        return $stmt->fetchAll();
    }

    static public function getFormaPagamentoValor(PDO $pdo, $curso_id = 0, $curso_pagamento_id = 0)
    {

        $pagamento = self::getFormaPagamento($pdo, $curso_id, '', $curso_pagamento_id);

        return ($pagamento) ? $pagamento[0]['valor'] : 0;
    }

    public function ordenar($ids)
    {
        if (is_array($ids)) {
            //$sql = 'UPDATE '.self::TABLE.' SET ordem = 999';
            //$count = $this->pdo->exec($sql);
            foreach ($ids as $i => $id) {
                $sql = 'UPDATE ' . self::TABLE . ' SET ordem = ' . $i . ' WHERE id = ' . $id;
                #echo $sql;
                $count = $this->pdo->exec($sql);
            }
        }
    }

    public function possuiCategoria($categoria_id)
    {
        return in_array($categoria_id, explode(',', $this->categoria_id));
    }

    static public function isFormadepagamentoPix($formaPagamentoId)
    {
        $formaPagamentoIds = PagamentoTipo::query()
            ->credentialPix()
            ->get()
            ->pluck('id')
            ->toArray();

        if (in_array($formaPagamentoId, $formaPagamentoIds)) {
            return true;
        }
        return false;
    }

    public function getMsgPagoSucesso()
    {
        if (intval($this->id) > 0) {
            return $this->msg_pago_sucesso;
        }
        return 'Informamos que sua inscrição foi efetuada com sucesso.<br />Não é necessário responder esse e-mail.';
    }
}
