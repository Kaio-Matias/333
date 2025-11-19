<?
if (!isset($id)) { header("Location:index.php?pback=fichaproc"); }
else {
/**************************************************************************************************
**	file:	fichaproc.php
**
**		Consulta processo e  Arquivo no processo - Controle de Contrato
**
**
***************************************************************************************************
	**
	**	author:	James
	**	date:	17/04/2012
	***********************************************************************************************/

$mtime1 = explode(" ", microtime());
$starttime = $mtime1[0] + $mtime1[1];

require_once "../common/config.php";
require_once "../common/config.contrato.php";
require_once "../common/common.php";
require_once "../common/common.contrato.php";
$transacao = "CTANEXCON";
require "../common/login.php";
$idusuario = getUserID($cookie_name);

?>
<html>
<head>
<title>Gestão de Contratos - Consulta</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../Intranet_Style.css" rel="stylesheet" type="text/css">
<SCRIPT language=JavaScript src="../menu/menu_contrato.js" type=text/javascript></SCRIPT>
<SCRIPT language=JavaScript src="../menu/mmenu.js" type=text/javascript></SCRIPT>
<BODY leftmargin="0" topmargin="0" rightmargin="0" bottommargin="0" marginwidth="0" marginheight="0" class=body>
<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td width="20"><img src="../images/contratosbarra1.jpg" width="100" height="32"></td>
    <td width="100%"><img src="../images/fundoverde.gif" width="100%" height="32"></td>
    <td width=69 ><img src="../images/barravaledouradoverde.gif" width="108" height="32"></td>
  </tr>
</table><BR><BR><BR>
<?
$info = getProcessoInfo($id);
//--------------/TAMANHO MAXIMO DO ARQUIVO & PASTA LOCAL/-------------//
$max_size=30000000;
$pasta = "/var/www/contrato/anexos/";
//--------------/-----------------/-------------/--------------------//
/*if ($apagar) {
     $sql = "SELECT nome FROM $mysql_anexo_table WHERE codigo=$apagar";
     $result=execsql($sql, $mysql_anexo_table);
     if (mysql_num_rows($result) > 0) {
     $row=mysql_fetch_row($result);
       unlink($pasta.$row[0]);
       execsql("DELETE FROM $mysql_anexo_table WHERE codigo=$apagar", $mysql_anexo_table);
       $erro="<font color=blue>O arquivo <u><i>".$row[0]."</i></u> foi <b>apagado</b> com sucesso.</font>";
     }
     else $erro="<font color=red>Erro: Não foi possivel apagar este arquivo</font>";
}
	if ($doc2_name != "") { 
        $sql = "SELECT processo FROM $mysql_anexo_table WHERE nome='".$doc2_name."'";
        $result=execsql($sql, $mysql_anexo_table);
        if (mysql_num_rows($result) > 0) {
           $row=mysql_fetch_row($result);
           $erro="<font color=red>Erro: Já foi anexado um arquivo com o mesmo nome no processo $row[0] </font>";
        } else {
		  @copy($doc2, $pasta.$doc2_name); 
          $sql = "INSERT INTO $mysql_anexo_table VALUES ('','".$id."','".$doc2_name."','".date('Y-m-d',time())."')";
          $result=execsql($sql, $mysql_anexo_table);
          $erro="<font color=blue>O arquivo <u><i>".$doc2_name."</i></u> foi enviado com sucesso.</font>";
        } 

}
*/
echo ' <TABLE cellSpacing=0 cellPadding=0 width=100% align=center border=0>
             <TR>
			   <TD>
			     <TABLE cellSpacing=1 cellPadding=2 width=100% border=0>
				   <TR>
					 <TD colspan=100% align=middle><B>Gestão de Contratos - Consulta
                     </td>
				   </TR>
		         </table>
               </td>
			 </tr>
		   </table>
		   <br>
				<TABLE cellSpacing=1 cellPadding=3 width="90%" align=center border=0>
					<TR>
					<TD class=tdcabecalho1 '.$borda.' colspan=100% align=left><B>Informações do Processo				</td>
						</TR>
    					<tr>
							<td class=tdsubcabecalho1  '.$borda.' width=20% align=right>contrato Nº:</td>
							<td width=30%  '.$borda.' class=back>&nbsp;'.$info['numero'].'</td>
							<td class=tdsubcabecalho1  '.$borda.' width=20% align=right>Razão Social:</td>
							<td class=back  '.$borda.' width=30%>&nbsp;'.$info['tribunal'].'</td>
						</tr>
						<tr>
							<td class=tdsubcabecalho1 '.$borda.'  width=20% align=right>Fornec.SAP:</td>
							<td width=30%  '.$borda.' class=back>&nbsp;'.$info['vara'].'</td>
							<td class=tdsubcabecalho1 '.$borda.'  width=20% align=right>Produto:</td>
							<td class=back  '.$borda.' width=30%>&nbsp;'.$info['orgao'].'</td>
						</tr>
						<tr>
							<td  '.$borda.' class=tdsubcabecalho1 width=20% align=right>Categoria:</td>
							<td  '.$borda.' width=30% class=back>&nbsp;'.getNomTipoAcao($info['codtipoacao']).'</td>
							<td  '.$borda.' class=tdsubcabecalho1 width=20% align=right>Dt.Contrato:</td>
							<td  '.$borda.' class=back width=30%>&nbsp;'.dataphp($info['dtfabric']).' até '.dataphp($info['datprocesso']).'</td>
						</tr>
						<tr>
								<td  '.$borda.' width=20% class=tdsubcabecalho1 align=right>Valor Contrato:</td>
							<td '.$borda.' class=back width=30%>&nbsp;'.number_format($info['valor'], 2, ',', '.').'</td>
							<td '.$borda.' width=20% class=tdsubcabecalho1 align=right>Setor:</td>
							<td '.$borda.' class=back width=30%>&nbsp;'.$info['centro'].'</td>
						</tr>
						<tr>
							<td  '.$borda.' class=tdsubcabecalho1 align=right valign=top width=27%> Descrição: </td>
							<td  '.$borda.' class=back colspan=3>&nbsp;'.$info['descricao'].'</td>
						</tr>
                  </table>
<BR>';
//*
$ende =  mysql_fetch_row(execsql("select nome,endereco,bairro,cidade,uf,cep, cpfcgc,rgie,referencia,telcom,telcel,email from $mysql_processopartes_table a
inner join $mysql_pessoas_table as b on (a.codpessoa = b.codpessoa)
where  a.codprocesso='".$info['codprocesso']."'"));
echo'	
 	<TABLE class=border bgcolor=F5F5F5 cellSpacing=0 cellPadding=0 width=80% align=center border=0>
			<TR>
			<TD>
				<TABLE cellSpacing=1 cellPadding=2 width="100%" border=0>
					<TR>
						</TR>
    					<tr>
							<td class=tdsubcabecalho1   width=20% align=right>Logradouro:</td>
							<td width=30%   class=back>&nbsp;'.$ende[1].'</td>
							<td class=tdsubcabecalho1   width=20% align=right>Bairro:</td>
							<td class=back   width=30%>&nbsp;'.$ende[2].'</td>
						</tr>
						<tr>
							<td class=tdsubcabecalho1   width=20% align=right>Cidade:</td>
							<td width=30%   class=back>&nbsp;'.$ende[3].'</td>
							<td class=tdsubcabecalho1   width=10% align=right>Estado:</td>
							<td width=70%   class=back>&nbsp;'.$ende[4].'</td>
						</tr>
						<tr>
							<td class=tdsubcabecalho1 width=20% align=right>Pt.Referência:</td>
							<td width=30% class=back>&nbsp;'.$ende[8].'</td>
							<td class=tdsubcabecalho1 width=20% align=right>Fone :</td>
							<td class=back width=30%>&nbsp;'.$ende[9].'/'.$ende[10].'</td>
						</tr>


						<tr>
							<td class=tdsubcabecalho1 width=20% align=right>CPF/CNPJ:</td>
							<td width=30% class=back>&nbsp;'.$ende[6].'</td>
							<td class=tdsubcabecalho1 width=20% align=right>RG:</td>
							<td class=back width=30%>&nbsp;'.$ende[7].'</td>
						</tr>
						<tr>
							<td width=20% class=tdsubcabecalho1 align=right>CEP:</td>
							<td class=back width=30%>&nbsp;'.$ende[5].'</td>
							<td width=20% class=tdsubcabecalho1 align=right>Email:</td>
							<td class=back width=30%>&nbsp;'.$ende[11].'</td>
						</tr>
               </table>
			</td>
			</tr>
		</table><br> ';
//*/
echo '
		<TABLE class=border bgcolor=F5F5F5 cellSpacing=0 cellPadding=0 width=90% align=center border=0>
			<TR>
			  <TD>
				<TABLE cellSpacing=1 cellPadding=3 width="100%" border=0>
					<TR>
					  <TD class=tdcabecalho1 colspan=100% align=left><B>Arquivos anexados a este contrato.</td>
					</TR>
			        <tr>
					  <td class=tdsubcabecalho1 align=left valign=top width=20%><b>Data</td>
					  <td class=tdsubcabecalho1 align=left valign=top width=60%><b>Nome</td>
					  <td class=tdsubcabecalho1 align=center valign=top width=20%><b>Consulta Anexo</td>
                    </tr>';

                  $sql = "SELECT * FROM $mysql_anexo_table WHERE processo=".$info['codprocesso'];
                  @$result=execsql($sql, $mysql_anexo_table);
                  while (@$row=mysql_fetch_row($result)){ echo '
			        <tr>
					  <td bgcolor=DDDDDD class=back align=left valign=top width=20%>'.dataphp($row[3]).'</td>
					  <td bgcolor=DDDDDD class=back align=left valign=top width=60%>'.$row[2].'</td>
					  <td bgcolor=DDDDDD class=back align=center valign=top width=20%>
                      <a href="anexos/'.$row[2].'"><img border=0 vspace=0 hspace=0 src=images/copiar.gif></a></td>
                    </tr>
                  ';
                  }

echo'           </TABLE>
              </TD>
            </TR>
         </TABLE>';

}
?>
