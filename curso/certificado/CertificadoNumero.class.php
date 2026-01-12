<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of CertificadoNumero
 *
 * @author Rafael
 */
class CertificadoNumero
{

    private static function getNew($certificadoId, PDO $pdo)
    {
        //busca o numero atual
        $sql = " SELECT sequencia_atual FROM curso_certificado WHERE id = {$certificadoId}";
        $stmt = $pdo->query($sql);
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

            //incrementa numero do certificado
            $sql = "UPDATE curso_certificado SET ";
            $sql .= "  sequencia_atual = sequencia_atual + 1 ";
            $sql .= " WHERE id = {$certificadoId} ";
            $pdo->exec($sql);

            //retorna o número anterior ao incrementado
            return $row['sequencia_atual'];
        }
    }

    private static function save($inscritoId, $certificadoNumero, PDO $pdo)
    {
        $tabela = 'curso_inscritos';
        $result = false;

        if ($inscritoId > 0) {
            $dados['id'] = $inscritoId;
            $dados['certificado_numero'] = "'$certificadoNumero'";

            $result = saveBD($dados, $tabela, $pdo);
        }

        return $result;
    }

    /**
     * Verifica se o inscrito tem um número de certificado válido
     * IMPORTANTE: Os objetos trabalham por referencia
     */
    public static function check(Certificado $certificado)
    {
        $inscrito = $certificado->getInscrito();
        //var_dump(($certificado->getId() > 0 ),($inscrito->getId() > 0),$inscrito->getCertificado_numero());

        if (($inscrito->getFrequencia() == 1) && ($inscrito->getCertificado() == 1)) {

            if ($certificado->getId() > 0 && $inscrito->getId() > 0 && !$inscrito->getCertificado_numero()) {
                //caso não exista número pega o número atual da sequencia
                $numero = self::getNew($certificado->getId(), $certificado->getPdo());


                if (self::save($inscrito->getId(), $numero, $certificado->getPdo())) {
                    //Objetos são passados por referencia, o objeto inscrito do
                    //certificado e fora do método também terão este valor setado

                    $inscrito->setCertificado_numero($numero);
                }
            }
        }
    }

}
