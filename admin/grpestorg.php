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
			<TR><TD colspan=2 class=info align=middle><B>Grupo Usuário/Estrutura Organizacional</B></TD></TR>
			<tr><td colspan=2 class=cat><br>Grupo Usuário/Estrutura Organizacional<br><br></td></tr>';

if (isset($idgrupousuario)) {

if (isset($usuarios)) {
		$usuarios = explode("\"",$usuarios);
		execsql("delete from $mysql_grpestrutorg_table where idgrupousuario = '$idgrupousuario' and idestrutorg = '$idestrutorg'");
	for($i = 0; $i < sizeof($usuarios); $i++) {
		if ($usuarios[$i] != '') {
		$sql = "insert into $mysql_grpestrutorg_table values('$idgrupousuario','$idestrutorg','".$usuarios[$i]."')";
		execsql($sql);
		}
	}
			echo "<script Language=\"Javascript\">
			    location=\"index.php?t=grpestorg\";
			</script>";
}

	echo "<form action=index.php?t=grpestorg&idgrupousuario=$idgrupousuario&idestrutorg=$idestrutorg name=alteracao method=post>";
	echo "<tr><td class=back><center><b>$row[0]</b>";
	echo "<br><br><B>Valores:</b><br>";
	echo '<select size=10 name="parentList2[]" style="width: 550px;" multiple>';

	$sql = "select valor from $mysql_grpestrutorg_table where idgrupousuario = '$idgrupousuario' and idestrutorg = '$idestrutorg'";
	$result = execsql($sql);
	while($row = mysql_fetch_row($result)){
			echo "<option value=\"$row[0]\"> $row[0]";
		}
		
echo'</select><br><br>
	<input type=button value="Adicionar Valores" onclick = "javascript:small_window2(\'menu3.php?idestrutorg='.$idestrutorg.'\');"> <input type=button value="Deletar" onclick = "javascript:deleteSelectedItemsFromList2(elements[\'parentList2[]\']);">
	<input size=80 type=hidden name=usuarios>';
	echo "<bR><br><br><input type=submit name=atualizar value=\"Salvar\" onclick=\"javascript:selectBotao2();\">";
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
	global $mysql_grpusuarios_table, $mysql_grpestrutorg_table, $mysql_estrutorg_table;
	$i = 1;

	$sql = "select idgrupousuario, descricao, cod_aplicacao from $mysql_grpusuarios_table order by descricao";
	$result = execsql($sql);
	$num_row = mysql_num_rows($result);
	while($row = mysql_fetch_row($result)){
		$i++;
		if ($i%2 == 0) echo "<tr>";
		echo "<td class=back>\n";
		echo "<b>$row[1]</b><br>\n";
		$sql2 = "select idestrutorg, descricao from $mysql_estrutorg_table where cod_aplicacao = '$row[2]' order by descricao";
		$result2 = execsql($sql2);
		while($row2 = mysql_fetch_row($result2)){
			echo "<a href=?t=grpestorg&idgrupousuario=$row[0]&idestrutorg=$row2[0]><b>$row2[1]</b></a>: ";
			$sql3 = "select valor from $mysql_grpestrutorg_table where idestrutorg = '$row2[0]' and idgrupousuario = '$row[0]'";
			$result3 = execsql($sql3);
			$num_rows3 = mysql_num_rows($result3);
			echo "$num_rows3<br>";
		}
		echo "</td>";
		if (($i%2 == 1) and ($i != $num_row+1)) echo "</tr>\n";
	}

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