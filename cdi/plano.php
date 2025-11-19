<?
$transacao = "CDIPLANOAR";

if ($act) {
	$mtime1 = explode(" ", microtime());
	$starttime = $mtime1[0] + $mtime1[1];
	require_once "../common/config.php";
	require_once "../common/common.php";
	require_once "../common/config.cdi.php";
	require_once "../common/common.cdi.php";
	require "../common/login.php";
	if (substr($act,0,3) == "sql") {
		if ($act == "sqlnovoitem") {
			if ($cod != "" && $nome != "")
				$sql = "INSERT INTO $mysql_item_table VALUES ('$cod','$idsetor','$nome')";
		} elseif ($act == "sqlnovosetor") {
			if ($cod != "" && $nome != "")
				$sql = "INSERT INTO $mysql_setor_table VALUES ('$cod','$nome')";
		} elseif ($act == "sqlalteritem") {
			if ($cod != "" && $nome != "")
				$sql = "UPDATE $mysql_item_table SET iditem = '$cod', nome = '$nome', idsetor = '$idsetor' WHERE iditem = '$iditemold'";
		} elseif ($act == "sqlaltersetor") {
			if ($cod != "" && $nome != "")
				$sql = "UPDATE $mysql_setor_table SET idsetor = '$cod', nome = '$nome' WHERE idsetor = '$idsetorold'";
		} elseif ($act == "sqldeleteitem") {
				$sql = "DELETE FROM $mysql_item_table  WHERE iditem = '$iditem'";
		} elseif ($act == "sqldeletesetor") {
				$sql = "DELETE FROM $mysql_setor_table WHERE idsetor = '$idsetor'";
		}
		execsql($sql);
	?>
	<SCRIPT LANGUAGE="JavaScript">
		self.opener.reload('plano.php?idsetor=<?=$idsetor?>');
		window.close();
	</script>
	<?
	}
	?>
	<html>
	<head>
	<title>CDI</title>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<BODY  class=body>
	<link href="../../Intranet_Style.css" rel="stylesheet" type="text/css">
	<?
	if ($act == "novoitem") {
	?>
		<TABLE class=border cellSpacing=0 cellPadding=0 width="100%" align=center border=0>
			<TR> <form name="adicionar" method="post">
			<TD> 
				<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				<TR> 
				<TD  class="tdcabecalho" align=middle><B>Novo Item</B></TD>
				</TR>
			<tr>
			<td class=tdfundo align=center>
			  <table border="0" align="center" cellspacing="2" cellpadding="3" width="95%">
				<tr> 
				  <td align="right" class="tddetalhe1"><b>Cod Setor: </b></td>
				  <td colspan=3><?=SelectSetor($idsetor)?></td>
				</tr>
				<tr> 
				  <td align="right" class="tddetalhe1"><b>Cod: </b></td>
				  <td><input type=text name=cod size=8 value="<?=$cod?>"></td>
				  <td align="right" class="tddetalhe1"><b>Nome: </b></td>
				  <td><input type=text name=nome size=50 value="<?=$nome?>"></td>
				</tr>
				<tr height="40"><input type=hidden name=idsetor size=50 value="<?=$idsetor?>">
				  <td colspan="6" align=center><input name="salvar" type="image" src="../images/btsalvar.gif"></td>
				</tr>
			  </table>
			</td>
		  </tr>
		</table>
		<input type=hidden name=act value="sqlnovoitem" size=20>
		</form>	
<?	} elseif ($act == "novosetor") {
	?>
		<TABLE class=border cellSpacing=0 cellPadding=0 width="100%" align=center border=0>
			<TR> <form name="adicionar" method="post">
			<TD> 
				<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				<TR> 
				<TD  class="tdcabecalho" align=middle><B>Novo Setor</B></TD>
				</TR>
			<tr>
			<td class=tdfundo align=center>
			  <table border="0" align="center" cellspacing="2" cellpadding="3" width="95%">
				<tr> 
				  <td align="right" class="tddetalhe1"><b>Cod: </b></td>
				  <td><input type=text name=cod size=8 value="<?=$cod?>"></td>
				  <td align="right" class="tddetalhe1"><b>Nome: </b></td>
				  <td><input type=text name=nome size=50 value="<?=$nome?>"></td>
				</tr>
				<tr height="40">
				  <td colspan="6" align=center><input name="salvar" type="image" src="../images/btsalvar.gif"></td>
				</tr>
			  </table>
			</td>
		  </tr>
		</table>
		<input type=hidden name=act value="sqlnovosetor" size=20>
		</form>	
<?	} elseif ($act == "altersetor") {
		$row = mysql_fetch_row(execsql("select idsetor, nome from $mysql_setor_table a where idsetor = '$idsetor'"));

	?>
		<TABLE class=border cellSpacing=0 cellPadding=0 width="100%" align=center border=0>
			<TR> <form name="adicionar" method="post">
			<TD> 
				<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				<TR> 
				<TD  class="tdcabecalho" align=middle><B>Alterar Setor</B></TD>
				</TR>
			<tr>
			<td class=tdfundo align=center>
			  <table border="0" align="center" cellspacing="2" cellpadding="3" width="95%">
				<tr> 
				  <td align="right" class="tddetalhe1"><b>Cod: </b></td>
				  <td><input type=text name=cod size=8 value="<?=$row[0]?>"></td>
				  <td align="right" class="tddetalhe1"><b>Nome: </b></td>
				  <td><input type=text name=nome size=50 value="<?=$row[1]?>"></td>
				</tr>
				<tr height="40">
				  <td colspan="6" align=center><input name="salvar" type="image" src="../images/btsalvar.gif"></td>
				</tr>
			  </table>
			</td>
		  </tr>
		</table>
		<input type=hidden name=act value="sqlaltersetor" size=20>
		<input type=hidden name=idsetorold value="<?=$idsetor?>" size=20>
		</form>	
<?	} elseif ($act == "alteritem") {
		$row = mysql_fetch_row(execsql("select iditem, nome, idsetor from $mysql_item_table a where iditem = '$iditem'"));
		$idsetor = $row[2];
	?>
		<TABLE class=border cellSpacing=0 cellPadding=0 width="100%" align=center border=0>
			<TR> <form name="adicionar" method="post">
			<TD> 
				<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				<TR> 
				<TD  class="tdcabecalho" align=middle><B>Alterar Item</B></TD>
				</TR>
			<tr>
			<td class=tdfundo align=center>
			  <table border="0" align="center" cellspacing="2" cellpadding="3" width="95%">
				<tr> 
				  <td align="right" class="tddetalhe1"><b>Cod Setor: </b></td>
				  <td colspan=3><?=SelectSetor($idsetor)?></td>
				</tr>
				<tr> 
				  <td align="right" class="tddetalhe1"><b>Cod: </b></td>
				  <td><input type=text name=cod size=8 value="<?=$row[0]?>"></td>
				  <td align="right" class="tddetalhe1"><b>Nome: </b></td>
				  <td><input type=text name=nome size=50 value="<?=$row[1]?>"></td>
				</tr>
				<tr height="40">
				  <td colspan="6" align=center><input name="salvar" type="image" src="../images/btsalvar.gif"></td>
				</tr>
			  </table>
			</td>
		  </tr>
		</table>
		<input type=hidden name=act value="sqlalteritem" size=20>
		<input type=hidden name=iditem value="<?=$iditem?>" size=20>
		</form>	
<?	} elseif ($act == "deletesetor") {
		$row2 = mysql_num_rows(execsql("select a.iditem from $mysql_item_table a where a.idsetor ='$idsetor'"));
		if($row2 == 0) {

		$row = mysql_fetch_row(execsql("select idsetor, nome from $mysql_setor_table a where idsetor = '$idsetor'"));

	?>
		<TABLE class=border cellSpacing=0 cellPadding=0 width="100%" align=center border=0>
			<TR> <form name="adicionar" method="post">
			<TD> 
				<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				<TR> 
				<TD  class="tdcabecalho" align=middle><B>Deletar Setor</B></TD>
				</TR>
			<tr>
			<td class=tdfundo align=center>
			  <table border="0" align="center" cellspacing="2" cellpadding="3" width="95%">
				<tr> 
				  <td align="right" class="tddetalhe1"><b>Cod: </b></td>
				  <td><?=$row[0]?></td>
				  <td align="right" class="tddetalhe1"><b>Nome: </b></td>
				  <td><?=$row[1]?></td>
				</tr>
				<tr height="40">
				  <td colspan="6" align=center><input name="salvar" type="image" src="../images/btdeletar.gif"></td>
				</tr>
			  </table>
			</td>
		  </tr>
		</table>
		<input type=hidden name=act value="sqldeletesetor" size=20>
		<input type=hidden name=idsetor value="<?=$idsetor?>" size=20>
		</form>	
<?
		}	else {
			erro("Delete todos os Itens do Setor");
		}
	
	
	} elseif ($act == "deleteitem") {
		$row = mysql_fetch_row(execsql("select a.iditem, a.nome, b.nome from $mysql_item_table a, $mysql_setor_table b where a.idsetor = b.idsetor and a.iditem = '$iditem'"));
	?>
		<TABLE class=border cellSpacing=0 cellPadding=0 width="100%" align=center border=0>
			<TR> <form name="adicionar" method="post">
			<TD> 
				<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				<TR> 
				<TD  class="tdcabecalho" align=middle><B>Deletar Item</B></TD>
				</TR>
			<tr>
			<td class=tdfundo align=center>
			  <table border="0" align="center" cellspacing="2" cellpadding="3" width="95%">
				<tr> 
				  <td align="right" class="tddetalhe1"><b>Setor: </b></td>
				  <td colspan=3><?=$row[2]?></td>
				</tr>
				<tr> 
				  <td align="right" class="tddetalhe1"><b>Cod: </b></td>
				  <td><?=$row[0]?></td>
				  <td align="right" class="tddetalhe1"><b>Nome: </b></td>
				  <td><?=$row[1]?></td>
				</tr>
				<tr height="40">
				  <td colspan="6" align=center><input name="salvar" type="image" src="../images/btdeletar.gif"></td>
				</tr>
			  </table>
			</td>
		  </tr>
		</table>
		<input type=hidden name=act value="sqldeletaritem" size=20>
		<input type=hidden name=iditem value="<?=$iditem?>" size=20>
		</form>	
<?	}
	exit();

}

require_once "cabecalhocdi.php";
?>
<script language=javascript>
function small_window(myurl,tela) {
	var newWindow;
	var props = 'scrollBars=yes,resizable=yes,toolbar=no,menubar=no,location=no,directories=no,width=550,height=300';
	newWindow = window.open(myurl, tela, props);
}
	function reload(url) {
		location = url;
	}
</script>
<center><b>Administração -> Plano de Arquivo</b>
<bR><br>

<TABLE class=border cellSpacing=0 cellPadding=0 width="80%" align=center border=0>
		<TR> 
		<TD> 
		<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
			<TR> 
			<TD class="tdcabecalho" align=middle><B>Plano de Arquivo</B></TD>
			</TR><form method="post" action="documentos.php?linhas='.$linhas.'">
			 <tr><td class="tddetalhe1" align="right">
				Filtrar: <input type=text name=filtrar size="40"></input> <input type=submit name=submit value="Filtrar"></input><br>
			</td></tr></form>
			<tr><td class=tdfundo align=center>


			<table width="500" align="center"  class="tdlinha2" cellSpacing=1 cellPadding=3>
			<tr>
			  <td align="center" width="10" class="tdsubcabecalho2"></td>
			  <td align="center" width="60" class="tdsubcabecalho2">Cód</td>
			  <td align="center" width="380" class="tdsubcabecalho2">Descrição</td>
			  <td align="center" width="50" class="tdsubcabecalho2"></td>
			</tr>

			<?
			$result = execsql("select idsetor, nome from $mysql_setor_table a order by idsetor");
			while($row = mysql_fetch_row($result)){
			?>
			<tr>
			  <td align="center" class="tddetalhe1"><a href='?idsetor=<?echo ($idsetor==$row[0]?"":$row[0])?>'><img src="../images/<?echo ($idsetor==$row[0]?"menos.png":"mais.png")?>" border=0></a></td>
			  <td align="center" class="tddetalhe1"><a href='?idsetor=<?echo ($idsetor==$row[0]?"":$row[0])?>'><?=number_format($row[0],0,'','.')?></a></td>
			  <td align="left" class="tddetalhe1"><a href='?idsetor=<?echo ($idsetor==$row[0]?"":$row[0])?>'><?=$row[1]?></a></td>
			  <td align="center" class="tddetalhe1"><a href="javascript:small_window('?act=altersetor&idsetor=<?=$row[0]?>','alters')"><img src="../images/edit2.gif" border="0"></a> <a href="javascript:small_window('?act=deletesetor&idsetor=<?=$row[0]?>','deletes')"><img src="images/deletar.gif" border="0"></a></td>
			</tr>
			<?
				if ($idsetor == $row[0]) {
					$result2 = execsql("select iditem, nome from $mysql_item_table a where idsetor = '$row[0]' order by iditem");
					while($row2 = mysql_fetch_row($result2)){
						?>
						<tr>
						  <td align="center" class="tdfundo"></td>
						  <td align="center" class="tdfundo"><?=number_format($row2[0],0,'','.')?></td>
						  <td align="left" class="tdfundo"><?=$row2[1]?></td>
						  <td align="center" class="tdfundo"><a href="javascript:small_window('?act=alteritem&iditem=<?=$row2[0]?>','alteri')"><img src="../images/edit2.gif" border="0"></a> <a href="javascript:small_window('?act=deleteitem&iditem=<?=$row2[0]?>','deletei')"><img src="images/deletar.gif" border="0"></a></td>
						</tr>
						<?
					}
						?>
						<tr>
						  <td align="center" class="tdfundo" colspan="4"><a href="javascript:small_window('?act=novoitem&idsetor=<?=$row[0]?>','item')">Adicionar Item</a></td>
						</tr>
						<?
				}

			}
			?>
			<tr>
			  <td align="center" class="tddetalhe1" colspan="4"><a href="javascript:small_window('?act=novosetor','setor')">Adicionar Setor</a></td>
			</tr>
			</table>
<br>
</td></tr>
			 <tr><td class="tddetalhe1" align="center"></td></tr></table>
	</td>
	</tr>
</table>

<?
include "rodape.php";
?>