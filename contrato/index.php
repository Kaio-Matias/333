<?

//set the start time so we can calculate how long it takes to load the page.
$mtime1 = explode(" ", microtime());
$starttime = $mtime1[0] + $mtime1[1];

require_once "../common/config.php";
require_once "../common/config.contrato.php";
require_once "../common/common.php";
require_once "../common/common.contrato.php";

$transacao = "CTINDEX";

require "../common/login.php";
$idusuario = getUserID($cookie_name);
?>
<html>
<head>
<title>Gestão de Contratos</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../Intranet_Style.css" rel="stylesheet" type="text/css">
<SCRIPT language=JavaScript src="../menu/menu_contrato.js" type=text/javascript></SCRIPT>
<SCRIPT language=JavaScript src="../menu/mmenu.js" type=text/javascript></SCRIPT>
<script language=javascript>
function small_window(myurl,tela) {
	var newWindow;
	var props = 'scrollBars=yes,resizable=yes,toolbar=no,menubar=no,location=no,directories=no,width=620,height=500';
	newWindow = window.open(myurl, tela, props);
}
function reload(url) {
	 location = 'index.php';
}
</script>
<BODY leftmargin="0" topmargin="0" rightmargin="0" bottommargin="0" marginwidth="0" marginheight="0" class=body>
<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr> 
    <td width="20"><img src="../images/contratosbarra1.jpg" width="100" height="32"></td>
    <td width="100%"><img src="../images/fundoverde.gif" width="100%" height="32"></td>
    <td width=69 ><img src="../images/barravaledouradoverde.gif" width="108" height="32"></td>
  </tr>
</table>
<br><br>
<body>
<table width="770" border="0" align="center">
  <tr> 
    <td align="center"><b>Gestão de Contratos</b></td>
  </tr>
  <tr> 
    <td>&nbsp;</td>
  </tr>
 <tr> 
<?

$i =0;

echo '
   <table width="740" border="0" align="center" cellpadding="2" cellspacing="1" bordercolor="#000000">
	<tr width="100" nowrap '.$cores[tdcabecalho2].' align="center"><font size="0" color="#FFFFFF"><b>Contratos</b></font></td>
    <br>
	<tr> 
		<td width="40" nowrap '.$cores[tdcabecalho].'  align="center"><font size="0" color="#FFFFFF"><b>Contrato</b></font></td>
	    <td width="30"  nowrap '.$cores[tdcabecalho].'  align="center"><font color="#FFFFFF" size="0"><b>Centro</b></font></td>
		<td width="15"  nowrap '.$cores[tdcabecalho].'  align="center"><font size="0" color="#FFFFFF"><b>Valor</b></font></td>
	</tr>';

	$result = execsql("SELECT codtipoacao FROM $mysql_processos_table a  GROUP BY codtipoacao");

	while($row = mysql_fetch_row($result)){
		echo '
		    <tr id="'.$row[0].'"> 
				<td nowrap '.$cores[tdsubcabecalho1].' align="left"><font size="0"><a href="#" onclick="toggleRows(this)" class="folder"><b>'.MostrarTipoacao($row[0]).'</b></a></font></td>
		  </tr>';
		$result2 = execsql("SELECT codprocesso,numero,tribunal,valor,codfilial,centro,codtipoacao FROM $mysql_processos_table where codtipoacao = '$row[0]' order by codfilial, codtipoacao");

		while($row2 = mysql_fetch_row($result2)){
			if ($i % 2) { $cor = $cores['tddetalhe1'];} else { $cor = $cores['tdfundo']; }	if ($i % 2) { $cor2 = $cores['tddetalhe2'];} else { $cor2 = ""; }
			echo '
				<td align="right" '.$cor.'><font size="0"></font></td>
	            <td align="left"><a href="javascript:small_window(\'fichaproc.php?id='.$row2[0].'&page=index.php\',\''.$row2[0].'\');">'.$row2[2].'</a></td>
				<td nowrap align="left" '.$cor.'><font size="0">'.MostrarFilial($row2[4]).'</font></td>
				<td nowrap align="center" '.$cor2.'><font size="0">'.number_format($row2[3],'2',',','.').'</font></td>
			  </tr>';
 		   $i++;
		}
	}
echo '
</table>';
?>

