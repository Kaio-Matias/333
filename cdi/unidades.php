<?
$transacao = "CDIUNIDADE";
require_once "cabecalhocdi.php";
?>
<script language=javascript>
function small_window(myurl,tela) {
	var newWindow;
	var props = 'scrollBars=yes,resizable=yes,toolbar=no,menubar=no,location=no,directories=no,width=750,height=500';
	newWindow = window.open(myurl, tela, props);
}
</script>
<center><b>Administração -> Unidades</b>
<bR><br>

<?
if ($salvar_x) {

	foreach($motivo as $cod => $nome ) {
		if ($nome != "") {
			execsql("UPDATE $mysql_unidade_table SET nome = '$nome' WHERE idunidade = '$cod'");
		}
	}

}

if ($novo_x) {
	if ($nome != "") {
		execsql("INSERT INTO $mysql_unidade_table VALUES ('','$nome')");
	}
}



$result = execsql("SELECT *	from $mysql_unidade_table order by idunidade");
if (mysql_num_rows($result) != 0) {
?>
<form name="form" method="post">
<table width="500" border="0" align="center" cellpadding="1" cellspacing="1">
  <tr class="tdcabecalho"> 
	<td nowrap align="center">Unidade</td>
  </tr>
<?
	while($row = mysql_fetch_array($result)) {

echo '
  <tr class="tddetalhe1"> 
	<td nowrap align="center"><input name="motivo['.$row[0].']" value="'.$row[1].'" size="75"></td>
  </tr>
';

	}

?>
  <tr> 
	<td nowrap align="center"><input type=image src="../images/btsalvar.gif" name="salvar"></td>
  </tr>
</table>
</form>
<? } ?>

<form name="form1" method="post">
<table width="500" border="0" align="center" cellpadding="1" cellspacing="1">
  <tr class="tdcabecalho"> 
	<td nowrap align="center">Nova Unidade:</td>
  </tr>
  <tr class="tddetalhe1"> 
	<td nowrap align="center"><input name="nome" value="" size="75"></td>
  </tr>

  <tr> 
	<td nowrap align="center"><input type=image src="../images/btsalvar.gif" name="novo"></td>
  </tr>
</table>
</form>
<?
include "rodape.php";
?>