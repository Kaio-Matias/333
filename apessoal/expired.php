<?
$transacao = "LIVRE";
require_once "../common/config.php";
require_once "../common/common.php";
require_once "../common/login.php";
function data($data)
{
	$dia = substr($data,8,2);
	$mes = substr($data,5,2);
	$ano = substr($data,0,4);
	return $dia."/".$mes."/".$ano;
}
?>
 <body leftmargin="0" topmargin="0" rightmargin="0" bottommargin="0" marginwidth="0" marginheight="0">
<link href="../Intranet_Style.css" rel="stylesheet" type="text/css">
 <TABLE bgcolor=F5F5F5 cellSpacing=1 cellPadding=2 width=100% align=center border=0>
 <tr class=tdcabecalho1><td width=10%>Cod </td><td width=55% align=center>Titulo </td><td width=25% align=center>Expira</td><td width=15% align=center>Ação</td></tr>
 <?
 $result=execsql("SELECT class_id,titulo,expira,ativo FROM classificados WHERE user_id=$user ORDER BY ativo ASC, data ASC");
 while ($row=mysql_fetch_array($result)) {
 echo "<tr class=tddetalhe1><td>$row[class_id]</td><td>$row[titulo]</td><td align=center>"; if ($row[ativo]==0) {echo "<font color=red>EXPIRADO</font>";} else {echo data($row[expira]);} echo "</td><td><a target=_top href=classificados.php?op=alterar&id=".$row[class_id]."><img HSPACE=0 VSPACE=0 border=0 src=images/edit.gif></a> <a target=_top href=classificados.php?op=excluir&id=".$row[class_id]."><img HSPACE=0 VSPACE=0 border=0 src=images/editdelete.gif></a></td></tR>";
 }
 ?>
 </table>
