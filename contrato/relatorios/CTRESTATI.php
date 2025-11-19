<?
include "cabecalho.php";
$xls = '
 <table width="1100" border="0" align="center" cellpadding="2" cellspacing="1">
	<tr>
	<td '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>Categoria<b></td>
	<td '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>Unidade<b></td>
	<td '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>Razão Social<b></td>
	<td '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>Data início<b></td>
	<td '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>Data Final<b></td>
	<td '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>Data Crítica<b></td>
	<td '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>Valor<b></td>
	</tr>';


echo '
 <table width="1100" border="0" align="center" cellpadding="2" cellspacing="1">
	<tr>
	<td '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>Categoria<b></td>
	<td '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>Unidade<b></td>
	<td '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>Razão Social<b></td>
	<td '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>Data início<b></td>
	<td '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>Data Final<b></td>
	<td '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>Data Crítica<b></td>
	<td '.$cores[tdcabecalho].' align="center"><font size="0" color="#FFFFFF"><b>Valor<b></td>
	</tr>';


    $result = execsql("select a.codprocesso, a.numero, a.tribunal, a.vara, a.orgao, DATE_FORMAT(a.dtvalid,'%d/%m/%Y'), DATE_FORMAT(a.datprocesso,'%d/%m/%Y'), a.codtipoacao, a.valor, a.descricao, a.log, a.ativa, DATE_FORMAT(a.dtfabric,'%d/%m/%Y'), a.dtvalid, a.codfilial, a.unidade, a.quant, b.descricao from $mysql_processos_table a 
	INNER JOIN  $mysql_tipoacao_table b ON (a.codtipoacao = b.codtipoacao)
    where $where order by codtipoacao, dtfabric");
    $prod = '';
	
	while($row = mysql_fetch_row($result)) {
		$nprod = '';
		if ($prod == '') {
			$prod = $row[7];
            $nprod = Mostrartpacao($row[7]);
		}
		if ($prod != $row[7]) {
	    	echo "
	    	<tr>
		    <td ".$cores[tdcabecalho2]." align=\"left\"><font size=\"-2\">Total Contrato</a></td>
    		<td ".$cores[tdcabecalho2]." align=\"center\"><font size=\"-2\"></td>
    		<td ".$cores[tdcabecalho2]." align=\"center\"><font size=\"-2\"></td>
    		<td ".$cores[tdcabecalho2]." align=\"left\"  ><font size=\"-2\"></td>
     		<td ".$cores[tdcabecalho2]." align=\"center\"><font size=\"-2\"></td>
     		<td ".$cores[tdcabecalho2]." align=\"center\"><font size=\"-2\"></td>
	    	<td ".$cores[tdcabecalho2]." align=\"center\"><font size=\"-2\">".$totp."</td>
    		</tr>";
	    	$xls .= "
	    	<tr>
		    <td ".$cores[tdcabecalho1]." align=\"left\"><font size=\"-2\">Total Contrato</a></td>
    		<td ".$cores[tdcabecalho1]." align=\"center\"><font size=\"-2\"></td>
    		<td ".$cores[tdcabecalho1]." align=\"center\"><font size=\"-2\"></a></td>
    		<td ".$cores[tdcabecalho1]." align=\"left\"  ><font size=\"-2\"></td>
     		<td ".$cores[tdcabecalho1]." align=\"center\"><font size=\"-2\"></td>
     		<td ".$cores[tdcabecalho1]." align=\"center\"><font size=\"-2\"></td>
	    	<td ".$cores[tdcabecalho1]." align=\"center\"><font size=\"-2\">".$totp."</td>
    		</tr>";

			$prod = $row[14];
            $totp = 0;
            $nprod = Mostrartpacao($row[7]);
		}

		echo "
		<tr>
		<td ".$cores[tdsubcabecalho1]." align=\"left\"><font size=\"-2\">".$nprod."</a></td>
		<td ".$cores[tdsubcabecalho1]." align=\"center\"><font size=\"-2\">".$row[14]."</td>
		<td ".$cores[tdsubcabecalho1]." align=\"center\"><font size=\"-2\">".$row[3].'-'.$row[2]."</a></td>
		<td ".$cores[tdsubcabecalho1]." align=\"left\"  ><font size=\"-2\">".$row[12]."</td>
		<td ".$cores[tdsubcabecalho1]." align=\"center\"><font size=\"-2\">".$row[05]."</td>
		<td ".$cores[tdsubcabecalho1]." align=\"center\"><font size=\"-2\">".$row[06]."</td>
		<td ".$cores[tdsubcabecalho1]." align=\"center\"><font size=\"-2\">".number_format($row[8],'2',',','.')."</td>
		</tr>";
		$xls .= "
		<tr>
		<td ".$cores[tdsubcabecalho1]." align=\"left\"><font size=\"-2\">".Mostrartpacao($row[7])."</a></td>
		<td ".$cores[tdsubcabecalho1]." align=\"center\"><font size=\"-2\">".$row[14]."</td>
		<td ".$cores[tdsubcabecalho1]." align=\"center\"><font size=\"-2\">".$row[3].'-'.$row[2]."</a></td>
		<td ".$cores[tdsubcabecalho1]." align=\"left\"  ><font size=\"-2\">".$row[12]."</td>
		<td ".$cores[tdsubcabecalho1]." align=\"center\"><font size=\"-2\">".$row[05]."</td>
		<td ".$cores[tdsubcabecalho1]." align=\"center\"><font size=\"-2\">".$row[06]."</td>
		<td ".$cores[tdsubcabecalho1]." align=\"center\"><font size=\"-2\">".number_format($row[8],'2',',','.')."</td>
		</tr>";

		$total = $total + $row[8];
		$totp = $totp + $row[8];
		}
	    	echo "
	    	<tr>
	        <td ".$cores[tdcabecalho]." align=\"left\"><font color=\"#FFFFFF\" size=\"-2\">Total</a></td>
    		<td ".$cores[tdcabecalho]." align=\"center\"><font size=\"-2\"></td>
    		<td ".$cores[tdcabecalho]." align=\"center\"><font size=\"-2\"></a></td>
    		<td ".$cores[tdcabecalho]." align=\"left\"  ><font size=\"-2\"></td>
     		<td ".$cores[tdcabecalho]." align=\"center\"><font size=\"-2\"></td>
    		<td ".$cores[tdcabecalho]." align=\"center\"><font size=\"-2\"></td>
	    	<td ".$cores[tdcabecalho]." align=\"center\"><font color=\"YELLOW\" size=\"-2\">".number_format($total,'2',',','.')."</td>
    		</tr>";
	    $xls .= "
	    	<tr>
	        <td ".$cores[tdcabecalho]." align=\"left\"><font color=\"#FFFFFF\" size=\"-2\">Total</a></td>
    		<td ".$cores[tdcabecalho]." align=\"center\"><font size=\"-2\"></td>
    		<td ".$cores[tdcabecalho]." align=\"center\"><font size=\"-2\"></a></td>
    		<td ".$cores[tdcabecalho]." align=\"left\"  ><font size=\"-2\"></td>
     		<td ".$cores[tdcabecalho]." align=\"center\"><font size=\"-2\"></td>
    		<td ".$cores[tdcabecalho]." align=\"center\"><font size=\"-2\"></td>
	    	<td ".$cores[tdcabecalho]." align=\"center\"><font color=\"YELLOW\" size=\"-2\">".number_format($total,'2',',','.')."</td>
    		</tr>";


$xls .= "</table>";
echo "</table>";



session_register ("xls");

include "rodape.php";
?>
