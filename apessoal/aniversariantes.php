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
$transacao = "LIVRE";
require_once "../common/config.php";
require_once "../common/common.php";
require "../common/login.php";
require_once "../common/style.php";

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Valedourado - Intranet</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../Intranet_Style.css" rel="stylesheet" type="text/css">
</head>
<body leftmargin="0" topmargin="0" rightmargin="0" bottommargin="0" marginwidth="0" marginheight="0"><center>

<?
include "../common/cabecalho.php";

?>
<br>

<?
if (!isset($today)) { $today=date("d/m/Y",time()); }

$sql = "select id, nome, LEFT( nascimento, 2  ) AS dia from $mysql_users_table WHERE SUBSTRING(nascimento, 4, 2)=SUBSTRING('$today', 4, 2) ORDER BY LEFT(nascimento,2)";
$result=execsql($sql);
$i=0;

function geraniver($data)
{
 	$mes = substr($data,3,2);

    switch ($mes) {
    case "01":
    $mesn="Janeiro";
    break;
    case "02":
    $mesn="Fevereiro";
    break;
    case "03":
    $mesn="Março";
    break;
    case "04":
    $mesn="Abril";
    break;
    case "05":
    $mesn="Maio";
    break;
    case "06":
    $mesn="Junho";
    break;
    case "07":
    $mesn="Julho";
    break;
    case "08":
    $mesn="Agosto";
    break;
    case "09":
    $mesn="Setembro";
    break;
    case "10":
    $mesn="Outrubro";
    break;
    case "11":
    $mesn="Novembro";
    break;
    case "12":
    $mesn="Dezembro";
    break;
                 }
                 
	return $mesn;
}
echo'
	<TABLE cellSpacing=0 cellPadding=0 width=100% align=center border=0>			<TR>
			<TD>
				<TABLE cellSpacing=1 cellPadding=5 width=100% border=0>
					<TR>
					<TD colspan=100% align=middle><B>Aversariantes de '.geraniver($today).' </td>
						</TR>
		</table>	</td>
			</tr>
		</table>
			<br>
		<TABLE bgcolor=F5F5F5 cellSpacing=0 cellPadding=0 width=45% align=center border=0>
			<TR>
			<TD>
   	         		<TABLE cellSpacing=1 cellPadding=2 width=100% border=0>
					<TR>
					<TD class=tdcabecalho1 width=20% align=center><B>DIA</b></td>
					<TD class=tdcabecalho1 width=80% align=left><B>NOME</b></td>
						</TR>
';
while ($row = mysql_fetch_array($result)) {
   switch ($ctrlclasse) {
    case 1:
        $classe="tdfundo";
        $ctrlclasse=0;
        break;
    case 0:
       $classe="tddetalhe1";
       $ctrlclasse=1;
        break;
   }
if ($row[dia]==substr($today,0,2)) { $nivergif ="<img border=0 src='../images/niver.gif'>"; }
else { $nivergif =""; }
	echo '	<tr>
      		<td width=10% class='.$classe.' align=center>'.$row[dia].'</td>
            <td width=90% class='.$classe.'><a href=contatos.php?id='.$row[id].'>'.$row[nome].' '.$nivergif.'</a></td>
            </tr> ';
          }
    echo '<tr></tr></table></td></tr></table><br><br><br>';

 ?>
<iframe width="180" height="190" align="center" frameborder="0" scrolling="no" name="calendario" src=calendar.php?mo=<?=substr($today,3,2)?>&yr=<?=substr($today,6,4)?>> </iframe>

</table>   <br><br>
<?include "../aempresa/rodape.php";?>
