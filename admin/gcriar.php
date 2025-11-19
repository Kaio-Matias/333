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

if(isset($submit)){

	$sql = "insert into $mysql_grupos_table values(NULL, '$cod_tg', '$dsc_grupo')";

	execsql($sql);


}
if($t == 'delete'){
	$sql = "delete from $mysql_grupos_table where cod_grupo=$cod_grupo";
	execsql($sql);
	
	$header = $HTTP_REFERER;
	header("Location: $header");

}

if($m == 'atualizar'){
$num_cats = getNumGrupos();
for($i=0; $i<$num_cats; $i++){
	$dsc_grupo = "dsc_grupo" . $i;
	$cod_tg = "cod_tg" . $i;
	$cod_grupo = "cod_grupo" . $i;

	$sql = "update $mysql_grupos_table set dsc_grupo='".$$dsc_grupo."', cod_aplicacao='".$$cod_tg."' where cod_grupo='". $$cod_grupo . "'";
	execsql($sql);
}


}


echo '
	<form action=index.php?t=gcriar method=post>

	<TABLE class=border cellSpacing=0 cellPadding=0 width="100%" align=center border=0>
			<TR> 
			<TD> 
			<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				<TR> 
				<TD class=info align=middle><B>Grupos de Usuários</B></TD>
				</TR>
				
				<tr><td class=cat><br>
					Os grupos devem ser cadastrados de acordo com a aplicação existente.
					<br><br>
				</td></tr>
';
				$num_rows = listtGrupos();

echo '				</tr></td>

			 <tr><td class=back2>
				Novo Grupo: <input type=text name="dsc_grupo"></input>
 			    Aplicação: <select name="cod_tg">';
			createTipoGrupoMenu();
echo '</select><br>
				<input type=submit name=submit value="Novo Grupo"></input>

			</td></tr>
		</table>



			</td>
			</tr>
		</table>
';



function listtGrupos()
{

	global $mysql_grupos_table;

	$sql = "select * from $mysql_grupos_table order by cod_aplicacao asc";
	$result = execsql($sql);
	$num_rows = mysql_num_rows($result);

	if($num_rows != 0){

		echo "<form name=form2 action=index.php?t=gcriar&m=atualizar method=get>";

		$i = 0;

		while($row = mysql_fetch_row($result)){
			echo "<input type=hidden name=cod_grupo$i value='$row[0]'></input>\n";
			echo "<tr><td class=back>\n";
			echo "<input type=text name=dsc_grupo$i value=\"$row[2]\">\n";
			echo "&nbsp;&nbsp; Aplicação: <select name=cod_tg$i>\n";
			createTipoGrupoMenu($row['1']);
			echo "</select>&nbsp;&nbsp;<a href=gcriar.php?t=delete&cod_grupo=$row[0]>Deletar</a>?\n";
			echo "</td>\n";
			echo "</tr>\n";
			$i++;
		}
		echo "<tr><td class=back><input type=submit name=m value=atualizar></td></tr>";
		

	}

	return $num_rows;

}

function getNumGrupos()
{
	global $mysql_grupos_table;

	$sql = "select count(cod_grupo) from $mysql_grupos_table";
	$result = execsql($sql);
	$total = mysql_fetch_row($result);

	return $total[0];

}



?>
