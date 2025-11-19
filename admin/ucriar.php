<?php
/*****************************************************************************************
**	arquivo: ucriar.php
**
**	Arquivo para a criação de usuários para intranet
**
******************************************************************************************
	**
	**	author:	Saulo Felipe
	**	date:	16/05/02
	**************************************************************************************/

require_once "../common/config.php";
require_once "../common/common.php";
require_once "../common/style.php";

if(isset($adicionar)){
	
	if($nome == '' || $loginn == '' || $telefone == '' || !validEmail($email) || $pass1 == ''){
		$error = 1;
		$error_message = "<br>Informações incorretas. Por-favor preencha todos os campos, para continuar com a criação do usuário pressione o botão de voltar e tente novamento.<br>";
	}

	
	//make sure the two passwords match, otherwise print out the error message.
	if(!checkPwd($pass1, $pass2)){
		$error = 1;
		$error_message .= "<br>Suas senhas não combinam. <br>";
	}
	else{
		$pwd = md5($pass1);
	}


	if($error != 1){
		if(userExists($loginn)){
			//if the user already exists, update the database rather than insert.
			$error = 1;
			$error_message = "<br>Usuário já existe.<br>";

		}
		else{
		$sql = "insert into $mysql_users_table values(NULL,'$nome','$loginn','$email', '$pwd','$telefone','$cpf','$tema','$msn','".date('Y-m-d H:i')."','$nascimento','$corporativo','$liberar')";

			if(execsql($sql, $mysql_users_table)){
				$success = 1;
				$error_message .= "<br><font color=green>$loginn adicionado com sucesso.</font><br>";
			}

		$sql = "select id from $mysql_users_table where nome ='$nome' and login='$loginn' and email='$email' and password='$pwd' and telefone='$telefone' and cpf='$cpf' and tema='$tema' and nascimento='$nascimento'";
		$result = execsql($sql, $mysql_users_table);
		$id = mysql_fetch_array($result);

for ($i=0; $i <= $num_boxes; $i++) {
	$box = "box".$i;
	if ($$box != "") {
		$sql = "INSERT INTO $mysql_ugrupos_table (id,cod_grupo) VALUES ('".$id['id']."','".$$box."')";
		execsql($sql, $mysql_ugrupos_table);
	}
}
//			sendAdmin($loginn);
		}
	}

}


echo '<form action="index.php?t=ucriar" method=post>';

if($error == 1){
	printError($error_message);
}

if($success == 1 && $error != 1){
	printSuccess($error_message);
}


if($error !=1 && $success != 1){
include "../common/data.php";
echo '
	<TABLE class=border cellSpacing=0 cellPadding=0 width="100%" align=center border=0>
			<TR> 
			<TD> 
			<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				<TR> 
				<TD class=info colspan=100% align=middle><B>Criar Usuário</B></TD>
				</TR>

				<tr><td colspan=100% class=cat><br>
					Entre com todas infomações para a criação do usuário no site da Intranet.<br><br>
				</td></tr>';
			

			echo "
				<tr><td class=cat align=right width=30%><b> Nome: </b></td><td class=back><input type=text name=nome size=50></td></tr>
				<tr><td class=cat align=right width=30%><b> Usuário: </b></td><td class=back><input type=text name=usuario></td></tr>
				<tr><td class=cat align=right width=30%><b> Email: </b></td><td class=back><input type=text name=email size=40></td></tr>
				<tr><td class=cat align=right width=30%><b> Ramal: </b></td><td class=back><input type=text name=ramal size=15></td></tr>
				<tr><td class=cat align=right width=30%><b> Localidade: </b></td><td class=back>
                <select name=localidade>";
                $sqlo="SELECT codigo, descricao FROM localidades";
                $resultx=mysql_query($sqlo);
                while($lrow=mysql_fetch_array($resultx)) {

				echo "<option value=".$lrow[codigo]."  > ".$lrow[descricao]." </option>";

                }

           echo "
				</select>

                           </td></tr>
				<tr><td class=cat align=right width=30%><b> Senha confimação: </b></td><td class=back><input type=password name=senha>&nbsp;&nbsp;&nbsp;<font size=1> (Deixe em branco para não alterar) </font></td></tr>
				<tr><td class=cat align=right width=30%><b> C. Custo: </b></td><td class=back><input type=text name=ccusto size=15></td></tr>
				<tr><td class=cat align=right width=30%><b> Telefone: </b></td><td class=back><input type=text name=telefone size=15></td></tr>
				<tr><td class=cat align=right width=30%><b> Celular: </b></td><td class=back><input type=text name=celular size=15></td></tr>
				<tr><td class=cat align=right width=30%><b> Tema: </b></td><td class=back><select name=tema>"; createThemeMenu();
			echo "</select></td></tr>
				<tr><td class=cat align=right width=30%><b> Data de Nascimento: </b></td><td class=back><input type=text name=nascimento size=11 maxlength=10 onFocus=\"javascript:vDateType='3'\" onKeyUp=\"DateFormat(this,this.value,event,false,'3')\" onBlur=\"DateFormat(this,this.value,event,true,'3')\"  value='".$info['nascimento']."' ></td></tr>
				<tr><td class=cat align=right width=30%><b> Liberado? </b></td><td class=back>"; createliberarMenu(); echo "</td></tr>
				<tr><td class=cat align=right width=30%><b> Corporativo? </b></td><td class=back>"; createcorporativoMenu(); echo "</td></tr>
	</table>
			</td>
			</tr>
		</table>
		<br>";

	startTable("Adicionar no Grupo:", "left");
		createGruposCheckboxes();
	endTable();

		if($error != 1){
			echo '<center><input type=submit name=adicionar value="Criar Usuário">';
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
			echo "\n<td class=subcat width=25% valign=top><b>&nbsp;&nbsp;&nbsp;".$row['descricao'].":</b><br>";
		$result2 = execsql("SELECT cod_grupo, dsc_grupo from $mysql_grupos_table where cod_aplicacao = '".$row['cod_aplicacao']."' order by dsc_grupo asc");
		while($row = mysql_fetch_array($result2)){
		echo "\n<input class=box type=checkbox name=box".$ii." value=".$row['cod_grupo'].">&nbsp;&nbsp;&nbsp;".$row['dsc_grupo']."</b><br>";
		$ii++;
		}
		echo "\n</td></tr><tr>";
		}
		else{
			echo "\n<td class=subcat width=25% valign=top><b>&nbsp;&nbsp;&nbsp;".$row['descricao'].":</b><br>";

		$result2 = execsql("SELECT cod_grupo, dsc_grupo from $mysql_grupos_table where cod_aplicacao = '".$row['cod_aplicacao']."' order by dsc_grupo asc");
		while($row = mysql_fetch_array($result2)){
		echo "\n<input class=box type=checkbox name=box".$ii." value=".$row['cod_grupo'].">&nbsp;&nbsp;&nbsp;".$row['dsc_grupo']."</b><br>";
		$ii++;
		}
		echo "\n</td>";
		}
		$i++;
	}
	
	$num_boxes = $ii - 1;
	echo "\n<input type=hidden name=num_boxes value=$num_boxes>";

	while($i%3 != 1){
		echo "\n<td class=subcat>&nbsp;</td>";
		$i++;
	}

	echo "</tr>";

}

function sendAdmin($loginn)
{
	global $mysql_users_table, $admin_email, $helpdesk_name, $enable_smtp;

		//we have the groupid (sg), the username, short description.
		//get the list of supporters to page.
		$sql = "select email from $mysql_users_table where admin=1";
		$result = execsql($sql);

		while($row = mysql_fetch_array($result)){
			//create the header list for the to address in the email.
			if($row['email'] != ''){
				if($list != 1){
					$to_list = $row['email'];
					$list = 1;
				}
				else{
					$to_list .= ", " . $row['email'];
					$list = 1;
				}
			}
		}

    	$usuario = getUserInfo(getUserID($user_name));	
		$email_msg = fazer_email($user_name);

		if($enable_smtp == 'lin'){
			sendmail($to_list, $helpdesk_name, $admin_email, $id, $email_msg);
		}
		if($enable_smtp == 'win'){
			mail($to_list, "Cadastro do usuário: $usuario[first_name] $usuario[last_name]", $email_msg, "From: helpdesk\nContent-type: text/html\n");
		}
		//no other options...if enable_smtp is set to anything else, the email will not get sent.
}

//


function fazer_email($user_name) {
	$usuario = getUserInfo(getUserID($user_name));	

		global $mysql_themes_table, $default_theme, $helpdesk_name, $version;

		$sql = "select * from $mysql_themes_table where name='$default_theme'";
		$result = execsql($sql);
		$theme = mysql_fetch_array($result);

		$email_msg = "<STYLE type=text/css>
		table.border {background-color: ". $theme['table_border'] .";}
		td {color: #000000; font-family: Arial, Helvetica, sans-serif; font-size: ". $theme['font_size'] .";}
		tr {color: #000000; font-family: Arial, Helvetica, sans-serif; font-size: ". $theme['font_size'] .";}
		td.back {background-color: ". $theme['bg1'] .";}
		td.back2 {background-color: ".  $theme['bg2'] .";}
		td.info {background-color: ". $theme['info_bg'] .";	font-family: Arial, Helvetica, sans-serif; font-size: ".$theme['font_size'] .";	color: ". $theme['info_text'] .";}
		</STYLE>";

		$email_msg = $email_msg . '
		<TABLE class=border cellSpacing=0 cellPadding=0 width="100%" align=center border=0>
			<TR> 
			<TD> 
				<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
					<TR> 
				 	 <TD class=info colspan=100% align=center><B>Informações do Usuário</td>
					</TR>
					<tr>
					 <td width=15% class=back2 align=right>Nome:</td>
					 <td class=back width=30%><b>'. $usuario["nome"] .'</b></td>
					 <td width=15% class=back2 align=right>Login:</td>
					 <td class=back><b>'. $usuario["login"] .'</b></td>
					</tr>
					<tr>
					 <td width=15% class=back2 align=right>Email:</td>
					 <td class=back width=30%><b>'. $usuario["email"] .'</b></td>
					 <td width=15% class=back2 align=right>Telefone:</td>
					 <td class=back><b>'. $usuario["telefone"] .'</b></td>
					</tr>

				</table>
			</td>
			</tr>
		</table><br><center><br>
		<br><center><font size=1>'.$helpdesk_name.'<br>
		Gerência de Tecnologia da Infomação - </b> v'.$version.'<br>	
				';
return $email_msg;

}
?>
