<?php
/*****************************************************************************************
**	file:	classificados.php
**
******************************************************************************************
	**
	**	author: Thiago Melo
	**	date:	17/11/03
	**************************************************************************************/
$transacao = "LIVRE";
require_once "../common/config.php";
require_once "../common/common.php";
require "../common/login.php";
require_once "../common/style.php";

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<script language=javascript>
function don(){
exp.style.position="absolute";
exp.style.visibility="hidden";
add.style.position="absolute";
add.style.visibility="hidden";
proc.style.position="absolute";
proc.style.visibility="hidden";

}
function donx(){
if (proc.style.visibility=="hidden"){
exp.style.position="absolute";
exp.style.visibility="hidden";
add.style.position="absolute";
add.style.visibility="hidden";
proc.style.position="fixed";
proc.style.visibility="visible";
}
}
function dona(){
if (add.style.visibility=="hidden"){
exp.style.position="absolute";
exp.style.visibility="hidden";
proc.style.position="absolute";
proc.style.visibility="hidden";
add.style.position="fixed";
add.style.visibility="visible";
}
}
function done(){
if (exp.style.visibility=="hidden"){
add.style.position="absolute";
add.style.visibility="hidden";
proc.style.position="absolute";
proc.style.visibility="hidden";
exp.style.position="fixed";
exp.style.visibility="visible";
}
}
</script>
<title>Valedourado - Intranet</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../Intranet_Style.css" rel="stylesheet" type="text/css">
</head>
<body  leftmargin="0" topmargin="0" rightmargin="0" bottommargin="0" marginwidth="0" marginheight="0"><center>

<?
include "../common/cabecalho.php";

echo "<br>";


// FUNÇÃO PARA FORMATAR DATA DE PADRAO yyyy-mm-dd
function data($data)
{
	$dia = substr($data,8,2);
	$mes = substr($data,5,2);
	$ano = substr($data,0,4);
	return $dia."/".$mes."/".$ano;
}
//------------------------------------------------

// FUNÇÃO GERAR DADOS PARA RENOVAR ANUNCIOS
$estilo="visibility: hidden; position: absolute;";
function expired($id) {
echo "<br> <TABLE cellSpacing=0 cellPadding=0 width=40% align=center border=0>
  <tr><td><iframe width=\"350\" height=\"85\" align=\"center\" frameborder=\"0\" src=expired.php?user=$id name=\"expired\">
Se você está vendo esta mensagem, é por que seu navegador não suporta in line frames, entre em contato com o suporte.
 </iframe></td></tr>
</table>";
}
//------------------------------------------------



//DESABILITAR ANUNCIOS EXPIRADOS
$diaex=date("Y-m-d",time());
execsql("UPDATE classificados SET ativo=0 WHERE expira<'$diaex' AND expira=1") OR die(print mysql_error());
//------------------------------------------------



// SWITCH OPERADOR DE FUNÇÕES
switch ($op) {

  case "salvar":
       if (!$titulo || !$texto) { echo "<center>ERROR: Você não preencheu todos os campos!</center>";}
          else {
               $dia = date('d');$mes = date('m');$ano = date('Y');
               $ts = mktime($hora,$min,$seg,$mes,$dia + $expira,$ano);
               $expirad=$expira;
               $expira=date('Y-m-d',$ts);
               $data=date('Y-m-d',time());
               $user=getUserId($cookie_name);

               $sql = "UPDATE classificados SET user_id='$user',categoria='$categoria',titulo='$titulo',anuncio='$texto',data='$data',expira='$expira',expirad='$expirad', ativo=1 WHERE class_id=$id";
               execsql($sql) or die(mysql_error());
               echo "<center><font color=green><b>Anuncio alterado com sucesso!</b></font></center>";
               $op="adicionar";
               }
  break;

  case "alterar":
       if ($id!="") {
       $op="salvar";
       $resultalt=execsql("SELECT * FROM classificados WHERE class_id=$id AND user_id=".getUserId($cookie_name)."");
       $alterar=mysql_fetch_array($resultalt);
       $estilo="visibility: visible; position: fixed;";

       
       }
  break;

  case "excluir":
       if ($id!="") {
       $resultexclui=execsql("SELECT * FROM classificados WHERE class_id=$id AND user_id=".getUserId($cookie_name)."");
               if ($cf==1 && mysql_num_rows($resultexclui)!=0) {execsql("DELETE FROM classificados WHERE class_id=$id");echo "ANUNCIO EXCLUÍDO COM SUCESSO"; $op="adicionar";}
                  elseif (mysql_num_rows($resultexclui)!=0) { echo "<br><Br><center><strong>Tem certeza que deseja excluir este anuncio?</strong><br><br>
                  <a href=classificados.php><img border=0 src=images/voltar.gif></a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <a href=classificados.php?op=excluir&id=$id&cf=1><img border=0 src=images/avancar.gif></a></center>
                  <br><br><br><br><Br><br><br><br><br><br><Br><br><br><br><br><br><Br><br><br><br><br><br><Br><br>";
                  die();
                  }

       }
  break;

  case "adicionar":
       if (!$titulo || !$texto) { echo "<center>ERROR: Você não preencheu todos os campos!</center>";}
          else {
          $dia = date('d');$mes = date('m');$ano = date('Y');
          $ts = mktime($hora,$min,$seg,$mes,$dia + $expira,$ano);
          $expirad=$expira;
          $expira=date('Y-m-d',$ts);
          $data=date('Y-m-d',time());
          $user=getUserId($cookie_name);

          $sql = "INSERT INTO classificados (user_id , categoria , titulo , anuncio , data , expira , expirad ) VALUES ('$user','$categoria','$titulo','$texto','$data','$expira','$expirad'  ) ";
          execsql($sql) or die(mysql_error());
          echo "<center><font color=green><b>Anuncio adicionado com sucesso!</b></font></center>";
          }
   break;
   
   case "procurar":
      if ($pchave!="") {
      $extratag="&pchave=$pchave&op=procurar&modo=$modo";
      $catz="WHERE b.id=user_id AND ativo=1 AND ";
      switch($modo) {
      case "Anuncio":
      $catz.="anuncio LIKE '%$pchave%'";
      break;
      case "Autor":
      $catz.="b.nome LIKE '%$pchave%'";
      break;
      case "Titulo":
      $catz.="titulo LIKE '%$pchave%'";
      break;
      case "Todos":
      $catz.="anuncio LIKE '%$pchave%' OR titulo LIKE '%$pchave%' OR b.nome LIKE '%$pchave%'";
      break;
      }
      $cat="XX";  $op="adicionar"; $nomecat="Resultado da procura";}
   break;
}
//------------------FIM SWICHT OP------------------------------

//ESCOLHE A CATEGORIA, OU MOSTRA OS ULTIMOS 6 REGISTROS
          if ($cat=="") {$nomecat="Últimos anúncios";$ulti=1;$catz="WHERE b.id=user_id AND ativo=1 ";}
             elseif ($cat!="XX") {
             $resulty=execsql("SELECT nome FROM classi_categoria WHERE categoria=$cat");
             $valorcat=mysql_fetch_array($resulty);
             $nomecat=$valorcat[nome];
             $catz="WHERE b.id=user_id AND ativo=1 AND categoria=$cat";
             }
//------------------------------------------------

// SE NAO ESTIVE SETADO O DIA, PEGA O DIA DE HOJE.
if (!isset($today)) { $today=date("d/m/Y",time()); }
//------------------------------------------------

//CONSULTA NO BANCO PARA GERAR RESULTADOS, CRIANDO PAGINAÇÃO
$sql = "select class_id,titulo,data,anuncio,b.nome,user_id from usuarios b, $mysql_classificados_table $catz ";

$result = execsql($sql);

 if (!$pagina) { $pc = "1"; }
    else { $pc = $pagina; }

$total_reg = "6";
$inicio = $pc - 1;
$inicio = $inicio * $total_reg;

    $total =  execsql($sql);
    $tr = mysql_num_rows($total);
    $tp = $tr / $total_reg;

 if ($ulti==1) {$inicio=0;$total_reg=6;}
	$result = execsql($sql .' ORDER by data DESC, class_id DESC LIMIT '.$inicio.' , '.$total_reg);
//------------------------------------------------

/* VERIFICADOR SE FOR ALTERAR DADOS, PARA NAO MOSTRAR NENHUM ANUNCIO*/
if ($op!="salvar") {
/*-----------------------------------------------------------------*/


//MOSTRA O TITULO, O RESUMO DA CONSULTA COM O NUMERO DE PAGINAS E AS CATEGORIAS PARA SEREM ESCOLHIDAS
echo'
	<TABLE cellSpacing=0 cellPadding=0 width=100% align=center border=0>
    			<TR>
			<TD>
				<TABLE cellSpacing=1 cellPadding=5 width=100% border=0>
					<TR>
					<TD colspan=100% align=middle><B>Classificados - '.$nomecat.'
                    </b><br>  <br>
                    <select onChange="top.location.href=this.options[this.selectedIndex].value">
                                      <option value=#>Escolher Categoria</option> <option value=#> </option>';
                   $resultx=execsql("SELECT * FROM classi_categoria ORDER BY nome ASC");
                   while($catw=mysql_fetch_array($resultx)){
                   echo "<option value=classificados.php?cat=".$catw[categoria].">".$catw[nome]."</option>";
                     }
echo '  </select>   ';

                 if ($ulti!=1) {echo'<p style="font-size:9px;">Foram encontrados '.$tr.' anuncios. Mostrando página ('.$pc.') de ('.ceil($tp).')<br><br>';}
echo '</td></TR></table></td></tr></table><br><TABLE cellSpacing=0 cellPadding=0 width=80% align=center border=0>';
//----------------------------------------------------------------------------------------------


//JOGA NA TELA OS RESULTADOS DOS ANUNCIOS ENCONTRADOS
while ($row = mysql_fetch_array($result)) {
   switch ($ctrlclasse) {
    case 1:
    $classe="tdfundo";
    $ctrlclasse=0;
    $topo='<TD valign=bottom width=50%>';
    $fundo = '</table> </td> </Tr> ';
    $esqd=1;
    break;
    case 0:
    $classe="tddetalhe1";
    $ctrlclasse=1;
    $topo='<TR height=145> <TD valign=top width=50%>';
    $fundo='</table></td>';
   break;
   }
   echo $topo . '
   <table border=0 cellSpacing=1 cellPadding=3 width=90% height=125 align=center>
   <tr><td class=tdcabecalho1 height=1 style="border-width:1px; border-style: solid;border-color: 000000;">'.$row[titulo].''; if (getUserId($cookie_name)==$row[user_id]){echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href=classificados.php?op=alterar&id=".$row[class_id]."><img HSPACE=0 VSPACE=0 border=0 src=images/edit.gif></a> <a href=classificados.php?op=excluir&id=".$row[class_id]."><img HSPACE=0 VSPACE=0 border=0 src=images/editdelete.gif></a>"; }echo '</td></tr>
   <tr><td class=tdfundo valign=top style="border-width:1px; border-style: solid;border-color: 000000;">'.nl2br($row[anuncio]).'</td></tr>
   <tr><td height=20 class=tdfundo valign=top style="border-width:1px; border-style: solid;border-color: 000000;">
   <table border=0 cellSpacing=0 cellPadding=0 width=100%><tr><td align=left style="font-size:9px;"><b>Contato:</b> <a target=_blanc href="contatos.php?id=' . $row[user_id] . '">'.substr($row[nome], 0, strlen($row[nome])-strlen(strstr ($row[nome]," "))); $lastname=explode(" ",$row[nome]); echo " ".end($lastname) ;    echo '</a></td><td style="font-size:9px;" align=right><b>Data:</b> '.data($row[data]).'</b></td></tr></table></td></tr>
   '. $fundo;
}
//-------------------------------------------------------------------------------------------------------

//VERIFICA SE A ULTIMA TABELA FOI DA ESQUERDA, SE FOI ELE FECHA A TABELA, PARA FINALIZAR A FORMATAÇÃO DA MESMA
 if ($esqd!=1) {
    echo '  <TD valign=bottom width=50%>
    <table border=0 cellSpacing=1 cellPadding=3 width=90% height=125 align=center>
    <tr><td height=1></td></tr><tr><td></td></tr> </table> </td> </Tr> ';
 }
        echo '  </table>  ';
//--------------------------------------------------------------------------------------------------------

//MOSTRA AS FUNÇÕES DE PAGINAÇÃO, SE CASO ALGUMA CATEGORIA FOI ESCOLHIDA
         if (ceil($tp)!=1) {
            if ($ulti!=1) {
            echo '<br><table class=tddetalhe1 align=center><tr><td>' ;

            $anterior = $pc -1;
            $proximo = $pc +1;
            $tp=ceil($tp);

               if ($tp!=1) {
                  if ($pc > 1) { echo "  <a href=?pagina=$anterior&cat=$cat".$extratag."><- Anterior</a> ";}
                  else { echo  " <- Anterior ";   }
                  echo "| ";
                  for ($i = 1; $i <= $tp; $i++) {
                  $t = $i;
                     if ($t!=$pagina){ echo  "(<a class=none href=?pagina=$t&cat=$cat".$extratag.">$t</a>) ";}
                     else { echo  "($t) ";}
                  }
                  echo " |";
                  if ($pc < $tp) { echo " <a href=?pagina=$proximo&cat=$cat".$extratag.">Próxima -></a>"; }
                  else { echo  " Próxima ->";}
                  echo '</tr></td></table>'  ;

                  }
           }
      }
//--------------------------------------------------------------------------------------------------------

/* VERIFICADOR SE FOR ALTERAR DADOS, PARA NAO MOSTRAR NENHUM ANUNCIO*/
}
/*-----------------------------------------------------------------*/


// MOSTRA O FORMULARIO PARA ADICIONAR E ALTERAR DADOS
    if ($op!="salvar") {$op="adicionar";}
?>
<br><br>
<?  if ($op!="salvar") {?>   <table cellSpacing=0 cellPadding=0 width=20% align=center border=0><tr><td align=center style="FONT-SIZE: 9px;background-color:#E5E5E5;"><b>Ferramentas:</b> <a onclick="dona()"><img border=0 align=middle alt="Adicionar Anuncio" src=images/kedit.png></a>  |  <a onclick="donx()"><img align=ABSMIDDLE border=0 alt="Mostrar Procurar" src=images/filefind.png></a> |  <a onclick="done()"><img align=ABSMIDDLE border=0 alt="Editar meus anuncios" src=images/configure.png></a> |  <a onclick="don()"><img align=ABSMIDDLE border=0 alt="Mostrar Procurar" src=images/exit.png></a>  </td></tr></table><?}?>

   <div id="proc" style="visibility: hidden; position: absolute;">
   <form method=post action=classificados.php>
   <TABLE bgcolor=F5F5F5 cellSpacing=0 cellPadding=0 width=35% align=center border=0>
<tr><td colspan=100% class=tdcabecalho1> Busca</td></tr>
   <tr><td><input type=hidden name=op value=procurar>
   Procurar: <input type=text name=pchave size=15 maxlength=40> em:<select name=modo>
   <option>Anuncio</option><option>Autor</option><option>Titulo</option><option>Todos</option>
   </select> &nbsp;&nbsp;<input type="image" align=absmiddle border=0 src="../images/avancar.gif" style="border-style:none;background-color:#FFFFFF;"> </td></tr></table></form></div>

<div id="exp" style="visibility: hidden; position: absolute;"> <?=expired(getUserId($cookie_name));?> </div>

 <div id="add" style="<?=$estilo?>">
<form method=post action=classificados.php>
<table class=tdfundo witdh=20% align=center border=0 cellSpacing=1 cellPadding=2>
<tr><td class=tdcabecalho1 colspan=2>Preencha os campos abaixo para <?=$op?> o seu anuncio</td></tr>
<tr><td align=right  class=tddetalhe1 width=20%>Título:</td><td align=left width=80%><input type=text name=titulo size=40 maxlength=40 value=<?=$alterar[titulo]?>></td></tr>
<tr><td  align=right class=tddetalhe1 width=20%>Expira em:</td><td align=left  width=80%>
<select name=expira>
<option <?if ($alterar[expirad]==15){echo "selected";}?> value=15>15 Dias</option>
<option <?if ($alterar[expirad]==30){echo "selected";}?> value=30>30 Dias</option>
<option <?if ($alterar[expirad]==45){echo "selected";}?> value=45>45 Dias</option>
<option <?if ($alterar[expirad]==60){echo "selected";}?> value=60>60 Dias</option>
</select>
</td></tr>
<tr><input type=hidden name=id value=<?=$alterar[class_id]?>><td align=right  class=tddetalhe1 width=20%>Categoria:</td><td align=left  width=80%>
<?
echo "<select name=categoria>";
$sql="SELECT * from classi_categoria order by nome";
$result= execsql($sql);
while ($row=mysql_fetch_array($result)){ echo "<option "; if ($alterar[categoria]==$row[categoria]){echo "selected ";} echo "value=".$row[categoria].">".$row[nome]."</option>";}
echo "</select>";
?>
</td></tr>
<tr><td  align=right class=tddetalhe1 width=20% valign=top>Texto:</td><td align=left  width=80%><textarea maxlenght=180 name=texto rows=4 cols=40><?=$alterar[anuncio]?></textarea></td></tr>
<tr><td colspan=2 align=center><input type=image style="border-width:0px; border-style: none;" src=images/save.gif></td></tr>
</table>
<input type=hidden name=op value=<?=$op?>>
</form>
</table>
</div>
   <br>
<?include "../aempresa/rodape.php";?>
