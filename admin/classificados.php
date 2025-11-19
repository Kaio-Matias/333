<?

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

               $sql = "UPDATE classificados SET categoria='$categoria',titulo='$titulo',anuncio='$texto',data='$data',expira='$expira',expirad='$expirad', ativo=1 WHERE class_id=$id";
               execsql($sql) or die(mysql_error());
               echo "<center><font color=green><b>Anuncio alterado com sucesso!</b></font></center>";
               $op="";
                formshow();
               }
  break;

  case "alterar":
       if ($id!="") {
       $op="salvar";
       $resultalt=execsql("SELECT * FROM classificados WHERE class_id=$id");
       $alterar=mysql_fetch_array($resultalt);
        ?>
       <br><br>

       <form method=post action=index.php?t=class&op=salvar>
       <table class=tdfundo witdh=20% align=center border=0 cellSpacing=1 cellPadding=2>
       <tr><td class=tdcabecalho1 colspan=2>Preencha os campos abaixo para <?=$op?> o seu anuncio</td></tr>
       <tr><td align=right  class=tddetalhe1 width=20%>Título:</td><td align=left width=80%><input type=text name=titulo size=50 maxlength=50 value='<?=$alterar[titulo]?>'></td></tr>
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
       <tr><td colspan=2 align=center><input type=image style="border-width:0px; border-style: none;" src=../images/save.gif></td></tr>
       </table>
       <input type=hidden name=op value=<?=$op?>><input type=hidden name=user value=<?=$row[user_id]?>>
       </form>
       </table>
       <?

       }
  break;

  case "excluir":
       if ($id!="") {
       $resultexclui=execsql("SELECT * FROM classificados WHERE class_id=$id ");
               if ($cf==1 && mysql_num_rows($resultexclui)!=0) {execsql("DELETE FROM classificados WHERE class_id=$id");echo "ANUNCIO EXCLUÍDO COM SUCESSO"; $op="adicionar";formshow();}
                  elseif (mysql_num_rows($resultexclui)!=0) { echo "<br><Br><center><strong>Tem certeza que deseja excluir este anuncio?</strong><br><br>
                  <a href=index.php?t=class><img border=0 src=../apessoal/images/voltar.gif></a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <a href=index.php?t=class&op=excluir&id=$id&cf=1><img border=0 src=../apessoal/images/avancar.gif></a></center>
                  <br><br><br><br><Br><br><br><br><br><br><Br><br><br><br><br><br><Br><br><br><br><br><br><Br><br>";
                  die();
                  }

       }
  break;
  default:
 formshow();
  break;

}
//------------------FIM SWICHT OP------------------------------
function formshow() {

 ?>
<table width="600" border="0" cellspacing="1" cellpadding="2" align="center">

 <tr>
    <td nowrap class=info align="center" colspan=6><b><font size=2>Anuncios Cadastrados</b></td>
 </tr>
 <tr>
	<td nowrap class=cat align="center"><font size="2" face="Arial, Helvetica, sans-serif">ID</td>
	<td nowrap class=cat align="center"><font size="2" face="Arial, Helvetica, sans-serif">Titulo</td>
	<td nowrap class=cat align="center"><font size="2" face="Arial, Helvetica, sans-serif">Autor</td>
	<td nowrap class=cat align="center"><font size="2" face="Arial, Helvetica, sans-serif">Data</td>
	<td nowrap class=cat align="center"><font size="2" face="Arial, Helvetica, sans-serif">Expira em:</td>
	<td nowrap class=cat align="center"><font size="2" face="Arial, Helvetica, sans-serif">&nbsp; &nbsp; Status &nbsp; &nbsp;</td>
 </tr>
<?
$sql = "select class_id,titulo,user_id,data,expira,b.nome from usuarios b, classificados WHERE b.id=user_id order by class_id DESC";
$result = execsql($sql);
while ($row = mysql_fetch_array($result)) {
?>
 <tr>
 	<td class=subcat align="center"><?=$row[0]?></td>
	<td class=subcat align="left"><?=$row[1]?></td>
	<td class=subcat align="center"><?=$row[5]?></td>
	<td class=subcat align="center"><?=data($row[3])?></td>
	<td class=subcat align="center"><?=data($row[4])?></td>
	<td class=subcat align="center"><a href="?t=class&op=alterar&id=<?=$row[0]?>"><img border=0 src=../images/edit.gif></a> <a href="?t=class&op=excluir&id=<?=$row[0]?>"><img border=0 src=../images/editdelete.gif></a></td>
 </tr>
<?}?>
</table>
<?
}

?>

