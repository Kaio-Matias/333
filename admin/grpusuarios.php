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
			<TR><TD colspan=2 class=info align=middle><B>Grupo/Usuários</B></TD></TR>
			<tr><td colspan=2 class=cat><br>Grupos de Usuários / Usuários<br><br></td></tr>';

if (isset($cod_grupo)) {

if (isset($usuarios)) {
		$usuarios = explode("\"",$usuarios);
		execsql("delete from $mysql_usrgrpusuarios_table where idgrupousuario = '$cod_grupo'");

	for($i = 0; $i < sizeof($usuarios); $i++) {
		$user2 = substr($usuarios[$i],0,strpos($usuarios[$i], " ("));
		$sql = "insert into $mysql_usrgrpusuarios_table values('".getidnome($user2)."','$cod_grupo')";
		execsql($sql);
	}
			echo "<script Language=\"Javascript\">
			    location=\"index.php?t=grpusr\";
			</script>";
}

	echo "<form action=index.php?t=grpusr&cod_grupo=$cod_grupo name=alteracao method=post>";
	$sql = "select a.idgrupousuario, a.descricao from $mysql_grpusuarios_table a where a.idgrupousuario = $cod_grupo";
	$result = execsql($sql);
	$row = mysql_fetch_row($result);
	echo "<tr><td class=back><center><b>$row[1]</b>";
	echo "<br><br><B>Usuários:</b><br>";
	echo '<select size=10 name="parentList2[]" style="width: 550px;" multiple>';
	usuariosgrp($cod_grupo);
	echo'</select><br><br>
	<input type=button value="Adicionar Usuários" onclick = "javascript:small_window2(\'menu2.php\');"> <input type=button value="Deletar" onclick = "javascript:deleteSelectedItemsFromList2(elements[\'parentList2[]\']);">
	<input size=80 type=hidden name=usuarios>';
	echo "<bR><br><br><input type=submit name=atualizar value=\"Salvar\" onmouseover=\"javascript:selectBotao2();\">";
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
	global $mysql_grpusuarios_table, $mysql_usrgrpusuarios_table;
	$i = 1;

	$sql = "select idgrupousuario, descricao from $mysql_grpusuarios_table order by descricao";
	$result = execsql($sql);
	$num_row = mysql_num_rows($result);
		while($row = mysql_fetch_row($result)){
			$i++;
			if ($i%2 == 0) echo "<tr>";
			echo "<td class=back>\n";
			echo "<b><a href=?t=grpusr&cod_grupo=$row[0]>$row[1]</a></b><br>\n";
			$sql3 = "select id from $mysql_usrgrpusuarios_table where idgrupousuario = '$row[0]'";
				$result3 = execsql($sql3);
				$num_rows3 = mysql_num_rows($result3);
			echo "Num. usuários: $num_rows3</td>";
			if (($i%2 == 1) and ($i != $num_row+1)) echo "</tr>\n";
		}

}

function usuariosgrp($cod_grupo,$i = 0) {
	global $mysql_usrgrpusuarios_table, $mysql_users_table;
	$sql = "select a.id, b.nome, b.email from $mysql_usrgrpusuarios_table a, $mysql_users_table b where a.id = b.id and a.idgrupousuario = '$cod_grupo' order by b.nome asc";
	$result = execsql($sql);
		while($row = mysql_fetch_row($result)){
			echo "<option value=\"$row[0]\"> $row[1] ($row[2])";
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