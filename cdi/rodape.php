<?
	$mtime2 = explode(" ", microtime());
	$endtime = $mtime2[0] + $mtime2[1];
	$totaltime = $endtime - $starttime;
	$totaltime = number_format($totaltime, 7);

echo "<br><br><center><font size=1>$helpdesk_name<br>";
echo "Gerência de Tecnologia da Infomação - </b> v$versaocdi<br>";
echo "Processado em: $totaltime segundos, $queries Queries<br>";
echo "</font> </center>";

?>