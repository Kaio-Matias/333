<?
/**************************************************************************************************
**	file:	anexo.php
**
**		Anexar Arquivo no processo - Controle de Contrato
**
**
***************************************************************************************************/
/*require_once "../common/config.php";
require_once "../common/config.contrato.php";
require_once "../common/common.php";
require_once "../common/common.contrato.php";

$info = getProcessoInfo($id);
*/
$pasta = "/srv/www/contrato/anexos/";
/*$sql = "SELECT processo FROM $mysql_anexo_table WHERE nome='".$_FILES['arquivo']['name']."'";
$result=execsql($sql, $mysql_anexo_table);
if (mysql_num_rows($result) > 0) {
   $row=mysql_fetch_row($result);
   $erro="<font color=red>Erro: Já foi anexado um arquivo com o mesmo nome no processo $row[0] </font>";
} else {
*/
   if (copy($arquivo,$pasta.'james.pdf')){
      $sql = "INSERT INTO $mysql_anexo_table VALUES ('','".$info['codprocesso']."','".$_FILES['doc']['name']."','".date('Y-m-d',time())."')";
      $result=execsql($sql, $mysql_anexo_table);
      $erro="<font color=blue>O arquivo <u><i>".$_FILES['doc']['name']."</i></u> foi enviado com sucesso.</font>";
   } else {
      $erro="<font color=red>Erro: Não foi possivel armazenar o arquivo</font>";
   }
//}
?>
