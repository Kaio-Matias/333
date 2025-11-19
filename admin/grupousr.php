<?php

/**************************************************************************************************
**	file:	gtipodegrupo.php
**
**		Criar os Tipos de Grupos do sistema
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
	execsql("insert into $mysql_grpusuarios_table values('','$descricao','$cod_tg')");
}

if($t == 'delete'){
	execsql("delete from $mysql_grpusuarios_table where idgrupousuario='$cod'");
			echo "<script Language=\"Javascript\">
			    location=\"index.php?t=gucriar\";
			</script>";
}

if($m == 'atualizar'){
	$num_aplicacoes =  get();
	for($i=0; $i<$num_aplicacoes; $i++){
		$cod = "cod".$i;
		$descricao = "descricao" . $i;
		$cod_tg = "cod_tg" . $i;
		execsql("update $mysql_grpusuarios_table set descricao='".$$descricao."', cod_aplicacao = '".$$cod_tg."' where idgrupousuario='".$$cod."'");
	}

}


echo '
	<form action=index.php?t=gucriar method=post>

	<TABLE class=border cellSpacing=0 cellPadding=0 width="100%" align=center border=0>
			<TR> 
			<TD> 
			<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				<TR> 
				<TD class=info align=middle><B>Grupo de Usuários</B></TD>
				</TR>
				
				<tr><td class=cat><br>
					Cadastro de grupos de usuários da Intranet.<br><br>
				</td></tr>';

				echo "<form name=form2 action=index.php?t=gucriar&m=atualizar method=get>";
				$num_rows = listar();
				echo "<tr><td class=back><input type=submit name=m value=atualizar></td></tr>";
echo '				</tr></td>

			 <tr><td class=back2>
				Grupo: <input type=text name=descricao size="50"></input>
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




function get()
{
	global $mysql_grpusuarios_table;

	$sql = "select count(idgrupousuario) from $mysql_grpusuarios_table";
	$result = execsql($sql);
	$total = mysql_fetch_row($result);

	return $total[0];

}


function listar()
{
	global $mysql_grpusuarios_table;

	$sql = "select * from $mysql_grpusuarios_table order by descricao asc";
	$result = execsql($sql);
	$num_rows = mysql_num_rows($result);

	if($num_rows != 0){
		$i = 0;
		while($row = mysql_fetch_row($result)){
			echo "<tr><td class=back>";
			echo "<b>Grupo:</b> <input type=hidden name='cod$i' value='$row[0]' size=\"12\"></input> ";
			echo "<input type=text name='descricao$i' value=\"$row[1]\" size=\"30\"> ";
			echo "&nbsp;&nbsp; Aplicação: <select name=cod_tg$i>\n";
			createTipoGrupoMenu($row['2']);
			echo "&nbsp;&nbsp;<a href=grupousr.php?t=delete&cod=$row[0]>Deletar</a>?";
			echo "</td>";
			echo "</tr>";
			$i++;
		}
	}

	return $num_rows;

}
?>
