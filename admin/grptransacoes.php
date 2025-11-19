<?php

/**************************************************************************************************
**	file:	gcriar.php
**
**
***************************************************************************************************
	**
	**	author: Saulo Felipe
	**	date:	16/05/02
	***********************************************************************************************/

require_once "../common/config.php";
require_once "../common/common.php";
require_once "../common/style.php";
javascript();
echo '
<TABLE class=border cellSpacing=0 cellPadding=0 width="100%" align=center border=0>
	<TR> 
	<TD> 
		<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
			<TR><TD colspan=2 class=info align=middle><B>Grupo/Transações</B></TD></TR>
			<tr><td colspan=2 class=cat><br>Grupos de Usuários / Transações<br><br></td></tr>';

if (isset($cod_grupo)) {

if (isset($autorizacoes)) {
		$autorizacoes = explode("\"",$autorizacoes);
		$usuarios = explode("\"",$usuarios);
echo "<tr><td class=back><pre>";

		execsql("delete from $mysql_ugrupos_table where cod_grupo = $cod_grupo");
		execsql("delete from $mysql_autgrupo_table where cod_grupo = '".$cod_grupo."'");	
	for($i = 0; $i <= sizeof($autorizacoes); $i++) {
		if ($autorizacoes[$i] != NULL) {
		$sql = "insert into $mysql_autgrupo_table values('".getautorizacaonome($autorizacoes[$i])."','$cod_grupo')";
		execsql($sql);
	}}

	for($i = 0; $i < sizeof($usuarios); $i++) {
		$user = substr($usuarios[$i],0,strpos($usuarios[$i], " ("));
		$sql = "insert into $mysql_ugrupos_table values('".getidnome($user)."','$cod_grupo')";
		execsql($sql);
	}

	echo "</pre></td></tr>";
}


	echo "<form action=index.php?t=grptran&cod_grupo=$cod_grupo name=alteracao method=post>";
	$sql = "select a.cod_grupo, a.dsc_grupo, b.descricao, a.cod_aplicacao from $mysql_grupos_table a, $mysql_aplicacoes_table b where a.cod_aplicacao = b.cod_aplicacao  and a.cod_grupo = '$cod_grupo'";
	$result = execsql($sql);
	$row = mysql_fetch_row($result);
	echo "<tr><td class=back><center><b>$row[2] - $row[1] ($row[0])</b><br><br><B>Transações:</b><br>";
	echo '<select size=10 name="parentList[]" style="width: 550px;" multiple>';
	transacoesgrp($cod_grupo);
	echo'</select><br><br>
	<input type=button value="Adicionar Transações" onclick = "javascript:small_window(\'menu.php?aplicacao='.$row[3].'\');"> <input type=button value="Deletar" onclick = "javascript:deleteSelectedItemsFromList(elements[\'parentList[]\']);">
	<input size=80 type=hidden name=autorizacoes>';
	echo "<br><br><B>Usuários:</b><br>";
	echo '<select size=10 name="parentList2[]" style="width: 550px;" multiple>';
	usuariosgrp($cod_grupo);
	echo'</select><br><br>
	<input type=button value="Adicionar Usuários" onclick = "javascript:small_window2(\'menu2.php\');"> <input type=button value="Deletar" onclick = "javascript:deleteSelectedItemsFromList2(elements[\'parentList2[]\']);">
	<input size=80 type=hidden name=usuarios>';
	echo "<bR><br><br><input type=submit name=atualizar value=\"Salvar\" onmouseover=\"javascript:selectBotao();selectBotao2();\">";
	echo "</form>";
	echo "</td></tr>";
} else {
listgrptransacoes();
}
echo '
		</table>
	</td>
	</tr>
</table>';


function listgrptransacoes()
{
	global $mysql_autgrupo_table, $mysql_grupos_table, $mysql_aplicacoes_table, $mysql_ugrupos_table;
	$i = 1;

	$sql = "select b.cod_grupo, b.dsc_grupo, c.descricao from $mysql_grupos_table b, $mysql_aplicacoes_table c where b.cod_aplicacao = c.cod_aplicacao order by c.cod_aplicacao";
	$result = execsql($sql);
	$num_row = mysql_num_rows($result);
		while($row = mysql_fetch_row($result)){
			$i++;
			if ($i%2 == 0) echo "<tr>";
			echo "<td class=back>\n";
			echo "<b><a href=?t=grptran&cod_grupo=$row[0]>$row[2] - $row[1] ($row[0])</a></b><br>\n";
			$sql2 = "select cod_autorizacao from $mysql_autgrupo_table where cod_grupo = '$row[0]' order by cod_grupo asc";
				$result2 = execsql($sql2);
				$num_rows = mysql_num_rows($result2);
			echo "Num. transações: $num_rows<br>";
			$sql3 = "select id from $mysql_ugrupos_table where cod_grupo = '$row[0]' order by id asc";
				$result3 = execsql($sql3);
				$num_rows3 = mysql_num_rows($result3);
			echo "Num. usuários: $num_rows3</td>";
			if (($i%2 == 1) and ($i != $num_row+1)) echo "</tr>\n";
		}

}

function transacoesgrp($cod_grupo) {
	global $mysql_autgrupo_table, $mysql_autorizacoes_table;
	$sql = "select a.cod_autorizacao, b.descricao from $mysql_autgrupo_table a, $mysql_autorizacoes_table b where a.cod_autorizacao = b.cod_autorizacao and cod_grupo = '$cod_grupo' order by descricao asc";
	$result = execsql($sql);
		while($row = mysql_fetch_row($result)){
			echo "<option value=\"$row[0]\"> $row[1]";
	}
}

function usuariosgrp($cod_grupo,$i = 0) {
	global $mysql_ugrupos_table, $mysql_users_table;
	$sql = "select a.id, b.nome, b.email from $mysql_ugrupos_table a, $mysql_users_table b where a.id = b.id and a.cod_grupo = '$cod_grupo' order by b.nome asc";
	$result = execsql($sql);
		while($row = mysql_fetch_row($result)){
			echo "<option value=\"$row[0]\"> $row[1] ($row[2])";
		}		
}

function getautorizacaonome($descricao) {
	global $mysql_autorizacoes_table;
	$sql = "select cod_autorizacao from $mysql_autorizacoes_table where descricao = '$descricao'";
	$result = execsql($sql);
	$row = mysql_fetch_row($result);
	return $row[0];
}

function getidnome($nome) {
	global $mysql_users_table;
	$sql = "select id from $mysql_users_table where nome = '$nome'";
	$result = execsql($sql);
	$row = mysql_fetch_row($result);
	return $row[0];
}

function javascript() {
?>
<SCRIPT LANGUAGE="JavaScript">
function small_window(myurl) {
var newWindow;
var props = 'scrollBars=yes,resizable=yes,toolbar=no,menubar=no,location=no,directories=no,width=600,height=500';
newWindow = window.open(myurl, "Add_from_Src_to_Dest", props);
}
function addToParentList(sourceList) {
destinationList = window.document.forms[0].elements['parentList[]'];
for(var count = destinationList.options.length - 1; count >= 0; count--) {
destinationList.options[count] = null;
}
for(var i = 0; i < sourceList.options.length; i++) {
if (sourceList.options[i] != null)
destinationList.options[i] = new Option(sourceList.options[i].text, sourceList.options[i].value );
   }
}

function selectList(sourceList) {
sourceList = window.document.forms[0].elements['parentList[]'];
for(var i = 0; i < sourceList.options.length; i++) {
if (sourceList.options[i] != null)
sourceList.options[i].selected = true;
}
return true;
}

function selectBotao() {
var teste = '';
var srcList = window.document.forms[0].elements['parentList[]'];
for(var i = 0; i < srcList.options.length; i++) { 
if (srcList.options[i] != null)
	teste = teste + srcList.options[i].text + "\"";
   }
if (teste != '')
	window.document.forms[0].autorizacoes.value = teste;
}


function deleteSelectedItemsFromList(sourceList) {
var maxCnt = sourceList.options.length;
for(var i = maxCnt - 1; i >= 0; i--) {
if ((sourceList.options[i] != null) && (sourceList.options[i].selected == true)) {
sourceList.options[i] = null;
      }
   }
}
</script>

<SCRIPT LANGUAGE="JavaScript">
function small_window2(myurl) {
var newWindow;
var props = 'scrollBars=yes,resizable=yes,toolbar=no,menubar=no,location=no,directories=no,width=600,height=500';
newWindow = window.open(myurl, "Add_from_Src_to_Dest", props);
}
function addToParentList2(sourceList) {
destinationList = window.document.forms[0].elements['parentList2[]'];
for(var count = destinationList.options.length - 1; count >= 0; count--) {
destinationList.options[count] = null;
}
for(var i = 0; i < sourceList.options.length; i++) {
if (sourceList.options[i] != null)
destinationList.options[i] = new Option(sourceList.options[i].text, sourceList.options[i].value );
   }
}

function selectList2(sourceList) {
sourceList = window.document.forms[0].elements['parentList2[]'];
for(var i = 0; i < sourceList.options.length; i++) {
if (sourceList.options[i] != null)
sourceList.options[i].selected = true;
}
return true;
}

function selectBotao2() {
var teste = '';
var srcList = window.document.forms[0].elements['parentList2[]'];
for(var i = 0; i < srcList.options.length; i++) { 
if (srcList.options[i] != null)
	teste = teste + srcList.options[i].text + "\"";
   }
if (teste != '')
	window.document.forms[0].usuarios.value = teste;
}


function deleteSelectedItemsFromList2(sourceList) {
var maxCnt = sourceList.options.length;
for(var i = maxCnt - 1; i >= 0; i--) {
if ((sourceList.options[i] != null) && (sourceList.options[i].selected == true)) {
sourceList.options[i] = null;
      }
   }
}
</script>

<?
}
?>