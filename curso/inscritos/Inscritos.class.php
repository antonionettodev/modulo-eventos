<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

use MyLibs\EloquentModel\CursoInscrito;

/**
 * Description of usuario
 *
 * @author Gregor
 */
class Inscritos
{

    const TABLE = 'curso_inscritos';
    const FREQUENCIA_SIM = 'SIM';
    const FREQUENCIA_NAO = 'NÂO';
    const CERTIFICADO_SIM = 'SIM';
    const CERTIFICADO_NAO = 'NÂO';

    private $id = 0;
    private $curso_id;
    private $oab_nro;
    private $cpf;
    private $nome;
    private $email;
    private $endereco;
    private $bairro;
    private $cidade_id;
    private $estado_id;
    private $cep;
    private $telefone;
    private $certificado;
    private $frequencia = 1;
    private $certificado_numero;
    private $categoria_id;
    private $forma_pagamento_id;
    private $pago;
    private $pdo;
    private $data;
    private $hora;
    private $certificado_hash;
    private $update_certificado_data;
    private $update_certificado_hora;

    /**
     * Esta função foi criada para centralizar um código já existente
     * que estava em 3 lugares
     * 
     * @param type $data
     * @param type $titulo_valor
     * @param type $valor_boleto
     * @param type $pago
     * @param type $pago_valor
     * @return type
     */
    static public function getValorDaInscricao($data, $titulo_valor, $valor_boleto, $pago, $pago_valor)
    {
        $ValorDaInscricao = ($data > "2015-03-18") ? $titulo_valor : $valor_boleto;

        if ($pago == 1) {
            $ValorDaInscricao = $pago_valor;
        }

        return $ValorDaInscricao;
    }

    public function getFrequencia()
    {
        return $this->frequencia;
    }

    public function setFrequencia($frequencia)
    {
        $this->frequencia = $frequencia;
    }

    public function getCpf()
    {
        return $this->cpf;
    }

    public function setCpf($cpf)
    {
        $this->cpf = $cpf;
    }

    public function getCertificado_hash()
    {
        return $this->certificado_hash;
    }

    public function setCertificado_hash($certificado_hash)
    {
        $this->certificado_hash = $certificado_hash;
    }

    public function __construct(PDO $pdo)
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

    public function getCurso_id()
    {
        return $this->curso_id;
    }

    public function setCurso_id($curso_id)
    {
        $this->curso_id = $curso_id;
    }

    public function getOab_nro()
    {
        return $this->oab_nro;
    }

    public function setOab_nro($oab_nro)
    {
        $this->oab_nro = $oab_nro;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function setEmail($email)
    {
        $this->email = $email;
    }

    public function getEndereco()
    {
        return $this->endereco;
    }

    public function setEndereco($endereco)
    {
        $this->endereco = $endereco;
    }

    public function getBairro()
    {
        return $this->bairro;
    }

    public function setBairro($bairro)
    {
        $this->bairro = $bairro;
    }

    public function getCidade_id()
    {
        return $this->cidade_id;
    }

    public function setCidade_id($cidade_id)
    {
        $this->cidade_id = $cidade_id;
    }

    public function getEstado_id()
    {
        return $this->estado_id;
    }

    public function setEstado_id($estado_id)
    {
        $this->estado_id = $estado_id;
    }

    public function getCep()
    {
        return $this->cep;
    }

    public function setCep($cep)
    {
        $this->cep = $cep;
    }

    public function getTelefone()
    {
        return $this->telefone;
    }

    public function setTelefone($telefone)
    {
        $this->telefone = $telefone;
    }

    public function getCertificado()
    {
        return $this->certificado;
    }

    public function setCertificado($certificado)
    {
        $this->certificado = $certificado;
    }

    public function getCategoria_id()
    {
        return $this->categoria_id;
    }

    public function setCategoria_id($categoria_id)
    {
        $this->categoria_id = $categoria_id;
    }

    public function getForma_pagamento_id()
    {
        return $this->forma_pagamento_id;
    }

    public function setForma_pagamento_id($forma_pagamento_id)
    {
        $this->forma_pagamento_id = $forma_pagamento_id;
    }

    public function getPago()
    {
        return $this->pago;
    }

    public function setPago($pago)
    {
        $this->pago = $pago;
    }

    public function getData()
    {
        return $this->data;
    }

    public function getHora()
    {
        return $this->hora;
    }

    public function getPdo()
    {
        return $this->pdo;
    }

    public function setPdo($pdo)
    {
        $this->pdo = $pdo;
    }

    public function setCertificado_numero($certificado_numero)
    {
        $this->certificado_numero = $certificado_numero;
    }

    public function getCertificado_numero()
    {
        return $this->certificado_numero;
    }

    public function setUpdate_certificado_data($update_certificado_data)
    {
        $this->update_certificado_data = $update_certificado_data;
    }

    public function getUpdate_certificado_data()
    {
        return $this->update_certificado_data;
    }

    public function setUpdate_certificado_hora($update_certificado_hora)
    {
        $this->update_certificado_hora = $update_certificado_hora;
    }

    public function getUpdate_certificado_hora()
    {
        return $this->update_certificado_hora;
    }

    public function setDados($id)
    {
        $sql = " SELECT * FROM " . self::TABLE . " WHERE id ={$id}";

        $stmt = $this->pdo->query($sql);
        if ($row = $stmt->fetch()) {
            $this->id = $row['id'];

            $this->curso_id = $row['curso_id'];
            $this->oab_nro = $row['oab_nro'];
            $this->cpf = $row['cpf'];
            $this->nome = $row['nome'];
            $this->email = $row['email'];
            $this->endereco = $row['endereco'];
            $this->bairro = $row['bairro'];
            $this->cidade_id = $row['cidade_id'];
            $this->estado_id = $row['estado_id'];
            $this->cep = $row['cep'];
            $this->telefone = $row['telefone'];
            $this->certificado = $row['certificado'];
            $this->frequencia = $row['frequencia'];
            $this->categoria_id = $row['categoria_id'];
            $this->forma_pagamento_id = $row['forma_pagamento_id'];
            $this->pago = $row['pago'];
            $this->data = $row['data'];
            $this->hora = $row['hora'];
            $this->certificado_numero = $row['certificado_numero'];
            $this->certificado_hash = $row['certificado_hash'];
            $this->update_certificado_data = $row['update_certificado_data'];
            $this->update_certificado_hora = $row['update_certificado_hora'];
        }
    }

    public function insertComSala(
        $curso_id,
        $data_nascimento,
        $oab_nro,
        $cpf,
        $nome,
        $email,
        $endereco,
        $bairro,
        $cep,
        $estado_id,
        $cidade_id,
        $telefone,
        $certificado,
        $categoria_id,
        $forma_pagamento_id,
        $data,
        $hora,
        $ip,
        $titulo_valor,
        $cnpj,
        $empresa,
        $deficiencia,
        $atendimento_diferenciado,
        $qual,
        $nao_inscrever,
        $auth_type,
        $sala_id
    ) {
        $id = $this->INSERT(
            $curso_id,
            $data_nascimento,
            $oab_nro,
            $cpf,
            $nome,
            $email,
            $endereco,
            $bairro,
            $cep,
            $estado_id,
            $cidade_id,
            $telefone,
            $certificado,
            $categoria_id,
            $forma_pagamento_id,
            $data,
            $hora,
            $ip,
            $titulo_valor,
            $cnpj,
            $empresa,
            $deficiencia,
            $atendimento_diferenciado,
            $qual,
            $nao_inscrever,
            $auth_type
        );

        CursoInscrito::find($id)->updateQrCodeConfirmacaoDeInscricao(array('sala_id' => $sala_id));

        return $id;
    }

    public function INSERT(
        $curso_id,
        $data_nascimento,
        $oab_nro,
        $cpf,
        $nome,
        $email,
        $endereco,
        $bairro,
        $cep,
        $estado_id,
        $cidade_id,
        $telefone,
        $certificado,
        $categoria_id,
        $forma_pagamento_id,
        $data,
        $hora,
        $ip,
        $titulo_valor,
        $cnpj,
        $empresa,
        $deficiencia,
        $atendimento_diferenciado,
        $qual,
        $nao_inscrever,
        $auth_type
    ) {

        $pago = self::isFormaPagamentoGratis($forma_pagamento_id);

        $sql = ' INSERT INTO ' . self::TABLE . '
                ( 
                curso_id, ';

        if ($data_nascimento) {
            $sql .= ' data_nascimento, ';
        }

        $sql .= ' oab_nro, 
                cpf, 
                nome, 
                email, 
                endereco, 
                bairro, 
                cep, 
                estado_id, 
                cidade_id, 
                telefone, 
                certificado, 
                categoria_id, 
                forma_pagamento_id, 
                data, 
                hora,  
                ip, 
                titulo_valor, 
                cnpj, 
                empresa, 
                deficiencia, 
                atendimento_diferenciado, 
                qual,
                nao_inscrever,
                auth_type,
                pago
                ) ';
        $sql .= ' VALUES
                ( 
                :curso_id, ';

        if ($data_nascimento) {
            $sql .= ' :data_nascimento, ';
        }

        $sql .= ' :oab_nro, 
                :cpf, 
                :nome, 
                :email, 
                :endereco, 
                :bairro, 
                :cep, 
                :estado_id, 
                :cidade_id, 
                :telefone, 
                :certificado, 
                :categoria_id, 
                :forma_pagamento_id, 
                :data, 
                :hora,  
                :ip, 
                :titulo_valor, 
                :cnpj, 
                :empresa, 
                :deficiencia, 
                :atendimento_diferenciado, 
                :qual,
                :nao_inscrever,
                :auth_type,
                :pago
                ) ';


        $stmt = $this->pdo->prepare($sql);


        $stmt->bindValue(':curso_id', $curso_id);

        if ($data_nascimento) {
            $stmt->bindValue(':data_nascimento', $data_nascimento);
        }

        $stmt->bindValue(':oab_nro', $oab_nro);
        $stmt->bindValue(':cpf', $cpf);
        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':endereco', $endereco);
        $stmt->bindValue(':bairro', $bairro);
        $stmt->bindValue(':cep', $cep);
        $stmt->bindValue(':estado_id', $estado_id);
        $stmt->bindValue(':cidade_id', $cidade_id);
        $stmt->bindValue(':telefone', $telefone);
        $stmt->bindValue(':certificado', $certificado);
        $stmt->bindValue(':categoria_id', $categoria_id);
        $stmt->bindValue(':forma_pagamento_id', $forma_pagamento_id);
        $stmt->bindValue(':data', $data);
        $stmt->bindValue(':hora', $hora);
        $stmt->bindValue(':ip', $ip);
        $stmt->bindValue(':titulo_valor', $titulo_valor);
        $stmt->bindValue(':cnpj', $cnpj);
        $stmt->bindValue(':empresa', $empresa);
        $stmt->bindValue(':deficiencia', $deficiencia);
        $stmt->bindValue(':atendimento_diferenciado', $atendimento_diferenciado);
        $stmt->bindValue(':qual', $qual);
        $stmt->bindValue(':nao_inscrever', $nao_inscrever);
        $stmt->bindValue(':auth_type', $auth_type);
        $stmt->bindValue(':pago', $pago);

        $stmt->execute();

        $lastInsertId = $this->pdo->lastInsertId();

        return $lastInsertId;
    }

    public function save($id, $curso_id, $oab_nro, $nome, $email, $endereco, $bairro, $cidade_id, $estado_id, $cep, $telefone, $certificado, $categoria_id, $forma_pagamento_id, $pago, $certificado_hash)
    {

        if ($id > 0)
            $dados['id'] = $id;

        $dados['curso_id'] = $curso_id;
        $dados['oab_nro'] = $oab_nro;
        $dados['nome'] = "'" . $nome . "'";
        $dados['email'] = "'" . $email . "'";
        $dados['endereco'] = "'" . $endereco . "'";
        $dados['bairro'] = "'" . $bairro . "'";
        $dados['cidade_id'] = $cidade_id;
        $dados['estado_id'] = $estado_id;
        $dados['cep'] = "'" . $cep . "'";
        $dados['telefone'] = "'" . $telefone . "'";
        $dados['certificado'] = "'" . $certificado . "'";
        $dados['categoria_id'] = $categoria_id;
        $dados['forma_pagamento_id'] = $forma_pagamento_id;
        $dados['pago'] = $pago;
        $dados['certificado_hash'] = "'" . $certificado_hash . "'";

        return saveBD($dados, self::TABLE, $this->pdo);
    }

    public function excluir($id)
    {
        $sql = " DELETE FROM " . self::TABLE . " WHERE id = {$id}";
        $count = $this->pdo->exec($sql);
        if ($count) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * @param PDO $pdo
     * @param $curso_id
     * @param $limite
     * @return bool
     */
    static public function ExisteVagas(PDO $pdo, $curso_id, $limite)
    {
        $count = $pdo->query(" SELECT curso_id FROM " . self::TABLE . " WHERE curso_id=" . $curso_id . " AND pago != 2 ");
        $total_inscritos = $count->rowCount();

        if ($limite > 0) {
            if ($total_inscritos < $limite) {
                return true;
            } else {
                return false;
            }
        } else {
            return true;
        }
    }

    /**
     * @param PDO $pdo
     * @param $curso_id
     * @return int
     */
    static public function getTotalInscritos(PDO $pdo, $curso_id)
    {
        $count = $pdo->query(" SELECT curso_id FROM " . self::TABLE . " WHERE curso_id=" . $curso_id . " AND pago != 2 AND nao_inscrever = 0 ");
        $total_inscritos = $count->rowCount();
        return $total_inscritos;
    }


    static public function getTotalInscritosGratuito(PDO $pdo, $curso_id)
    {
        $sSql = " SELECT count(id) as qtn FROM " . self::TABLE . " WHERE curso_id= '$curso_id' AND forma_pagamento_id = 1";
        $stmt = $pdo->query($sSql);

        if ($row = $stmt->fetch(PDO::FETCH_OBJ)) {
            return $row->qtn;
        } else {
            return 0;
        }
    }

    static public function getTotalInscritosPagos(PDO $pdo, $curso_id)
    {
        $sSql = " SELECT count(id) as qtn FROM " . self::TABLE . " WHERE curso_id= '$curso_id' AND pago in (1,3) AND forma_pagamento_id != 1";
        $stmt = $pdo->query($sSql);

        if ($row = $stmt->fetch(PDO::FETCH_OBJ)) {
            return $row->qtn;
        } else {
            return 0;
        }
    }


    static public function getTotalValorPagos(PDO $pdo, $curso_id)
    {
        $sSql = " SELECT sum(pago_valor) as valor FROM " . self::TABLE . " WHERE curso_id= '$curso_id' AND pago in (1,3) AND pago_valor > 0 ";
        $stmt = $pdo->query($sSql);

        if ($row = $stmt->fetch(PDO::FETCH_OBJ)) {
            return $row->valor;
        } else {
            return 0;
        }
    }

    /**
     * Retorna uma lista dos tipos .
     * Passe como parametro NULL para retornar todos os a lista do grupo
     * Passe como parametro NULL para retornar ativos e inativos
     *
     * return array
     */
    static public function getLista(PDO $pdo, $ativo = 1)
    {
        $sql = " SELECT D.* FROM " . self::TABLE . " D ";
        $sql .= " WHERE 1 = 1 ";
        #if (!is_null($ativo)) {
        #$sql .= " AND D.ativo = $ativo";
        #}
        $sql .= " ORDER BY nome";
        #echo $sql;
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retorna uma lista dos tipos .
     * Passe como parametro NULL para retornar todos os a lista do grupo
     * Passe como parametro NULL para retornar ativos e inativos
     *
     * return array
     */
    static public function getListaStmt(PDO $pdo, $boleto_table, $boleto_area_cursos_table, $cursos_table, $codigo)
    {
        if ($codigo > 0 && $boleto_table != "" && $boleto_area_cursos_table != "" && $cursos_table != "") {
            $sql = " SELECT I.data, I.certificado_numero, I.id as idI, C.titulo, I.nome, I.email, I.oab_nro, I.telefone, I.certificado, I.frequencia,I.curso_id,
                 I.pago, I.titulo_valor, I.pago_valor, I.pago_data, B.nosso_numero, B.conta, B.convenio, B.hash, B.valor_boleto, B.data_vencimento, B.pago_arquivo_retorno,
                 I.certificado_hash, I.importacao, I.forma_pagamento_id, I.nao_inscrever, I.auth_type, I.sala_id
	FROM " . self::TABLE . " I
        LEFT OUTER JOIN " . $boleto_table . " B ON (B.item_id = I.id AND B.area_id = " . $boleto_area_cursos_table . ")	
        LEFT OUTER JOIN " . $cursos_table . " C ON (C.id=I.curso_id)
	WHERE 1=1";
            $sql .= " AND C.id = " . $codigo;
            $sql .= " ORDER BY  I.nome, B.nosso_numero DESC ";



            return $pdo->query($sql);
        }
    }

    static public function check_certificado(PDO $pdo, $id, $certificado_numero)
    {
        $sql = " SELECT id FROM " . self::TABLE;
        $sql .= " WHERE 1=1 AND id != {$id} AND certificado_numero = {$certificado_numero} ";
        $stm = $pdo->query($sql);
        return $stm->rowCount();
    }

    /**
     * ORGANIZA GRUPOS
     * @param type $ids
     */
    public function ordenar($ids)
    {
        if (is_array($ids)) {
            $sql = 'UPDATE ' . self::TABLE . ' SET ordem = 999';
            $count = $this->pdo->exec($sql);
            foreach ($ids as $i => $id) {
                $sql = 'UPDATE ' . self::TABLE . ' SET ordem = ' . $i . ' WHERE id = ' . $id;
                #echo $sql;
                $count = $this->pdo->exec($sql);
            }
        }
    }

    public static function isFormaPagamentoGratis($forma_pagamento_id)
    {
        if ($forma_pagamento_id == 1) {
            return 1;
        }
        return 0;
    }

    public function updateCheckoutExpress(
        $id,
        $subsecao_id,
        $faculdade_id
    ) {

        CursoInscrito::find($id)->update(
            array(
                'subsecao_id' => intval($subsecao_id),
                'faculdade_id' => intval($faculdade_id)
            )
        );

        return $id;
    }

    static public function getListaSql($boleto_table, $boleto_area_cursos_table, $cursos_table, $codigo, $nome, $email, $pago, $oab_nro, $reembolso_solicitado, $respGrupoNaoInscrito)
    {
        if ($codigo > 0 && $boleto_table != "" && $boleto_area_cursos_table != "" && $cursos_table != "") {
            $sql = " SELECT I.qrcode_confirmacao_de_inscricao, I.cpf, I.data, I.certificado_numero, I.id as idI, C.titulo, I.nome, I.email, I.oab_nro, I.telefone, I.certificado, I.frequencia,I.curso_id,
                 I.pago, I.titulo_valor, I.pago_valor, I.pago_data, B.nosso_numero, B.conta, B.convenio, B.hash, B.valor_boleto, B.data_vencimento, B.pago_arquivo_retorno,
                 I.certificado_hash, I.importacao, I.forma_pagamento_id, I.nao_inscrever, I.auth_type, I.sala_id,
                 I.reembolso_solicitado, I.reembolso_informacoes
	FROM " . self::TABLE . " I
        LEFT OUTER JOIN " . $boleto_table . " B ON (B.item_id = I.id AND B.area_id = " . $boleto_area_cursos_table . ")	
        LEFT OUTER JOIN " . $cursos_table . " C ON (C.id=I.curso_id)
	WHERE 1=1";
            $sql .= " AND C.id = " . $codigo;

            if (!empty($nome)) {
                $sql .= " AND I.nome LIKE '%$nome%' ";
            }

            if (!empty($email)) {
                $sql .= " AND I.email LIKE '%$email%' ";
            }

            if (strval($pago) === '0') {
                $sql .= " AND I.pago = 0 ";
            } elseif (strval($pago) === '1') {
                $sql .= " AND I.pago = 1 ";
            } elseif (strval($pago) === '2') {
                $sql .= " AND I.pago = 2 ";
            }

            if (!empty($oab_nro)) {
                $sql .= " AND I.oab_nro LIKE '%$oab_nro%' ";
            }

            if (strval($reembolso_solicitado) === '0') {
                $sql .= " AND I.reembolso_solicitado = 0 ";
            } elseif (strval($reembolso_solicitado) === '1') {
                $sql .= " AND I.reembolso_solicitado = 1 ";
            }

            if (!empty($respGrupoNaoInscrito)) {
                $sql .= " AND I.nao_inscrever = 1 ";
            }

            

            $sql .= " ORDER BY  I.nome, B.nosso_numero DESC ";

            return $sql;
        }
    }

    static public function getListarPresencaSql($boleto_table, $boleto_area_cursos_table, $cursos_table, $codigo, $nome, $cpf, $pago)
    {
        if ($codigo > 0 && $boleto_table != "" && $boleto_area_cursos_table != "" && $cursos_table != "") {
            $sql = " SELECT I.qrcode_confirmacao_de_inscricao, I.cpf, I.data, I.certificado_numero, I.id as idI, C.titulo, I.nome, I.email, I.oab_nro, I.telefone, I.certificado, I.frequencia,I.curso_id,
                 I.pago, I.titulo_valor, I.pago_valor, I.pago_data, B.nosso_numero, B.conta, B.convenio, B.hash, B.valor_boleto, B.data_vencimento, B.pago_arquivo_retorno,
                 I.certificado_hash, I.importacao, I.forma_pagamento_id, I.nao_inscrever, I.auth_type, I.sala_id
	FROM " . self::TABLE . " I
        LEFT OUTER JOIN " . $boleto_table . " B ON (B.item_id = I.id AND B.area_id = " . $boleto_area_cursos_table . ")	
        LEFT OUTER JOIN " . $cursos_table . " C ON (C.id=I.curso_id)
	WHERE 1=1";
            $sql .= " AND C.id = " . $codigo;
            /*
            if (!empty($nome)) {
                $sql .= " AND I.nome LIKE '%$nome%' ";
            }
*/

            $sql .= " AND I.cpf = '$cpf' ";


            if (strval($pago) === '0') {
                $sql .= " AND I.pago = 0 ";
            } elseif (strval($pago) === '1') {
                $sql .= " AND I.pago = 1 ";
            } elseif (strval($pago) === '2') {
                $sql .= " AND I.pago = 2 ";
            }

            $sql .= " ORDER BY  I.nome, B.nosso_numero DESC ";

            #echo $sql;

            return $sql;
        }
    }

    static public function getListaSqlReembolso(
        $boleto_table,
        $boleto_area_cursos_table,
        $cursos_table,
        $codigo,
        $nome,
        $email,
        $pago,
        $oab_nro,
        $reembolso_solicitado,
        $titulo,
        $data_inicio,
        $data_inicio_ate,
        $data_final,
        $data_final_ate
    ) {
        
        if ($codigo > 0 && $boleto_table != "" && $boleto_area_cursos_table != "" && $cursos_table != "") {
            $sql = " SELECT I.qrcode_confirmacao_de_inscricao, I.cpf, I.data, I.certificado_numero, I.id as idI, C.titulo, I.nome, I.email, I.oab_nro, I.telefone, I.certificado, I.frequencia,I.curso_id,
                 I.pago, I.titulo_valor, I.pago_valor, I.pago_data, B.nosso_numero, B.conta, B.convenio, B.hash, B.valor_boleto, B.data_vencimento, B.pago_arquivo_retorno,
                 I.certificado_hash, I.importacao, I.forma_pagamento_id, I.nao_inscrever, I.auth_type, I.sala_id,
                 I.reembolso_solicitado, I.reembolso_informacoes
	FROM " . self::TABLE . " I
        LEFT OUTER JOIN " . $boleto_table . " B ON (B.item_id = I.id AND B.area_id = " . $boleto_area_cursos_table . ")	
        LEFT OUTER JOIN " . $cursos_table . " C ON (C.id=I.curso_id)
	WHERE 1=1";
            $sql .= " AND C.id = " . $codigo;

            if (!empty($nome)) {
                $sql .= " AND I.nome LIKE '%$nome%' ";
            }

            if (!empty($email)) {
                $sql .= " AND I.email LIKE '%$email%' ";
            }

            if (strval($pago) === '0') {
                $sql .= " AND I.pago = 0 ";
            } elseif (strval($pago) === '1') {
                $sql .= " AND I.pago = 1 ";
            } elseif (strval($pago) === '2') {
                $sql .= " AND I.pago = 2 ";
            }

            if (!empty($oab_nro)) {
                $sql .= " AND I.oab_nro LIKE '%$oab_nro%' ";
            }

            if (strval($reembolso_solicitado) === '0') {
                $sql .= " AND I.reembolso_solicitado = 0 ";
            } elseif (strval($reembolso_solicitado) === '1') {
                $sql .= " AND I.reembolso_solicitado = 1 ";
            }

            if ($titulo) {
                $sql .= Curso::getAndMatch($titulo);
            }

            if ($data_inicio) {
                $sql .= " AND C.data_inicio >= '$data_inicio' ";
            }
            if ($data_inicio_ate) {
                $sql .= " AND C.data_inicio <= '$data_inicio_ate' ";
            }
            if ($data_final) {
                $sql .= " AND C.data_final >= '$data_final' ";
            }
            if ($data_final_ate) {
                $sql .= " AND C.data_final <= '$data_final_ate' ";
            }

            $sql .= " ORDER BY  I.nome, B.nosso_numero DESC ";

            return $sql;
        }
    }
}