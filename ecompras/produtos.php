<?
set_time_limit(400);

$mtime1 = explode(" ", microtime());
$starttime = $mtime1[0] + $mtime1[1];
$data = date("Ymd");
$bom = 0;
$ruim = 0;
$i = 0;
$conteudo = '';
$email = '';

include "aplicacoes_cot.php";
$conteudo .= "=-=-=-=-=-=-=-=-=-=-=-=-=-=-= COTACOES E COMPRAS =-=-=-=-=-=-=-=-=-=-=-=-=-=-=";


$a = $CFG->diretorio.'prod'.$data.'.txt';
if (file_exists($CFG->diretorio.'prod'.$data.'.txt')) {
$fd = fopen ($CFG->diretorio.'prod'.$data.'.txt', "r");
	$conteudo .= "\nArquivo Encontrado!";
        echo '-> '.$conteudo.' <-';
	$conteudo .= "\n\nInserindo no banco...";
      while (!feof ($fd)) {
	$i++;
	$lala = fgets($fd, 4096);
        $lala = ereg_replace("\n","",$lala);
	$codigo = substr($lala,0,18);
    $row = mysql_fetch_row(db_query("SELECT codigo from valedourado.tb_produto WHERE codigo = '".$codigo."'"));
	if ($row[0] != $codigo) {
			$bom++;
			db_query("INSERT INTO valedourado.tb_produto  (
			id_produto, codigo, descricao, unidade_medida, id_grupo, data_integracao, flag ) VALUES ('','".substr($lala,0,18)."','".substr($lala,18,40)."','".substr($lala,58,3)."','".substr($lala,61,9)."','".$data."','I')");
			$conteudo .= "\nCod.requisicao -> '".substr($lala,0,10)."' ,  Usuário -> '".substr($lala,10,12)."'";
	 } elseif($lala == NULL) {
 		$i--;
	 } else {
			$ruim++;
			$conteudo .= "\nLinha com Problema: ".$lala;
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
$email = "=-=-=-=-=-=-=-=-=-=-     ECOMPRAS -=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-";
$email .= "\n=-=-=-=-=-=-=-=-=-=-=-=-=-=-=      Resumo      =-=-=-=-=-=-=-=-=-=-=-=-=-=-=";
$email .= "\n=-=-=-=-=-=-=-=-=-=-= Data: ".date("d/m/Y")." Hora: ".date("H:i:s")." -=-=-=-=-=-=-=-=-=-=-=";
if ($i >= 1) {
	$email .= "\n=- Quantidades de linhas  boa(s): ".$bom." linha(s)";
	$email .= "\n=- Quantidades de linhas ruim(s): ".$ruim." linha(s)";
	$email .= "\n=-       Total de linhas        : ".$i." linha(s)";
}
$email .= "\n=- Processado em: $totaltime segundos";
$conteudo .= "\n\n".$email;
?>
