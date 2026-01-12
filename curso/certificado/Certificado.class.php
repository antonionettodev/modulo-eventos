<?php

/**
 * Classe monta um certificado de um curso
 *
 * @author Rafael
 */
class Certificado {

  const TABLE = 'curso_certificado';

  private $id;
  private $curso_id;
  private $inscrito;
  private $curso;
  private $data_emissao;
  private $data_extenso;
  private $texto;
  private $texto_email;
  private $modelo;
  private $remetente_id;
  private $remetente;
  private $sequencia_inicial;
  private $sequencia_atual;
  private $ativo;
  private $user_id;
  private $data;
  private $hora;
  private $pdo;
  private $curso_pesquisa_id;

  public function getRemetente_id() {
    return $this->remetente_id;
  }

  public function setRemetente_id($remetente_id) {
    $this->remetente_id = $remetente_id;
  }

  public function getRemetente() {
    return $this->remetente;
  }

  public function setRemetente($remetente) {
    $this->remetente = $remetente;
  }

  public function getData_extenso() {
    return $this->data_extenso;
  }

  public function setData_extenso($data_extenso) {
    $this->data_extenso = $data_extenso;
  }

  public function __construct(PDO $pdo) {
    $this->pdo = $pdo;
    $this->modelo = new CertificadoModelo($pdo);
  }

  //nome que aperece no certificado
  public function setInscrito(Inscritos $inscrito) {
    $this->inscrito = $inscrito;
    # $this->inscrito->setEmail('gregor@desize.com.br');
  }

  public function setTexto($texto) {
    $this->texto = $texto;
  }

  public function setModelo(CertificadoModelo $modelo) {
    $this->modelo = $modelo;
  }

  public function setModeloPorId($modelo_id) {
    $this->modelo = new CertificadoModelo($this->pdo);
    $this->modelo->setDados($modelo_id);
  }

  public function getId() {
    return $this->id;
  }

  public function getCurso_id() {
    return $this->curso_id;
  }

  public function getInscrito() {
    return $this->inscrito;
  }

  public function getData_emissao() {
    return $this->data_emissao;
  }

  public function getTexto() {
    return $this->texto;
  }

  public function getTexto_email() {
    return $this->texto_email;
  }

  public function getModelo() {
    return $this->modelo;
  }

  public function getUser_id() {
    return $this->user_id;
  }

  public function getSequencia_inicial() {
    return $this->sequencia_inicial;
  }

  /**
   * Esta é a sequencia atual que esta os certificados. 
   * Para ver o numero do certificado corrente use $this->getNumero()
   */
  public function getSequencia_atual() {
    return $this->sequencia_atual;
  }

  public function getAtivo() {
    return $this->ativo;
  }

  /**
   * Está é a data de inserção
   * Existe outro campo `data_emissão` que é a data do certificado
   */
  public function getData() {
    return $this->data;
  }

  public function getHora() {
    return $this->hora;
  }

  public function getPdo() {
    return $this->pdo;
  }

  public function setDados($id, $curso_id = NULL) {
    $sql = " SELECT * FROM " . self::TABLE . " ";
    $sql .= "  WHERE 1=1 ";
    if ($id) {
      $sql .= "   AND id = {$id} ";
    }
    if ($curso_id) {
      $sql .= "   AND curso_id = {$curso_id} ";
    }
    $stmt = $this->pdo->query($sql);
    if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

      $this->id = $row['id'];
      $this->curso_id = $row['curso_id'];
      $this->texto = $row['texto'];
      $this->texto_email = $row['texto_email'];
      $this->data_emissao = $row['data_emissao'];
      $this->data_extenso = $row['data_extenso'];
      $this->remetente_id = $row['remetente_id'];

      //O sequencia individual do certificado fica nos dados do inscrito ($this)
      $this->sequencia_inicial = $row['sequencia_inicial'];
      $this->sequencia_atual = $row['sequencia_atual'];
      $this->setModeloPorId($row['modelo_id']);
      $this->user_id = $row['user_id'];
      $this->data = $row['data'];
      $this->hora = $row['hora'];
      $this->curso_pesquisa_id = $row['curso_pesquisa_id'];
      
    }
  }

  public function save($id, $curso_id, $texto, $texto_email, $modelo_id, $data_emissao, $data_extenso, $sequencia_inicial, $ativo = 1, $remetente_id, $curso_pesquisa_id) {
    $data = date('Y-m-d');
    $hora = date('H:i:s');
    $userId = Login::getUserId();
    # 14:29 4/12/2014
    # permitir editar certificado caso sequencia_inicial = sequencia_atual

    if ($id > 0) {
      //Update
      $dados['id'] = $id;
    } else {
      //Insert
      $dados['user_id'] = $userId;
      $dados['data'] = "'$data'";
      $dados['hora'] = "'$hora'";
    }
    if ((($id > 0) && ($this->getSequencia_inicial() == $this->getSequencia_atual())) || ($id == 0)) {
      $dados['sequencia_inicial'] = $sequencia_inicial;
      $dados['sequencia_atual'] = $sequencia_inicial;
    }

    $dados['curso_id'] = $curso_id;
    $dados['remetente_id'] = $remetente_id;
    $dados['data_emissao'] = "'$data_emissao'";
    $dados['data_extenso'] = "'$data_extenso'";
    $dados['texto'] = "'$texto'";
    $dados['texto_email'] = "'$texto_email'";
    $dados['modelo_id'] = $modelo_id;
    $dados['ativo'] = $ativo;
    $dados['curso_pesquisa_id'] = $curso_pesquisa_id;
    return saveBD($dados, self::TABLE, $this->pdo);
  }

  public function delete($id) {
    $sql = " DELETE FROM " . self::TABLE . " WHERE id = " . $id;
    return $this->pdo->exec($sql);
  }

  public function getCurso() {
    if (!isset($this->curso)) {
      $this->curso = new Curso($this->pdo);
      $this->curso->setDados($this->inscrito->getCurso_id());
    }
    return $this->curso;
  }

  static function getPorInscrito($inscritoId, $pdo) {

    $inscrito = new Inscritos($pdo);
    $inscrito->setDados($inscritoId);

    $certificado = new Certificado($pdo);
    $certificado->setDados(null, $inscrito->getCurso_id());
    $certificado->setInscrito($inscrito);

    $remetente = new ContatoRemetente($pdo);
    $remetente->setDados($certificado->getRemetente_id());
    $certificado->setRemetente($remetente);

    CertificadoNumero::check($certificado);

    return $certificado;
  }


  /**
   * Get the value of curso_pesquisa_id
   */ 
  public function getCurso_pesquisa_id()
  {
    return $this->curso_pesquisa_id;
  }

  /**
   * Set the value of curso_pesquisa_id
   *
   * @return  self
   */ 
  public function setCurso_pesquisa_id($curso_pesquisa_id)
  {
    $this->curso_pesquisa_id = $curso_pesquisa_id;

    return $this;
  }
}
