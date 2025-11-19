<?
include('../common/data.php');
function data($data)
{   //YYYY-MM-DD to DD/MM/YYY
	$dia = substr($data,8,2);
	$mes = substr($data,5,2);
	$ano = substr($data,0,4);
	return $dia."/".$mes."/".$ano;
}
function datab($data)
{   //DD/MM/YYY to YYYY-MM-DD
	$dia = substr($data,0,2);
	$mes = substr($data,3,2);
	$ano = substr($data,6,4);
	return $ano."-".$mes."-".$dia;
}
if ($act == 'form') {
echo '
<form action="index.php?t=evento&act=formadd" method=post>
<TABLE class=border cellSpacing=0 cellPadding=0 width="600" align=center border=0>
			<TR> 
			<TD> 
			<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				<TR> 
				<TD class=info colspan=100% align=middle><B>Adicionar Evento</B></TD>
				</TR>
				<tr><td class=cat align=right width=30%><b> Evento: </b></td><td class=back><textarea cols=70 rows=10 name=evento></textarea></td></tr>
				<tr><td class=cat align=right width=30%><b> Autor: </b></td><td class=back><input type=text name=autor value="'.$cookie_name.'"></td></tr>
				<tr><td class=cat align=right width=30%><b> Data inicio: </b></td><td class=back> <input type="text" name="startdate" size="11" maxlength="10" onFocus="javascript:vDateType=\'3\'" onKeyUp="DateFormat(this,this.value,event,false,\'3\')" onBlur="DateFormat(this,this.value,event,true,\'3\')"></td></tr>
				<tr><td class=cat align=right width=30%><b> Data fim: </b></td><td class=back> <input type="text" name="enddate" size="11" maxlength="10" onFocus="javascript:vDateType=\'3\'" onKeyUp="DateFormat(this,this.value,event,false,\'3\')" onBlur="DateFormat(this,this.value,event,true,\'3\')"></td></tr>
			</table>
			</td>
			</tr>
		</table><br>
<center><input type=submit name=adicionar value="Criar">
</form>';
} elseif ($act == 'formadd') {
	$sql = "INSERT INTO $mysql_eventos_table VALUES ('','".datab($startdate)."','".datab($enddate)."','$evento','$autor')";
	execsql($sql);
	echo '<center><h2>Evento Cadastrado!</h2>';
} elseif ($act == 'alterar2') {
	$sql = "UPDATE $mysql_eventos_table set startdate = '".datab($startdate)."', enddate = '".datab($enddate)."', evento = '$evento', autor = '$autor' where id = '$id'";
	execsql($sql);
	echo '<center><h2>Evento Alterado!</h2>';
} elseif ($act == 'del') {
	$sql = "DELETE from $mysql_eventos_table where id = '$id'";
	execsql($sql);
	echo '<center><h2>Evento Deletado!</h2>';
} elseif ($act == 'alterar') {

$sql = "select id,startdate,enddate,evento,autor from $mysql_eventos_table where id = '$id'";
$result = execsql($sql);
$row = mysql_fetch_array($result);
$row[1] = str_replace("\"","&quot;", $row[1]);
$row[2] = str_replace("\"","&quot;", $row[2]);

echo '
<form action="index.php?t=evento&act=alterar2&id='.$id.'" method=post>
<TABLE class=border cellSpacing=0 cellPadding=0 width="600" align=center border=0>
			<TR> 
			<TD> 
			<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				<TR> 
				<TD class=info colspan=100% align=middle><B>Alterar Evento</B></TD>
				</TR>
				<tr><td class=cat align=right width=30%><b> Evento: </b></td><td class=back><textarea cols=70 rows=10 name=evento>'.$row[3].'</textarea></td></tr>
				<tr><td class=cat align=right width=30%><b> Autor: </b></td><td class=back><input type=text name=autor value="'.$row[4].'"></td></tr>
				<tr><td class=cat align=right width=30%><b> Data inicio: </b></td><td class=back> <input value="'.data($row[1]).'" type="text" name="startdate" size="11" maxlength="10" onFocus="javascript:vDateType=\'3\'" onKeyUp="DateFormat(this,this.value,event,false,\'3\')" onBlur="DateFormat(this,this.value,event,true,\'3\')"></td></tr>
				<tr><td class=cat align=right width=30%><b> Data fim: </b></td><td class=back> <input value="'.data($row[2]).'" type="text" name="enddate" size="11" maxlength="10" onFocus="javascript:vDateType=\'3\'" onKeyUp="DateFormat(this,this.value,event,false,\'3\')" onBlur="DateFormat(this,this.value,event,true,\'3\')"></td></tr>
			</table>
			</td>
			</tr>
		</table><br>
<center><input type=submit name=adicionar value="Salvar">
</form>';
}

else {
?>
<table width="600" border="0" cellspacing="1" cellpadding="2" align="center">
 <tr> 
    <td nowrap align="right" colspan=6 class=cat><a href="?t=evento&act=form">Adicionar Evento</a></b></td>
 </tr>
 <tr> 
    <td nowrap class=info align="center" colspan=6><b><font size=2>Eventos Cadastrados</b></td>
 </tr>
 <tr> 
	<td nowrap class=cat align="center"><font size="2" face="Arial, Helvetica, sans-serif">ID</td>
	<td nowrap class=cat align="center"><font size="2" face="Arial, Helvetica, sans-serif">Evento</td>
	<td nowrap class=cat align="center"><font size="2" face="Arial, Helvetica, sans-serif">Autor</td>
	<td nowrap class=cat align="center"><font size="2" face="Arial, Helvetica, sans-serif">Data inicio</td>
	<td nowrap class=cat align="center"><font size="2" face="Arial, Helvetica, sans-serif">Data fim</td>
	<td nowrap class=cat align="center"><font size="2" face="Arial, Helvetica, sans-serif">&nbsp; &nbsp; Status &nbsp; &nbsp;</td>
 </tr>
<?
$sql = "select id,startdate,enddate,evento,autor from $mysql_eventos_table order by id DESC";
$result = execsql($sql);
while ($row = mysql_fetch_array($result)) {
?>
 <tr> 
 	<td class=subcat align="center"><?=$row[0]?></td>
	<td class=subcat align="left"><?=substr($row[3],0,80)?> ...</td>
	<td class=subcat align="center"><?=$row[4]?></td>
	<td class=subcat align="center"><?=data($row[1])?></td>
	<td class=subcat align="center"><?=data($row[2])?></td>
	<td class=subcat align="center"><a href="?t=evento&act=alterar&id=<?=$row[0]?>"><img border=0 src=../images/edit.gif></a> <a href="?t=evento&act=del&id=<?=$row[0]?>"><img border=0 src=../images/editdelete.gif></a></td>
 </tr>
<?}?>
</table>
<? }

?>
