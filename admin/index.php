<?

$mtime1 = explode(" ", microtime());
$starttime = $mtime1[0] + $mtime1[1];

require_once "../common/config.php";
require_once "../common/common.php";
$transacao = "ININDEX";
require "../common/login.php";
require_once "../common/style.php";

?>
<link href="../Intranet_Style.css" rel="stylesheet" type="text/css">
<SCRIPT language=JavaScript src="../menu/menu_admin.js" type=text/javascript></SCRIPT>
<SCRIPT language=JavaScript src="../menu/mmenu.js" type=text/javascript></SCRIPT>
<script language=javascript src="../menu/dragdrop.js"></script>

<BODY leftmargin="0" topmargin="0" rightmargin="0" bottommargin="0" marginwidth="0" marginheight="0" class=body>
<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr> 
    <td width="20"><img src="../images/adminbarra1.gif"></td>
    <td width="100%"><img src="../images/fundopreto.gif" width="100%" height="32"></td>
    <td width=69 ><img src="../images/barravaledouradopreto.gif" width="108" height="32"></td>
  </tr>
</table>
<br><br>
<table width="80%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr> 
    <td width="100%">
<?php

					switch($t){
						case ("ucriar"):
							require "ucriar.php";
							break;
						case ("umodif"):
							require "umodificar.php";
							break;
						case ("uliber"):
							require "uliberar.php";
							break;
						case ("gtipo"):
							require "gtipodegrupo.php";
							break;
						case ("gcriar"):
							require "gcriar.php";
							break;
						case ("aplic"):
							require "aplicacoes.php";
							break;
						case ("trans"):
							require "transacoes.php";
							break;
						case ("grptran"):
							require "grptransacoes.php";
							break;
						case ("usrtran"):
							require "usrtransacoes.php";
							break;
						case ("gucriar"):
							require "grupousr.php";
							break;
						case ("grpusr"):
							require "grpusuarios.php";
							break;
						case ("estorg"):
							require "estorg.php";
							break;
						case ("grpestorg"):
							require "grpestorg.php";
							break;
						case ("notic"):
							require "noticias.php";
							break;
						case ("local"):
							require "localidades.php";
							break;
						case ("evento"):
							require "eventos.php";
							break;
						case ("class"):
							require "classificados.php";
							break;
						default:
							require "info.php";
							break;
					}
		  
						  
					?>
</td></tr></table>
<br><br>	
<?php

if($enable_stats == 'on'){
	$mtime2 = explode(" ", microtime());
	$endtime = $mtime2[0] + $mtime2[1];
	$totaltime = $endtime - $starttime;
	$totaltime = number_format($totaltime, 7);

	echo "<br><center><font size=1>$helpdesk_name<br>";
	echo "Gerência de Tecnologia da Informação - </b> v$version<br>";
	echo "Processado em: $totaltime segundos, $queries Queries<br>";
	echo "</font> </center>";

}



?>

</BODY>

</HTML>
