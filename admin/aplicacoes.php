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

	$sql = "insert into $mysql_aplicacoes_table values('$cod_aplicacao','$descricao','$rank','$path','$imagem')";
	execsql($sql);
}

if($t == 'delete'){
	$sql = "delete from $mysql_aplicacoes_table where cod_aplicacao='$cod_aplicacao'";
	execsql($sql);

	$header = $HTTP_REFERER;
	header("Location: $header");
}

if($m == 'atualizar'){

$num_aplicacoes =  getAplicacoes();
for($i=0; $i<$num_aplicacoes; $i++){

	$cod_aplicacao = "cod_aplicacao".$i;
	$cod_aplicacao_ant = "cod_aplicacao_ant" . $i;
	$descricao = "descricao" . $i;
	$rank = "rank" . $i;
	$path = "path" . $i;
	$imagem = "imagem" . $i;

	$sql = "update $mysql_aplicacoes_table set cod_aplicacao = '".$$cod_aplicacao."', descricao='".$$descricao."', rank='".$$rank."', path='".$$path."', imagem='".$$imagem."' where cod_aplicacao='".$$cod_aplicacao_ant."'";
	execsql($sql);
}


}


echo '

	<form action=index.php?t=aplic method=post>

	<TABLE class=border cellSpacing=0 cellPadding=0 width="100%" align=center border=0>
			<TR> 
			<TD> 
			<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				<TR> 
				<TD class=info align=middle><B>Aplicações</B></TD>
				</TR>
				
				<tr><td class=cat><br>
					Cadastro de todas as aplicações da INTRANET.<br><br>
				</td></tr>';

				echo "<form name=form2 action=index.php?t=aplic&m=atualizar method=get>";
				$num_rows = listAplicacoes();
				echo "<tr><td class=back><input type=submit name=m value=atualizar></td></tr>";
echo '				</tr></td>

			 <tr><td class=back2>
				Nova Aplicação:<br> 
				<input type=text name=cod_aplicacao size="12"></input>
				<input type=text name=descricao size="30">
				<input type=text name=rank size="1">
				<input type=text name=path size="9">
				<input type=text name=imagem size="23">
				<input type=submit name=submit value="Nova Aplicação"></input>

			</td></tr>
		</table>
			</td>
		</tr>
	</table>
';




function getAplicacoes()
{
	global $mysql_aplicacoes_table;

	$sql = "select count(cod_aplicacao) from $mysql_aplicacoes_table";
	$result = execsql($sql);
	$total = mysql_fetch_row($result);

	return $total[0];

}
?>
