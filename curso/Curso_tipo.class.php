<?php

class Curso_tipo {

  const TABLE = 'curso_tipo';

  private $pdo, $id, $titulo, $texto;

  public function getId() {
    return $this->id;
  }

  public function setId($id) {
    $this->id = $id;
  }

  public function getTitulo() {
    return $this->titulo;
  }

  public function setTitulo($titulo) {
    $this->titulo = $titulo;
  }

  public function getTexto() {
    return $this->texto;
  }

  public function setTexto($texto) {
    $this->texto = $texto;
  }

  public function __construct(PDO $pdo) {
    $this->pdo = $pdo;
  }

  public function setDados($id) {
    $sql = " SELECT * FROM " . self::TABLE . " WHERE id = $id ";
    $stmt = $this->pdo->query($sql);
    if ($row = $stmt->fetch()) {
      $this->id = $row['id'];
      $this->titulo = $row['titulo'];
      $this->texto = $row['texto'];
    }
  }

  static public function save(PDO $pdo, $id, $texto = '') {

    $dados['id'] = $id;
    $dados['texto'] = "'" . $texto . "'";

    foreach ($dados as $key => $val) {
      if ($key != 'id') {
        $fields[] = " \t`$key` = $val\n";
      }
    }

    $sSql = " UPDATE " . self::TABLE . " SET \n";
    $sSql .= implode(',', $fields);
    $sSql .= "  WHERE id = {$dados['id']}";
    $stmt = $pdo->exec($sSql);

    return $stmt;
  }

  public function html($acao) {
    ?>
    <div id="tabs">
      <ul>
        <li><a href="#tabs-1">Tipo - <?php echo $this->getTitulo(); ?></a></li>
      </ul>
      <div id="tabs-1">
        <div id="forms">
          <form id="cadastro" name="cadastro" method="post" action="<?php echo prepareLink(get('url_workarea'), array(), true); ?>">
            <input type="hidden" name="acao" id="acao" value="<?php echo $acao; ?>"/>
            <input type="hidden" name="id" id="id" value="<?php echo $this->getId() ?>"/>              
            <table border="0" cellspacing="8px;">
              <tr>                  
                <td class="label" valign="top"></td>
                <td colspan="2" class="td-data">
                  <textarea id="texto" name="texto" rows="30" cols="60" class="inputGG"><?php echo $this->getTexto(); ?></textarea>                      
                </td>
              </tr>                
              <tr>
                <td colspan="2"><p>
                    <input name="cmdCadastrar" type="submit" id="cadastrar" value="Gravar" />
                </td>
              </tr>
            </table>
          </form>
        </div><!--/div forms-->
      </div>
    </div>
    <?php
  }

}
?>
