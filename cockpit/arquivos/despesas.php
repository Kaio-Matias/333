<?
set_time_limit(400);

$mtime1 = explode(" ", microtime());
$starttime = $mtime1[0] + $mtime1[1];
$bom = 0;
$ruim = 0;
$i = 0;
$conteudo = ''; $banco = '';

$mes = "10"; $ano = "2003";

include "aplicacoes.php";

$conteudo .= "=-=-=-=-=-=-=-=-=-=-=-=-=-=-= GESTÃO DE VENDAS =-=-=-=-=-=-=-=-=-=-=-=-=-=-=";
if (file_exists($CFG->diretorio.$ano.$mes.".txt")) {
$fd = fopen ($CFG->diretorio.$ano.$mes.".txt", "r");
	$conteudo .= "\nArquivo Encontrado!";
			db_query("DELETE FROM despesas where mes = '$mes' and ano = '$ano'");
	$conteudo .= "\n\nInserindo no banco...";
	while (!feof ($fd)) {
		$i++;
		$lala = ereg_replace("\n","",fgets($fd, 4096));

		if ((substr($lala,1,5) == "     ") && is_numeric(substr($lala,6,6)) && is_numeric(valortobd(substr($lala,33,14))) && is_numeric(valortobd(substr($lala,49,14)))) {
			db_query("INSERT INTO despesas values ('$mes','$ano','".substr($lala,6,6)."','','".valortobd(substr($lala,33,14))."','".valortobd(substr($lala,49,14))."')");
			$banco .= "C.C.: ".substr($lala,6,6)." - Valor Real: ".valortobd(substr($lala,33,14))." - Valor Plano: ".valortobd(substr($lala,49,14))."\n";
			$bom++;

		} elseif (substr($lala,1,5) == "*    " && substr($lala,52,1) != "|") {
			$banco .= "\n\n".$lala."\n\n\n";
			db_query("UPDATE despesas set classe = '".substr($lala,6,8)."' where classe = ''");
		 } elseif($lala == NULL) {
			$i--;
		 } else {
			$ruim++;
//			$conteudo .= "\nLinha com Problema: ".$lala;
		 }
	}

	fclose ($fd);
} else {
	$conteudo .= "\nArquivo não encontrado!";
}

	$mtime2 = explode(" ", microtime());
	$endtime = $mtime2[0] + $mtime2[1];
	$totaltime = $endtime - $starttime;
	$totaltime = number_format($totaltime, 7);
	$email = "=-=-=-=-=-=-=-=-=-=-     GESTÃO DE VENDAS - DESPESAS     -=-=-=-=-=-=-=-=-=-=";
	$email .= "\n=-=-=-=-=-=-=-=-=-=-=-=-=-=-=      Resumo      =-=-=-=-=-=-=-=-=-=-=-=-=-=-=";
	$email .= "\n=-=-=-=-=-=-=-=-=-=-= Data: ".date("d/m/Y")." Hora: ".date("H:m:s")." -=-=-=-=-=-=-=-=-=-=-=";
if ($i >= 1) {
	$email .= "\n=- Quantidades de linhas  boa(s): ".$bom." linha(s)";
	$email .= "\n=- Quantidades de linhas ruim(s): ".$ruim." linha(s)";
	$email .= "\n=-       Total de linhas        : ".$i." linha(s)";
}
	$email .= "\n=- Processado em: $totaltime segundos";

	$conteudo .= "\n\n".$email;

$myfile = fopen($CFG->log."DESPESAS.TXT","w");
$fp = fwrite($myfile,$conteudo);
fclose($myfile);

echo "<pre>".$banco."\n\n\n\n".$conteudo;
//mail("saulo.cavalcante@valedourado.com.br", "Gestão de Vendas - Grp. Preco", $email, "From: GVENDAS");
?>
