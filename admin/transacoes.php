<?php

/**************************************************************************************************
**	file:	gcriar.php
**
**
***************************************************************************************************
	**
	**
	***********************************************************************************************/
require_once "../common/config.php";
require_once "../common/common.php";
if (isset($cod_autorizacao) && isset($cod_aplicacao) && isset($descricao)){
	$sql = "select * from $mysql_autorizacoes_table where cod_aplicacao = $cod_aplicacao and cod_autorizacao = $cod_autorizacao";
	$result = execsql($sql);
	$num_rows = mysql_num_rows($result);
    if (!isset($num_rows)){
     	$sql = "insert into $mysql_autorizacoes_table values('$cod_autorizacao', '$cod_aplicacao', '$descricao')";
     	execsql($sql);
    }
}
if($t == 'delete'){
	$sql = "delete from $mysql_autorizacoes_table where cod_autorizacao='$cod_autorizacao'";
	execsql($sql);
	
	$header = $HTTP_REFERER;
	header("Location: $header");

}

if($m == 'atualizar'){
$num_cats = getNumGrupos();
for($i=0; $i<$num_cats; $i++){
	$cod_autorizacao = "cod_autorizacao" . $i;
	$cod_autorizacao_ant = "cod_autorizacao_ant" . $i;
	$cod_aplicacao = "cod_aplicacao" . $i;
	$descricao = "descricao" . $i;

	$sql = "update $mysql_autorizacoes_table set cod_autorizacao='".$$cod_autorizacao."', cod_aplicacao='".$$cod_aplicacao."', descricao='".$$descricao."' where cod_autorizacao='". $$cod_autorizacao_ant."'";
	execsql($sql);
}


}


echo '
	<form action=index.php?t=trans method=post>

	<TABLE class=border cellSpacing=0 cellPadding=0 width="100%" align=center border=0>
			<TR> 
			<TD> 
			<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				<TR> 
				<TD class=info align=middle><B>Transações</B></TD>
				</TR>
				
				<tr><td class=cat><br>
					Transações do Sistema
					<br><br>
				</td></tr>
';
				$num_rows = listtGrupos();

echo '				</tr></td>

			 <tr><td class=back2>
			<input type=text name=cod_autorizacao size="12">
			<input type=text name=descricao size="55">
		    <select name="cod_aplicacao">';
			createTransacoesMenu();
echo '</select><br>
				<input type=submit name=submit value="Nova Transação"></input>

			</td></tr>
		</table>



			</td>
			</tr>
		</table>
';



function listtGrupos()
{

	global $mysql_autorizacoes_table;

	$sql = "select * from $mysql_autorizacoes_table order by cod_aplicacao asc,cod_autorizacao";
	$result = execsql($sql);
	$num_rows = mysql_num_rows($result);

	if($num_rows != 0){

		echo "<form name=form2 action=index.php?t=trans&m=atualizar method=get>";

		$i = 0;

		while($row = mysql_fetch_row($result)){
			echo "<tr><td class=back>\n";
			echo "<input type=hidden name=cod_autorizacao_ant$i value='$row[0]' size=\"12\">\n";
			echo "<input type=text name=cod_autorizacao$i value='$row[0]' size=\"12\">\n";
			echo "<input type=text name=descricao$i value=\"$row[2]\" size=\"55\">\n";
			echo "&nbsp;&nbsp;<select name=cod_aplicacao$i>\n";
			createTransacoesMenu($row[1]);
			echo "</select>&nbsp;&nbsp;<a href=transacoes.php?t=delete&cod_autorizacao=$row[0]>Deletar</a>?\n";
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
	global $mysql_autorizacoes_table;

	$sql = "select count(*) from $mysql_autorizacoes_table";
	$result = execsql($sql);
	$total = mysql_fetch_row($result);

	return $total[0];

}



?>
