<?php

/**************************************************************************************************
**	file:	pcriar.php
**
**		Criar Processo - Controle Jurídico
**	
**
***************************************************************************************************
	**
	**	author:	Thiago Melo
	**	date:	03/11/2003
	***********************************************************************************************/

//set the start time so we can calculate how long it takes to load the page.
$mtime1 = explode(" ", microtime());
$starttime = $mtime1[0] + $mtime1[1];

require_once "../common/config.php";
require_once "../common/config.contrato.php";
require_once "../common/common.php";
require_once "../common/common.contrato.php";
$transacao = "CTPCRIAR";
require "../common/login.php";
$idusuario = getUserID($cookie_name);
$ano = date("Y");
$mes = date("m");
$dia = date("d");
$dtrec = $dia.'/'.$mes.'/'.$ano;
?>
<html>
<head>
<title>Contrato</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../Intranet_Style.css" rel="stylesheet" type="text/css">
<SCRIPT language=JavaScript src="../menu/menu_contrato.js" type=text/javascript></SCRIPT>
<SCRIPT language=JavaScript src="../menu/mmenu.js" type=text/javascript></SCRIPT>
<script language=javascript>
function small_window(myurl,tela) {
	var newWindow;
	var props = 'scrollBars=yes,resizable=yes,toolbar=no,menubar=no,location=no,directories=no,width=620,height=500';
	newWindow = window.open(myurl, tela, props);
}
function reload(url) {
	 location = 'index.php';
}
</script>
<BODY leftmargin="0" topmargin="0" rightmargin="0" bottommargin="0" marginwidth="0" marginheight="0" class=body>
<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr> 
    <td width="20"><img src="../images/contratosbarra1.jpg" width="100" height="32"></td>
    <td width="100%"><img src="../images/fundoverde.gif" width="100%" height="32"></td>
    <td width=69 ><img src="../images/barravaledouradoverde.gif" width="108" height="32"></td>
  </tr>
</table>
<br><br>
<body>
<?
$sqlx = "select numero from $mysql_processos_table order by numero DESC limit 1";
$num = mysql_fetch_row(execsql($sqlx));
$numero = $num[0] + 1;
if(isset($create)){

	if($numero == ''){
		$error = 1;
		$error_message = "<br>Informações incorretas. Preencha todos os campos, para continuar com a criação do contrato pressione o botão de voltar e tente novamento.<br>";
	}
// FORMATAR PARTES & PATRONOS

	if($error != 1){
		$partes = explode('"',$partes);
		$sql = "insert into $mysql_processos_table values(NULL,'$numero','$tribunal','$vara', '$orgao','".date("Y-m-d")."','".data($data)."','$codtipoacao','".valor_banco($valor)."','$descricao','','$ativa','".data($dtfabric)."','".data($dtvalid)."','$codfilial','$unidade','$quant','$centro')";
		if(execsql($sql, $mysql_processos_table)){
				$codprocesso = getCodProcesso();
  	       while (list ($key, $val) = each ($partes)) {
              $patrono = explode("|Vínculo:|",trim(substr($val, strpos($val, '|Vínculo:|'))));
              $string = $val;
              $separat = "|Vínculo:|";
              $parte = substr($string, 0, strlen($string)-strlen (strstr ($string,$separat)));
              $cody=getcodpessoanome(trim($parte));

              foreach ($patrono as $vax) {
                 $codx=getcodpessoanome(trim($vax));
                 if ($codx!="" && $cody!=""){
  	               $sql = "insert into $mysql_processopartes_table values('$codprocesso','$cody','')";
		           execsql($sql, $mysql_processopartes_table);
                 }
		      }
	       }
        }
		$success = 1;
		$error_message .= "<br><font color=green>Contrato cadastrado com sucesso.</font><br>";
    }
    if($error == 1){
	  printError($error_message);
    }

    if($success == 1 && $error != 1){
	  printSuccess($error_message);
    }

}else{
include "../common/data.php";
javascript();
	echo "<form action=pcriar.php name=cadastro method=post>";
	echo '
	<TABLE class=border cellSpacing=0 cellPadding=0 width=100% align=center border=0>			<TR> 
			<TD> 
				<TABLE cellSpacing=1 cellPadding=5 width=100% border=0>
					<TR> 
					<TD colspan=100% align=middle><B>Contrato - Criar </td>
						</TR>	
		</table>	</td>
			</tr>
		</table>	
			<br>
		<TABLE class=border bgcolor=F5F5F5 cellSpacing=0 cellPadding=0 width=80% align=center border=0>
			<TR> 
			<TD> 
				<TABLE cellSpacing=1 cellPadding=2 width=100% border=0>
					<TR> 
					<TD class=tdcabecalho1 colspan=100% align=left><B>Informações do Contrato				</td>
						</TR>';
		
echo'					<tr>
							<td class=tdsubcabecalho1 width=20% align=right>Número:</td>
							<td width=30% class=back><input type=text size=19 name=numero value='.$numero.'></td>
							<td class=tdsubcabecalho1 width=20% align=right>Razão Social:</td>
							<td class=back width=30%><input type=text size=60 name=tribunal></td>
							<td width=50% class=tdsubcabecalho1 align=right>Unidade:</td>
							<td width=50% class=back><select name=codfilial>';createSelectCentro();echo '</select></td>

						</tr>
						<tr>
							<td class=tdsubcabecalho1 width=20% align=right>Cod.Fornec.SAP:</td>
							<td class=back width=30%><input type=text size=19 name=vara></td>

							<td class=tdsubcabecalho1 width=20% align=right>Produto:</td>
							<td class=back width=30%><input type=text size=60 name=orgao></td>
							<td class=tdsubcabecalho1 width=20% align=right>Setor:</td>';
			echo '
            <td class=back width=30%><input type=text size=19 name=centro></td>';

     echo '

						</tr>
						
						<tr>
							<td class=tdsubcabecalho1 width=20% align=right>Dt.Inicial:</td>
							<td class=back width=30%><input type="text" name="dtfabric" size="11" maxlength="10" onFocus="javascript:vDateType=\'3\'" onKeyUp="DateFormat(this,this.value,event,false,\'3\')" onBlur="DateFormat(this,this.value,event,true,\'3\')"></td>

							<td class=tdsubcabecalho1 width=20% align=right>Dt.Final:</td>
							<td class=back width=30%><input type="text" name="dtvalid" size="11" maxlength="10" onFocus="javascript:vDateType=\'3\'" onKeyUp="DateFormat(this,this.value,event,false,\'3\')" onBlur="DateFormat(this,this.value,event,true,\'3\')"></td>
						</tr>

						<tr>
							<td class=tdsubcabecalho1 width=20% align=right>Categoria:</td>
							<td width=30% class=back><select name=codtipoacao>';createSelectTipoAcao();echo '</select></td>

							<td class=tdsubcabecalho1 width=20% align=right>Dt.Crítica renovação:</td>
							<td class=back width=30%><input type="text" name="data" size="11" maxlength="10" onFocus="javascript:vDateType=\'3\'" onKeyUp="DateFormat(this,this.value,event,false,\'3\')" onBlur="DateFormat(this,this.value,event,true,\'3\')"></td>

						</tr>
						<tr>
							<td width=20% class=tdsubcabecalho1 align=right>Quantidade:</td>
							<td class=back width=20%> <input type=text size=5 name=quant>	</td>
                            <td width=10% class=tdsubcabecalho1 align=right>Unidade:</td>
							<td class=back width=10%> <input type=text size=5 name=unidade>	</td>
                            <td width=70% class=tdsubcabecalho1 align=right>Valor:</td>
							<td class=back width=70%> <input type=text size=13 name=valor>	</td>

						</tr>
						<tr>
							<td class=tdsubcabecalho1 align=right valign=top width=27%> Descrição: </td>
							<td class=back colspan=3><textarea name=descricao rows=5 cols=60></textarea></td>
						</tr>
					</tr>
		</table>
			</td>
			</tr>
		</table><br>
';
// TABELA PARTES DO PROCESSO
echo'	
	<TABLE class=border bgcolor=F5F5F5 cellSpacing=0 cellPadding=0 width=80% align=center border=0>
			<TR> 
			<TD> 
				<TABLE cellSpacing=1 cellPadding=2 width=100% border=0>
					<TR> 
					 <TD class=tdcabecalho1 colspan=100% align=left><B>Pessoas do Processo </td>
					</TR>	
		
	                    <tr>
							<td width=27% valign=top class=tdsubcabecalho1 align=right>Envolvidos:</td>
							<td class=back colspan=3> 
								<select size=5 name="parentList[]" style=\'width: 550px;\' multiple>
								</select> <select size="1" name="porgList" style="width: 1px; visibility: hidden; "></select><br><br>
								<input type=button value="Adicionar Pessoa" onclick = "javascript:small_window(\'menu.php\');"> <input type=button value="Deletar" onclick = "javascript:deleteSelectedItemsFromList(elements[\'parentList[]\']);"> <input type=button value="Criar Nova" onclick = "javascript:small_window3(\'ucriar.php\');">   
							</td>
						</tr>	
	
   </table>
			</td>
			</tr>
		</table><br>
';

echo'		<br>';


	echo "<center><input type=hidden size=80 name=partes><input type=hidden size=80 name=patronos>";
	echo "<input type=\"image\" src=\"images/save.gif\" onclick=\"javascript:selectBotao();selectBotao2();\"><input type=hidden name=create value=\"Criar Processo\">";
	echo "&nbsp;&nbsp;&nbsp;";

	echo "</form>";
	echo "</center>";
}

function valor_banco($valor) {
	$valor = str_replace('.','',$valor);
	return str_replace(',','.',$valor);
}

function javascript() {
?>
<SCRIPT LANGUAGE="JavaScript">
function small_window(myurl) {
var newWindow;
var props = 'scrollBars=yes,resizable=yes,toolbar=no,menubar=no,location=no,directories=no,width=600,height=530';
newWindow = window.open(myurl, "Menu", props);
}
function addToParentList(sourceList) {
destinationList = window.document.forms[0].elements['parentList[]'];
for(var count = destinationList.options.length - 1; count >= 0; count--) {
destinationList.options[count] = null;
}
for(var i = 0; i < sourceList.options.length; i++) {
if (sourceList.options[i] != null)
destinationList.options[i] = new Option(sourceList.options[i].text, sourceList.options[i].value );
   }
}
function addToParentList2(sourceList) {
destinationList = window.document.forms[0].elements['porgList'];
for(var count = destinationList.options.length - 1; count >= 0; count--) {
destinationList.options[count] = null;
}
for(var i = 0; i < sourceList.options.length; i++) {
if (sourceList.options[i] != null)
destinationList.options[i] = new Option(sourceList.options[i].text, sourceList.options[i].value );
   }
}


function selectList(sourceList) {
sourceList = window.document.forms[0].elements['parentList[]'];
for(var i = 0; i < sourceList.options.length; i++) {
if (sourceList.options[i] != null)
sourceList.options[i].selected = true;
}
return true;
}

function selectBotao() {
var teste = '';
var srcList = window.document.forms[0].elements['parentList[]'];
for(var i = 0; i < srcList.options.length; i++) { 
if (srcList.options[i] != null)
	teste = teste + srcList.options[i].text + "\"";
   }
if (teste != '')
	window.document.forms[0].partes.value = teste;
}


function deleteSelectedItemsFromList(sourceList) {
var porg = window.document.forms[0].elements['porgList'];
var maxCnt = sourceList.options.length;
for(var i = maxCnt - 1; i >= 0; i--) {
if ((sourceList.options[i] != null) && (sourceList.options[i].selected == true)) {
sourceList.options[i] = null;
porg.options[i] = null;
      }
   }
}
</script>


<SCRIPT LANGUAGE="JavaScript">
function small_window3(myurl) {
var newWindow;
var props = 'scrollBars=yes,resizable=yes,toolbar=no,menubar=yes,location=no,directories=no,width=600,height=530';
newWindow = window.open(myurl, "Menu", props);
}
</script>


<?
}
?>
</body>
</html>
<?
if($enable_stats == 'on'){
	$mtime2 = explode(" ", microtime());
	$endtime = $mtime2[0] + $mtime2[1];
	$totaltime = $endtime - $starttime;
	$totaltime = number_format($totaltime, 7);

	echo "<br><center><font size=1>$nomeassessoria<br>";
	echo "Gerência de Tecnologia da Infomação - </b> v$versaoassessoria<br>";
	echo "Processado em: $totaltime segundos, $queries Queries<br>";
	echo "</font> </center>";

}
?>
