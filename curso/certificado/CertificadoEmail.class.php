<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of CertificadoEmail
 *
 * @author Rafael
 */
class CertificadoEmail {

  private $emailsTo;
  private $certificado;

  public function __construct(Certificado $certificado) {
    $this->certificado = $certificado;
    $this->addEmailInscrito();
  }

  private function getSubject() {
    return 'Certificado do curso - ' . html_entity_decode($this->certificado->getCurso()->getTitulo(), ENT_COMPAT, 'UTF-8');
  }

  private function getMsg() {
    $nome = $this->certificado->getInscrito()->getNome();
    $texto = $this->certificado->getTexto_email();
    #$url = CertificadoHash::getURL();
    $inscrito = $this->certificado->getInscrito();
    $url = CERTIFICADO . CertificadoHash::getURL($inscrito) . '/' . $inscrito->getId();

    #$url = CERTIFICADO . $inscrito->getCertificado_hash() . '/'.$inscrito->getId();

    $msg = '<h3>Olá, ' . $nome . '</h3>';
    $msg .= $texto;
    $msg .= '<p>Acesse seu certificado pelo link abaixo:</p>';
    $msg .= '<p><a href="' . $url . '">' . $url . '</a></p>';

    return $msg;
  }

  private function getFrom() {

    $from['email'] = $this->certificado->getRemetente()->getEmail();    
    $from['nome'] = $this->certificado->getRemetente()->getNome();    
    return $from;
  }

  private function addEmailInscrito() {
    //email adicionado no contrutor
    
    $nome = $this->certificado->getInscrito()->getNome();
    $email = $this->certificado->getInscrito()->getEmail();
    $this->addTo($email, $nome);    
  }

  private function addTo($email, $nome = '') {
    $this->emailsTo[] = array('email' => $email, 'nome' => $nome);
  }

  public function send() {
    $from = $this->getFrom();
    $msg = Mailer::getTemplateEmail($this->getMsg());

    $mail = new Mailer();
    $mail->SetFrom($from["email"], $from["nome"]);
    $mail->Subject = $this->getSubject();
    $mail->MsgHTML($msg);    
    $mail->AddReplyTo($this->certificado->getCurso()->getEmail());
    foreach ($this->emailsTo as $emailTo) {
      $mail->AddAddress($emailTo['email'], $emailTo['nome']);
    }
    return $mail->Send();
  }

}

?>
