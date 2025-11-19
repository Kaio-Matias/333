<?php
error_reporting(E_ALL);

set_time_limit(80);

require_once "../common/config.php";
require_once "../common/common.php";
require_once "../common/config.gvendas.php";
require_once "../common/common.gvendas.php";


echo "
<style>
	td {
	font-family: Verdana, Geneva, Arial, Helvetica, sans-serif;
	font-size: 10px;
}
</style>

<table border=1 bordercolor=\"#000000\" cellpadding=\"2\" cellspacing=\"0\">";

$where = "datafatura >= '20090831' and  datafatura <= '20090901' and codgrpcliente in ('50','55','60') and codfilial in ('1001','1002','9003','1004')";
echo "<tr><td>Filial</td><td>Rent.</td><td>Canal</td><td>Rent.</td><td>Vendedor</td><td>Rent.</td><td>Cliente</td><td>Rent.</td><td>Produto</td><td>Rent.</td></tr>";

/*
//$filial = execsql("SELECT codfilial, if(sum(if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional,0)) > 0,((sum( if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional-(valoricms+valoricmssub+valoripi+valorpis+valorcofins+despicms)-(custoproduto*quantidade),0))/sum( if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional,0) ))*100),0), if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional,0) FROM $mysql_vendas_table WHERE $where GROUP BY codfilial");
$filial = execsql("SELECT codfilial, (sum(if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional-(valoricms+valoricmssub+valoripi+valorpis+valorcofins+despicms)-(custoproduto*quantidade),0))/sum(	if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional,0))*100), sum(if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional,0))
FROM $mysql_vendas_table WHERE $where GROUP BY codfilial");
while($fil = mysql_fetch_row($filial)){
	$canal = execsql("SELECT codgrpcliente, (sum(if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional-(valoricms+valoricmssub+valoripi+valorpis+valorcofins+despicms)-(custoproduto*quantidade),0))/sum(	if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional,0))*100), sum(if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional,0)) FROM $mysql_vendas_table WHERE $where and codfilial = '$fil[0]' GROUP BY codgrpcliente");
	while($can = mysql_fetch_row($canal)){
		$vendedor = execsql("SELECT codvendedor, (sum(if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional-(valoricms+valoricmssub+valoripi+valorpis+valorcofins+despicms)-(custoproduto*quantidade),0))/sum(	if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional,0))*100), sum(if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional,0)) FROM $mysql_vendas_table WHERE $where and codfilial = '$fil[0]' and codgrpcliente = '$can[0]' GROUP BY codvendedor");
		while($ven = mysql_fetch_row($vendedor)){
			$cliente = execsql("SELECT codcliente, (sum(if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional-(valoricms+valoricmssub+valoripi+valorpis+valorcofins+despicms)-(custoproduto*quantidade),0))/sum(	if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional,0))*100), sum(if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional,0)) FROM $mysql_vendas_table WHERE $where and codfilial = '$fil[0]' and codgrpcliente = '$can[0]' and codvendedor = '$ven[0]' GROUP BY codcliente");
//			echo "SELECT codcliente, (sum(if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional-(valoricms+valoricmssub+valoripi+valorpis+valorcofins+despicms)-(custoproduto*quantidade),0))/sum(	if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional,0))*100), if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional,0) FROM $mysql_vendas_table WHERE $where and codfilial = '$fil[0]' and codgrpcliente = '$can[0]' and codvendedor = '$ven[0]' GROUP BY codcliente";
			while($cli = mysql_fetch_row($cliente)){
				$produto = execsql("SELECT codproduto, quantidade, (if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional-(valoricms+valoricmssub+valoripi+valorpis+valorcofins+despicms)-(custoproduto*quantidade),0))/ if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional,0)*100, if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional,0) FROM $mysql_vendas_table WHERE $where and codfilial = '$fil[0]' and codgrpcliente = '$can[0]' and codvendedor = '$ven[0]' and codcliente = '$cli[0]'");
				while($pro = mysql_fetch_row($produto)){
					$i = $pro[1];
					if ($i > 0) {
						while($i > 0) {
							echo "<tr><td>".$fil[0]."</td><td>".($fil[2]/100)*$fil[1]."</td><td>".$can[0]."</td><td>".($can[2]/100)*$can[1]."</td><td>".$ven[0]."</td><td>".($ven[2]/100)*$ven[1]."</td><td>".$cli[0]."</td><td>".($cli[2]/100)*$cli[1]."</td><td>".$pro[0]."</td><td>".(($pro[3]/100)*$pro[2])."</td></tr>";
							$i--;
						}
					} else {
						while($i < 0) {
							echo "<tr><td>".$fil[0]."</td><td>".($fil[2]/100)*$fil[1]."</td><td>".$can[0]."</td><td>".($can[2]/100)*$can[1]."</td><td>".$ven[0]."</td><td>".($ven[2]/100)*$ven[1]."</td><td>".$cli[0]."</td><td>".($cli[2]/100)*$cli[1]."</td><td>".$pro[0]."</td><td>".(($pro[3]/100)*$pro[2])."</td></tr>";
							$i++;
						}
					}


				}
			}
		}
	}
}
*/
$produto = execsql("
SELECT codfilial, codgrpcliente, codvendedor, codcliente, codproduto, quantidade, 
(if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional-(valoricms+valoricmssub+valoripi+valorpis+valorcofins+despicms)-(custoproduto*quantidade),0))/ if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional,0)*100,
if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional,0) 
FROM $mysql_vendas_table WHERE $where order by codfilial, codgrpcliente, codvendedor, codcliente, codproduto");
while($pro = mysql_fetch_row($produto)){
	@$filial[$pro[0]] += @($pro[7]/100)*$pro[6];
	@$canal[$pro[0]][$pro[1]] += @($pro[7]/100)*$pro[6];
	@$vendedor[$pro[0]][$pro[1]][$pro[2]] += @($pro[7]/100)*$pro[6];
	@$cliente[$pro[0]][$pro[1]][$pro[2]][$pro[3]] += @($pro[7]/100)*$pro[6];
}


$produto = execsql("SELECT codfilial, codgrpcliente, codvendedor, codcliente, codproduto, quantidade, (if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional-(valoricms+valoricmssub+valoripi+valorpis+valorcofins+despicms)-(custoproduto*quantidade),0))/ if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional,0)*100, if(codtipofatura $bonificacao,valorbruto+valordesconto+valoradicional,0) FROM $mysql_vendas_table WHERE $where order by codfilial, codgrpcliente, codvendedor, codcliente, codproduto");
while($pro = mysql_fetch_row($produto)){
	$i = $pro[5];
	if ($i > 0) {
		while($i > 0) {
			echo "<tr><td>".$pro[0]."</td><td>".$filial[$pro[0]]."</td><td>".$pro[1]."</td><td>".$canal[$pro[0]][$pro[1]]."</td><td>".$pro[2]."</td><td>".$vendedor[$pro[0]][$pro[1]][$pro[2]]."</td><td>".$pro[3]."</td><td>".$cliente[$pro[0]][$pro[1]][$pro[2]][$pro[3]]."</td><td>".$pro[4]."</td><td>".(($pro[7]/100)*$pro[6])/$pro[5]."</td></tr>";
			$i--;
		}
	} else {
		while($i < 0) {
			echo "<tr><td>".$pro[0]."</td><td>".$filial[$pro[0]]."</td><td>".$pro[1]."</td><td>".$canal[$pro[0]][$pro[1]]."</td><td>".$pro[2]."</td><td>".$vendedor[$pro[0]][$pro[1]][$pro[2]]."</td><td>".$pro[3]."</td><td>".$cliente[$pro[0]][$pro[1]][$pro[2]][$pro[3]]."</td><td>".$pro[4]."</td><td>".(($pro[7]/100)*$pro[6])/$pro[5]."</td></tr>";
			$i++;
		}
	}
}

echo "</table>";
?>