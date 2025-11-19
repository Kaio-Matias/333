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

	$sql = "insert into $mysql_estrutorg_table values('','$descricao','$tabela','$campo','$cod_aplicacao')";

	execsql($sql);


}
if($t == 'delete'){
	$sql = "delete from $mysql_estrutorg_table where idestrutorg='$idestrutorg'";
	execsql($sql);
	
	$header = $HTTP_REFERER;
	header("Location: $header");

}

if($m == 'atualizar'){
$num_cats = getNumGrupos();
for($i=0; $i<$num_cats; $i++){
	$descricao		= "descricao" . $i;
	$idestrutorg	= "idestrutorg" . $i;
	$tabela			= "tabela" . $i;
	$campo			= "campo" . $i;
	$cod_aplicacao	= "cod_aplicacao" . $i;
	$descricao		= "descricao" . $i;

	$sql = "update $mysql_estrutorg_table set descricao='".$$descricao."', tabela='".$$tabela."', campo='".$$campo."', cod_aplicacao='".$$cod_aplicacao."' where idestrutorg='". $$idestrutorg."'";
	execsql($sql);
}


}


echo '
	<form action=index.php?t=estorg method=post>

	<TABLE class=border cellSpacing=0 cellPadding=0 width="100%" align=center border=0>
			<TR> 
			<TD> 
			<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				<TR> 
				<TD class=info align=middle><B>Estrutura Organizacional</B></TD>
				</TR>
				
				<tr><td class=cat><br>
					Estrutura Organizacional do Sistema
					<br><br>
				</td></tr>
';
				$num_rows = listtGrupos();

echo '				</tr></td>

			 <tr><td class=back2><b>
			Desc.: <input type=text name=descricao size="20">
			B.T.: <input type=text name=tabela size="15">
			Cam.: <input type=text name=campo size="15">
		    AP.:<select name="cod_aplicacao">';
			createTransacoesMenu();
echo '</select><br>
				<input type=submit name=submit value="Nova Estrutura"></input>

			</td></tr>
		</table>



			</td>
			</tr>
		</table>
';



function listtGrupos()
{

	global $mysql_estrutorg_table;

	$sql = "select * from $mysql_estrutorg_table order by cod_aplicacao asc";
	$result = execsql($sql);
	$num_rows = mysql_num_rows($result);

	if($num_rows != 0){

		echo "<form name=form2 action=index.php?t=estorg&m=atualizar method=get>";

		$i = 0;

		while($row = mysql_fetch_row($result)){
			echo "<tr><td class=back>\n";
			echo "<input type=hidden name=idestrutorg$i value='$row[0]' size=\"20\">\n";
			echo "Desc.: <input type=text name=descricao$i value='$row[1]' size=\"15\">\n";
			echo "B.T.: <input type=text name=tabela$i value=\"$row[2]\" size=\"15\">\n";
			echo "Cam.: <input type=text name=campo$i value=\"$row[3]\" size=\"15\">\n";
			echo "AP.:<select name=cod_aplicacao$i>\n";
			createTransacoesMenu($row[4]);
			echo "</select>&nbsp;&nbsp;<a href=estorg.php?t=delete&idestrutorg=$row[0]>Deletar</a>?\n";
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
	global $mysql_estrutorg_table;

	$sql = "select count(*) from $mysql_estrutorg_table";
	$result = execsql($sql);
	$total = mysql_fetch_row($result);

	return $total[0];

}



?>
