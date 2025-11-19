<? 
$transacao = "GLINDEX";
require_once "../../common/config.php";
require_once "../../common/config.cockpit.php";
require_once "../../common/common.php";
require_once "../../common/common.cockpit.php";
require "../../common/login.php";

include "cabecalhogl.php";
require_once "../common/config.prestconta.php";

?>
<br>
<?
if (date("d") >= '02') {
	$mes = date("m");
	$ano = date("Y");
	$dia = date("d");
} else {
	$mes = date("m", mktime(0,0,0,date("m")-1,date("d"),date("Y")));
	$ano = date("Y", mktime(0,0,0,date("m")-1,date("d"),date("Y")));
	$dia = date("d", mktime (0,0,0,date("m"),0,date("Y")));
}

?>
<table width="750" border="0" align="center" cellpadding="2" cellspacing="0">
  <tr> 
	<td align="center" valign="top" colspan="7">
<?
echo'
	<table width="740" border="0" align="center" cellpadding="2" cellspacing="1" bordercolor="#000000">
	  <tr> 
		<td nowrap bgcolor="#FFCC33" align="center"><font size="0"><b>Unidade</b></font></td>
		<td nowrap bgcolor="#FFCC33" align="center"><font size="0"><b>Realizado</b></font></td>
		<td nowrap bgcolor="#FFCC33" align="center"><font size="0"><b>Orçado</b></font></td>
		<td nowrap bgcolor="#FFCC33" align="center"><font size="0"><b>Diferença</b></font></td>
		<td nowrap bgcolor="#FFCC33" align="center"><font size="0"><b>Desvio(%)</b></font></td>
		<td nowrap bgcolor="#FFCC33" align="center"><font size="0"><b>Peso</b></font></td>
	  </tr>';
$sql = "SELECT c.codigo, a.mes, a.ano, a.ccusto, a.classe, sum(a.valreal), sum(a.valplano) 
	                         FROM $mysql_despesas_table a, 
		     				      $mysql_ccustoest_table b, 
                                  $mysql_consolida_table c
					     where  a.mes = '$mes' and a.ano = '$ano' and a.ccusto = b.ccusto and 
						        b.estrutura = c.estrutura
						 group by c.codigo order by c.codigo";
$result = execsql($sql);
while($row = mysql_fetch_row($result)) {
	$totalreal += $row[4];
	$totalorca += $row[6];
}
while($row = mysql_fetch_row($result)) {

	echo '<tr '.$class.'>
	<td nowrap align="left"><a href="?codigo='.$row[0].'">';
	echo MostrarUnidade($row[0]);  echo '</a></td>
	<td nowrap align="right">'.number_format($row[5],'2',',','.').'</td>
	<td nowrap align="right">'.number_format($row[6],'2',',','.').'</td>
	<td nowrap align="right">'.@number_format(($row[5]-$row[6]),'2',',','.').'</td>
	<td nowrap align="right">'.@number_format((($row[5]-$row[6])/$row[6]*100),'2',',','.').'</td>
	<td nowrap align="right">'.@number_format((($row[5]-$row[6])/$row[5]*100),'2',',','.').'</td>
	<td nowrap align="right">'.@number_format(($row[5]/$totalfat*100),'2',',','.').'</td>
	</tr>';
}
	$row2 = mysql_fetch_row(execsql("SELECT valor,	porcento from $mysql_metafretefilial_table where mes = '$mes' and ano = '$ano' and codfilial = '9999'"));

	echo  '<tr class="tdsubcabecalho1"><td nowrap align="center"><b>CIA</b></td>
	        <td nowrap align="right">'.number_format($totalreal,'2',',','.').'</td>
	        <td nowrap align="right">'.number_format($totalorca,'2',',','.').'</td>
	        <td nowrap align="right">'.@number_format(($totalreal-$totalorca),'2',',','.').'</td>
	        <td nowrap align="right">'.@number_format((($totalreal-$totalorca)/$totalorca*100),'2',',','.').'</td>
	        <td nowrap align="right">'.@number_format((($totalreal-$totalorca)/$totalorca*100),'2',',','.').'</td>
	        <td nowrap align="right">'.@number_format((100),'2',',','.').'</td>
		   </tr>';
?>
	</table>
	</td>
</tr>
</table>
<?
/*
if (isset($codigo)) {
	
	echo '
	<br>
	<table width="700" border="0" align="center" cellpadding="2" cellspacing="1">
	  <tr class="tdcabecalho"><td colspan="100%" nowrap align="center"><b>';
	 echo MostrarUnidade($codigo); 
	echo '</b></td></tr>
	  <tr class="tdcabecalho">
		<td nowrap align="center"><b>Centro</b></td>
		<td nowrap align="center"><b>Faturamento</b></td>
		<td nowrap align="center"><b>Frete</b></td>
		<td nowrap align="center"><b>%</b></td>
		<td nowrap align="center"><b>Meta</b></td>
		<td nowrap align="center"><b>Kg/Tr.</b></td>
		<td nowrap align="center"><b>Meta</b></td>
	  </tr>';

	$sql = "SELECT classificacao, origem, sum(valorfretenf), sum(pesonf), sum(valorfretenf)/sum(pesonf), sum(valornf)  FROM $mysql_romfrete_table where datasaida >= '$ano-$mes-01' and datasaida <= '$ano-$mes-31' and transportador != '$semfrete' and codfilial = '$codfilial' group by classificacao, origem";
	$result = execsql($sql);
	while($row = mysql_fetch_row($result)) {
	
		$row2 = mysql_fetch_row(execsql("SELECT valor,	porcento from $mysql_metafrete_table where mes = '$mes' and ano = '$ano' and codfilial = '$codfilial' and centro = '$row[1]' and classificacao = '$row[0]'"));

		if ($row[0] != $class) {
			echo'
			  <tr class="tdsubcabecalho1">
				<td nowrap align="center" colspan="100%"><b>'.$classificacao[$row[0]].'</b></td>
			  </tr>';
		}
		echo '
		  <tr class="tddetalhe1">
			<td nowrap align="left">';
		  	if ($row[1] < '1006') echo MostrarFilial($row[1]); else echo Mostrarcentro($row[1]);
		  echo '</td>
			<td nowrap align="right">'.number_format($row[5],'2',',','.').'</td>
			<td nowrap align="right">'.number_format($row[2],'2',',','.').'</td>
			<td nowrap align="right">'.@number_format(($row[2]*100)/$row[5],'2',',','.').'</td>
			<td nowrap align="right">'.@number_format($row2[1],'2',',','.').'</td>
			<td nowrap align="right">'.@number_format($row[4],'4',',','.').'</td>
			<td nowrap align="right">'.@number_format($row2[0],'4',',','.').'</td>
		  </tr>';

		$class = $row[0];
	}

echo '		</table>';
}

*/

	$mtime2 = explode(" ", microtime());
	$endtime = $mtime2[0] + $mtime2[1];
	$totaltime = $endtime - $starttime;
	$totaltime = number_format($totaltime, 7);

	echo "<br><br><br><center><font size=1>$gvendas_name<br>";
	echo "Gerência de Tecnologia da Informação - </b> v$versaogvendas<br>";
	echo "Processado em: $totaltime segundos, $queries Queries<br>";
	echo "</font> </center>";
	?>