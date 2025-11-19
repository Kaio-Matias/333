<?php
/*****************************************************************************************
**	file:	ulist.php
**
**	This file lists the users/supporters/admins from the database and provides the links
**	to edit their information.
**
******************************************************************************************
	**
	**	author:	JD Bottorf
	**	date:	09/25/01
	**************************************************************************************/

require_once "../common/config.php";
require_once "../common/common.php";
require_once "../common/style.php";

	echo '<script language="JavaScript">
			<!--
			function MM_jumpMenu(targ,selObj,restore){ //v3.0
			  eval(targ+".location=\'"+selObj.options[selObj.selectedIndex].value+"\'");
			  if (restore) selObj.selectedIndex=0;
			}
			//-->
			</script>';

if($m == 'delete2'){
	
	$sql = "delete from $mysql_ugrupos_table where id='$id'";
	execsql($sql, $mysql_ugrupos_table);

	$sql = "delete from $mysql_users_table where id=$id";
	if(!$result = execsql($sql, $mysql_users_table)){
		echo "Erro ao deletar o usuário.<br>";
	}

}

if($m == 'editar'){

if(isset($submit)){

	if($senha != ''){
		$pwd = md5($senha);
		$sql = "update $mysql_users_table set nome='$nome', ramal='$ramal', localidade='$localidade', ccusto='$ccusto', celular='$celular', login='$usuario', email='$email', password='$pwd', telefone='$telefone', tema='$tema',  nascimento='$nascimento', corporativo='$corporativo', liberar='$liberar' where id='$id'";
	}
	else{
		$sql = "update $mysql_users_table set nome='$nome', ramal='$ramal', localidade='$localidade', ccusto='$ccusto', celular='$celular', login='$usuario', email='$email', telefone='$telefone', tema='$tema', nascimento='$nascimento', corporativo='$corporativo', liberar='$liberar' where id='$id'";
	}
	execsql($sql, $mysql_users_table);

	$sql = "delete from $mysql_ugrupos_table where id='$id'";
	execsql($sql, $mysql_ugrupos_table);

for ($i=0; $i <= $num_boxes; $i++) {
	$box = "box".$i;
	if ($$box != "") {
		$sql = "INSERT INTO $mysql_ugrupos_table (id,cod_grupo) VALUES ('".$id."','".$$box."')";
		execsql($sql, $mysql_ugrupos_table);
	}
}

}

$info = getUserInfo($id);
echo '
	<form action="index.php?t=umodif&m=editar&id='.$id.'" method=post>

	<TABLE class=border cellSpacing=0 cellPadding=0 width="100%" align=center border=0>
			<TR> 
			<TD> 
			<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				<TR> 
				<TD class=info colspan=2 align=middle><B>Modificar Usuário</B></TD>
				</TR>

				<tr><td colspan=2 class=cat><br>
					As mudanças feitas aqui não seram verificadas para ver se há erros e ocorrem imediatamente.<br><br>
				</td></tr>';

			echo "
				<tr><td class=cat align=right width=30%><b> Nome: </b></td><td class=back><input type=text value='".$info['nome']."' name=nome size=50></td></tr>
				<tr><td class=cat align=right width=30%><b> Usuário: </b></td><td class=back><input type=text value='".$info['login']."'  name=usuario></td></tr>
				<tr><td class=cat align=right width=30%><b> Email: </b></td><td class=back><input type=text value='".$info['email']."'  name=email size=40></td></tr>
				<tr><td class=cat align=right width=30%><b> Ramal: </b></td><td class=back><input type=text value='".$info['ramal']."' name=ramal size=15></td></tr>
				<tr><td class=cat align=right width=30%><b> Localidade: </b></td><td class=back>
                <select name=localidade>";
                $sqlo="SELECT codigo, descricao FROM localidades";
                $resultx=mysql_query($sqlo);
                while($lrow=mysql_fetch_array($resultx)) {

				echo "<option value=".$lrow[codigo]." "; if($info[localidade] == $lrow[codigo]){ echo "selected";} echo " > ".$lrow[descricao]." </option>";

                }

           echo "
				</select>

                           </td></tr>
				<tr><td class=cat align=right width=30%><b> Senha confimação: </b></td><td class=back><input type=password name=senha>&nbsp;&nbsp;&nbsp;<font size=1> (Deixe em branco para não alterar) </font></td></tr>
				<tr><td class=cat align=right width=30%><b> C. Custo: </b></td><td class=back><input type=text value='".$info['ccusto']."' name=ccusto size=15></td></tr>
				<tr><td class=cat align=right width=30%><b> Telefone: </b></td><td class=back><input type=text value='".$info['telefone']."' name=telefone size=15></td></tr>
				<tr><td class=cat align=right width=30%><b> Celular: </b></td><td class=back><input type=text value='".$info['celular']."' name=celular size=15></td></tr>
				<tr><td class=cat align=right width=30%><b> Tema: </b></td><td class=back><select name=tema>"; createThemeMenu();
			echo "</select></td></tr>
				<tr><td class=cat align=right width=30%><b> Data de Nascimento: </b></td><td class=back><input type=text name=nascimento size=11 maxlength=10 onFocus=\"javascript:vDateType='3'\" onKeyUp=\"DateFormat(this,this.value,event,false,'3')\" onBlur=\"DateFormat(this,this.value,event,true,'3')\"  value='".$info['nascimento']."' ></td></tr>
				<tr><td class=cat align=right width=30%><b> Liberado? </b></td><td class=back>"; createliberarMenu(); echo "</td></tr>
				<tr><td class=cat align=right width=30%><b> Corporativo? </b></td><td class=back>"; createcorporativoMenu(); echo "</td></tr>

				   <input type=hidden name=id value=".$info['id'].">
				</td></tr>
				</td></tr>
			
			</td></tr>
		</table>
			</td>
			</tr>
		</table>
		<br>";

		startTable("Adicionar no Grupo:", "left");
		createGruposCheckboxes();
		endTable();

			echo '<center><input type=submit name=submit value="Atualizar">';
}

elseif($m == 'delete'){

	echo "<form method=post>";
	echo createHeader("Confirmação");
	createHeader("<font color=red size=4>Você tem certeza?</font>");
	echo "<input type=hidden name=m value=delete2>";
	echo "<input type=hidden name=id value=$id>";
	echo "<br><br><center><input type=submit name=delete2 value=Deletar></center>";	
}
else{
	echo '
		<TABLE class=border cellSpacing=0 cellPadding=0 width="100%" align=center border=0>
			<TR> 
			<TD> 
				<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
					<TR> 
					<TD class=info colspan=2 align=right><form method=post><B>
					Organizar por:
					<select name=o onChange="MM_jumpMenu(\'parent\',this,0)">
					<option value="index.php?t=umodif&o=id"'; if($o=='id') echo ' selected'; echo '>ID</option>
					<option value="index.php?t=umodif&o=login"'; if($o=='login') echo ' selected'; echo '>Usuário</option>
					</select></b></td></form>
					</TR>		
				</table>
			</td>
			</tr>
		</table><br>';

		getUserList($o, $offset);
		echo "<center>";

		$offset = $offset - $users_limit;

		if($offset < 0){
			echo "&nbsp;Anterior";
		}
		else{
			echo "&nbsp;<a href=index.php?t=umodif&o=$o&offset=$offset>Anterior</a>";
		}

		echo "&nbsp; | &nbsp;";
		$offset = $offset + $users_limit +$users_limit;
	


		if($offset < getTotalUsers()){
			echo "&nbsp;<a href=index.php?t=umodif&o=$o&offset=$offset>Próximo</a>";
		}
		else{
			echo "&nbsp;Próximo";
		}
		
}
		
function createGruposCheckboxes()
{
	global $mysql_aplicacoes_table, $mysql_grupos_table;

	$sql = "SELECT cod_aplicacao, descricao from $mysql_aplicacoes_table order by descricao asc";
	$result = execsql($sql);

	echo "<tr>";

	$i=1;
	$ii=0;
	while($row = mysql_fetch_array($result)){
		if($i%3 == 0){
			echo "<td class=subcat width=25% valign=top><b>&nbsp;&nbsp;&nbsp;".$row['descricao'].":</b><br>";
		$result2 = execsql("SELECT cod_grupo, dsc_grupo from $mysql_grupos_table where cod_aplicacao = '".$row['cod_aplicacao']."' order by dsc_grupo asc");
		while($row = mysql_fetch_array($result2)){
		echo "<input ".checkgrupo($row['cod_grupo'])." class=box type=checkbox name=box".$ii." value=".$row['cod_grupo'].">&nbsp;&nbsp;&nbsp;".$row['dsc_grupo']."</b><br>";
		$ii++;
		}
		echo "</td></tr><tr>";
		}
		else{
			echo "<td class=subcat width=25% valign=top><b>&nbsp;&nbsp;&nbsp;".$row['descricao'].":</b><br>";

		$result2 = execsql("SELECT cod_grupo, dsc_grupo from $mysql_grupos_table where cod_aplicacao = '".$row['cod_aplicacao']."' order by dsc_grupo asc");
		while($row = mysql_fetch_array($result2)){
		echo "<input ".checkgrupo($row['cod_grupo'])." class=box type=checkbox name=box".$ii." value=".$row['cod_grupo'].">&nbsp;&nbsp;&nbsp;".$row['dsc_grupo']."</b><br>";
		$ii++;
		}
		echo "</td>";
		}
		$i++;
	}
	
	$num_boxes = $ii - 1;
	echo "<input type=hidden name=num_boxes value=$num_boxes>";

	while($i%3 != 1){
		echo "<td class=subcat>&nbsp;</td>";
		$i++;
	}

	echo "</tr>";

}


function checkgrupo($codgrupo) {
	global $mysql_ugrupos_table, $info;
	$sql = "SELECT cod_grupo from $mysql_ugrupos_table where id = '".$info['id']."' and cod_grupo = '".$codgrupo."'";
	$result2 = execsql($sql);
	$row = mysql_fetch_array($result2);
	if ($row[0] == $codgrupo)
		return " checked";
}
?>
