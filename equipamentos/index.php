<?php
/**************************************************************************************************
**	file:	index.php
**
**		Lista de equipamentos
**	
**
***************************************************************************************************
	**
	**	author:	James Reig
	**	date:	19/05/2016
	***********************************************************************************************/
//set the start time so we can calculate how long it takes to load the page.
$mtime1 = explode(" ", microtime());
$starttime = $mtime1[0] + $mtime1[1];
$transacao = "EQINDEX";
require_once "../common/config.php";
require_once "../common/config.equip.php";
require_once "../common/common.php";
require_once "../common/common.equip.php";

require "../common/login.php";
$idusuario = getUserID($cookie_name);

$ano   = date("Y");
$mes   = date("m");
$dia   = date("d");
$hoje  = date('d-m-Y');
$dtatu = date('d/m/Y');
$agora = date('Ymd');
$hora  = date('Hi');
?>
<html>
<head>
<title>Relação de Equipamentos</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../Intranet_Style.css" rel="stylesheet" type="text/css">
<SCRIPT language=JavaScript src="../menu/menu_equip.js" type=text/javascript></SCRIPT>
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
    <td width="20"><img src="../images/equip.gif" width="100" height="32"></td>
    <td width="100%"><img src="../images/fundoverde.gif" width="100%" height="32"></td>
    <td width="69" ><img src="../images/barravaledouradoverde.gif" width="108" height="32"></td>
  </tr>
</table>
<br><br>
<body>
<?

if (isset($inccomo)){ 
  if ($idusuario == '15' || $idusuario == '12'  || $idusuario == '847'  || $idusuario == '217')  { 
     $dt  = date('Y-m-d');
	 $sql = execsql("insert into $mysql_responsavel_table values (NULL,'$nome','$sap','$lograd','$bairro','$cidade','$uf','$local','$status')");  
	 $obs = 'Inclusão Responsavel='.$nome.' Código= '.$sap;
	 $dt = date('Y-m-d H:i:s');
     $log = execsql("insert into equipamentos.log values ('".$dt."','".$cookie_name."','".$obs."')");
  }
  $act = '';
  localcontinua($loc);


}

if (isset($incequi)){ 
       $dt = date('Ymd');
 	   $sql = execsql("insert into $mysql_equipamento_table values(NULL, '$nome','$marca', '$capacidade','$categoria','$serie','$imobilizado','$plaqueta')");
	   $obs = 'Inc.Equip.'.$serie.'-'.$nome.' Imob ='.$imobilizado;
       $log = execsql("insert into equipamentos.log values (".$dt.",'".$cookie_name."','".$obs."')");
       $cod =  mysql_fetch_row(execsql("select codigo from $mysql_equipamento_table  where imobilizado = '".$imobilizado."' and serie = '".$serie."'"));
       if ($cent ==     '') $resp = '1';
       if ($cent == '1006') $resp = '1';
       if ($cent == '1008') $resp = '2';
       if ($cent == '1016') $resp = '3';
       if ($cent == '1011') $resp = '4';                 
       $sql = execsql("insert into $mysql_movto_table values( NULL,  $cent , '1',   '1', $cod[0], '1',   $dt, '2099-12-31','Entrada em estoque','0000-00-00','0.00')");
       $act = '';
	   localcontinua($loc);

}


if (isset($movequi)){ 
       $dt = date('Ymd');

       $data  = substr($data,6,4).substr($data,3,2).substr($data,0,2);
       $ult_forn  = substr($ult_fornec,6,4).substr($ult_fornec,3,2).substr($ult_fornec,0,2);
	   if ($saldo == '') $saldo= '0,00';
       $saldo = str_replace('.','',$saldo);
       $saldo = str_replace('.','',$saldo);
       $saldo = str_replace(',','.',$saldo);
       if ($ult_forn == '')  $ult_forn = '00000000';
	   $sq2l = execsql("UPDATE $mysql_movto_table SET dataf = data where codigo = $codigo and dataf = 20991231");
       $sql = execsql("insert into $mysql_movto_table values( NULL, $cent , '$tpmov', '$resp', $codigo, '1', $data, '2099-12-31' ,'$observ',$ult_forn,$saldo)");

	   $obsvs = 'Mov_Equip='.$codigo.' Resp ='.$resp.' p/ mvtp = '.$tpmov.' em ='.$dt;
       $log = execsql("insert into equipamentos.log values ($dt,'$cookie_name','$obsvs')");
       $movequi = '';

       $act = '';
	   localcontinua($loc);
}

if (isset($altmovv)){ 
       $dt = date('Ymd');
       $ult_forn  = substr($ult_fornec,6,4).substr($ult_fornec,3,2).substr($ult_fornec,0,2);
       $saldo = str_replace('.','',$saldo);
       $saldo = str_replace('.','',$saldo);
       $saldo = str_replace(',','.',$saldo);

	   $sq22 = execsql("UPDATE $mysql_movto_table SET status      = $status    where chave = ".$codigo."");
	   $sq23 = execsql("UPDATE $mysql_movto_table SET observ      = '$observ'   where chave = ".$codigo."");
	   $sq24 = execsql("UPDATE $mysql_movto_table SET ult_fornec  = $ult_forn  where chave = ".$codigo."");
	   $sq25 = execsql("UPDATE $mysql_movto_table SET saldo       = $saldo     where chave = ".$codigo."");
	   $obsva = 'Alt.Mov='.$codigo.' Status = '.$status.' Obsrv = '.$observ;
       $log = execsql("insert into equipamentos.log values ($dt,'$cookie_name','$obsva')");
       $altmovv = '';
	   localcontinua($loc);
}

if (isset($incbanco)){ 
	 $sql =execsql("insert into $mysql_categoriabanco_table values(NULL, '$nome', '$ordem')");

	 $obs = 'Incl Banco - '.$nome;
	 $dt = date('Y-m-d H:i:s');
     $log = execsql("insert into equip.log values ('".$dt."','".$cookie_name."','".$obs."')");
}
localcontinua($loc);
///

if($act == "movequip"){
  $act = '';
  include "../common/data.php";
  echo "<form action=index.php name=incdes method=post>";
	echo '
	<TABLE class=border cellSpacing=0 cellPadding=0 width=100% align=center border=1>			<TR> 
			<TD> 
				<TABLE cellSpacing=1 cellPadding=2 width=80% border=0>
					<TR> 
					<TD colspan=100% align=middle><B>Movimentação de Equipamentos</td>
						</TR>	
		</table>	</td>
			</tr>
		</table>	
			<br>
		<TABLE class=border bgcolor=F5F5F5 cellSpacing=0 cellPadding=0 width=100% align=center border=1>
			<TR> 
			<TD> 
				<TABLE cellSpacing=1 cellPadding=2 width=100% border=1>
							<td width=10% class=tdsubcabecalho1 align=right>Equipamento:</td>
					        <td width="20%">'.MostreEquip($codigo).'</td>
			     	  <tr>
				            <td align="right" class="tdsubcabecalho1" width="30%">Responsável:</td>
							<td width=50% class=back><select name=resp>';createSelectPessoa();echo '</select></td>

							<td width=10% class=tdsubcabecalho1 align=right>Centro:</td>
							<td width=50% class=back><select name=cent>';createSelectLocal();echo '</select></td>
		              </tr> 
					  <tr>
  				        	<td align="right" class="tdsubcabecalho1" width="30%">Data Inicial:</td>
					        <td width="20%"><input size="11" name="data" value = '.$dtatu.'></td>
  				        	<td align="right" class="tdsubcabecalho1" width="30%">Tp.Movimento:</td>
							<td width=50% class=back><select name=tpmov>';createSelectTpmovimento();echo '</select></td>
					  </tr>
					  <tr>
  				        	<td align="right" class="tdsubcabecalho1" width="30%">Saldo SAP:</td>
					        <td width="20%"><input size="15" name="saldo"></td>

					  </tr>
					  <tr>
  				        	<td align="right" class="tdsubcabecalho1" width="30%">Dt.Último Fornecimento:</td>
					        <td width="20%"><input size="11" name="ult_fornec"></td>
  				        	<td align="right" class="tdsubcabecalho1" width="30%">Observação:</td>
					        <td width="20%"><input size="100" name="observ"></td>
					  </tr>

   </table></td></tr></table><br>';
   	echo "<center><input type=hidden size=80><input type=hidden size=80 >";
	if ($idusuario == '15' || $idusuario == '12'  || $idusuario == '847'  || $idusuario == '217') {
			  echo "<input type=\"image\" src=\"images/btvoltar.gif\" onclick=\"javascript:selectBotao();selectBotao2();\">";
              echo "<input type=\"image\" src=\"images/save.gif\" onclick=\"javascript:selectBotao();selectBotao2();\">";
	          echo "<input type=hidden name=movequi value=\"Incluir Equipamento\">";
	}else{
			  echo "<input type=\"image\" src=\"images/btvoltar.gif\" onclick=\"javascript:selectBotao();selectBotao2();\">";

	}
	echo "<input type=hidden size=4  name=loc  value='$loc'>";
	echo "<input type=hidden size=10 name=codigo value='$codigo'>";

	echo "</form>";
	echo "</center>";
}

// Inclui Equipamento
if($act == "incequip"){
  $act = '';
  include "../common/data.php";
  echo "<form action=index.php name=incdes method=post>";
	echo '
	<TABLE class=border cellSpacing=0 cellPadding=0 width=100% align=center border=1>			<TR> 
			<TD> 
				<TABLE cellSpacing=1 cellPadding=2 width=80% border=0>
					<TR> 
					<TD colspan=100% align=middle><B>Inclusão de Equipamentos</td>
						</TR>	
		</table>	</td>
			</tr>
		</table>	
			<br>
		<TABLE class=border bgcolor=F5F5F5 cellSpacing=0 cellPadding=0 width=100% align=center border=1>
			<TR> 
			<TD> 
				<TABLE cellSpacing=1 cellPadding=2 width=100% border=1>
			     	  <tr>
							<td width=10% class=tdsubcabecalho1 align=right>Centro:</td>
							<td width=50% class=back><select name=cent>';createSelectLocal();echo '</select></td>
				            <td align="right" class="tdsubcabecalho1" width="30%">Equipamento:</td>
					        <td width="20%"><input size="50" name="nome"></td>
		              </tr> 
					  <tr>
  				        	<td align="right" class="tdsubcabecalho1" width="30%">Fabricante:</td>
					        <td width="20%"><input size="40" name="marca"></td>
  				        	<td align="right" class="tdsubcabecalho1" width="30%">Capacidade:</td>
					        <td width="20%"><input size="20" name="capacidade"></td>

	                  <tr>
							<td width=10% class=tdsubcabecalho1 align=right>Tipo Equipamento:</td>
							<td width=50% class=back><select name=categoria>';createSelectCategoria();echo '</select></td>
  				        	<td align="right" class="tdsubcabecalho1" width="30%">Série:</td>
					        <td width="20%"><input size="30" name="serie"></td>

				      </tr>
					  <tr>
  				        	<td align="right" class="tdsubcabecalho1" width="30%">nº Imobilizado:</td>
					        <td width="20%"><input size="10" name="imobilizado"></td>
  				        	<td align="right" class="tdsubcabecalho1" width="30%">Plaqueta:</td>
					        <td width="20%"><input size="12" name="plaqueta"></td>
	                  <tr>

   </table></td></tr></table><br>';
   	echo "<center><input type=hidden size=80><input type=hidden size=80 >";
	if ($idusuario == '15' || $idusuario == '12'  || $idusuario == '847'  || $idusuario == '217') {
			  echo "<input type=\"image\" src=\"images/btvoltar.gif\" onclick=\"javascript:selectBotao();selectBotao2();\">";
              echo "<input type=\"image\" src=\"images/save.gif\" onclick=\"javascript:selectBotao();selectBotao2();\">";
	          echo "<input type=hidden name=incequi value=\"Incluir Equipamento\">";
	}
	echo "<input type=hidden size=4 name=loc value='$loc'>";
	echo "</form>";
	echo "</center>";
}

// Alterar Movimento
if($act == "altmov"){
  $altmm = mysql_fetch_row(execsql("select e.nome, r.nome, t.nome, observ, chave, ult_fornec, saldo
             from $mysql_equipamento_table  as e
	   inner join $mysql_movto_table        as m ON e.codigo  = m.codigo
       inner join $mysql_responsavel_table  as r ON r.resp    = m.resp 
	   inner join $mysql_status_table       as t ON m.status  = t.status
       where m.chave = ".$codigo."" ));


  $altmm[5] = substr($altmm[5],8,2).'/'.substr($altmm[5],5,2).'/'.substr($altmm[5],0,4);
  $act = '';
  include "../common/data.php";
  echo "<form action=index.php name=incdes method=post>";
	echo '
	<TABLE class=border cellSpacing=0 cellPadding=0 width=100% align=center border=1>			<TR> 
			<TD> 
				<TABLE cellSpacing=1 cellPadding=2 width=80% border=0>
					<TR> 
					<TD colspan=100% align=middle><B>Alteração de Movimento</td>
						</TR>	
		</table>	</td>
			</tr>
		</table>	
			<br>
		<TABLE class=border bgcolor=F5F5F5 cellSpacing=0 cellPadding=0 width=100% align=center border=1>
			<TR> 
			<TD> 
				<TABLE cellSpacing=1 cellPadding=2 width=100% border=1>
	                  <tr>
							<td width=10% class=tdsubcabecalho1 align=right>Equipamento:</td>
							<td width=10% class=tdsubcabecalho1 align=left>'.$altmm[0].'</td>
							<td width=10% class=tdsubcabecalho1 align=right>Comodatário:</td>
							<td width=10% class=tdsubcabecalho1 align=left>'.$altmm[1].'</td>
							<td width=10% class=tdsubcabecalho1 align=right>Status SAP:</td>
							<td width=10% class=tdsubcabecalho1 align=left>'.$altmm[2].'</td>
                      </tr>

	                  <tr>
							<td width=10% class=tdsubcabecalho1 align=right>Status:</td>
							<td width=50% class=back><select name=status>';createSelectStatus();echo '</select>'  .$altmm[2].'</td>
							<td width=20% class=tdsubcabecalho1 align=right>Observação:</td>
							<td class=back colspan=3><textarea name=observ rows=2 cols=100 >'.$altmm[3].'</textarea></td>
     				  </tr>
	                  <tr>
  				        	<td align="right" class="tdsubcabecalho1" width="30%">Dt.Último Fornecimento:</td>
					        <td width="20%"><input size="11" name="ult_fornec" value = "'.$altmm[5].'"></td>
  				        	<td align="right" class="tdsubcabecalho1" width="30%">Saldo SAP:</td>
					        <td width="20%"><input size="11" name="saldo" value = "'.number_format($altmm[6],'2',',','.').'"></td>
							

     				  </tr>';


   echo '
   </table></td></tr></table><br>';
   	echo "<center><input type=hidden size=80><input type=hidden size=80 >";
	if ($idusuario == '15' || $idusuario == '12'  || $idusuario == '847'  || $idusuario == '217') {
		      echo "<input type=\"image\" src=\"images/save.gif\" onclick=\"javascript:selectBotao();selectBotao2();\">";
	          echo "<input type=hidden name=altmovv value=\"Alterar Movimento\">";
	} else {
			  echo "<input type=\"image\" src=\"images/btvoltar.gif\" onclick=\"javascript:selectBotao();selectBotao2();\">";
	}
	echo "<input type=hidden size=80 name=codigo value='$codigo'>";
	echo "</form>";
	echo "</center>";
}

// Inclui Comodatário
if($act == "incresp"){
  $act = '';
  include "../common/data.php";
  echo "<form action=index.php name=incdes method=post>";
	echo '
	<TABLE class=border cellSpacing=0 cellPadding=0 width=100% align=center border=1>			<TR> 
			<TD> 
				<TABLE cellSpacing=1 cellPadding=2 width=80% border=0>
					<TR> 
					<TD colspan=100% align=middle><B>Comodatário</td>
						</TR>	
		</table>	</td>
			</tr>
		</table>	
			<br>
		<TABLE class=border bgcolor=F5F5F5 cellSpacing=0 cellPadding=0 width=100% align=center border=1>
			<TR> 
			<TD> 
				<TABLE cellSpacing=1 cellPadding=2 width=100% border=1>
						<tr>
				        	<td align="right" class="tdsubcabecalho1" width="30%">Nome:</td>
					        <td width="100%"><input size="50" name="nome" value=""></td>
				        	<td align="right" class="tdsubcabecalho1" width="30%">Código SAP:</td>
					        <td width="100%"><input size="10" name="sap" value=""></td>
                        </tr>
						<tr>
				        	<td align="right" class="tdsubcabecalho1" width="30%">Logradouro:</td>
					        <td width="100%"><input size="50" name="lograd" value=""></td>
				        	<td align="right" class="tdsubcabecalho1" width="30%">Bairro:</td>
					        <td width="100%"><input size="20" name="bairro" value=""></td>
                        </tr
						<tr>
				        	<td align="right" class="tdsubcabecalho1" width="30%">Cidade:</td>
					        <td width="100%"><input size="20" name="cidade" value=""></td>
				        	<td align="right" class="tdsubcabecalho1" width="30%">UF:</td>
					        <td width="100%"><input size="2" name="uf" value=""></td>
                        </tr

						<tr>
							<td width=10% class=tdsubcabecalho1 align=right>Status:</td>
							<td width=50% class=back><select name=status>';createSelectStatus();echo '</select></td>

				        	<td align="right" class="tdsubcabecalho1" width="30%">Local:</td>
					        <td width="100%"><input size="40" name="local" value=""></td>
						</tr>';
   echo '
   </table></td></tr></table><br>';
 	echo "<center><input type=hidden size=80><input type=hidden size=80 >";
    echo "<input type=\"image\" src=\"images/save.gif\" onclick=\"javascript:selectBotao();selectBotao2();\">";
    echo "<input type=hidden name=inccomo value=\"Incluir Responsável\">";
	echo "<input type=hidden size=4  name=loc  value='$loc'>";

	echo "</form>";
	echo "</center>";
}
//*********

/*
// deleta despesas
///////////////////
if ($act == "delequip") {
  $act = '';
  $sel2 = execsql("select * from $mysql_despesa_table where codigo = '$codigo'");
  $row4 = mysql_fetch_row($sel2);
  $autor =  $row4[7];
  include "../common/data.php";
  echo "<form action=index.php name=delequip method=post>";
	echo '
	<TABLE class=border cellSpacing=0 cellPadding=0 width=100% align=center border=1>			<TR> 
			<TD> 
				<TABLE cellSpacing=1 cellPadding=2 width=80% border=0>
					<TR> 
					<TD colspan=100% align=middle><B>Excluir despesa</td>
						</TR>	
		</table>	</td>
			</tr>
		</table>	
			<br>
		<TABLE class=border bgcolor=F5F5F5 cellSpacing=0 cellPadding=0 width=100% align=center border=1>
			<TR> 
			<TD> 
				<TABLE cellSpacing=1 cellPadding=2 width=100% border=1>
					<TR>
                    <TD class=tdcabecalho1 colspan=80% align=left><B>Informações da Despesa</td>
					</TR>
					<tr>
							<td class=tdsubcabecalho1 width=20% align=right>Despesa:</td>
							<td class=back width=30%>'.$infot["descricao"].'</td>
							<td class=tdsubcabecalho1 width=20% align=right>Valor da Despesa:</td>
							<td class=back width=30%>'.number_format($infot["val_despesa"],'2',',','.').'</td>
					 </tr>
                     <tr>
							<td width=20% class=tdsubcabecalho1 align=right>Val.Autorizado:</td>
							<td class=back width=30%>'.number_format($infot["val_autoriza"],'2',',','.').'</td>
							<td class=tdsubcabecalho1 width=20% align=right>Valor Pago:</td>
							<td class=back width=30%>'.number_format($infot["val_pago"],'2',',','.').'</td>
					</tr>
                     <tr>
							<td width=20% class=tdsubcabecalho1 align=right>Observ.Diretoria:</td>
							<td class=back colspan=3><textarea name=obs_dir rows=2 cols=100 >'.$infot["obs_dir"].'</textarea></td>
							<td width=10% class=tdsubcabecalho1 align=right>Data:</td>
					        <td width="20%"><input size="10" readonly name="dtl" value='.$dtl.'></td>


					</tr>


   </table></td></tr></table><br>';
   	echo "<center><input type=hidden size=80><input type=hidden size=80 >";
    $sqlt =  mysql_fetch_row(execsql("select idgrupousuario from UMDnew.usr_grpusuario  where id = '".$idusuario."' and idgrupousuario in ('56','57','58')"));
	if ($sqlt[0] <> 0) {
              echo "<input type=\"image\" src=\"images/btdeletar.gif\" onclick=\"javascript:selectBotao();selectBotao2();\">";
	          echo "<input type=hidden name=delequip value=\"Deletar despesa\">";
	} else {
			  echo "<input type=\"image\" src=\"images/btvoltar.gif\" onclick=\"javascript:selectBotao();selectBotao2();\">";
	}
	echo "<input type=hidden size=80 name=codigo value='$codigo'>";
	echo "</form>";
	echo "</center>";


}


// Pagar
if ($act == "pagar") {
  $act = '';
  $sel2 = execsql("select * from $mysql_despesa_table where codigo = '$codigo'");
  $row4 = mysql_fetch_row($sel2);
  $autor =  $row4[7];
  include "../common/data.php";
  echo "<form action=index.php name=pagar method=post>";
	echo '
	<TABLE class=border cellSpacing=0 cellPadding=0 width=100% align=center border=1>			<TR> 
			<TD> 
				<TABLE cellSpacing=1 cellPadding=2 width=80% border=0>
					<TR> 
					<TD colspan=100% align=middle><B>Informa pagamento</td>
						</TR>	
		</table>	</td>
			</tr>
		</table>	
			<br>
		<TABLE class=border bgcolor=F5F5F5 cellSpacing=0 cellPadding=0 width=100% align=center border=1>
			<TR> 
			<TD> 
				<TABLE cellSpacing=1 cellPadding=2 width=100% border=1>
					<TR>
                    <TD class=tdcabecalho1 colspan=80% align=left><B>Informações da Despesa</td>
					</TR>
					<tr>
							<td class=tdsubcabecalho1 width=20% align=right>Despesa:</td>
							<td class=back width=30%>'.$infot["descricao"].'</td>
							<td class=tdsubcabecalho1 width=20% align=right>Valor da Despesa:</td>
							<td class=back width=30%>'.number_format($infot["val_despesa"],'2',',','.').'</td>
					 </tr>

                     <tr>
							<td width=20% class=tdsubcabecalho1 align=right>Val.Pago:</td>
							<td width=20% class=back><input type=text size=10 name=val_pago value ='.number_format($infot["val_pago"],'2',',','.').'></td>

							<td class=tdsubcabecalho1 width=20% align=right>Valor Autorizado:</td>
							<td class=back width=30%>'.number_format($infot["val_autoriz"],'2',',','.').'</td>
					</tr>
                     <tr>
							<td width=20% class=tdsubcabecalho1 align=right>Observ.Diretoria:</td>
							<td class=back colspan=3><textarea name=obs_dir rows=2 cols=100 >'.$infot["obs_dir"].'</textarea></td>
							<td width=10% class=tdsubcabecalho1 align=right>Data:</td>
					        <td width="20%"><input size="10" readonly name="dtl" value='.$dtl.'></td>

					</tr>


   </table></td></tr></table><br>';
   	echo "<center><input type=hidden size=80><input type=hidden size=80 >";
    $sqlt =  mysql_fetch_row(execsql("select idgrupousuario from UMDnew.usr_grpusuario  where id = '".$idusuario."' and idgrupousuario in ('57','58')"));
	if ($sqlt[0] <> 0) {
              $grp  = $infot["grupo"];
			  $desc = $infot["descricao"];
			  $vlr  = $infot["val_autoriz"];
              echo "<input type=\"image\" src=\"images/save.gif\" onclick=\"javascript:selectBotao();selectBotao2();\">";
	          echo "<input type=hidden name=gravpg value=\"Pagamento\">";
	} else {
			  echo "<input type=\"image\" src=\"images/btvoltar.gif\" onclick=\"javascript:selectBotao();selectBotao2();\">";
	}
	echo "<input type=hidden size=80 name=codigo value='$codigo'>";
	echo "</form>";
	echo "</center>";


}
*///////////////////////////////////////////////////////////////////////////////////////////////////// pepa
//**************************************************** Input data de processamento
$act2 = '0';
if ($act == ''){
include "../common/data.php";
echo "<form action=index.php name=incdes method=post>";
?>
   <table width="1000" border="0" align="center" cellpadding="0" cellspacing="0">  
     <tr><td width="100%">
     <input type="radio" name="loc" value=""      <?if ($motivo == "" || !isset($motivo)) echo "checked";?>> <b>Geral</b>
  	 <input type="radio" name="loc" value="1006"  <?if ($motivo == "1006")                echo "checked";?>> <b>Palmeira</b>
   	 <input type="radio" name="loc" value="1008"  <?if ($motivo == "1008")                echo "checked";?>> <b>Itapetinga</b>
  	 <input type="radio" name="loc" value="1011"  <?if ($motivo == "1011")                echo "checked";?>> <b>Maiquinique</b>
   	 <input type="radio" name="loc" value="1016"  <?if ($motivo == "1016")                echo "checked";?>> <b>Ipirá</b>
  	 <input type="radio" name="loc" value="1012"  <?if ($motivo == "1012")                echo "checked";?>> <b>Campanário</b></td></tr>

<?  
echo "<input type=\"image\" src=\"images/avancar.gif\" onclick=\"javascript:selectBotao();selectBotao2();\">";
echo "<input type=hidden name=inccext value=\"Avançar\">";
echo "</form>";
echo "</center>";
echo "<input type=hidden name=loc value='$loc'>";
echo '</table>';
if ($loc <> '') {
   $where = 'dataf = 20991231 and centro = '.$loc;
}else{
   $where = 'dataf = 20991231';
}
if ($loc <> '') $where = 'centro = '.$loc.' and dataf = 20991231';
if ($loc ==     '') $centrom = 'GERAL';
if ($loc == '1006') $centrom = 'PALMEIRA';
if ($loc == '1008') $centrom = 'ITAPETINGA';
if ($loc == '1016') $centrom = 'IPIRÁ';
if ($loc == '1011') $centrom = 'MAIQUINIQUE';
if ($loc == '1012') $centrom = 'CAMPANÁRIO';


if ($act == ''){ 

echo '</table>
<table width="1000" border="1" align="center" cellpadding="0" cellspacing="0">
  <tr class="tdsubcabecalho3">
	    	<td align="center" bgcolor="#20B2AA"><font size="3" ><b>'.$centrom.'</b></td><td></td>

	<td></TD>
	<td></TD>
	<td></td>
	<td></td>
	<td></td>
	<td></td>
		<tr class="tdsubcabecalho1">
		  <td  align="center"><b></b></td>
		  <td  align="center"><b>Disponível</b></td>
		  <td  align="center"><b>Alocado</b></td>
		  <td  align="center"><b>À devolver</b></td>
		  <td  align="center"><b>Manutenção</b></td>
		  <td  align="center"><b>Extraviado</b></td>
		  <td  align="center"><b>Sucata</b></td>
		  <td  align="center"><b>Total</b></td>';

    $result = execsql("select e.categoria, 
	                        count(if (tpmov = '1',1,NULL)),
	                        count(if (tpmov = '2',1,NULL)),
	                        count(if (tpmov = '3',1,NULL)),
	                        count(if (tpmov = '4',1,NULL)),
	                        count(if (tpmov = '5',1,NULL)),
	                        count(if (tpmov = '6',1,NULL)),
							count(tpmov)
		              from  $mysql_equipamento_table as e 
	             inner join $mysql_movto_table as m ON e.codigo = m.codigo
				 where $where and dataf = '20991231' group by e.categoria");
    while($row = mysql_fetch_row($result)){
          $row1 = mysql_fetch_row(execsql("select nome from $mysql_categoria_table where  categoria = $row[0]"));
	  
		  ?>
	      <tr class="tdsubcabecalho2">
		  <td align="left"  ><?=$row1[0]?></td>
		  <td align="center"><?=number_format($row[1],'0',',','.')?></td>
		  <td align="center"><?=number_format($row[2],'0',',','.')?></td>
		  <td align="center"><?=number_format($row[3],'0',',','.')?></td>
		  <td align="center"><?=number_format($row[4],'0',',','.')?></td>
		  <td align="center"><?=number_format($row[5],'0',',','.')?></td>
		  <td align="center"><?=number_format($row[6],'0',',','.')?></td>
		  <td align="center"><?=number_format($row[7],'0',',','.')?></td>
		  </tr>
          <?
   }
   ?></table><br>
   	<table width="1900" border="1" align="center" cellpadding="0" cellspacing="0">
    	<td align="center" bgcolor="#20B2AA"><font size="3" ><b> MOVIMENTAÇÃO </b></td><td align="center"></td>
		<td></td><td></td><td></td><td></td>
	 <tr class="tdsubcabecalho1">
		  <td  align="center"><b>Equipamento</b><a href="index.php?act=incequip&dtl=<?=$hoje?>&loc=<?$loc?>"><img src="images/plus.gif" title="Incluir Equipamento" border="0"></a></td>
		  <td  align="center"><b>Fabricante</b></td>
		  <td  align="center"><b>Capacidade</b></td>
		  <td  align="center"><b>Série</b></td>
          <td  align="center"><b>Plaqueta</b></td>
          <td  align="center"><b>Imobilizado</b></td>
		  <td  align="center"><b>Código SAP</b></td>
		  <td  align="center"><b>Beneficiário</b><a href="index.php?act=incresp&dtl=<?=$hoje?>"><img src="images/plus.gif" title="Incluir Responsável" border="0"></a></td>
		  <td  align="center"><b>Local</b></td>
		  <td  align="center"><b>Município</b></td>
		  <td  align="center"><b>Estado</b></td>
		  <td  align="center"><b>Centro</b></td>
		  <td  align="center"><b>Ult.Fornecim.</b></td>
		  <td  align="center"><b>Saldo SAP</b></td>
		  <td  align="center"><b>Observação</b></td>
		  <td  align="center"><b>Executar</b></td>
    <?
/*
   if ($loc <> ''){
       $result3 = execsql("select e.codigo, e.categoria, e.nome, e.marca, e.capacidade, e.serie, e.imobilizado, e.plaqueta, r.sap, r.nome,r.lograd ,r.bairro,r.cidade,
	         r.uf,r.local, m.tpmov, m.status, m.centro, m.data, t.nome, observ, chave
             from $mysql_equipamento_table  as e
	   inner join $mysql_movto_table        as m ON e.codigo = m.codigo
       inner join $mysql_responsavel_table  as r ON r.resp   = m.resp 
	   inner join $mysql_tpmov_table        as t ON m.tpmov  = t.tpmov
       where $where and centro = $loc order by r.nome,e.nome" );
	}else{
*/
       $result3 = execsql("select e.codigo, e.categoria, e.nome, e.marca, e.capacidade, e.serie, e.imobilizado, e.plaqueta, r.sap, r.nome,r.lograd ,r.bairro,r.cidade,
	         r.uf,r.local, m.tpmov, m.status, m.centro,  m.ult_fornec, t.nome, observ, chave, saldo, t.nome
             from $mysql_equipamento_table  as e
	   inner join $mysql_movto_table        as m ON e.codigo = m.codigo
       inner join $mysql_responsavel_table  as r ON r.resp   = m.resp 
	   inner join $mysql_tpmov_table        as t ON m.tpmov  = t.tpmov
	   where $where order by r.nome,e.nome" );

  // }
   if ($act == '') {
	  while($row = mysql_fetch_row($result3)){	
          $stt = mysql_fetch_row(execsql("select nome from $mysql_status_table where  status = $row[16]"));

		 ?>
	     <tr class="$$tdsubcabecalho2">
	      <td align="center"><?=$row[23]?></td>
	      <td align="center"><?=$row[3]?></td>
	      <td align="center"><?=$row[4]?></td>
	      <td align="center"><?=$row[5]?></td>
          <td align="center"><?=$row[7]?></td>
          <td align="center"><?=$row[6]?></td>
	      <td align="center"><?=$row[8]?></td>
	      <td align="center"><?=$row[9]?></td>
          <td align="center"><?=$row[14]?></td>
          <td align="center"><?=$row[12]?></td>
	      <td align="center"><?=$row[13]?></td>
	      <td align="center"><?=$row[17]?></td>
          <td align="center"><?=$row[18]?></td>
          <td align="center"><?=$row[22]?></td>
          <td align="center"><?=$row[20]?></td>
		  <td align="center"><a href="index.php?act=movequip&codigo=<?=$row[0]?>&loc=<?=$loc?>"><img src="images/tanque.gif"  title="Movimentar" border="0"></a>
					         <a href="index.php?act=altmov&codigo=<?=$row[21]?>&loc=<?=$loc?>"><img src="images/edit.gif"  title="Alterar" border="0"></a>
             		    	 <a href="anexo.php?chave=<?=$row[21]?>"><img src="images/anexar.gif" title="anexar" border="0"></a><td>

          </tr>
		  <?
      }
   }
}
}
?>
</table>
</td>
</tr>
</table>
</body>
</html>

<script language="JavaScript">

function Verificar()
{
   var tecla=window.event.keyCode;
   if (tecla==116) {alert("Função não disponível. Pressione o botão HOME!"); event.keyCode=0;
 event.returnValue=false;}
 }
</script>
</header>

<body onKeyDown="javascript:Verificar()">
 </body>




<SCRIPT LANGUAGE="JavaScript">

function javascript() {

function valor_banco($valor) {
	$valor = str_replace('.','',$valor);
	return str_replace(',','.',$valor);
}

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
<script>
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

<LINK href="../common/calendar.css" type="text/css" rel=stylesheet>
<SCRIPT src="../common/calendar.js" type="text/javascript"></SCRIPT>

<SCRIPT LANGUAGE="JavaScript">
function small_window3(myurl) {
var newWindow;
var props = 'scrollBars=yes,resizable=yes,toolbar=no,menubar=yes,location=no,directories=no,width=600,height=530';
newWindow = window.open(myurl, "Menu", props);
}
</script>
<SCRIPT type=text/javascript>
Calendar._DN = new Array
("Domingo",
 "Segunda-feira",
 "Terça-feira",
 "Quarta-feira",
 "Quinta-feira",
 "Sexta-feira",
 "Sábado",
 "Domingo");
Calendar._MN = new Array
("Janeiro",
 "Fevereiro",
 "Março",
 "Abril",
 "Maio",
 "Junho",
 "Julho",
 "Agosto",
 "Setembro",
 "Outubro",
 "Novembro",
 "Dezembro");

Calendar._TT = {};
Calendar._TT["TOGGLE"] = "Mudar o primeiro dia da semana";
Calendar._TT["PREV_YEAR"] = "Voltar ano";
Calendar._TT["PREV_MONTH"] = "Voltar mês";
Calendar._TT["GO_TODAY"] = "Voltar para a data atual";
Calendar._TT["NEXT_MONTH"] = "Próximo mês";
Calendar._TT["NEXT_YEAR"] = "Próximo ano";
Calendar._TT["SEL_DATE"] = "Selecionar data";
Calendar._TT["DRAG_TO_MOVE"] = "Mover janela";
Calendar._TT["PART_TODAY"] = " (hoje)";
Calendar._TT["MON_FIRST"] = "Mostrar primeiro segunda";
Calendar._TT["SUN_FIRST"] = "Mostrar primeiro domingo";
Calendar._TT["CLOSE"] = "Fechar";
Calendar._TT["TODAY"] = "Hoje";
</SCRIPT>

<SCRIPT type=text/javascript>
var calendar = null; // remember the calendar object so that we reuse it and
                     // avoid creation other calendars.

// code from http://www.meyerweb.com -- change the active stylesheet.
function setActiveStyleSheet(title) {
  var i, a, main;
  for(i=0; (a = document.getElementsByTagName("link")[i]); i++) {
    if(a.getAttribute("rel").indexOf("style") != -1 && a.getAttribute("title")) {
      a.disabled = true;
      if(a.getAttribute("title") == title) a.disabled = false;
    }
  }
  document.getElementById("style").innerHTML = title;
  return false;
}

// This function gets called when the end-user clicks on some date.
function selected(cal, date) {
  cal.sel.value = date; // just update the date in the input field.
  cal.sel.focus();

    // if we add this call we close the calendar on single-click.
    // just to exemplify both cases, we are using this only for the 1st
    // and the 3rd field, while 2nd and 4th will still require double-click.
    cal.callCloseHandler();
}

// And this gets called when the end-user clicks on the _selected_ date,
// or clicks on the "Close" button.  It just hides the calendar without
// destroying it.
function closeHandler(cal) {
  cal.hide();                        // hide the calendar

  // don't check mousedown on document anymore (used to be able to hide the
  // calendar when someone clicks outside it, see the showCalendar function).
  Calendar.removeEvent(document, "mousedown", checkCalendar);
}

// This gets called when the user presses a mouse button anywhere in the
// document, if the calendar is shown.  If the click was outside the open
// calendar this function closes it.
function checkCalendar(ev) {
  var el = Calendar.is_ie ? Calendar.getElement(ev) : Calendar.getTargetElement(ev);
  for (; el != null; el = el.parentNode)
    // FIXME: allow end-user to click some link without closing the
    // calendar.  Good to see real-time stylesheet change :)
    if (el == calendar.element || el.tagName == "A") break;
  if (el == null) {
    // calls closeHandler which should hide the calendar.
    calendar.callCloseHandler();
    Calendar.stopEvent(ev);
  }
}

// This function shows the calendar under the element having the given id.
// It takes care of catching "mousedown" signals on document and hiding the
// calendar if the click was outside.
function showCalendar(id, format) {
  var el = document.getElementById(id);
  if (calendar != null) {
    // we already have some calendar created
    calendar.hide();                 // so we hide it first.
  } else {
    // first-time call, create the calendar.
    var cal = new Calendar(true, null, selected, closeHandler);
    calendar = cal;                  // remember it in the global var
    cal.setRange(1900, 2070);        // min/max year allowed.
    cal.create();
  }
  calendar.setDateFormat(format);    // set the specified date format
  calendar.parseDate(el.value);      // try to parse the text in field
  calendar.sel = el;                 // inform it what input field we use
  calendar.showAtElement(el);        // show the calendar below it

  // catch "mousedown" on document
  Calendar.addEvent(document, "mousedown", checkCalendar);
  return false;
}

var MINUTE = 60 * 1000;
var HOUR = 60 * MINUTE;
var DAY = 24 * HOUR;
var WEEK = 7 * DAY;

// If this handler returns true then the "date" given as
// parameter will be disabled.  In this example we enable
// only days within a range of 10 days from the current
// date.
// You can use the functions date.getFullYear() -- returns the year
// as 4 digit number, date.getMonth() -- returns the month as 0..11,
// and date.getDate() -- returns the date of the month as 1..31, to
// make heavy calculations here.  However, beware that this function
// should be very fast, as it is called for each day in a month when
// the calendar is (re)constructed.
function isDisabled(date) {
  var today = new Date();
  return (Math.abs(date.getTime() - today.getTime()) / DAY) > 10;
}

function flatSelected(cal, date) {
  var el = document.getElementById("preview");
  el.innerHTML = date;
}

function showFlatCalendar() {
  var parent = document.getElementById("display");

  // construct a calendar giving only the "selected" handler.
  var cal = new Calendar(true, null, flatSelected);

  // We want some dates to be disabled; see function isDisabled above
  cal.setDisabledHandler(isDisabled);
  cal.setDateFormat("DD, MM d");

  // this call must be the last as it might use data initialized above; if
  // we specify a parent, as opposite to the "showCalendar" function above,
  // then we create a flat calendar -- not popup.  Hidden, though, but...
  cal.create(parent);

  // ... we can show it here.
  cal.show();
}
</SCRIPT>
<?
function valor_banco($valor) {
	if ($valor == '' || $valor == NULL) $valor = '0,00';
	$valor = str_replace('.','',$valor);
	return str_replace(',','.',$valor);
}
function localcontinua($loc) {
   echo "<form action=index.php name=incdes method=post>";
//   echo "<input type=hidden name=dtl value=''>";
   echo "<input type=hidden name=loc value='$loc'>";
   echo "</form>";
}

?>

