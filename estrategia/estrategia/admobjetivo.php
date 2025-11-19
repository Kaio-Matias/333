<?
require_once "../common/config.php";
require_once "../common/common.php";
require_once "../common/config.estrategia.php";
require_once "../common/common.estrategia.php";

$transacao = "MEINDEX";
require "../common/login.php";
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0//EN" "http://www.w3.org/TR/REC-html40/strict.dtd">
<html>
<head>
<meta name="author" content="Saulo Cavalcante">
<title>Mapa da Estratégia</title>
<link href="../Intranet_Style.css" rel="stylesheet" type="text/css"><center>
<?
if ($act) {
	if ($act == "sqlnovo") {
		if ($nome != '') {
			execsql("INSERT INTO $mysql_objetivo_table VALUES ('$idvisao','$idperspectiva','','$nome')");
			?>
			<script language="JavaScript">
				self.opener.reload("<?=$idvisao?>");
				window.close();
			</script>
			<?
		} else {
			erro("Preencha o campo!");
			$act = "novo";
		}
	}

	if ($act == "novo") {
?>
		<table width="520" border="0" cellpadding="2" cellspacing="0">
		  <tr><form name="adicionar" method="post" action="">
			<td align="center" class="tdcabecalho"><b>Adicionar Objetivo</b></td>
		  </tr>
		  <tr>
			<td align="center" bgcolor="#F5F5F5">
			  <table border="0" align="center">
				<tr> 
				  <td width="200" align="right" class="tdsubcabecalho1"><b>Perspectiva: </b></td>
				  <td colspan="3" align="left"><?=getperspectiva($idperspectiva)?></td>
				</tr>
				<tr> 
				  <td width="200" align="right" class="tdsubcabecalho1"><b>Nome: </b></td>
				  <td colspan="3"><input type=text name=nome size=60 value="<?=$nome?>"></td>
				</tr>
				<tr height="22">
				  <td colspan="4"><br>
					<table border="0" align="center" width="100%">
					<tr><td align="left" width="33%"><a href="javascript:window.close();"><img src="../images/btvoltar.gif" border="0"></a></td><td align="center" width="33%"><input name="salvar" type="image" src="../images/btsalvar.gif"></td><td align="right" width="33%"></td></tr>
					</table>
				  </td>
				</tr>
			  </table>
			</td>
		  </tr>
		</table>
	<input type=hidden name=idvisao value="<?=$idvisao?>" size=20>
	<input type=hidden name=act value="sqlnovo" size=20>
	</form>	

	<?
	} 
}
?>