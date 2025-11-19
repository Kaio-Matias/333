<?
include "cabecalho.php";

$data1 = substr($inforelat[data],0,10);
$data2 = substr($inforelat[data],15,10);
$dia1 =	substr($data1,0,2); $dia2 = substr($data2,0,2);
$mes1 =	substr($data1,3,2); $mes2 = substr($data2,3,2);
$ano1 = substr($data1,6,4); $ano2 = substr($data2,6,4);
$qntsem = ($qntsemanas)+3;
/*
foreach ($semanas as $dias) { $prazos[] = " a.data >= '$ano-$mes-".substr($dias[0],0,2)."' and a.data <= '$ano-$mes-".substr($dias[1],0,2)."' "; } 

foreach ($prazos as $prazo => $prazo2) { 	
	$select    .= ", SUM(IF($prazo2 and $wcodtipofatura,a.valliquido,0))";
}
*/
//if($cookie_name == 'james.reig') {
   $pro = $inforelatw[promotor];
   $cli = '';
   if ($pro != ''){
     $sql = "select codcliente from $mysql_promotorcli_table a where mes =".$mes1." and ano = ".$ano1." ".$pro." order by codcliente";
     $result = execsql($sql);
     $cli = ' and a.codcliente in (';
     while($row = mysql_fetch_row($result)){
         $cli .= "'".trim($row[0]," ")."',";
     }
     $cli .= ')';
     $cli = str_replace(",)",")",$cli);
   }
//}
if ($cli == ' and a.codcliente in ()') $cli = '';

$sqlmes = execsql("select distinct concat(ano,mes), mes, ano from $mysql_resumo_table where data>='$ano1-$mes1-$dia1' and data<='$ano2-$mes2-$dia2' order by concat(ano,mes)");

$i = 0;
while($row = mysql_fetch_row($sqlmes)) {
	$arrmes[$i] = $row[0];
	$colmes[$i] = date("M",mktime(0,0,0,$row[1],1,1))."/".$row[2];
	$i++;
}

$ncol = count($colmes) * 3 + 3;

$wfilial = str_replace(", ","', '",$inforelat[codfilial]);
$wcanal = str_replace(", ","', '",$inforelat[codcanal]);
$wproduto = str_replace(", ","', '",$inforelat[codproduto]);
if ($wproduto != "") 
	$wproduto = " and codproduto in ('".$wproduto."')";

$wuf = str_replace(", ","', '",$inforelat[uf]);
if ($wuf != "") $wuf = " and uf in ('".$wuf."')";

$wvend = str_replace(", ","', '",$inforelat[codvendedor]); 
if ($wvend != "") 
	$wvend = " and codvendedor in ('".$wvend."')";
$wcodtipofatura = str_replace(", ","', '",$inforelat[codtipofatura]); 
$wcodtipofatura = " tipofatura in ('ED1B','ED2B','ED3B','ED4B','EDAC','EDAI','EDBM','EDEG','EDOA','EPER','ZPER','ERG','ZRG','ERGM','ZD1B','ZD2B','ZD3B','ZD4B','ZDBM','ZDEG','ZDOA','ZRB1','ZRBO','ZRGM') ";
//if ($wcodtipofatura != "")
//	$wcodtipofatura = " tipofatura in ('".$wcodtipofatura."')";

foreach ($arrmes as $mes) {
	$select    .= ", SUM(IF(concat(ano,mes)='$mes' and $wcodtipofatura,a.valliquido,0)), SUM(IF(concat(ano,mes)='$mes' and tipofatura $bonificacao,a.valliquido,0)) ";
}
?>
<body onload="collapseAllRows();"> 
<SCRIPT LANGUAGE="JavaScript">
function small_window(myurl,tela) {
	var newWindow;
	var props = 'scrollBars=yes,resizable=yes,toolbar=no,menubar=no,location=no,directories=no,width=680,height=400';
	newWindow = window.open(myurl, tela, props);
}
</script>
<?

if (isset($detalhe)) {
	$where = "codfilial in ($codfilial)";
	$where .= " and codcanal in ($codcanal)";
	$where .= $wvend;
	if (isset($codvendedor)) $where .= " and codvendedor = '$codvendedor'";
	echo '<table width="640" border="0" align="center" cellpadding="2" cellspacing="1" bordercolor="#000000">';

	if ($detalhe == "sim") {
		echo '
		  <tr> 
			<td nowrap '.$cores[tdcabecalho].' align="center"><font color="#FFFFFF" size="0"><b>Tipo Faturamento</b></font></td>
			<td width="200" nowrap '.$cores[tdcabecalho].' align="center"><font color="#FFFFFF" size="0"><b>Valor</b></font></td>
		  </tr>';

		$sql = "SELECT tipofatura, sum(valliquido)
				FROM $mysql_resumo_table a
				where $where
				  and data>='$ano1-$mes1-$dia1' and data<='$ano2-$mes2-$dia2' and $wcodtipofatura
				group by a.tipofatura";
		
		//echo $sql;

		$result = execsql($sql);
		while($row = mysql_fetch_row($result)){
		echo '
			  <tr> 
				<td nowrap '.$cores[tdsubcabecalho1].' align="center"><font size="0"><b>'.$row[0].'</b></font></td>
				<td width="200" nowrap '.$cores[tdsubcabecalho1].' align="right"><font size="0">'.number_format($row[1],'2',',','.').'</font></td>
			  </tr>';
		}
	} elseif ($detalhe == "cliente") {
		echo '
		  <tr> 
			<td nowrap '.$cores[tdcabecalho].' align="center"><font color="#FFFFFF" size="0"><b>Clientes</b></font></td>
			<td width="100" nowrap '.$cores[tdcabecalho].' align="center"><font color="#FFFFFF" size="0"><b>Valor Bon.</b></font></td>
			<td width="100" nowrap '.$cores[tdcabecalho].' align="center"><font color="#FFFFFF" size="0"><b>Valor Fat.</b></font></td>
			<td width="100" nowrap '.$cores[tdcabecalho].' align="center"><font color="#FFFFFF" size="0"><b>%</b></font></td>
		  </tr>';

		$sql = "SELECT codcliente, sum(if(".str_replace('tipofatura','codtipofatura',$wcodtipofatura).",valorbruto+valordesconto+valoradicional,0) ) dev
		, sum( if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional,0) )
				FROM $mysql_vendas_table a
				where ".str_replace('codcanal','codgrpcliente',$where)."
				  and datafatura >= '".$ano1.$mes1."01' and datafatura <= '".$ano2.$mes2."31' and codtipofatura not in ('ZVTF') $cli
				group by a.codcliente having dev <> 0 order by dev desc";
		//echo $sql;
		$result = execsql($sql);
		while($row = mysql_fetch_row($result)){
		echo '
			  <tr> 
				<td nowrap '.$cores[tdsubcabecalho1].' align="left"><font size="0"><b>'.Mostrarcliente($row[0]).'</b></font></td>
				<td width="100" nowrap '.$cores[tdsubcabecalho1].' align="right"><font size="0">'.number_format($row[1],'2',',','.').'</font></td>
				<td width="100" nowrap '.$cores[tdsubcabecalho1].' align="right"><font size="0">'.number_format($row[2],'2',',','.').'</font></td>
				<td width="100" nowrap '.$cores[tdsubcabecalho1].' align="right"><font size="0">'.@number_format($row[1]/$row[2]*100,'2',',','.').'%</font></td>
			  </tr>';
			  $bon += $row[1];
			  $fat += $row[2];
		}
		echo '
		  <tr> 
			<td nowrap '.$cores[tdcabecalho].' align="center"><font color="#FFFFFF" size="0"><b>TOTAL</b></font></td>
			<td width="100" nowrap '.$cores[tdcabecalho].' align="center"><font color="#FFFFFF" size="0"><b>'.number_format($bon,'2',',','.').'</b></font></td>
			<td width="100" nowrap '.$cores[tdcabecalho].' align="center"><font color="#FFFFFF" size="0"><b>'.number_format($fat,'2',',','.').'</b></font></td>
			<td width="100" nowrap '.$cores[tdcabecalho].' align="center"><font color="#FFFFFF" size="0"><b>'.number_format($bon/$fat*100,'2',',','.').'</b></font></td>
		  </tr>';

	} elseif ($detalhe == "motivo") {
		echo '
		  <tr> 
			<td nowrap '.$cores[tdcabecalho].' align="center"><font color="#FFFFFF" size="0"><b>Motivo</b></font></td>
			<td width="100" nowrap '.$cores[tdcabecalho].' align="center"><font color="#FFFFFF" size="0"><b>Qnt.</b></font></td>
			<td width="100" nowrap '.$cores[tdcabecalho].' align="center"><font color="#FFFFFF" size="0"><b>Valor</b></font></td>
		  </tr>';

		$sql = "SELECT motivo, sum(quantidade), sum(valorbruto+valordesconto+valoradicional) FROM $mysql_vendas_table a
				where ".str_replace('codcanal','codgrpcliente',$where)."
				  and datafatura >= '".$ano.$mes."01' and datafatura <= '".$ano.$mes."31' and ".str_replace('tipofatura','codtipofatura',$wcodtipofatura)."
				 $cli group by a.motivo";
		$result = execsql($sql);
		while($row = mysql_fetch_row($result)){
			echo '
			  <tr> 
				<td nowrap '.$cores[tdsubcabecalho1].' align="left"><font size="0"><b>'.$row[0].'</b></font></td>
				<td nowrap '.$cores[tdsubcabecalho1].' align="right"><font size="0">'.number_format($row[1],'0',',','.').'</font></td>
				<td nowrap '.$cores[tdsubcabecalho1].' align="right"><font size="0">'.number_format($row[2],'2',',','.').'</font></td>
			  </tr>';
			$sql = "SELECT codproduto, sum(quantidade), sum(valorbruto+valordesconto+valoradicional)
					FROM $mysql_vendas_table a
					where ".str_replace('codcanal','codgrpcliente',$where)." and datafatura >= '".$ano.$mes."01' and datafatura <= '".$ano.$mes."31'
					  and ".str_replace('tipofatura','codtipofatura',$wcodtipofatura)." and motivo = '$row[0]' $cli group by a.codproduto";
			$result2 = execsql($sql);
			while($row2 = mysql_fetch_row($result2)){
			echo '
			  <tr> 
				<td nowrap '.$cores[tddetalhe1].' align="left"><font size="0"><b>&nbsp; &nbsp;'.Mostrarproduto($row2[0]).'</b></font></td>
				<td nowrap '.$cores[tddetalhe1].' align="right"><font size="0">'.number_format($row2[1],'0',',','.').'</font></td>
				<td nowrap '.$cores[tddetalhe1].' align="right"><font size="0">'.number_format($row2[2],'2',',','.').'</font></td>
			  </tr>';
			}
		}
	}


	echo '</table>';

} else {
	echo '
		<table width="740" border="0" align="center" cellpadding="2" cellspacing="1" bordercolor="#000000">
		  <tr> 
			<td nowrap '.$cores[tdcabecalho].' align="center" colspan="4"><font size="0" color="#FFFFFF"><b>Estrutura</b></font></td>';
			foreach ($colmes as $mes) {
			  echo '<td nowrap '.$cores[tdcabecalho].' align="center" colspan="3"><font size="0" color="#FFFFFF"><b>'.$mes.'</b></font></td>';
			}
	echo '
		  <tr> 
			<td nowrap '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>Filial/Canal/Sup./Vend.</b></font></td>
			<td nowrap '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>TF</b></font></td>
			<td nowrap '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>CL</b></font></td>
			<td nowrap '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>MD</b></font></td>';
			foreach ($colmes as $mes) {
			  echo '
					<td nowrap '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>Bonif.</b></font></td>
					<td nowrap '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>Fat.</b></font></td>
					<td nowrap '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>%</b></font></td>
					';
			}
	echo'</tr>';
		$xls .= '
		<table width="740" border="0" align="center" cellpadding="2" cellspacing="1" bordercolor="#000000">
		  <tr> 
			<td nowrap '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>Estrutura</b></font></td>
			<td nowrap '.$cores[tdcabecalho].' align="center" colspan="'.$ncol.'"><font size="0" color="#FFFFFF"><b>Valor</b></font></td>
		  </tr>
		  <tr> 
			<td nowrap '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>Filial/Canal/Sup./Vend.</b></font></td>';
		foreach ($colmes as $mes) {
		  $xls .= '<td nowrap '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>'.$mes.'</b></font></td>';
		}
			$xls .= '
			<td nowrap '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>Total</b></font></td>
			<td nowrap '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>Total Fat.</b></font></td>
			<td nowrap '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>%</b></font></td>
		  </tr>';

	$sql = "SELECT a.codfilial $select, SUM(IF($wcodtipofatura,a.valliquido,0)), SUM(IF(tipofatura $bonificacao,a.valliquido,0)), sum(a.valliquido)
			FROM  $mysql_resumo_table a
			where a.codfilial in ('$wfilial') and a.codcanal in ('$wcanal') $wvend $wuf $wproduto
			  and a.codvendedor and  a.codfilial and data>='$ano1-$mes1-$dia1' and data<='$ano2-$mes2-$dia2'
			group by a.codfilial";
	//echo $sql;

	$result = execsql($sql);
	while($row = mysql_fetch_row($result)){
		$i = 1;
		echo '
			  <tr id="'.$row[0].'"> 
				<td nowrap '.$cores[tdsubcabecalho1].' align="left"><font size="0"><a href="#" onclick="toggleRows(this)" class="folder"><b>'.MostrarFilial($row[0]).'</b></a></font></td>
				<td nowrap '.$cores[tdsubcabecalho1].' align="center"><font size="0"><a href="javascript:small_window(\''.$_SERVER["REQUEST_URI"].'&detalhe=sim&codfilial='.$row[0].'&codcanal='.str_replace("'","",$wcanal).'\',\''.$row[0].'\');"><img src="../../images/ver.gif" border="0" alt="Ver Tipo de Fatura"></a></font></td>
				<td nowrap '.$cores[tdsubcabecalho1].' align="center"><font size="0"><a href="javascript:small_window(\''.$_SERVER["REQUEST_URI"].'&detalhe=cliente&codfilial='.$row[0].'&codcanal='.str_replace("'","",$wcanal).'\',\''.$row[0].'\');"><img src="../../images/ver.gif" border="0" alt=" Ver Cliente"></a></font></td>
				<td nowrap '.$cores[tdsubcabecalho1].' align="center"><font size="0"><a href="javascript:small_window(\''.$_SERVER["REQUEST_URI"].'&detalhe=motivo&codfilial='.$row[0].'&codcanal='.str_replace("'","",$wcanal).'\',\''.$row[0].'\');"><img src="../../images/ver.gif" border="0" alt="Ver Motivos"></a></font></td>';
		$xls .= '<tr><td nowrap bgcolor="#99CCFF" align="left"><font size="0"><b>'.MostrarFilial($row[0]).'</b></font></td>';

			foreach ($arrmes as $mes) {
				echo '
				    <td nowrap '.$cores[tdsubcabecalho1].' align="right"><font size="0">'.number_format($row[$i],'2',',','.').'</font></td>
					<td nowrap '.$cores[tdsubcabecalho1].' align="right"><font size="0">'.number_format($row[$i+1],'2',',','.').'</font></td>
					<td nowrap '.$cores[tdsubcabecalho1].' align="right"><font size="0">'.porcento($row[$i],$row[$i+1]).'</font></td>';

				$xls .= '<td nowrap bgcolor="#99CCFF" align="right"><font size="0">'.number_format($row[$i],'2',',','.').'</font></td>';
				$totalbon[$mes] += $row[$i];
				$totalfat[$mes] += $row[$i+1];
				$i+=2;
			}
		echo'</tr>';
		$i--;
		$xls .= '
				<td nowrap bgcolor="#99CCFF" align="right"><font size="0">'.number_format($row[$i],'2',',','.').'</font></td>
				<td nowrap bgcolor="#99CCFF" align="right"><font size="0">'.number_format($row[++$i],'2',',','.').'</font></td>
				<td nowrap bgcolor="#99CCFF" align="right"><font size="0">'.porcento($row[--$i],$row[++$i]).'</font></td>
			  </tr>';

		$sql = "SELECT codcanal $select, SUM(IF($wcodtipofatura,a.valliquido,0)), SUM(IF(tipofatura $bonificacao,a.valliquido,0)), sum(a.valliquido)
				FROM $mysql_resumo_table a
				where codfilial = '$row[0]' and codcanal in ('$wcanal') $wvend $wuf $wproduto
				  and data>='$ano1-$mes1-$dia1' and data<='$ano2-$mes2-$dia2'
				group by a.codcanal";

		$result2 = execsql($sql);
		while($row2 = mysql_fetch_row($result2)){
			$i2 = 1;
			echo '
				  <tr id="'.$row[0].'-'.$row2[0].'"> 
					<td nowrap '.$cores[tddetalhe1].' align="left"><font size="0">&nbsp;&nbsp;<a href="#" onclick="toggleRows(this)" class="folder"><b>'.MostrarCanal($row2[0]).'</b></a></font></td>
					<td nowrap '.$cores[tddetalhe1].' align="center"><font size="0"><a href="javascript:small_window(\''.$_SERVER["REQUEST_URI"].'&detalhe=sim&codfilial='.$row[0].'&codcanal='.$row2[0].'\',\''.$row[0].$row2[0].'\');"><img src="../../images/ver.gif" border="0" alt="Ver Tipo de Fatura"></a></font></td>
					<td nowrap '.$cores[tddetalhe1].' align="center"><font size="0"><a href="javascript:small_window(\''.$_SERVER["REQUEST_URI"].'&detalhe=cliente&codfilial='.$row[0].'&codcanal='.$row2[0].'\',\''.$row[0].$row2[0].'\');"><img src="../../images/ver.gif" border="0" alt="Ver Clientes"></a></font></td>
					<td nowrap '.$cores[tddetalhe1].' align="center"><font size="0"><a href="javascript:small_window(\''.$_SERVER["REQUEST_URI"].'&detalhe=motivo&codfilial='.$row[0].'&codcanal='.$row2[0].'\',\''.$row[0].$row2[0].'\');"><img src="../../images/ver.gif" border="0" alt="Ver Motivos"></a></font></td>';
			$xls .= '<tr><td nowrap '.$cores[tdsubcabecalho1].' align="left"><font size="0">&nbsp;&nbsp;<b>'.MostrarCanal($row2[0]).'</b></font></td>';

			foreach ($colmes as $mes) {
				echo '
				    <td nowrap '.$cores[tddetalhe1].' align="right"><font size="0">'.number_format($row2[$i2],'2',',','.').'</font></td>
					<td nowrap '.$cores[tddetalhe1].' align="right"><font size="0">'.number_format($row2[$i2+1],'2',',','.').'</font></td>
					<td nowrap '.$cores[tddetalhe1].' align="right"><font size="0">'.porcento($row2[$i2],$row2[$i2+1]).'</font></td>';
				$xls .= '<td nowrap '.$cores[tdsubcabecalho1].' align="right"><font size="0">'.number_format($row2[$i2],'2',',','.').'</font></td>';
				$i2+=2;
			}
			echo'</tr>';
			$i2--;
			$xls .= '
					<td nowrap '.$cores[tdsubcabecalho1].' align="right"><font size="0">'.number_format($row2[$i2],'2',',','.').'</font></td>
					<td nowrap '.$cores[tdsubcabecalho1].' align="right"><font size="0">'.number_format($row2[++$i2],'2',',','.').'</font></td>
					<td nowrap '.$cores[tdsubcabecalho1].' align="right"><font size="0">'.porcento($row2[--$i2],$row2[++$i2]).'</font></td>
				  </tr>';

			$sql = "SELECT a.codvendedor $select, SUM(IF($wcodtipofatura,a.valliquido,0)), SUM(IF(tipofatura $bonificacao,a.valliquido,0)), sum(a.valliquido)
					FROM $mysql_resumo_table a
					where a.codfilial = '$row[0]' and a.codcanal  = '$row2[0]' $wvend $wuf $wproduto
					  and data>='$ano1-$mes1-$dia1' and data<='$ano2-$mes2-$dia2'
					group by a.codvendedor";
			
			$result3 = execsql($sql);
			while($row3 = mysql_fetch_row($result3)){
				$i3 = 1;
				echo '
					  <tr id="'.$row[0].'-'.$row2[0].'-'.$row3[0].'"> 
						<td nowrap '.$cores[tdfundo].' align="left"><font size="0">&nbsp;&nbsp;&nbsp;&nbsp;<b>'.MostrarVendedor($row3[0]).'</b></font></td>
						<td nowrap '.$cores[tdfundo].' align="center"><font size="0"><a href="javascript:small_window(\''.$_SERVER[REQUEST_URI].'&detalhe=sim&codfilial='.$row[0].'&codcanal='.$row2[0].'&codvendedor='.$row3[0].'\',\''.$row[0].$row2[0].$row3[0].'\');"><img src="../../images/ver.gif" border="0" alt="Ver Tipo de Fatura"></a></font></td>
						<td nowrap '.$cores[tdfundo].' align="center"><font size="0"><a href="javascript:small_window(\''.$_SERVER[REQUEST_URI].'&detalhe=cliente&codfilial='.$row[0].'&codcanal='.$row2[0].'&codvendedor='.$row3[0].'\',\''.$row[0].$row2[0].$row3[0].'\');"><img src="../../images/ver.gif" border="0" alt="Ver Clientes"></a></font></td>
						<td nowrap '.$cores[tdfundo].' align="center"><font size="0"><a href="javascript:small_window(\''.$_SERVER[REQUEST_URI].'&detalhe=motivo&codfilial='.$row[0].'&codcanal='.$row2[0].'&codvendedor='.$row3[0].'\',\''.$row[0].$row2[0].$row3[0].'\');"><img src="../../images/ver.gif" border="0" alt="Ver Motivos"></a></font></td>';
				$xls .= '<tr><td nowrap '.$cores[tdfundo].' align="left"><font size="0">&nbsp;&nbsp;&nbsp;&nbsp;<b>'.MostrarVendedor($row3[0]).'</b></font></td>';
				foreach ($colmes as $mes) {
					echo '
					    <td nowrap '.$cores[tdfundo].' align="right"><font size="0">'.number_format($row3[$i3],'2',',','.').'</font></td>
						<td nowrap '.$cores[tdfundo].' align="right"><font size="0">'.number_format($row3[$i3+1],'2',',','.').'</font></td>
						<td nowrap '.$cores[tdfundo].' align="right"><font size="0">'.porcento($row3[$i3],$row3[$i3+1]).'</font></td>';
					$xls .= '<td nowrap '.$cores[tdfundo].' align="right"><font size="0">'.number_format($row3[$i3],'2',',','.').'</font></td>';
					$i3+=2;
				}
				echo'</tr>';
				$i3--;
				$xls .= '
						<td nowrap '.$cores[tdfundo].' align="right"><font size="0">'.number_format($row3[$i3],'2',',','.').'</font></td>
						<td nowrap '.$cores[tdfundo].' align="right"><font size="0">'.number_format($row3[++$i3],'2',',','.').'</font></td>
						<td nowrap '.$cores[tdfundo].' align="right"><font size="0">'.porcento($row3[--$i3],$row3[++$i3]).'</font></td>
					  </tr>';
			}
		}
	}
		echo '
			  <tr id="TOTAL"> 
				<td nowrap '.$cores[tdsubcabecalho1].' align="left"><font size="0"><a href="#" onclick="toggleRows(this)" class="folder"><b>TOTAL</b></a></font></td>
				<td nowrap '.$cores[tdsubcabecalho1].' align="center"><font size="0"><a href="javascript:small_window(\''.$_SERVER["REQUEST_URI"].'&detalhe=sim&codfilial='.str_replace("'","",$wfilial).'&codcanal='.str_replace("'","",$wcanal).'\',\''.$row[0].'\');"><img src="../../images/ver.gif" border="0" alt="Ver Tipo de Fatura"></a></font></td>
				<td nowrap '.$cores[tdsubcabecalho1].' align="center"><font size="0"><a href="javascript:small_window(\''.$_SERVER["REQUEST_URI"].'&detalhe=cliente&codfilial='.str_replace("'","",$wfilial).'&codcanal='.str_replace("'","",$wcanal).'\',\''.$row[0].'\');"><img src="../../images/ver.gif" border="0" alt="Ver Clientes"></a></font></td>
				<td nowrap '.$cores[tdsubcabecalho1].' align="center"><font size="0"><a href="javascript:small_window(\''.$_SERVER["REQUEST_URI"].'&detalhe=motivo&codfilial='.str_replace("'","",$wfilial).'&codcanal='.str_replace("'","",$wcanal).'\',\''.$row[0].'\');"><img src="../../images/ver.gif" border="0" alt="Ver Motivos"></a></font></td>';
				foreach ($arrmes as $mes) {
					echo '
					    <td nowrap '.$cores[tdsubcabecalho1].' align="right"><font size="0">'.number_format($totalbon[$mes],'2',',','.').'</font></td>
						<td nowrap '.$cores[tdsubcabecalho1].' align="right"><font size="0">'.number_format($totalfat[$mes],'2',',','.').'</font></td>
						<td nowrap '.$cores[tdsubcabecalho1].' align="right"><font size="0">'.porcento($totalbon[$mes],$totalfat[$mes]).'</font></td>';
				}
		echo'</tr>';

		$sql = "SELECT a.codcanal $select, SUM(IF($wcodtipofatura,a.valliquido,0)), SUM(IF(tipofatura $bonificacao,a.valliquido,0)), sum(valliquido)
				FROM  $mysql_resumo_table a
				where a.codfilial in ('$wfilial') and a.codcanal in ('$wcanal') $wvend $wuf $wproduto
					and data>='$ano1-$mes1-$dia1' and data<='$ano2-$mes2-$dia2'  
					group by a.codcanal";
		$result2 = execsql($sql);
		while($row2 = mysql_fetch_row($result2)){
			$i2 = 1;
			echo '
				  <tr id="TOTAL-'.$row2[0].'"> 
					<td nowrap '.$cores[tddetalhe1].' align="left"><font size="0">&nbsp;&nbsp;<a href="#" onclick="toggleRows(this)" class="folder"><b>'.MostrarCanal($row2[0]).'</b></a></font></td>
					<td nowrap '.$cores[tddetalhe1].' align="center"><font size="0"><a href="javascript:small_window(\''.$_SERVER["REQUEST_URI"].'&detalhe=sim&codfilial='.$row[0].'&codcanal='.$row2[0].'\',\''.$row[0].$row2[0].'\');"><img src="../../images/ver.gif" border="0" alt="Ver Tipo de Fatura"></a></font></td>
					<td nowrap '.$cores[tddetalhe1].' align="center"><font size="0"><a href="javascript:small_window(\''.$_SERVER["REQUEST_URI"].'&detalhe=cliente&codfilial='.$row[0].'&codcanal='.$row2[0].'\',\''.$row[0].$row2[0].'\');"><img src="../../images/ver.gif" border="0" alt="Ver Clientes"></a></font></td>
					<td nowrap '.$cores[tddetalhe1].' align="center"><font size="0"><a href="javascript:small_window(\''.$_SERVER["REQUEST_URI"].'&detalhe=motivo&codfilial='.$row[0].'&codcanal='.$row2[0].'\',\''.$row[0].$row2[0].'\');"><img src="../../images/ver.gif" border="0" alt="Ver Motivos"></a></font></td>';
				foreach ($colmes as $mes) {
				  echo '
					    <td nowrap '.$cores[tddetalhe1].' align="right"><font size="0">'.number_format($row2[$i2],'2',',','.').'</font></td>
						<td nowrap '.$cores[tddetalhe1].' align="right"><font size="0">'.number_format($row2[$i2+1],'2',',','.').'</font></td>
						<td nowrap '.$cores[tddetalhe1].' align="right"><font size="0">'.porcento($row2[$i2],$row2[$i2+1]).'</font></td>';
					$i2+=2;
				}
			echo'</tr>';
		}
	echo '</table>';
}
session_register ("xls");
include "rodape.php";

function semana($mes,$ano) {
	$inclui = 0; $e = 0;
	for ($i = 1; $i <= date("t",mktime(0,0,0,$mes,1,$ano)); $i++){

		$diasemana = date("w", mktime (0,0,0,$mes,$i,$ano));

		if (($diasemana == 0) && ($inclui > 2)) 
			{	$inclui = 0; $ultimodiaant = $ultimodia; $ultimodia = $diames;	}				// Adiciona os dias do inicio

		if (($diasemana == 3) && (isset($ultimodia)))
			{ $matriz[$e][0] = $primeirodiaant; $ultimodiaant = $ultimodia; $matriz[$e][1] = $ultimodia; $e++;}   // Fecha a semana

		$diames = date("d", mktime (0,0,0,$mes,$i,$ano))."/".$mes;

		if ($inclui == 0)
			{	$primeirodiaant = $primeirodia;	$primeirodia =  $diames;	}			// Inicia a Semana
		
		if (($diasemana <= 3) && (isset($ultimodia)) && (date("t",mktime(0,0,0,$mes,1,$ano)) == $i))
			{ $primeirodia = $primeirodiaant;  }

		$inclui++;
	}

//echo $ultimodia.$primeirodia.$primeirodiaant.$ultimodiaant;

	if (substr($ultimodiaant,0,2) < substr($primeirodiaant,0,2)) {
		$matriz[$e][0] = $primeirodiaant; $matriz[$e][1] = $diames;
	} else {
		$matriz[$e][0] = (substr($ultimodia,0,2)+1)."/".$mes; $matriz[$e][1] = $diames;
	}

	return $matriz;
}



function porcento($vreal,$vmeta) {
	if ($vreal == '0.00' or $vreal == '') $vreal = '1';
	if ($vreal < 0) $vreal = $vreal*-1;
	if ($vmeta == '0.00' or $vmeta == '') $vmeta = '1';
	if ($vmeta < 0) $vmeta = $vmeta*-1;
	if ((100*$vreal/$vmeta) > 999) $porcentagem = "999.99"; 
	elseif ((100*$vreal/$vmeta) < 0) $porcentagem = "0";
	else $porcentagem = (100*$vreal/$vmeta);

	return number_format($porcentagem,'2',',','.');
}
?>
<script language="javascript1.2">
// You probably should factor this out to a .js file
function toggleRows(elm) {
 var rows = document.getElementsByTagName("TR");
 elm.style.backgroundImage = "url(/branding/images/sstree/folder-closed.gif)";
 var newDisplay = "none";
 var thisID = elm.parentNode.parentNode.parentNode.id + "-";
 var matchDirectChildrenOnly = false;
 for (var i = 0; i < rows.length; i++) {
   var r = rows[i];
   if (matchStart(r.id, thisID, matchDirectChildrenOnly)) {
    if (r.style.display == "none") {
     if (document.all) newDisplay = "block"; //IE4+ specific code
     else newDisplay = "table-row"; //Netscape and Mozilla
     elm.style.backgroundImage = "url(/branding/images/sstree/folder-open.gif)";
    }
    break;
   }
 }
 if (newDisplay != "none") {
  matchDirectChildrenOnly = true;
 }
 for (var j = 0; j < rows.length; j++) {
   var s = rows[j];
   if (matchStart(s.id, thisID, matchDirectChildrenOnly)) {
     s.style.display = newDisplay;
     s.style.backgroundImage = "url(/branding/images/sstree/folder-closed.gif)";
   }
 }
}

function matchStart(target, pattern, matchDirectChildrenOnly) {
 var pos = target.indexOf(pattern);
 if (pos != 0) return false;
 if (!matchDirectChildrenOnly) return true;
 if (target.slice(pos + pattern.length, target.length).indexOf("-") >= 0) return false;
 return true;
}

function collapseAllRows() {
 var rows = document.getElementsByTagName("TR");
 for (var j = 0; j < rows.length; j++) {
   var r = rows[j];
   if (r.id.indexOf("-") >= 0) {
     r.style.display = "none";    
   }
 }
}
</script>
