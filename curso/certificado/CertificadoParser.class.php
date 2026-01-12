<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of CertificadoParser
 *
 * @author Rafael
 */
class CertificadoParser {
    private $certificado;
    public function __construct(Certificado $certificado){
        $this->certificado = $certificado;
    }
    public function checkInscrito(){
        if(!($this->certificado->getInscrito() instanceof Inscritos) || !$this->certificado->getInscrito()->getId()){
            throw new ExceptionCustom('Inscrito não foi atribuido ao certificado.');
        }
    }
    public function checkInscritoEmail(){
        if(!$this->certificado->getInscrito()->getEmail()){
            $nome = $this->certificado->getInscrito()->getNome();
            throw new ExceptionCustom($nome.' não tem um e-mail cadastrado.');
            
        }
    }
    public function checkCursoEmail(){
        $curso = $this->certificado->getCurso();
        if(!($curso instanceof Curso) || !$curso->getEmail()){
            $nome = $this->certificado->getInscrito()->getNome();
            throw new ExceptionCustom('Curso não tem um e-mail cadastrado.');
            
        }
    }
    public function checkModelo(){
        if(!($this->certificado->getModelo() instanceof CertificadoModelo) || !$this->certificado->getModelo()->getId()){
            throw new ExceptionCustom('Não existe um modelo associado ao certificado .');
        }
    }
    public function checkSequencial(){
        if(!$this->certificado->getSequencia_inicial()  || $this->certificado->getSequencia_inicial() > $this->certificado->getSequencia_inicial()){
            throw new ExceptionCustom('Sequencia do certificado apresenta problema.');
        }
    }
    public function checkData_emissao(){
        
        if(!$this->certificado->getData_emissao()  || $this->certificado->getData_emissao() == '0000-00-00'){
            throw new ExceptionCustom('Data de emissão do certificado apresenta problema.');
        }
    }
    
    public function checkAll(){
        $this->checkInscrito();
        $this->checkInscritoEmail();
        $this->checkCursoEmail();
        $this->checkModelo();
        $this->checkSequencial();
        $this->checkData_emissao();
    }
}

?>
