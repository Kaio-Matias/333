<?
if (!isset($id)) { header("Location:procurar.php?pback=fichaprocesso"); }
else {
/**************************************************************************************************
**	file:	fichaprocesso.php
**
**		Gerar Ficha do Processo para Impressão - Controle SContrato
**
**
***************************************************************************************************
*/
$mtime1 = explode(" ", microtime());
$starttime = $mtime1[0] + $mtime1[1];

require_once "../common/config.php";
require_once "../common/config.contrato.php";
require_once "../common/common.php";
require_once "../common/common.contrato.php";
$transacao = "SCREFICHA";
require "../common/login.php";
$idusuario = getUserID($cookie_name);

?>
<html>
<head>
<title>Consulta Contrato</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../Intranet_Style.css" rel="stylesheet" type="text/css">
<script language=javascript>
function don(){
if (linkex.style.visibility=="visible"){
linkex.style.position="absolute";
linkex.style.visibility="hidden";
}
}
function donx(){
if (linkex.style.visibility=="hidden"){
linkex.style.position="fixed";
linkex.style.visibility="visible";
}
}
</script>
<? if ($print==0) { $size="80%"; $brbr="<br><br>"; $borda="";?>
<SCRIPT language=JavaScript src="../menu/menu_contrato.js" type=text/javascript></SCRIPT>
<SCRIPT language=JavaScript src="../menu/mmenu.js" type=text/javascript></SCRIPT>
<script language=javascript>
function small_window(myurl,tela) {
	var newWindow;
	var props = 'scrollBars=yes,resizable=no,toolbar=no,menubar=no,location=no,directories=no,width=780,height=460';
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
<?
                } else { $size="95%"; $brbr=""; $borda=" style='border-width: thin; border-style: solid; border-color: #000000;' ";
                ?>
 <BODY leftmargin="0" topmargin="0" rightmargin="0" bottommargin="0" marginwidth="0" marginheight="0" class=body>

    <table width="20%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td><img src="../images/valedourado.gif" width="128" height="72"></td>
  </tr>
</table>
                

                <?
                }
$info = getProcessoInfo($id);
switch($info['ativa']) {
 case 1:
 $autora="Sugestão";
 break;
 case 0:
 $autora="Reclamação";
 break;
 default:
 $autora="Sugestão";
 break;
}
$prod = $info['orgao'];
echo '<br><br><br><br><br>';
$sqll = "select codproduto,nome from $mysql_produtos_table  where codproduto ='".$prod."'";
$res = execsql($sqll);
$nomep = mysql_fetch_row($res);


echo'	<TABLE cellSpacing=0 cellPadding=0 width="100%" align=center border=0>
			<TR>
			<TD>
				<TABLE cellSpacing=1 cellPadding=2 width="100%" border=0>
					<TR>
					<TD colspan=100% align=middle><B>'.$brbr; if ($print==0){ echo 'Gestão  de Contratos';} echo'			</td>

						</TR>
		</table>
			</td>
			</tr>
		</table><br>
 	<TABLE class=border bgcolor=F5F5F5 cellSpacing=0 cellPadding=0 width='.$size.' align=center border=0>
			<TR>
			<TD>
				<TABLE cellSpacing=1 cellPadding=3 width="100%" border=0>
					<TR>
					<TD class=tdcabecalho1 '.$borda.' colspan=100% align=center><B>Consulta Contrato</td>
						</TR>
    					<tr>
							<td class=tdsubcabecalho1  '.$borda.' width=20% align=right>Número:</td>
							<td width=30%  '.$borda.' class=back>&nbsp;'.$info['numero'].'</td>
							<td class=tdsubcabecalho1  '.$borda.' width=20% align=right>Razao Social:</td>
							<td class=back  '.$borda.' width=30%>&nbsp;'.$info['tribunal'].'</td>
						</tr>
						<tr>
							<td class=tdsubcabecalho1 '.$borda.'  width=20% align=right>Grupo:</td>
							<td width=30%  '.$borda.' class=back>&nbsp;'.$info['vara'].'</td>
							<td class=tdsubcabecalho1 '.$borda.'  width=10% align=right>Produto:</td>
							<td width=70%  '.$borda.' class=back>&nbsp;'.$info['orgao'].'</td>
						</tr>
						<tr>
							<td  '.$borda.' class=tdsubcabecalho1 width=20% align=right>Dt.Início:</td>
							<td  '.$borda.' width=30% class=back>&nbsp;'.dataphp($info['dtfabric']).'</td>
							<td  '.$borda.' class=tdsubcabecalho1 width=20% align=right>Data Final:</td>
							<td  '.$borda.' class=back width=30%>&nbsp;'.dataphp($info['dtvalid']).'</td>
						</tr>


						<tr>
							<td  '.$borda.' class=tdsubcabecalho1 width=20% align=right>Tipo de Contrato:</td>
							<td  '.$borda.' width=30% class=back>&nbsp;'.getNomTipoAcao($info['codtipoacao']).'</td>
							<td  '.$borda.' class=tdsubcabecalho1 width=20% align=right>Dt Critica Renovar:</td>
							<td  '.$borda.' class=back width=30%>&nbsp;'.dataphp($info['datprocesso']).'</td>
						</tr>
						<tr>
							<td  '.$borda.' width=20% class=tdsubcabecalho1 align=right>Quantidade:</td>
							<td '.$borda.' class=back width=30%>&nbsp;'.$info['quant'].$info['unidade'].'</td>
							<td '.$borda.' width=20% class=tdsubcabecalho1 align=right>Unidade:</td>
							<td '.$borda.' class=back width=30%>&nbsp;'.$info['codfilial'].'</td>
						</tr>
						<tr>
							<td  '.$borda.' class=tdsubcabecalho1 align=right valign=top width=27%> Descrição: </td>
							<td  '.$borda.' class=back colspan=3>&nbsp;'.$info['descricao'].' #Fim#</td>
						</tr>
               </table>
			</td>
			</tr>
		</table><br> ';
echo' <TABLE class=border bgcolor=F5F5F5 cellSpacing=0 cellPadding=0 width='.$size.' align=center border=0>
		 <TD>
		    <TABLE cellSpacing=1 cellPadding=3 width="100%" border=0>
    	        <TD '.$borda.' class=tdcabecalho1 width=100% align=left>Responsavel</td>'; partes($id);
echo'       </table>
		 </td>
      </table>        ';
echo' <TABLE class=border bgcolor=F5F5F5 cellSpacing=0 cellPadding=0 width='.$size.' align=center border=0>
		<TR>
		 <TD>
		    <TABLE cellSpacing=1 cellPadding=3 width="100%" border=0>
			  <TR>
    	        <TD '.$borda.' class=tdcabecalho1 width=100% align=left><B>Endereço: 		</td>
			  </TR> 	';; echo' 
			</table>
		 </td>
		</tr>
	  </table><br>        ';
//*****
$ende =  mysql_fetch_row(execsql("select nome,endereco,bairro,cidade,uf,cep, cpfcgc,rgie,referencia,telcom,telcel from $mysql_processopartes_table a
inner join $mysql_pessoas_table as b on (a.codpessoa = b.codpessoa)
where  a.codprocesso='".$id."'"));
echo'	
 	<TABLE class=border bgcolor=F5F5F5 cellSpacing=0 cellPadding=0 width='.$size.' align=center border=0>
			<TR>
			<TD>
				<TABLE cellSpacing=1 cellPadding=3 width="100%" border=0>
					<TR>
						</TR>
    					<tr>
							<td class=tdsubcabecalho1  '.$borda.' width=20% align=right>Logradouro:</td>
							<td width=30%  '.$borda.' class=back>&nbsp;'.$ende[1].'</td>
							<td class=tdsubcabecalho1  '.$borda.' width=20% align=right>Bairro:</td>
							<td class=back  '.$borda.' width=30%>&nbsp;'.$ende[2].'</td>
						</tr>
						<tr>
							<td class=tdsubcabecalho1 '.$borda.'  width=20% align=right>Cidade:</td>
							<td width=30%  '.$borda.' class=back>&nbsp;'.$ende[3].'</td>
							<td class=tdsubcabecalho1 '.$borda.'  width=10% align=right>Estado:</td>
							<td width=70%  '.$borda.' class=back>&nbsp;'.$ende[4].'</td>
						</tr>
						<tr>
							<td  '.$borda.' class=tdsubcabecalho1 width=20% align=right>Pt.Referência:</td>
							<td  '.$borda.' width=30% class=back>&nbsp;'.$ende[8].'</td>
							<td  '.$borda.' class=tdsubcabecalho1 width=20% align=right>Fone :</td>
							<td  '.$borda.' class=back width=30%>&nbsp;'.$ende[9].'/'.$ende[10].'</td>
						</tr>


						<tr>
							<td  '.$borda.' class=tdsubcabecalho1 width=20% align=right>CPF/CNPJ:</td>
							<td  '.$borda.' width=30% class=back>&nbsp;'.$ende[6].'</td>
							<td  '.$borda.' class=tdsubcabecalho1 width=20% align=right>RG:</td>
							<td  '.$borda.' class=back width=30%>&nbsp;'.$ende[7].'</td>
						</tr>
						<tr>
							<td  '.$borda.' width=20% class=tdsubcabecalho1 align=right>CEP:</td>
							<td '.$borda.' class=back width=30%>&nbsp;'.$ende[5].'</td>
						</tr>
               </table>
			</td>
			</tr>
		</table><br> ';
echo'<TABLE class=border bgcolor=F5F5F5 cellSpacing=0 cellPadding=0 width='.$size.' align=center border=0>
			<TR>
			<TD>
				<TABLE cellSpacing=1 cellPadding=3 width="100%" border=0>';

if ($print==0){  echo'      <br><br><center><a href=javascript:small_window("fichaprocesso.php?print=1&id='.$id.'","print");><img border=0 src=images/imprimir.gif></a><br><font size=1px>Versão para impressão</font></center>';}

else {    echo'      <br><br><center><a href=javascript:print();><img border=0 src=images/imprimir.gif></a><br><font size=1px>Imprimir</font></center>';}


$id = $id;
// include "updatelog.php";
}


function valor_banco($valor) {
	$valor = str_replace('.','',$valor);
	return str_replace(',','.',$valor);
}

/***********************************************************************************************************
**	function Partes():
**		Takes no arguments.  Creates the drop down menu for the list of platforms.
************************************************************************************************************/
function Partes($codprocesso)
{
	global $mysql_processopartes_table, $mysql_pessoas_table, $borda;

	$sql = "select a.codpessoa, b.nome from $mysql_processopartes_table a, $mysql_pessoas_table b where a.codpessoa = b.codpessoa and a.codprocesso='$codprocesso' group by b.nome order by b.nome asc";
	$result = execsql($sql);
	while($row = mysql_fetch_row($result)){
          switch ($ctrlclasse) {
            case 1:
              $classe="tdfundo";
              $ctrlclasse=0;
              break;
            case 0:
              $classe="tddetalhe1";
              $ctrlclasse=1;
              break;
          }
          echo "<tr class='$classe'><td $borda width=47% valign=top>";
		  echo  $row[1]."&nbsp;";
          echo "</td>";
	      $sqlx = "select a.codpatrono, b.nome from $mysql_processopartes_table a, $mysql_pessoas_table b where a.codpatrono = b.codpessoa and a.codprocesso='$codprocesso' AND a.codpessoa='$row[0]' group by b.nome order by b.nome asc";

          $resultx = execsql($sqlx);
          echo "<td $borda width=53%>";
          while($rowx = mysql_fetch_row($resultx)){
		 	echo  $rowx[1]."<br>";
          }
          echo  "&nbsp;";
          echo "</td></tr>";
	}
}


function movimentacao($codprocesso)
{
	global $borda, $mysql_movprocesso_table, $mysql_tipomovimentacao_table, $mysql_processos_table;
	$sql = "select a.data,a.descricao, DATE_ADD(a.data,INTERVAL b.qtdedias DAY) vencimento, a.codmovprocesso, a.status from $mysql_movprocesso_table a, $mysql_tipomovimentacao_table b where a.codprocesso='$codprocesso' and a.codtipomov = b.codtipomov order by a.status, a.data desc LIMIT 0,1";
	$result = execsql($sql);
$hide=0;
		while($row = mysql_fetch_row($result)){
		if($row[2] < date("Y-m-d")) { $class = "error"; } else { $class = "back";} 
		if($row[4] == '0') { $f = '/<a href="index.php?t=pmovim&id='.$codprocesso.'&f='.$row[3].'">Fina.</a>';} else { $class = "back"; $f = '';}
switch ($ctrlclasse) {
    case 1:
        $classe="tdfundo";
        $ctrlclasse=0;
        break;
    case 0:
       $classe="tddetalhe1";
       $ctrlclasse=1;
        break;
   }
		   echo'<tr>
							<td  '.$borda.' class='.$classe.' align=center>'.dataphp($row[0]).'</td>
							<td  '.$borda.' class='.$classe.' align=left valign=top>'.$row[1].'</td>
							<td  '.$borda.' class='.$classe.' align=center>'.dataphp($row[2]).'</td>

				</tr>';

		}

}
function movimentacaoTODO($codprocesso)
{
	global $borda, $mysql_movprocesso_table, $mysql_tipomovimentacao_table, $mysql_processos_table;
	$sql = "select a.data,a.descricao, a.vencimento, a.codmovprocesso, a.status from $mysql_movprocesso_table a, $mysql_tipomovimentacao_table b where a.codprocesso='$codprocesso' and a.codtipomov = b.codtipomov order by a.status, a.data desc LIMIT 1,100";
	$result = execsql($sql);
$hide=0;
		while($row = mysql_fetch_row($result)){
		if($row[2] < date("Y-m-d")) { $class = "error"; } else { $class = "back";}
		if($row[4] == '0') { $f = '/<a href="index.php?t=pmovim&id='.$codprocesso.'&f='.$row[3].'">Fina.</a>';} else { $class = "back"; $f = '';}
switch ($ctrlclasse) {
    case 1:
        $classe="tdfundo";
        $ctrlclasse=0;
        break;
    case 0:
       $classe="tddetalhe1";
       $ctrlclasse=1;
        break;
   }

		   echo'<tr>
							<td  '.$borda.' class='.$classe.' align=center>'.dataphp($row[0]).'</td>
							<td  '.$borda.' class='.$classe.' align=left valign=top>'.$row[1].'</td>
							<td  '.$borda.' class='.$classe.' align=center>'.dataphp($row[2]).'</td>

				</tr>';
        $hide=$hide+1;

		}
}
?>
