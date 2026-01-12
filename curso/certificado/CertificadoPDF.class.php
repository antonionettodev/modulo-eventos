<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of CertificadoPDF
 *
 * @author Rafael
 */
class CertificadoPDF {

    private $certificado;
    private $pdf;

    public function __construct(Certificado $certificado) {
        $this->certificado = $certificado;
        CertificadoNumero::check($this->certificado);

        $this->setFPDI();
    }

    public function setFPDI($fpdi = null) {
        if (!is_null($fpdi)) {
            $this->pdf = $fpdi;
        } else {
            require_once CLASSES_PATH . '/fpdf/FPDFCustom.class.php';
            require_once CLASSES_PATH . '/fpdf/FPDI/fpdi.php';
            $this->pdf = new FPDI("L");
            $this->pdf->SetMargins(30, 30, 30);
            $this->pdf->hasHeader = false;
            $this->pdf->hasFooter = false;
        }
        $this->pdf->setSourceFile($this->certificado->getModelo()->getArquivo_absoluto());
    }

    public function geraFrente() {
        $this->pdf->AddPage();

        $tplIdx = $this->pdf->importPage(2);
        $this->pdf->useTemplate($tplIdx);
#        $this->pdf->SetY(78);
#        $this->pdf->SetFont('Arial', 'I', 24);
#        $this->pdf->Cell( 0, 12, utf8_decode(strtoupper('clap')), 0, 1, 'C');
        $this->pdf->SetY(82);
        $this->pdf->SetFont('Arial', '', 18);
        $this->pdf->MultiCell(0, 7, utf8_decode($this->getTexto()), 0, 'J');
        $this->pdf->SetY(135);
        $this->pdf->SetFont('Arial', '', 20);
        $this->pdf->Cell(0, 12, utf8_decode($this->certificado->getData_extenso()), 0, 1, 'C');
    }
    public function getTexto() {
        $texto = str_replace('[nome]', mb_strtoupper($this->certificado->getInscrito()->getNome(), 'UTF-8'), $this->certificado->getTexto());
        $texto = str_replace('[NOME]', mb_strtoupper($this->certificado->getInscrito()->getNome(), 'UTF-8'), $texto);
        return strip_tags($texto);
    }

    public function geraVerso() {
        $this->pdf->AddPage();
        $tplIdx = $this->pdf->importPage(1);
        $this->pdf->useTemplate($tplIdx);
        
        $this->pdf->SetFont('Arial', '', 18);
        $this->pdf->Text(55, 38, $this->certificado->getInscrito()->getCertificado_numero());

        $data = $this->certificado->getData_emissao();
        list($ano, $mes, $dia) = explode('-', $data);

        $yData = 50;
        $xDia = 54;
        $this->pdf->SetFont('Arial', '', 18);
        $this->pdf->Text($xDia, $yData, $dia);
        $this->pdf->Text($xDia + 15, $yData, $mes);
        $this->pdf->Text($xDia + 28, $yData, $ano);
    }

    public function output() {
        $this->pdf->Output();
    }

}

//require('../../../config.inc.php');
//
//
////Modulo 
//require 'classes/curso/certificado/certificado.inc.php';
//$pdo = new PDOConfig;
//
//$certificado = new Certificado($pdo);
//$certificado->setDados(2);
//$certificado->setInscrito('Rafael Kintschner');
//
//$pdf = new CertificadoPDF($certificado);
//$pdf->geraFrente();
//$pdf->output();
?>
