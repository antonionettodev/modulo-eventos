<?php

class Curso
{

    const TABLE = 'curso';
    const TABLE_GRUPO = 'curso_realizacao';
    const TABLE_AUDITORIA = 'curso_auditoria';
    const DIAS_EVENTO_DELIMITER = ',';
    const AREA_ID = 11;
    const TIPO_CURSO = 0;
    const TIPO_EVENTO = 1;
    const SITE_ID = 4;
    const TELEPRESENCIAL = 1;
    const PRESENCIAL = 0;
    const VIA_INTERNET = 2;
    const RESERVA_QUARTOS = 3864;

    private $id;
    private $titulo;
    private $data_inicio;
    private $data_final;
    private $periodo;
    private $dias_evento;
    private $hora;
    private $subsecao_id;
    private $comissao_id;
    private $realizacao_id;
    private $tipo_id;
    private $grupo_id;
    private $processo_eletronico = 0;
    private $transmissao_internet;
    private $estado_id = 43;
    private $cidade_id = 4314902;
    private $endereco;
    private $foto;
    private $foto_salva;
    private $foto_home;
    private $foto_salva_home;
    private $texto;
    private $status_id = 1;
    private $home = 0;
    private $url_encurtada;
    private $local;
    private $chamada;
    private $inscricao;
    private $email;
    private $sis_user_criar;
    private $sis_user_editar;
    private $sis_data_criar;
    private $sis_data_editar;
    private $certificado;
    private $encerrar = 0;
    private $encerrar_texto;
    private $pdo;
    private $nao_permitir_emissao_segunda_via;
    private $limite;
    private $coordenador;
    private $link;
    private $checkout_express = 1;
    private $senha_checkin;
    private $tempo_em_dias_reembolso = 15;
    private $link_inscricao_externa;
    private $texto_on_line;

    public function getCheckoutExpress()
    {
        return $this->checkout_express;
    }

    public function setCheckoutExpress($checkout_express)
    {
        $this->checkout_express = $checkout_express;
    }

    /**
     * @return mixed
     */
    public function getLinkInscricaoExterna()
    {
        return $this->link_inscricao_externa;
    }

    /**
     * @param mixed $link
     */
    public function setLinkInscricaoExterna($link_inscricao_externa)
    {
        $this->link_inscricao_externa = $link_inscricao_externa;
    }


    public function getTextoOnLine()
    {
        return $this->texto_on_line;
    }

     /**
     * @param mixed $texto_on_line
     */
    public function setTextoOnLine($texto_on_line)
    {
        $this->texto_on_line = $texto_on_line;
    }

    public function getLink()
    {
        return $this->link;
    }

    /**
     * @param mixed $link
     */
    public function setLink($link)
    {
        $this->link = $link;
    }

    /**
     * @return mixed
     */
    public function getCoordenador()
    {
        return $this->coordenador;
    }

    /**
     * @param mixed $coordenador
     */
    public function setCoordenador($coordenador)
    {
        $this->coordenador = $coordenador;
    }


    /**
     * @return mixed
     */
    public function getLimite()
    {
        return $this->limite;
    }

    /**
     * @param mixed $limite
     */
    public function setLimite($limite)
    {
        $this->limite = $limite;
    }


    /**
     * @return mixed
     */
    public function getNaoPermitirEmissaoSegundaVia()
    {
        return $this->nao_permitir_emissao_segunda_via;
    }

    /**
     * @param mixed $nao_permitir_emissao_segunda_via
     */
    public function setNaoPermitirEmissaoSegundaVia($nao_permitir_emissao_segunda_via)
    {
        $this->nao_permitir_emissao_segunda_via = $nao_permitir_emissao_segunda_via;
    }


    public function getDias_evento()
    {
        return $this->dias_evento;
    }

    public function getDias_evento_array()
    {
        $dados_array = array();
        if ($this->dias_evento) {
            $dados_array = explode(self::DIAS_EVENTO_DELIMITER, $this->dias_evento);
        }
        foreach ($dados_array as $dado_key => $dado_value) {
            if (ajustaDataBD($dado_value)) {
                $dados_array[$dado_key] = ajustaDataBD($dado_value);
            }
        }
        return $dados_array;
    }

    public function setDias_evento($dias_evento)
    {
        $this->dias_evento = $dias_evento;
    }

    public function getEncerrar_texto()
    {
        return $this->encerrar_texto;
    }

    public function setEncerrar_texto($encerrar_texto)
    {
        $this->encerrar_texto = $encerrar_texto;
    }

    public function getEncerrar()
    {
        return $this->encerrar;
    }

    public function setEncerrar($encerrar)
    {
        $this->encerrar = $encerrar;
    }

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getCertificado()
    {
        return $this->certificado;
    }

    public function setCertificado($certificado)
    {
        $this->certificado = $certificado;
    }

    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function getStatus()
    {
        return $this->status_id;
    }

    public function setStatus($status_id)
    {
        $this->status_id = $status_id;
    }

    public function getTitulo()
    {
        return $this->titulo;
    }

    public function setTitulo($titulo)
    {
        $this->titulo = $titulo;
    }

    public function getData_inicio()
    {
        return $this->data_inicio;
    }

    public function setData_inicio($data_inicio)
    {
        $this->data_inicio = $data_inicio;
    }

    public function getData_final()
    {
        return $this->data_final;
    }

    public function setData_final($data_final)
    {
        $this->data_final = $data_final;
    }

    public function getPeriodo()
    {
        return $this->periodo;
    }

    public function setPeriodo($periodo)
    {
        $this->periodo = $periodo;
    }

    public function getHora()
    {
        return $this->hora;
    }

    public function setHora($hora)
    {
        $this->hora = $hora;
    }

    public function getSubsecao_id()
    {
        return $this->subsecao_id;
    }

    public function setSubsecao_id($subsecao_id)
    {
        $this->subsecao_id = $subsecao_id;
    }

    public function getComissao_id()
    {
        return $this->comissao_id;
    }

    public function setComissao_id($comissao_id)
    {
        $this->comissao_id = $comissao_id;
    }

    public function getRealizacao_id()
    {
        return $this->realizacao_id;
    }

    public function setRealizacao_id($realizacao_id)
    {
        $this->realizacao_id = $realizacao_id;
    }

    public function getTipo_id()
    {
        return $this->tipo_id;
    }

    public function setTipo_id($tipo_id)
    {
        $this->tipo_id = $tipo_id;
    }

    public function getGrupo_id()
    {
        return $this->grupo_id;
    }

    public function setGrupo_id($grupo_id)
    {
        $this->grupo_id = $grupo_id;
    }

    public function getProcesso_eletronico()
    {
        return $this->processo_eletronico;
    }

    public function setProcesso_eletronico($processo_eletronico)
    {
        $this->processo_eletronico = $processo_eletronico;
    }

    public function getTransmissao_internet()
    {
        return $this->transmissao_internet;
    }

    public function setTransmissao_internet($transmissao_internet)
    {
        $this->transmissao_internet = $transmissao_internet;
    }

    public function getEstado_id()
    {
        return $this->estado_id;
    }

    public function setEstado_id($estado_id)
    {
        $this->estado_id = $estado_id;
    }

    public function getCidade_id()
    {
        return $this->cidade_id;
    }

    public function setCidade_id($cidade_id)
    {
        $this->cidade_id = $cidade_id;
    }

    public function getEndereco()
    {
        return $this->endereco;
    }

    public function setEndereco($endereco)
    {
        $this->endereco = $endereco;
    }

    public function getFoto()
    {
        return $this->foto;
    }

    public function setFoto($foto)
    {
        $this->foto = $foto;
    }

    public function getFoto_salva()
    {
        return $this->foto_salva;
    }

    public function setFoto_salva($foto_salva)
    {
        $this->foto_salva = $foto_salva;
    }

    public function getTexto()
    {
        return $this->texto;
    }

    public function setTexto($texto)
    {
        $this->texto = $texto;
    }

    public function getStatus_id()
    {
        return $this->status_id;
    }

    public function setStatus_id($status_id)
    {
        $this->status_id = $status_id;
    }

    public function getHome()
    {
        return $this->home;
    }

    public function setHome($home)
    {
        $this->home = $home;
    }

    public function getPdo()
    {
        return $this->pdo;
    }

    public function getUrl_encurtada()
    {
        return $this->url_encurtada;
    }

    public function setUrl_encurtada($url_encurtada)
    {
        $this->url_encurtada = $url_encurtada;
    }

    public function getLocal()
    {
        return $this->local;
    }

    public function setLocal($local)
    {
        $this->local = $local;
    }

    public function getChamada()
    {
        return $this->chamada;
    }

    public function setChamada($chamada)
    {
        $this->local = $chamada;
    }

    public function getInscricao()
    {
        return $this->inscricao;
    }

    public function setInscricao($inscricao)
    {
        $this->inscricao = $inscricao;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function setEmail($email)
    {
        $this->email = $email;
    }

    public function getSis_user_criar()
    {
        return $this->sis_user_criar;
    }

    public function getSis_user_editar()
    {
        return $this->sis_user_editar;
    }

    public function getSis_data_criar()
    {
        return $this->sis_data_criar;
    }

    public function getSis_data_editar()
    {
        return $this->sis_data_editar;
    }

    public function setSis_user_criar($sis_user_criar)
    {
        $this->sis_user_criar = $sis_user_criar;
    }

    public function setSis_user_editar($sis_user_editar)
    {
        $this->sis_user_editar = $sis_user_editar;
    }

    public function setSis_data_criar($sis_data_criar)
    {
        $this->sis_data_criar = $sis_data_criar;
    }

    public function setSis_data_editar($sis_data_editar)
    {
        $this->sis_data_editar = $sis_data_editar;
    }

    public function getURL_old($subsecaoSeo = '')
    {
        list($ano, $mes, $dia) = explode('-', $this->data_inicio);
        $titulo_seo = gerar_link_seo($this->titulo, '-', true);


        if ($subsecaoSeo == 'esa') {
            return PROJECT_ROOT_ESA . "cursos-eventos/$ano/$mes/$dia/$titulo_seo/$this->id";
        } else if ($subsecaoSeo == 'eventos') {
            return PROJECT_ROOT . "cursos-eventos/$ano/$mes/$dia/$titulo_seo/$this->id";
        } else if ($subsecaoSeo == 'processo_eletronico') {
            return PROJECT_ROOT . "processo-eletronico/cursos-eventos/$ano/$mes/$dia/$titulo_seo/$this->id";
        } else {
            return PROJECT_ROOT . "cursos-eventos/$ano/$mes/$dia/$titulo_seo/$this->id";
        }
    }

    static public function getURL($data_inicio, $titulo, $id)
    {
        list($ano, $mes, $dia) = explode('-', $data_inicio);
        $titulo_seo = gerar_link_seo($titulo, '-', true);

        return PROJECT_ROOT . "cursos-eventos/$ano/$mes/$dia/$titulo_seo/$id";
    }

    public function setDados($id)
    {
        $sql = " SELECT * FROM " . self::TABLE . " WHERE id = $id ";
        $stmt = $this->pdo->query($sql);
        if ($row = $stmt->fetch()) {
            $this->id = $row['id'];
            $this->titulo = $row['titulo'];
            $this->data_inicio = $row['data_inicio'];
            $this->data_final = $row['data_final'];
            $this->periodo = $row['periodo'];
            $this->dias_evento = $row['dias_evento'];
            $this->hora = $row['horario'];
            $this->subsecao_id = $row['subsecao_id'];
            $this->comissao_id = $row['comissao_id'];
            $this->realizacao_id = $row['realizacao_id'];
            $this->tipo_id = $row['tipo_id'];
            $this->grupo_id = $row['grupo_id'];
            $this->processo_eletronico = $row['processo_eletronico'];
            $this->transmissao_internet = $row['internet'];
            $this->foto = $row['foto'];
            $this->foto_salva = $row['foto_salva'];
            $this->texto = $row['texto'];
            $this->local = $row['local'];
            $this->chamada = $row['chamada'];
            $this->endereco = $row['endereco'];
            $this->inscricao = $row['inscricao'];
            $this->status_id = $row['status'];
            $this->email = $row['email'];
            $this->home = $row['home'];
            $this->sis_user_criar = $row['sis_user_criar'];
            $this->sis_user_editar = $row['sis_user_editar'];
            $this->sis_data_criar = $row['sis_data_criar'];
            $this->sis_data_editar = $row['sis_data_editar'];
            $this->certificado = $row['certificado'];
            $this->encerrar = $row['encerrar'];
            $this->encerrar_texto = $row['encerrar_texto'];
            $this->nao_permitir_emissao_segunda_via = $row['nao_permitir_emissao_segunda_via'];
            if ($row['limite'] > 0) {
                $this->limite = $row['limite'];
            }
            $this->tempo_em_dias_reembolso = $row['tempo_em_dias_reembolso'];
            $this->coordenador = $row['coordenador'];
            $this->url_encurtada = $row['url_encurtada'];
            $this->link = $row['link'];
            $this->foto_home = $row['foto_home'];
            $this->foto_salva_home = $row['foto_salva_home'];
            $this->checkout_express = $row['checkout_express'];
            $this->senha_checkin = $row['senha_checkin'];
            $this->link_inscricao_externa = $row['link_inscricao_externa'];
            $this->texto_on_line = $row['texto_on_line'];
        }
    }

    private function retiraSpacos($field)
    {
        return str_replace(' ', '', $field);
    }

    public function saveTempoEmDiasReembolso($id, $tempo_em_dias_reembolso)
    {
        $dados['id'] = $id;
        $dados['sis_user_editar'] = Login::getUserId();
        $dados['sis_data_editar'] = "'" . date("Y:m:d H:i:s") . "'";
        $dados['tempo_em_dias_reembolso'] = $tempo_em_dias_reembolso;

        return saveBD($dados, self::TABLE, $this->pdo);
    }

    public function saveSenhaCheckin($id, $senha_checkin)
    {
        $dados['id'] = $id;
        $dados['sis_user_editar'] = Login::getUserId();
        $dados['sis_data_editar'] = "'" . date("Y:m:d H:i:s") . "'";
        $dados['senha_checkin'] = "'" . $senha_checkin . "'";

        return saveBD($dados, self::TABLE, $this->pdo);
    }

    public function saveCheckoutExpress($id, $checkout_express)
    {
        $dados['id'] = $id;
        $dados['sis_user_editar'] = Login::getUserId();
        $dados['sis_data_editar'] = "'" . date("Y:m:d H:i:s") . "'";
        $dados['checkout_express'] = $checkout_express;

        return saveBD($dados, self::TABLE, $this->pdo);
    }

    public function save($id, $titulo, $data_inicio, $data_final, $periodo, $dias_evento, $hora, $subsecao_id, $comissao_id, $realizacao_id, $tipo_id, $grupo_id, $processo_eletronico, $transmissao_internet, $foto, $foto_salva, $texto, $local, $chamada, $endereco, $inscricao, $status_id, $email, $home, $certificado, $encerrar, $encerrar_texto, $nao_permitir_emissao_segunda_via = 0, $limite = 0, $coordenador = '', $link = '', $foto_home, $foto_salva_home, $link_inscricao_externa, $texto_on_line)
    {

        if ($id > 0) {
            $dados['id'] = $id;
            $dados['sis_user_editar'] = Login::getUserId();
            $dados['sis_data_editar'] = "'" . date("Y:m:d H:i:s") . "'";
        } else {
            $dados['sis_user_criar'] = Login::getUserId();
            $dados['sis_data_criar'] = "'" . date("Y:m:d H:i:s") . "'";
        }

        $dados['titulo'] = "'" . $titulo . "'";
        $dados['data_inicio'] = "'" . $data_inicio . "'";
        $dados['data_final'] = "'" . $data_final . "'";
        $dados['periodo'] = "'" . $periodo . "'";
        $dados['dias_evento'] = "'" . $this->retiraSpacos($dias_evento) . "'";
        $dados['horario'] = "'" . $hora . "'";
        $dados['subsecao_id'] = "'" . $subsecao_id . "'";
        $dados['comissao_id'] = "'" . $comissao_id . "'";
        $dados['realizacao_id'] = $realizacao_id;
        $dados['tipo_id'] = $tipo_id;
        $dados['grupo_id'] = $grupo_id;
        $dados['processo_eletronico'] = $processo_eletronico;
        $dados['internet'] = $transmissao_internet;
        $dados['foto'] = "'" . $foto . "'";
        $dados['foto_salva'] = "'" . $foto_salva . "'";
        $dados['texto'] = "'" . $texto . "'";
        $dados['local'] = "'" . $local . "'";
        $dados['chamada'] = "'" . $chamada . "'";
        $dados['endereco'] = "'" . $endereco . "'";
        $dados['inscricao'] = $inscricao;
        $dados['status'] = $status_id;
        $dados['email'] = "'" . $email . "'";
        $dados['home'] = $home;
        $dados['certificado'] = $certificado;
        $dados['encerrar'] = $encerrar;
        $dados['encerrar_texto'] = "'" . $encerrar_texto . "'";
        $dados['nao_permitir_emissao_segunda_via'] = $nao_permitir_emissao_segunda_via;
        $dados['limite'] = $limite;
        $dados['coordenador'] = "'" . $coordenador . "'";
        $dados['link'] = "'" . $link . "'";
        $dados['texto_on_line'] = "'" . $texto_on_line . "'";
        $dados['foto_home'] = "'" . $foto_home . "'";
        $dados['foto_salva_home'] = "'" . $foto_salva_home . "'";
        $dados['link_inscricao_externa'] = "'" . $link_inscricao_externa . "'";

        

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

    static public function getSites(PDO $pdo, $curso_id)
    {
        $sql = " SELECT * FROM " . self::TABLE;
        $sql .= " WHERE id = $curso_id ";
        //print_r2($sql);
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function getAll()
    {
        $sql = " SELECT * FROM " . self::TABLE;
        $sql .= " WHERE id = " . $this->id;
        $stmt = $this->pdo->query($sql);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    static public function getLista(PDO $pdo, $as = 'OBJ', $filtro = '', $status_id = 1, $order = 'data_inicio, data_final, horario', $limit = 0, $realizacao_id = 0)
    {
        $sql = " SELECT * FROM " . self::TABLE;
        $sql .= " WHERE 1 = 1 ";
        $sql .= $filtro;
        if ($status_id) {
            $sql .= " AND status = $status_id";
        }
        if ($realizacao_id) {
            $sql .= " AND realizacao_id = $realizacao_id";
        }
        $sql .= " ORDER BY $order";
        if ($limit > 0) {
            $sql .= " LIMIT $limit ";
        }

        $stmt = $pdo->query($sql);
        if ($as === 'OBJ') {
            return $stmt->fetchALL(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'Curso', array($pdo));
        } else {
            return $stmt->fetchALL();
        }
    }

    static public function getListaIdSemana(PDO $pdo, $comissao = 0)
    {
        $local_time = localtime(time(), true);
        $dia_semana = $local_time['tm_wday'];


        $inicio_semana = date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") - $dia_semana, date("Y")));
        $fim_semana = date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") + 6 - $dia_semana, date("Y")));
        $hoje = date("Y-m-d");

        $sql = " SELECT id FROM " . self::TABLE;
        $sql .= " WHERE data_inicio >= '$inicio_semana' AND data_inicio <= '$fim_semana' ";
        $sql .= " AND data_final >= '$hoje' ";
        $sql .= " AND status = 1 ";
        if ($comissao > 0) {
            $sql .= " AND comissao_id = " . $comissao;
        }
        $sql .= " ORDER BY data_inicio, horario  ";

        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    static public function getListaIdSemanaSeparadaPorVirgula(PDO $pdo, $comissao = 0)
    {
        $local_time = localtime(time(), true);
        $dia_semana = $local_time['tm_wday'];


        $inicio_semana = date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") - $dia_semana, date("Y")));
        $fim_semana = date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") + 6 - $dia_semana, date("Y")));
        $hoje = date("Y-m-d");

        $sql = " SELECT id FROM " . self::TABLE;
        $sql .= " WHERE data_inicio >= '$inicio_semana' AND data_inicio <= '$fim_semana' ";
        $sql .= " AND data_final >= '$hoje' ";
        $sql .= " AND status = 1 ";
        if ($comissao > 0) {
            $sql .= " AND comissao_id = " . $comissao;
        }
        $sql .= " ORDER BY data_inicio, horario  ";

        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    static public function getListaIdProximos(PDO $pdo, $comissao = 0)
    {
        $local_time = localtime(time(), true);
        $dia_semana = $local_time['tm_wday'];

        $fim_semana = date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") + 6 - $dia_semana, date("Y")));
        $proximo_mes = date("Y-m-d", mktime(0, 0, 0, date("m") + 1, date("d"), date("Y")));
        $hoje = date("Y-m-d");

        $sql = " SELECT id FROM " . self::TABLE;
        $sql .= " WHERE data_inicio > '$fim_semana' AND data_inicio <= '$proximo_mes' ";
        $sql .= " AND status = 1 ";
        if ($comissao > 0) {
            $sql .= " AND comissao_id = " . $comissao;
        }
        $sql .= " ORDER BY data_inicio, horario ";

        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    static public function getProximos(PDO $pdo, $comissao = 0)
    {
        $local_time = localtime(time(), true);
        $hoje = date("Y-m-d");

        $sql = " SELECT id FROM " . self::TABLE;
        $sql .= " WHERE data_inicio >= '$hoje' ";
        $sql .= " AND status = 1 ";
        if ($comissao > 0) {
            $sql .= " AND comissao_id = " . $comissao;
        }
        $sql .= " ORDER BY data_inicio, horario ";

        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }



    static public function getProximosDataFinal(PDO $pdo, $comissao = 0, $limit = 6)
    {
        $local_time = localtime(time(), true);
        $hoje = date("Y-m-d");

        $sql = " SELECT id FROM " . self::TABLE;
        $sql .= " WHERE data_final >= '$hoje' ";
        $sql .= " AND status = 1 ";
        if ($comissao > 0) {
            $sql .= " AND comissao_id = " . $comissao;
        }
        $sql .= " ORDER BY data_inicio, horario ";
        if ($limit > 0) {
            $sql .= " LIMIT " . $limit . " ";
        }

        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /*
      static public function getListaPorSubsecao(PDO $pdo, $subsecaoId , $as='OBJ', $filtro = '', $status_id = 1, $order = 'data_inicio DESC, id DESC', $limit = 0){
      //$dados = array();
      $sql = " SELECT DISTINCT C.* FROM ".self::TABLE." C";
      $sql .= "  LEFT OUTER JOIN ".CursoSubsecao::TABLE." S ON (C.id = S.curso_id )";
      $sql .= " WHERE site_id = $subsecaoId ";
      $sql .= $filtro;
      if(!is_null($status_id)){
      $sql .= " AND status_id = $status_id";
      }

      $sql .= " ORDER BY $order";
      if($limit > 0){
      $sql .= " LIMIT $limit ";
      }
      $stmt = $pdo->query($sql);
      if($as === 'OBJ'){
      return $stmt->fetchALL(PDO::FETCH_CLASS|PDO::FETCH_PROPS_LATE, 'Curso',array($pdo) );
      }else{
      return $stmt->fetchALL();
      }
      }
     *
     */

    static public function getListaPorSite(PDO $pdo, $siteId, $as = 'OBJ', $filtro = '', $status_id = 1, $order = 'data_inicio DESC, id DESC', $limit = 0)
    {
        //$dados = array();
        $sql = " SELECT DISTINCT C.* FROM " . self::TABLE . " C";
        $sql .= "  LEFT OUTER JOIN " . CursoSite::TABLE . " S ON (C.id = S.curso_id )";
        $sql .= " WHERE site_id = $siteId ";
        $sql .= $filtro;
        if (!is_null($status_id)) {
            $sql .= " AND status_id = $status_id";
        }

        $sql .= " ORDER BY $order";
        if ($limit > 0) {
            $sql .= " LIMIT $limit ";
        }

        $stmt = $pdo->query($sql);
        if ($as === 'OBJ') {
            return $stmt->fetchALL(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'Curso', array($pdo));
        } else {
            return $stmt->fetchALL();
        }
    }

    public function getRealizacaoIsAceitePoliticaPrivacidade()
    {
        $sql = " SELECT aceite_politica_privacidade FROM " . self::TABLE_GRUPO;
        $sql .= " where id=" . AjustaInteiroGravar($this->realizacao_id);
        $stmt = $this->pdo->query($sql);
        if ($row = $stmt->fetch()) {
            return intval($row['aceite_politica_privacidade']);
        }
        return 0;
    }

    public function getRealizacaoNome()
    {
        $sql = " SELECT nome FROM " . self::TABLE_GRUPO;
        $sql .= " where id=" . AjustaInteiroGravar($this->realizacao_id);
        $stmt = $this->pdo->query($sql);
        if ($row = $stmt->fetch()) {
            return $row['nome'];
        }
        return '';
    }

    static public function getRealizacaoLista(PDO $pdo)
    {
        $sql = " SELECT * FROM " . self::TABLE_GRUPO;
        $sql .= " ORDER BY nome ";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    static public function getListaCursosStatus_ids(PDO $pdo, $grupo = 0, $status_id = 1)
    {
        $hoje = date("Y-m-d");

        $sql = " SELECT * FROM " . self::TABLE . " WHERE 1 = 1 ";
        $sql .= "    AND ( data_inicio >= '$hoje' ";
        $sql .= "    OR data_final >= '$hoje' ) ";
        if (!is_null($status_id)) {
            $sql .= " AND status_id = $status_id";
        }
        if ($grupo)
            $sql .= " AND realizacao_id = $grupo";

        $sql .= " ORDER BY data_inicio ";

        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    static public function getUltimoEditor(PDO $pdo, $curso_id)
    {

        $sql = "   SELECT E.*, N.sis_data_editar dataEditar ";
        $sql .= "   FROM " . self::TABLE_AUDITORIA . " E ";
        $sql .= "   LEFT OUTER JOIN " . self::TABLE . " N ON (E.curso_id = N.id)";
        $sql .= "   WHERE E.curso_id = $curso_id ";
        $sql .= "   ORDER BY E.data DESC";
        $sql .= "   LIMIT 1";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    static public function getGrupoNomePorId($grupo_id)
    {
        switch ($grupo_id) {
            case self::TELEPRESENCIAL:
                return 'telepresencial';
                break;
            case self::PRESENCIAL:
                return 'presencial';
                break;
            case self::VIA_INTERNET:
                return 'via internet';
                break;
            default:
                return '';
                break;
        }
    }

    public function getPalestrantes(PDO $pdo, $evento_id)
    {
        $palestrantesSelect = "SELECT G.nome
			FROM curso_info E
			LEFT OUTER JOIN curso_palestrante G ON (E.palestrante_id = G.id)
			WHERE E.curso_id = " . $evento_id . "
			ORDER BY G.nome ASC";
        $stmt = $pdo->query($palestrantesSelect);
        $palestrantes = $stmt->fetchALL();
        $result = "";
        foreach ($palestrantes as $palestrante) {
            if (strpos($result, $palestrante['nome']) === FALSE) {
                if ($result != "") {
                    $result .= ", ";
                }
                $result .= $palestrante['nome'];
            }
        }
        if ($result != "") {
            if (substr_count($result, ',') > 0) {
                $result = "<b>Palestrantes: " . $result . "</b>";
            }
            if (substr_count($result, ',') == 0) {
                $result = "<b>Palestrante: " . $result . "</b>";
            }
        }
        return $result;
    }

    static public function getCursosLer(PDO $pdo, $limit = 8, $ignorar_cursos = '', $grupo_id = 0, $maisProximos = 0)
    {

        $sql = " SELECT C.*, S.nome ";
        $sql .= " FROM curso C ";
        $sql .= " LEFT OUTER JOIN subsecao S ON (S.id = C.subsecao_id) ";
        $sql .= " WHERE status = 1 ";

        if ($ignorar_cursos !== '') {
            $sql .= " AND C.id NOT IN (" . $ignorar_cursos . ") ";
        }
        if ($grupo_id > 0) {
            $sql .= " AND C.grupo_id =  " . $grupo_id . " ";
        }

        if ($maisProximos > 0) {
            $sql .= " AND data_inicio >= '" . date('Y-m-d') . "' ";
        }

        $sql .= " ORDER BY C.data_inicio ASC,  C.data_final ASC, C.horario DESC ";
        if ($limit > 0) {
            $sql .= " LIMIT " . $limit . " ";
        }

        return $pdo->query($sql)->fetchAll(\PDO::FETCH_ASSOC);
    }

    static public function getCursosHomeSubsecao(PDO $pdo, $limit = 8, $ignorar_cursos = '', $grupo_id = 0, $maisProximos = 0, $subsecaoId = null)
    {

        $sql = " SELECT C.*, S.nome ";
        $sql .= " FROM curso C ";
        $sql .= " LEFT OUTER JOIN subsecao S ON (S.id = C.subsecao_id) ";
        $sql .= " WHERE status = 1 AND foto_salva_home <> '' ";

        if ($ignorar_cursos !== '') {
            $sql .= " AND C.id NOT IN (" . $ignorar_cursos . ") ";
        }
        if ($grupo_id > 0) {
            $sql .= " AND C.grupo_id =  " . $grupo_id . " ";
        }

        if ($maisProximos > 0) {
            $sql .= " AND C.data_inicio >= '" . date('Y-m-d') . "' ";
        }

        if (!is_null($subsecaoId)) {
            $sql .= " AND C.subsecao_id = " . $subsecaoId . "  ";
        }

        $sql .= " ORDER BY C.data_inicio ASC,  C.data_final ASC, C.horario DESC ";
        if ($limit > 0) {
            $sql .= " LIMIT " . $limit . " ";
        }

        return $pdo->query($sql)->fetchAll(\PDO::FETCH_ASSOC);
    }

    static public function getCursosHome(PDO $pdo, $limit = 8, $ignorar_cursos = '', $grupo_id = 0, $maisProximos = 0)
    {

        $sql = " SELECT C.*, S.nome ";
        $sql .= " FROM curso C ";
        $sql .= " LEFT OUTER JOIN subsecao S ON (S.id = C.subsecao_id) ";
        $sql .= " WHERE status = 1 AND foto_salva_home <> '' ";

        if ($ignorar_cursos !== '') {
            $sql .= " AND C.id NOT IN (" . $ignorar_cursos . ") ";
        }
        if ($grupo_id > 0) {
            $sql .= " AND C.grupo_id =  " . $grupo_id . " ";
        }

        if ($maisProximos > 0) {
            //$sql .= " AND data_inicio >= '" . date('Y-m-d') . "' ";
            $sql .= " AND ( C.data_inicio  >= '" . date('Y-m-d') . "' or C.data_final  >= '" . date('Y-m-d') . "')";
        }

        $sql .= " ORDER BY C.data_inicio ASC,  C.data_final ASC, C.horario DESC ";
        if ($limit > 0) {
            $sql .= " LIMIT " . $limit . " ";
        }

        return $pdo->query($sql)->fetchAll(\PDO::FETCH_ASSOC);
    }

    static public function isSomenteUmDia($data_inicio, $data_final)
    {
        if ($data_inicio == $data_final) {
            return true;
        } else {
            return false;
        }
    }



    /**
     * Get the value of foto_home
     */
    public function getFotoHome()
    {
        return $this->foto_home;
    }

    /**
     * Set the value of foto_home
     *
     * @return  self
     */
    public function setFotoHome($foto_home)
    {
        $this->foto_home = $foto_home;

        return $this;
    }

    /**
     * Get the value of foto_salva_home
     */
    public function getFotoSalvaHome()
    {
        return $this->foto_salva_home;
    }

    /**
     * Set the value of foto_salva_home
     *
     * @return  self
     */
    public function setFotoSalvaHome($foto_salva_home)
    {
        $this->foto_salva_home = $foto_salva_home;

        return $this;
    }

    /**
     *
     * @return \Subsecao
     */
    public function getSubsecao()
    {
        $Subsecao = new \Subsecao($this->pdo);
        if (AjustaInteiroGravar($this->subsecao_id) > 0) {
            $Subsecao->setDados(AjustaInteiroGravar($this->subsecao_id));
        }
        return $Subsecao;
    }

    /**
     *
     * @return \Comissao
     */
    public function getComissao()
    {
        $Comissao = new \Comissao($this->pdo);
        if (AjustaInteiroGravar($this->comissao_id) > 0) {
            $Comissao->setDados(AjustaInteiroGravar($this->comissao_id));
        }
        return $Comissao;
    }

    /**
     * Undocumented function
     *
     * @param [type] $titulo
     * @return void
     */
    static public function getAndMatch($titulo)
    {
        return " AND MATCH (C.titulo, C.texto, C.periodo) AGAINST ('" . $titulo . "' IN NATURAL LANGUAGE MODE) ";
    }

    /**
     * Get the value of senha_checkin
     */
    public function getSenhaCheckin()
    {
        return $this->senha_checkin;
    }

    /**
     * Get the value of tempo_em_dias_reembolso
     */
    public function getTempoEmDiasReembolso()
    {
        return $this->tempo_em_dias_reembolso;
    }
}