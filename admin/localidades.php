<?
if ($act == 'form') {
echo '
<form action="index.php?t=local&act=formadd" method=post>
<TABLE class=border cellSpacing=0 cellPadding=0 width="600" align=center border=0>
			<TR> 
			<TD> 
			<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				<TR> 
				<TD class=info colspan=100% align=middle colspan=2><B>Adicionar Localidade</B></TD>
				</TR>
				<tr><td class=cat align=right width=30%><b> Centro: </b></td><td class=back><input type=text name=centro size=10></td></tr>
				<tr><td class=cat align=right><b> Descrição: </b></td><td class=back><input type=text name=descricao size=55></td></tr>
				<tr><td class=cat align=right><b> Endereço: </b></td><td class=back><input type=text name=endereco size=55></td></tr>
				<tr><td class=cat align=right><b> Telefone 1: </b></td><td class=back><input type=text name=telefone1 size=15></td></tr>
				<tr><td class=cat align=right><b> Telefone 2: </b></td><td class=back><input type=text name=telefone2 size=15></td></tr>
				<tr><td class=cat align=right><b> Fax: </b></td><td class=back><input type=text name=fax size=15></td></tr>
				<tr><td class=cat align=right><b> Rota do Black Box: </b></td><td class=back><input type=text name=rotabb size=15></td></tr>
				<tr><td class=cat align=right><b> Black Box 1: </b></td><td class=back><input type=text name=bb1 size=15></td></tr>
				<tr><td class=cat align=right><b> Black Box 2: </b></td><td class=back><input type=text name=bb2 size=15></td></tr>
				<tr><td class=cat align=right><b> Black Box 3: </b></td><td class=back><input type=text name=bb3 size=15></td></tr>
				<tr><td class=cat align=right><b> Black Box 4: </b></td><td class=back><input type=text name=bb4 size=15></td></tr>
				<tr><td class=cat align=right><b> Rota do Canal de Voz: </b></td><td class=back><input type=text name=rotacv size=15></td></tr>
				<tr><td class=cat align=right><b> Canal de Voz: </b></td><td class=back><input type=text name=cv size=15></td></tr>
				<tr><td class=cat align=right><b> Responsável: </b></td><td class=back><input type=text name=admin size=25></td></tr>
			</table>
			</td>
			</tr>
		</table><br>
<center><input type=submit name=adicionar value="Criar">
</form>';
} elseif ($act == 'formadd') {
	$sql = "INSERT INTO $mysql_localidades_table VALUES ('','$centro','$descricao','$endereco','$telefone1','$telefone2','$fax','$rotabb','$bb1','$bb2','$bb3','$bb4','$rotacv','$cv','$admin')";
	execsql($sql);
	echo '<center><h2>Localidade Cadastrada!</h2>';
} elseif ($act == 'alterar2') {
	$sql = "UPDATE $mysql_localidades_table set centro = '$centro', descricao = '$descricao', endereco = '$endereco', telefone1 = '$telefone1', telefone2 = '$telefone2', fax = '$fax' , rotabb = '$rotabb', bb1 = '$bb1' , bb2 = '$bb2', bb3 = '$bb3', bb4 = '$bb4', rotacv = '$rotacv', cv = '$cv', admin = '$admin' where codigo = '$codigo'";
	execsql($sql);
	echo '<center><h2>Localidade Alterada!</h2>';
} elseif ($act == 'del') {
	$sql = "DELETE from $mysql_localidades_table where codigo = '$id'";
	execsql($sql);
	echo '<center><h2>Localidade Deletada!</h2>';
} elseif ($act == 'alterar') {

$sql = "select * from $mysql_localidades_table where codigo = '$id'";
$result = execsql($sql);
$row = mysql_fetch_array($result);
$row[2] = str_replace("\"","&quot;", $row[2]);
$row[3] = str_replace("\"","&quot;", $row[3]);

echo '
<form action="index.php?t=local&act=alterar2&id='.$id.'" method=post>
<TABLE class=border cellSpacing=0 cellPadding=0 width="600" align=center border=0>
			<TR> 
			<TD> 
			<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				<TR> 
				<TD class=info colspan=100% align=middle colspan=2><B>Atualizar Localidade</B><input type=hidden name=codigo value="'.$row[0].'"></TD>
				</TR>
				<tr><td class=cat align=right width=30%><b> Centro: </b></td><td class=back><input type=text name=centro size=10 value="'.$row[1].'"></td></tr>
				<tr><td class=cat align=right><b> Descrição: </b></td><td class=back><input type=text name=descricao size=55 value="'.$row[2].'"></td></tr>
				<tr><td class=cat align=right><b> Endereço: </b></td><td class=back><input type=text name=endereco size=55 value="'.$row[3].'"></td></tr>
				<tr><td class=cat align=right><b> Telefone 1: </b></td><td class=back><input type=text name=telefone1 size=15 value="'.$row[4].'"></td></tr>
				<tr><td class=cat align=right><b> Telefone 2: </b></td><td class=back><input type=text name=telefone2 size=15 value="'.$row[5].'"></td></tr>
				<tr><td class=cat align=right><b> Fax: </b></td><td class=back><input type=text name=fax size=15 value="'.$row[6].'"></td></tr>
				<tr><td class=cat align=right><b> Rota do Black Box: </b></td><td class=back><input type=text name=rotabb size=15 value="'.$row[7].'"></td></tr>
				<tr><td class=cat align=right><b> Black Box 1: </b></td><td class=back><input type=text name=bb1 size=15 value="'.$row[8].'"></td></tr>
				<tr><td class=cat align=right><b> Black Box 2: </b></td><td class=back><input type=text name=bb2 size=15 value="'.$row[9].'"></td></tr>
				<tr><td class=cat align=right><b> Black Box 3: </b></td><td class=back><input type=text name=bb3 size=15 value="'.$row[10].'"></td></tr>
				<tr><td class=cat align=right><b> Black Box 4: </b></td><td class=back><input type=text name=bb4 size=15 value="'.$row[11].'"></td></tr>
				<tr><td class=cat align=right><b> Rota do Canal de Voz: </b></td><td class=back><input type=text name=rotacv size=15 value="'.$row[12].'"></td></tr>
				<tr><td class=cat align=right><b> Canal de Voz: </b></td><td class=back><input type=text name=cv size=15 value="'.$row[13].'"></td></tr>
				<tr><td class=cat align=right><b> Responsável: </b></td><td class=back><input type=text name=admin size=25 value="'.$row[14].'"></td></tr>
			</table>
			</td>
			</tr>
		</table><br>
<center><input type=submit name=adicionar value="Salvar">
</form>';
} else {
?>
<table width="600" border="0" cellspacing="1" cellpadding="2" align="center">
 <tr> 
    <td nowrap align="right" colspan=5 class=cat><a href="?t=local&act=form">Adicionar Localidade</a></b></td>
 </tr>
 <tr> 
    <td nowrap class=info align="center" colspan=5><b><font size=2>Localidades Cadastradas</b></td>
 </tr>
 <tr> 
	<td nowrap class=cat align="center"><font size="2" face="Arial, Helvetica, sans-serif">Centro</td>
	<td nowrap class=cat align="center"><font size="2" face="Arial, Helvetica, sans-serif">Descrição</td>
	<td nowrap class=cat align="center"><font size="2" face="Arial, Helvetica, sans-serif">&nbsp; &nbsp; Status &nbsp; &nbsp;</td>
 </tr>
<?
$sql = "select codigo, centro, descricao from $mysql_localidades_table order by centro";
$result = execsql($sql);
while ($row = mysql_fetch_array($result)) {
?>
 <tr> 
 	<td class=subcat align="center"><?=$row[1]?></td>
	<td class=subcat align="center"><?=$row[2]?></td>
	<td class=subcat align="center"><a href="?t=local&act=alterar&id=<?=$row[0]?>"><img border=0 src=../images/edit.gif></a><a href="?t=local&act=del&id=<?=$row[0]?>"><img border=0 src=../images/editdelete.gif></a></td>
 </tr>
<?}?>
</table>
<? }?>
