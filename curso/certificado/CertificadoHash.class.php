<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of CertificadoHash
 *
 * @author Rafael
 */
class CertificadoHash {

  static function getInscrito($hash, $pdo) {
    $sql = " SELECT * FROM curso_inscritos ";
    $sql .= "   WHERE MD5(CONCAT(id, data, hora)) = '{$hash}'";
    #if($certificado)
    $sql .= "   AND certificado = 1 AND frequencia = 1 ";
    $stmt = $pdo->query($sql);
    $inscrito = $stmt->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'Inscritos', array($pdo));
    if($inscrito)
      return $inscrito[0];
    else
      return false;

  }

  static function getCertificado($hash, $pdo) {
    $inscrito = self::getInscrito($hash, $pdo);
    if($inscrito){
      $certificado = new Certificado($pdo);
      $certificado->setDados(null, $inscrito->getCurso_id());
      $certificado->setInscrito($inscrito);

      CertificadoNumero::check($certificado);

      return $certificado;
    }else{
      return false;
    }
  }

  static function getHash(Inscritos $inscrito) {
    return MD5($inscrito->getId() . $inscrito->getData() . $inscrito->getHora());
  }

  static function getURL(Inscritos $inscrito) {
    #return PROJECT_ROOT . 'certificado/' . self::getHash($inscrito);
    return self::getHash($inscrito);
  }

}

?>
