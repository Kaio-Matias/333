<?
require_once "../common/config.php";
require_once "../common/common.php";
require_once "../common/config.estrategia.php";
require_once "../common/common.estrategia.php";
require_once "../common/config.gerotina.php";
require_once "../common/config.projetos.php";
require_once "../common/common.projetos.php";
require_once "../common/config.novogerotina.php";
require_once "../common/common.novogerotina.php";
$transacao = "MEINDEX";
require "../common/login.php";

if (!isset($mes)) {
	$mes = $MEINDEX[mes]; 
	$ano = $MEINDEX[ano]; 
}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0//EN" "http://www.w3.org/TR/REC-html40/strict.dtd">
<html>
<head>
<meta name="author" content="Saulo Cavalcante">
<title>Mapa da Estratégia</title>
<link href="../Intranet_Style.css" rel="stylesheet" type="text/css">
</head>
<?
$result = execsql("select nome from $mysql_indicador_table where idindicador = '$ind'");
$row = mysql_fetch_array($result);
?>
<table width="650" border="0" cellpadding="2" cellspacing="0" align="center">
  <tr><form name="adicionar" method="post" action="">
	<td align="center" class="tdcabecalho"><b>Exibir Indicador</b></td>
  </tr>
  <tr>
	<td align="center" bgcolor="#F5F5F5"><b>Mês/Ano: <?=$mes."/".$ano?></b>
	  <table border="0" align="center" width="100%">
		<tr> 
		  <td align="right" class="tdsubcabecalho1"><b>Nome: </b></td>
		  <td align="left"><?=$row[0]?></td>
		</tr>
		<tr> 
		  <td width="150" align="right" class="tdsubcabecalho1"><b>Ind. G.R.: </b></td>
		  <td colspan="3" align="left">

<?
$ugb = "";
$result = execsql("select idindicadorref, idugb from $mysql_indicadorref_table where idindicador = '$ind'");
while($row = mysql_fetch_array($result)){
	$result2 = execsql("select a.idugb, b.nome, c.nome, a.idestrutura from $mysql_estugb_table a, $mysql_ugb_table b, $mysql_indicadores_table c where a.idindicador = c.idindicador and a.idindicador = '$row[0]' and a.idugb = '$row[1]' and a.idugb = b.idugb and b.virtual != '1' order by c.nome");
	while($row2 = mysql_fetch_array($result2)){
		$indicador = "<b>".$row2[2]."</b><br>";
		$ugb .= " &nbsp; - ".$row2[1]." (".mostrarvalor(totalizar($row2[3],$mes,$ano,'nao')).")<br>";
	}
}
echo $indicador.$ugb;
?>

		  </td>
		</tr>
		<tr> 
		  <td align="right" class="tdsubcabecalho1"><b>Metas: </b></td>
		  <td align="center">
					<?
					$result = execsql("select a.mes, a.ano, b.meta from $mysql_metama_table a left join $mysql_indicadormeta_table b on (a.mes = b.mes and a.ano = b.ano and idindicador = '$ind') where a.mostar = '1' group by a.mes, a.ano order by a.mes ,a.ano");
					while($row = mysql_fetch_row($result)){
						$meses[$row[0]] = $row[0];
						$anos[$row[1]] = $row[1];
						$valor[$row[0]][$row[1]] = $row[2];
					}
					echo "<table border=0 cellpadding=1 cellspacing=1><tr><td align=\"center\"></td>";
					 foreach ($anos as $ano) {
						 echo "<td align=\"center\" class=\"tdcabecalho\" colspan='2'>$ano</td><td align=\"center\" class=\"tdcabecalho\" rowspan='100%'></td>";
					  }
					 echo "</tr><tr><td align=\"center\"></td>";
					 foreach ($anos as $ano) {
						 echo "<td align=\"center\" class=\"tdcabecalho\" width='100'>Meta</td>";
						 echo "<td align=\"center\" class=\"tdcabecalho\" width='100'>Real</td>";
					  }
					  echo "</tr>";
					 foreach ($meses as $mes) {
						 echo "<tr class=\"tddetalhe1\"><td align=\"center\" class=\"tdcabecalho\"><b>".mesreferencia($mes)."</b></td>";
						 foreach ($anos as $ano) {
							 echo "<td align=\"center\">".mostrarvalor($valor[$mes][$ano])."</td>";
							 echo "<td align=\"center\"><a href='?mes=$mes&ano=$ano&ind=$ind'>".mostrarvalor(CalcularIndicador($ind,$mes,$ano))."</a></td>";
						  }
						  echo "</tr>";
					  }
					  echo "</table>";
					?>
		  </td>
		</tr>
	  </table>
	</td>
  </tr>
</table>