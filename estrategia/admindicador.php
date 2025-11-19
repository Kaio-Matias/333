<?
require_once "../common/config.php";
require_once "../common/common.php";
require_once "../common/config.estrategia.php";
require_once "../common/common.estrategia.php";
require_once "../common/config.gerotina.php";
require_once "../common/config.projetos.php";
require_once "../common/common.projetos.php";
require_once "../common/config.novogerotina.php";
require_once "../common/common.novogerotina.php";

$transacao = "MEINDEX";
require "../common/login.php";
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0//EN" "http://www.w3.org/TR/REC-html40/strict.dtd">
<html>
<head>
<meta name="author" content="Saulo Cavalcante">
<title>Mapa da Estratégia</title>
<link href="../Intranet_Style.css" rel="stylesheet" type="text/css"><center>

<SCRIPT>
function checking(id,ii)
{

	if (adicionar.idindicador['i' + id].checked == true) {

	} else {
		adicionar.idindicador['i' + id].checked = true;
		for (var i=0;i<adicionar.size.value;i++) {
			adicionar.elements['ugb' + i].checked = false;
		}
		adicionar.elements['ugb' + ii].checked = true;
	}
}

function checkout() {
	for (var i=0;i<adicionar.size.value;i++) {
		adicionar.elements['ugb' + i].checked = false;
	}
}
function small_window(myurl,tela) {
	var newWindow;
	var top = screen.availHeight/2 - 500/2;
	var left = screen.availWidth/2 - 720/2;
	var props = 'scrollBars=yes,resizable=yes,toolbar=no,menubar=no,location=no,directories=no,width=740,height=500,top='+top+',left='+left;
	newWindow = window.open(myurl, tela, props);
}
</SCRIPT> 
<?
if ($act) {
	if ($act == "sqlnovo") {
		if ($tipo == "indicador") {
			execsql("INSERT INTO $mysql_indicador_table VALUES ('$idvisao','$idobjetivo','','$nome','$tipo','')");
			$row = mysql_fetch_array(execsql("select idindicador from $mysql_indicador_table order by idindicador desc limit 1"));

			foreach ($$idindicador as $valor) {
				execsql("INSERT INTO $mysql_indicadorref_table VALUES ('$row[0]','$idindicador','$valor')");
			}
			foreach ($mesano as $ano => $nano) {
				foreach ($nano as $mes => $nmes) {
					if ($nmes != "")
					execsql("INSERT INTO $mysql_indicadormeta_table VALUES ('$mes','$ano','$row[0]','".valortobanco($nmes)."')");
				}
			}

		} else {
			execsql("INSERT INTO $mysql_indicador_table VALUES ('$idvisao','$idobjetivo','','$nome','$tipo','')");
			$row = mysql_fetch_array(execsql("select idindicador from $mysql_indicador_table order by idindicador desc limit 1"));

		}
		?>
		<script language="JavaScript">
			self.opener.reload("<?=$idvisao?>");
			window.close();
		</script>
		<?
	}
	if ($act == "novo") {
		if (isset($avancar_x) && isset($nome) && $nome != "") {
			if ($tipo == "projeto") {
?>
			<table width="650" border="0" cellpadding="2" cellspacing="0">
			  <tr><form name="adicionar" method="post" action="">
				<td align="center" class="tdcabecalho"><b>Adicionar Indicador - Projeto</b></td>
			  </tr>
			  <tr>
				<td align="center" bgcolor="#F5F5F5">
				  <table border="0" align="center" width="100%">
					<tr> 
					  <td width="150" align="right" class="tdsubcabecalho1"><b>Nome: </b></td>
					  <td colspan="3" align="left"><?=$nome?></td>
					</tr>
<?
				$result = execsql("select idprojeto, nome from $mysql_projetos_table where nome like '%$nomepro%'");
				if (mysql_num_rows($result) == 0) {
					unset($nomepro);
					$erro = "Nenhum Projeto encontrado!";
				}


				if(isset($nomepro)) {
					$descprojetos = "";
					$result = execsql("select idprojeto, nome from $mysql_projetos_table where nome like '%$nomepro%'");
					while($row = mysql_fetch_array($result)){
						if ($descprojetos == "") 
							$descprojetos .= "<input id=$row[0] type=radio name=idprojeto value='$row[0]' checked><label for='$row[0]'>".$row[1]."</label><br>";
						else
							$descprojetos .= "<input id=$row[0] type=radio name=idprojeto value='$row[0]'><label for='$row[0]'>".$row[1]."</label><br>";
					}

?>
					<tr> 
					  <td align="right" class="tdsubcabecalho1"><b>Projeto: </b></td>
					  <td colspan="3" align="left"><?=$descprojetos?></td>
					</tr>
					<tr height="22">
					  <td colspan="4"><br>
						<table border="0" align="center" width="100%">
						<tr><td align="left" width="33%"><a href="admindicador.php?tipo=<?=$tipo?>&act=novo&avancar_x=x&nome=<?=$nome?>&idvisao=<?=$idvisao?>&idobjetivo=<?=$idobjetivo?>"><img src="../images/btvoltar.gif" border="0"></a></td><td align="center" width="33%"><input name="salvar" type="image" src="../images/btsalvar.gif"></td><td align="right" width="33%"></td></tr>
						</table>
					  </td>
					</tr><input type=hidden name=act value="sqlnovo" size=20>
<?
				} else {
?>
					<tr> 
					  <td align="right" class="tdsubcabecalho1"><b>Nome do Projeto: </b></td>
					  <td colspan="3" align="left"><input type=text name=nomepro size=40 value="<?=$nomepro?>"></td>
					</tr>
					<tr height="22">
					  <td colspan="4"><font color="red"><?=$erro?></font><br>
						<table border="0" align="center" width="100%">
						<tr><td align="left" width="33%"><a href="admindicador.php?tipo=<?=$tipo?>&act=novo&idvisao=<?=$idvisao?>&idobjetivo=<?=$idobjetivo?>"><img src="../images/btvoltar.gif" border="0"></a></td><td align="center" width="33%"></td><td align="right" width="33%"><input name="avancar" type="image" src="../images/btavancar.gif"></td></tr>
						</table>
					  </td>
					</tr>
<?
				}
?>
				  </table>
				</td><input type=hidden name=tipo value="<?=$tipo?>" size=20><input type=hidden name=nome value="<?=$nome?>" size=20><input type=hidden name=idvisao value="<?=$idvisao?>" size=20><input type=hidden name=idobjetivo value="<?=$idobjetivo?>" size=20>
			  </tr></form>	
			</table>
<?
			} else {
?>
			<table width="650" border="0" cellpadding="2" cellspacing="0">
			  <tr><form name="adicionar" method="post" action="">
				<td align="center" class="tdcabecalho"><b>Adicionar Indicador - Indicador do Gerenciamento da Rotina</b></td>
			  </tr>
			  <tr>
				<td align="center" bgcolor="#F5F5F5">
				  <table border="0" align="center" width="100%">
					<tr> 
					  <td width="150" align="right" class="tdsubcabecalho1"><b>Nome: </b></td>
					  <td colspan="3" align="left"><?=$nome?></td>
					</tr>
<?
				$result = execsql("select idindicador, nome from $mysql_indicadores_table where nome like '%$nomeind%' order by nome");
				if (mysql_num_rows($result) == 0) {
					unset($nomeind);
					$erro = "Nenhum indicador encontrado!";
				}

				if(isset($nomeind)) {
					$descprojetos = ""; $i = 0;
					while($row = mysql_fetch_array($result)){
						if ($descprojetos == "") 
							$descprojetos .= "<input id=i$row[0] type=radio name=idindicador value='$row[0]' checked onclick='javascript:checkout();'><label for='i$row[0]'>".$row[1]."</label><br>\n";
						else
							$descprojetos .= "<input id=i$row[0] type=radio name=idindicador value='$row[0]' onclick='javascript:checkout();'><label for='i$row[0]'>".$row[1]."</label><br>\n";

							$result2 = execsql("select a.idugb, b.nome, a.idestrutura from $mysql_estugb_table a, $mysql_ugb_table b where a.idindicador = '$row[0]' and a.idugb = b.idugb and b.virtual != '1' order by nome");
							while($row2 = mysql_fetch_array($result2)){
								$descprojetos .= " &nbsp; &nbsp; <input id='ugb$i' type=checkbox name='$row[0][$row2[0]]' value='$row2[0]' onclick='javascript:checking(\"$row[0]\",\"$i\");'><label for='ugb$i'>".$row2[1]."</label>
								<a href=\"javascript:small_window('../novogerotina/descricaoindicador.php?est=$row2[2]','desc');\"><img src=\"img/descricao.gif\" alt=\"Descrição\" border=\"0\"></a>
								<a href=\"javascript:small_window('../novogerotina/modelo/estrutura.php?idestrutura=$row2[2]&idugb=$row[0]','grafico');\"><img src=\"img/graficos.gif\" alt=\"Gráficos\" border=\"0\"></a>	
								<br>\n";
								$i++;
							}
					}
?>
					<tr> 
					  <td align="right" class="tdsubcabecalho1"><b>Indicadores: </b></td>
					  <td colspan="3" align="left"><?=$descprojetos?></td>
					</tr>
					<tr> 
					  <td align="right" class="tdsubcabecalho1"><b>Metas: </b></td>
					  <td colspan="3" align="center">
					<?
					$result = execsql("select mes, ano from $mysql_metama_table where mostar = '1'  group by mes, ano order by mes ,ano");
					while($row = mysql_fetch_row($result)){
						$meses[$row[0]] = $row[0];
						$anos[$row[1]] = $row[1];
					}
					echo "<table><td align=\"center\"></td>";
					 foreach ($anos as $ano) {
						 echo "<td align=\"center\" class=\"tdsubcabecalho1\">$ano</td>";
					  }
					 foreach ($meses as $mes) {
						 echo "<tr class=\"tddetalhe1\"><td align=\"center\" class=\"tdsubcabecalho1\"><b>".mesreferencia($mes)."</b></td>";
						 foreach ($anos as $ano) {
							 echo "<td align=\"center\"><input type=text name='mesano[$ano][$mes]' value='' style=\"text-align: right;\" size=\"15\"></td>";
						  }
						  echo "</tr>";
					  }
					  echo "</table>";

					?>
					</td>
					</tr>
					<tr height="22">
					  <td colspan="4"><br>
						<table border="0" align="center" width="100%"><tr><td align="left" width="33%"><a href="admindicador.php?tipo=<?=$tipo?>&act=novo&avancar_x=x&nome=<?=$nome?>&idvisao=<?=$idvisao?>&idobjetivo=<?=$idobjetivo?>"><img src="../images/btvoltar.gif" border="0"></a></td><td align="center" width="33%"><input name="salvar" type="image" src="../images/btsalvar.gif"></td><td align="right" width="33%"></td></tr></table>
					  </td>
					</tr><input type=hidden name=act value="sqlnovo"><input type=hidden name=size value="<?=$i?>">
<?
				} else {
?>
					<tr> 
					  <td align="right" class="tdsubcabecalho1"><b>Nome do Indicador: </b></td>
					  <td colspan="3" align="left"><input type=text name=nomeind size=40 value="<?=$nomeind?>"></td>
					</tr>
					<tr height="22">
					  <td colspan="4"><font color="red"><?=$erro?></font><br>
						<table border="0" align="center" width="100%">
						<tr><td align="left" width="33%"><a href="admindicador.php?tipo=<?=$tipo?>&act=novo&idvisao=<?=$idvisao?>&idobjetivo=<?=$idobjetivo?>"><img src="../images/btvoltar.gif" border="0"></a></td><td align="center" width="33%"></td><td align="right" width="33%"><input name="avancar" type="image" src="../images/btavancar.gif"></td></tr>
						</table>
					  </td>
					</tr>
<?
				}
?>
				  </table>
				</td><input type=hidden name=tipo value="<?=$tipo?>" size=20><input type=hidden name=nome value="<?=$nome?>" size=20><input type=hidden name=idvisao value="<?=$idvisao?>" size=20><input type=hidden name=idobjetivo value="<?=$idobjetivo?>" size=20>
			  </tr></form>	
			</table>
<?
			}
		} else {
?>
		<table width="650" border="0" cellpadding="2" cellspacing="0">
		  <tr><form name="adicionar" method="post" action="">
			<td align="center" class="tdcabecalho"><b>Adicionar Indicador</b></td>
		  </tr>
		  <tr>
			<td align="center" bgcolor="#F5F5F5">
			  <table border="0" align="center" width="100%">
				<tr> 
				  <td width="200" align="right" class="tdsubcabecalho1"><b>Qual o tipo do Indicador? </b></td>
				  <td colspan="3" align="left">
				  <input id=pr type=radio name=tipo value="projeto" <? if ($tipo == "projeto") echo "checked";?>><label for=pr>Projeto</label><br>
				  <input id=gr type=radio name=tipo value="indicador" <? if ($tipo == "indicador") echo "checked";?>><label for=gr>Indicador do Gerenciamento da Rotina</label>
				  </td>
				</tr>
				<tr> 
				  <td align="right" class="tdsubcabecalho1"><b>Nome: </b></td>
				  <td colspan="3" align="left"><input type=text name=nome size=50 value="<?=$nome?>"></td>
				</tr>
				<tr height="22">
				  <td colspan="4"><br>
					<table border="0" align="center" width="100%">
					<tr><td align="left" width="33%"><a href="javascript:window.close();"><img src="../images/btvoltar.gif" border="0"></a></td><td align="center" width="33%"></td><td align="right" width="33%"><input name="avancar" type="image" src="../images/btavancar.gif"></td></tr>
					</table>
				  </td>
				</tr>
			  </table>
			</td><input type=hidden name=act value="novo" size=20>
		  </tr></form>	
		</table>
	<?
		}
	} 
}
?>