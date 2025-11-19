<?
require_once "../common/config.php";
require_once "../common/common.php";
require_once "../common/config.estrategia.php";
require_once "../common/common.estrategia.php";
require_once "../common/config.projetos.php";
require_once "../common/common.projetos.php";
require_once "../common/config.novogerotina.php";
require_once "../common/common.novogerotina.php";

$transacao = "MEINDEX";
require "../common/login.php";

if (!isset($MEINDEX)) { 	$MEINDEX = array (mes => date('m'), ano => date('Y')); } elseif(isset($mes) && isset($ano)) { $MEINDEX = array (mes => $mes, ano => $ano); }
session_register ("MEINDEX");

// Seleciona visão inical
$result = execsql("select idvisao from $mysql_visao_table order by idvisao");
$row = mysql_fetch_array($result);
if (!isset($idvisao)) $idvisao = $row[0];
// Criar estrutura da visão
$result2 = execsql("select idobjetivo, idperspectiva, nome from $mysql_objetivo_table where idvisao = '$idvisao' order by nome");
while($row2 = mysql_fetch_array($result2)){
	$objetivo[$row2[1]][$row2[0]] = $row2[2];
}

// Criar estrutura da visão
$result2 = execsql("select a.idindicador, a.idobjetivo, a.nome, b.idperspectiva from $mysql_indicador_table a
left join $mysql_objetivo_table b on (a.idobjetivo = b.idobjetivo) where a.idvisao = '$idvisao' order by a.nome");
while($row2 = mysql_fetch_array($result2)){
	$ind[$row2[3]] = $ind[$row2[3]]+1;
	$indicador[$row2[1]][$row2[0]] = $row2[2];
}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0//EN" "http://www.w3.org/TR/REC-html40/strict.dtd">
<html>
<head>
<meta name="author" content="Saulo Cavalcante">
<title>Mapa da Estratégia</title>
<link href="../Intranet_Style.css" rel="stylesheet" type="text/css">
<script language=javascript>  
function small_window(myurl,tela) {
	var newWindow;
	var top = screen.availHeight/2 - 500/2;
	var left = screen.availWidth/2 - 720/2;
	var props = 'scrollBars=yes,resizable=yes,toolbar=no,menubar=no,location=no,directories=no,width=720,height=500,top='+top+',left='+left;
	newWindow = window.open(myurl, tela, props);
}

function reload(idvisao) {
	if (idvisao != '') {
		location = 'index.php?idvisao='+ idvisao;
	} else {
		location = 'index.php?idvisao=<?=$idvisao?>';
	}
}
</script>
</head>
<center><h3>Mapa da Estratégia</h3>
<?
if (mysql_num_rows($result) == 0) { 
	echo "<a href=\"javascript:small_window('admvisao.php?act=novo','novavisao');\"><img src=\"img/criar.gif\" alt=\"Criar Visão\" border=\"0\"> Criar Visão</a>";
	exit();
}
?>
<form method="POST">
<b>Visão: </b><?=getVisao($idvisao);?> - <a href="javascript:small_window('admvisao.php?act=novo','novavisao');"><img src="img/criar.gif" alt="Criar Visão" border="0"> Criar Visão</a>
<br>
<br>Mês: <input name="mes" size="2" maxlength="2" value="<?=$MEINDEX[mes]?>"> - Ano: <input name="ano" size="4" maxlength="4" value="<?=$MEINDEX[ano]?>"> <input type="submit" name="visitar" value="Verificar"><br></center>
<input name="idvisao" type="hidden" value="<?=$idvisao?>">
</form>
<table width="770" border="0" align="center" cellpadding="3" cellspacing="1" bordercolor="#FFFFFF">
  <tr class="tdcabecalho"> 
    <td align="center"><b>Perspectiva</b></td>
    <td align="center" colspan="2"><b>Objetivos</b></td>
    <td align="center" colspan="2"><b>Indicadores/Projetos</b></td>
    <td align="center"><b>Status</b></td>
  </tr>
<?
foreach($perspectiva as $cod => $nome) {
  if (count($objetivo[$cod]) == 0) {
  ?>
  <tr> 
    <td align="center" class="tdsubcabecalho1"><b><?=$nome?></b></td>
    <td align="center" class="tddetalhe1" colspan=2><a href="javascript:small_window('admobjetivo.php?act=novo&idvisao=<?=$idvisao?>&idperspectiva=<?=$cod?>','novaobjetivo');"><img src="img/criar.gif" alt="Criar Objetivo" border="0"> Criar Objetivo</a></td>
    <td align="center" class="tddetalhe1" colspan=2>-</td>
    <td align="center" class="tddetalhe1">-</td>
  </tr>
  <?
  } else {
	if ($ind[$cod] != "") $ind2[$cod] = $ind[$cod]-1;
	 $i = 0;  $ii = 0;
     echo '
	  <tr> 
		<td align="center" class="tdsubcabecalho1" rowspan="'.(count($objetivo[$cod])+$ind2[$cod]).'"><b>'.$nome.'</b></td>
		<td align="center" class="tddetalhe1" rowspan="'.(count($objetivo[$cod])+$ind2[$cod]).'" width="15"><a href="javascript:small_window(\'admobjetivo.php?act=novo&idvisao='.$idvisao.'&idperspectiva='.$cod.'\',\'novaobjetivo\');"><img src="img/criar.gif" alt="Criar Objetivo" border="0"></a></td>';
	 foreach($objetivo[$cod] as $cod2 => $nome2) { 	if ($i != 0) { echo "\n	  </tr>\n	  <tr>"; }
		echo '
		<td align="center" class="tddetalhe1" rowspan="'.(count($indicador[$cod2])).'">'.$nome2.'</td>';
		if (count($indicador[$cod2]) == 0) {
			echo '
		<td align="center" class="tddetalhe1" colspan="3"><a href="javascript:small_window(\'admindicador.php?act=novo&idvisao='.$idvisao.'&idobjetivo='.$cod2.'\',\'novoindicador\');"><img src="img/criar.gif" alt="Criar Indicador" border="0"> Criar Indicador</a></td>';
		} else {
			echo '
		<td align="center" class="tddetalhe1" width="15" rowspan="'.(count($indicador[$cod2])).'"><a href="javascript:small_window(\'admindicador.php?act=novo&idvisao='.$idvisao.'&idobjetivo='.$cod2.'\',\'novoindicador\');"><img src="img/criar.gif" alt="Criar Indicador" border="0"></a></td>			
			';
			 foreach($indicador[$cod2] as $cod3 => $nome3) { 	if ($ii != 0) { echo "\n	  </tr>\n	  <tr>"; }
				echo '
		<td align="left" class="tddetalhe1" width="130"><a href="javascript:small_window(\'indindicador.php?ind='.$cod3.'\',\'ind'.$cod3.'\');">'.$indicador[$cod2][$cod3].'</a></td>
		<td align="center" class="tddetalhe1">';

			$meta = mysql_fetch_row(execsql("select meta from $mysql_indicadormeta_table a where mes = '$MEINDEX[mes]' and ano = '$MEINDEX[ano]' group by a.mes, a.ano"));
			$valor = mostrarvalor(CalcularIndicador($cod3,$MEINDEX[mes],$MEINDEX[ano]));
			if ($meta[0] == "" || $valor == "") {
				$img = "X";
			} else {
				echo $valor." ".getTentencia($cod3)." ".$meta[0];
			}

			echo $img.'</td>';
			if ($ii != 0) { echo "\n	  </tr>"; } 	$ii++;
			}
		}
		if ($i != 0) { echo "\n	  </tr>"; } 	$i++;
	 }
  }
}
?>

	  </tr>
</table>
<br><br>
<center>(eSpecifica,Mensuravel, Atingivel, Realista e Temporal)</center>