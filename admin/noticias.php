<?
$dirm="/srv/www/portal/galeria/noticias/";
if ($act == 'form') {
echo '
<form action="index.php?t=notic&act=formadd" method=post>
<TABLE class=border cellSpacing=0 cellPadding=0 width="600" align=center border=0>
			<TR> 
			<TD> 
			<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				<TR> 
				<TD class=info colspan=100% align=middle><B>Adicionar Notícia</B></TD>
				</TR>
				<tr><td class=cat align=right width=30%><b> Título: </b></td><td class=back><input type=text name=titulo size=65></td></tr>
				<tr><td class=cat align=right width=30%><b> Resenha: </b></td><td class=back><input type=text name=resenha size=65></td></tr>
				<tr><td class=cat align=right width=30%><b> Texto: </b></td><td class=back><textarea cols=70 rows=10 name=texto></textarea></td></tr>
				<tr><td class=cat align=right width=30%><b> Autor: </b></td><td class=back><input type=text name=autor value="'.$cookie_name.'"></td></tr>
				<tr><td class=cat align=right width=30%><b> Destaque? </b></td><td class=back>'; createsimnao(1,"destaque"); echo '</td></tr>
				<tr><td class=cat align=right width=30%><b> Liberado? </b></td><td class=back>'; createsimnao(1,"liberado"); echo '</td></tr>
             	<tr><td class=cat align=right width=30%><b> Evento? </b></td><td class=back>'; createsimnao(0,"evento"); echo '</td></tr>
			</table>
			</td>
			</tr>
		</table><br>
<center><input type=submit name=adicionar value="Criar">
</form>';
} elseif ($act == 'formadd') {
	$sql = "INSERT INTO $mysql_noticias_table VALUES ('','$titulo','$resenha','$texto','$autor','".DATE('Y-m-d H:i:s')."','$destaque','$liberado','','$evento')";
	execsql($sql);
	echo '<center><h2>Notícia Cadastrada!</h2>';
} elseif ($act == 'alterar2') {
	$sql = "UPDATE $mysql_noticias_table set titulo = '$titulo', resenha = '$resenha', texto = '$texto', autor = '$autor', destaque = '$destaque', habilitar = '$liberado', evento='$evento' where IDnoticia = '$id'";
	execsql($sql);
	echo '<center><h2>Notícia Alterada!</h2>';
} elseif ($act == 'del') {
	$sql = "DELETE from $mysql_noticias_table where IDnoticia = '$id'";
	execsql($sql);
	echo '<center><h2>Notícia Deletada!</h2>';
} elseif ($act == 'alterar') {

$sql = "select IDnoticia, titulo, resenha, texto, autor, destaque, habilitar data, evento from $mysql_noticias_table where IDnoticia = '$id'";
$result = execsql($sql);
$row = mysql_fetch_array($result);
$row[1] = str_replace("\"","&quot;", $row[1]);
$row[2] = str_replace("\"","&quot;", $row[2]);

echo '
<form action="index.php?t=notic&act=alterar2&id='.$id.'" method=post>
<TABLE class=border cellSpacing=0 cellPadding=0 width="600" align=center border=0>
			<TR> 
			<TD> 
			<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				<TR> 
				<TD class=info colspan=100% align=middle><B>Alterar Notícia</B></TD>
				</TR>
				<tr><td class=cat align=right width=30%><b> Título: </b></td><td class=back><input type=text name=titulo size=65 value="'.$row[1].'"></td></tr>
				<tr><td class=cat align=right width=30%><b> Resenha: </b></td><td class=back><input type=text name=resenha size=65 value="'.$row[2].'"></td></tr>
				<tr><td class=cat align=right width=30%><b> Texto: </b></td><td class=back><textarea cols=70 rows=10 name=texto>'.$row[3].'</textarea></td></tr>
				<tr><td class=cat align=right width=30%><b> Autor: </b></td><td class=back><input type=text name=autor value="'.$row[4].'"></td></tr>
				<tr><td class=cat align=right width=30%><b> Destaque? </b></td><td class=back>'; createsimnao($row[5],"destaque"); echo '</td></tr>
				<tr><td class=cat align=right width=30%><b> Liberado? </b></td><td class=back>'; createsimnao($row[6],"liberado"); echo '</td></tr>
				<tr><td class=cat align=right width=30%><b> Evento? </b></td><td class=back>'; createsimnao($row[7],"evento"); echo '</td></tr>
			</table>
			</td>
			</tr>
		</table><br>
<center><input type=submit name=adicionar value="Salvar">
</form>';
}
elseif ($act == 'img') {

     if ($func=="unlink") {
          unlink("$dirm".$id."/$img");
             echo "<p align=center style='font-size:9px;'>O arquivo <font color='red'>".$img."</font> foi apagado!</p>";
     }



     if ($func=="apagar") {
     if ($confirmar==1) {
        function deldir($dir){
          $current_dir = opendir($dir);
          while($entryname = readdir($current_dir)){
                           if(is_dir("$dir/$entryname") and ($entryname != "." and $entryname!="..")){
                           deldir("${dir}/${entryname}");
                           }elseif($entryname != "." and $entryname!=".."){
                           unlink("${dir}/${entryname}");
                           }
          }
          closedir($current_dir);
          rmdir(${dir});
          }

               execsql("UPDATE $mysql_noticias_table SET img=0 where IDnoticia = '$id'");
               deldir("$dirm".$id."/");
             echo "<p align=center style='font-size:9px;'>A galeria <font color='red'>".$id."</font> foi apagada!</p>";
           }
           else {
           echo "  <br><br><TABLE class=border cellSpacing=0 cellPadding=0 width=60% align=center border=0>
			             <TR>
			             <TD>
			             <TABLE cellSpacing=1 cellPadding=5 width=100% border=0>
				         <TR>
				         <TD class=info colspan=100% align=middle><B>Você tem certeza que deseja apagar toda a galeria?</B></TD>
				         </TR>
				         <tr><td class=cat colspan=100% align=center width=30%><a href=index.php?t=notic&act=img&func=apagar&id=$id&confirmar=1>SIM</a> / <a href=index.php?t=notic&act=img&id=$id>NÃO</a></td></tr>
			             </table>
			             </td>
			             </tr>
		                 </table><br>"; die();


             }
       }
       
       
       if ($func=="upload") {
        for ($indice=0;$indice<count($arquivos);$indice++) {
       // echo "Nome Temp: ". $arquivos[$indice] . " >> Nome original: ".$arquivos_name[$indice] . " >> Type : ".$arquivos_type[$indice] . " >> Tamanho: ".$arquivos_size[$indice]."<BR>";

        if (move_uploaded_file($arquivos[$indice], $dirm .$id."/". $arquivos_name[$indice])) {
           print "<p align=center style='font-size:9px;'>O arquivo <font color='red'>".$arquivos_name[$indice]."</font> foi transferido!</p>";

        }


          }
       }

       if ($func=="create") {
        execsql("UPDATE $mysql_noticias_table SET img=1 where IDnoticia = '$id'");
        mkdir ("$dirm".$id,0777);
        }
       $verificador=execsql("select img from $mysql_noticias_table where IDnoticia = '$id'");
       $row=mysql_fetch_array($verificador);
       if ($row[img]==1) {  echo '
                          <form action="index.php?t=notic&act=img&func=apagar&id='.$id.'" method=post>
                         <TABLE class=border cellSpacing=0 cellPadding=0 width="60%" align=center border=0>
			             <TR>
			             <TD>
			             <TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				         <TR>
				         <TD class=info colspan=100% align=middle><B>Deseja apagar galeria de imagens desta noticia?</B></TD>
				         </TR>
				         <tr><td class=cat colspan=100% align=center width=30%><input type=submit name=adicionar value="APAGAR GALERIA DE IMAGENS"></td></tr>
			             </table>
			             </td>
			             </tr>
		                 </table><br>
                         <center>
                         </form>

                        <form action="index.php?t=notic&act=img&func=upload&id='.$id.'" method=post enctype="multipart/form-data">
           <TABLE class=border cellSpacing=0 cellPadding=0 width="60%" align=center border=0>
			<TR>
			<TD>
			<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				<TR>
				<TD class=info colspan=100% align=middle><B>Você pode enviar ate 10 imagens por vez.</B></TD>
				</TR>
				<tr><td class=cat align=right width=30%><b> Arquivo 1: </b></td><td class=back><input type="file" name="arquivos[]" size="20"></td></tr>
				<tr><td class=cat align=right width=30%><b> Arquivo 2: </b></td><td class=back><input type="file" name="arquivos[]" size="20"></td></tr>
				<tr><td class=cat align=right width=30%><b> Arquivo 3: </b></td><td class=back><input type="file" name="arquivos[]" size="20"></td></tr>
				<tr><td class=cat align=right width=30%><b> Arquivo 4: </b></td><td class=back><input type="file" name="arquivos[]" size="20"></td></tr>
				<tr><td class=cat align=right width=30%><b> Arquivo 5: </b></td><td class=back><input type="file" name="arquivos[]" size="20"></td></tr>
				<tr><td class=cat align=right width=30%><b> Arquivo 6: </b></td><td class=back><input type="file" name="arquivos[]" size="20"></td></tr>
				<tr><td class=cat align=right width=30%><b> Arquivo 7: </b></td><td class=back><input type="file" name="arquivos[]" size="20"></td></tr>
				<tr><td class=cat align=right width=30%><b> Arquivo 8: </b></td><td class=back><input type="file" name="arquivos[]" size="20"></td></tr>
				<tr><td class=cat align=right width=30%><b> Arquivo 9: </b></td><td class=back><input type="file" name="arquivos[]" size="20"></td></tr>
				<tr><td class=cat align=right width=30%><b> Arquivo 10: </b></td><td class=back><input type="file" name="arquivos[]" size="20"></td></tr>
				</table>
			</td>
			</tr>
		</table><br>
     <center><input type=submit name=adicionar value="ENVIAR">
      </form>

       <TABLE class=border cellSpacing=0 cellPadding=0 width="60%" align=center border=0>
			<TR>
			<TD>
			<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				<TR>
				<TD class=info colspan=100% align=middle><B>Lista de imagens.</B></TD>
				</TR><tr> ';


if ($handle = opendir("$dirm".$id."/")) {
       while (false !== ($file = readdir($handle))) {
             if (($file == ".") OR ($file == "nao") OR ($file == "..")) { }
             else {
                  $link = "<td class=cat align=center width=30%><b> $file </b>
                  <BR><BR><b> <a href=\"index.php?t=notic&act=img&func=unlink&id=$id&img=$file\">APAGAR</a></b>
                  </td><td class=back align=center><img border=\"0\" align=absmiddle src=\"../galeria/thumb.php?img=$dirm".$id."/$file\">
                         </td>";
                  echo "$link";
                  $teste = $teste + 1;
                  if ($teste==2) {
                     echo "</tr><tr>";
                     $teste = 0;
                  }
             }
       }
    closedir($handle);
}


		echo '	</tr></td>
			</tr>
		</table><br>';

   }

       else { echo '
      <BR><BR><BR> <form action="index.php?t=notic&act=img&func=create&id='.$id.'" method=post>
       <TABLE class=border cellSpacing=0 cellPadding=0 width="600" align=center border=0>
			<TR>
			<TD>
			<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				<TR>
				<TD class=info colspan=100% align=middle><B>Deseja criar uma galeria de imagens para esta notícia?</B></TD>
				</TR>
				<tr><td class=cat colspan=100% align=center width=30%><input type=submit name=adicionar value="CRIAR GALERIA DE IMAGENS"></td></tr>
			</table>
			</td>
			</tr>
		</table><br>
       <center>
       </form>';


       }

}




else {
?>
<table width="600" border="0" cellspacing="1" cellpadding="2" align="center">
 <tr> 
    <td nowrap align="right" colspan=5 class=cat><a href="?t=notic&act=form">Adicionar Notícias</a></b></td>
 </tr>
 <tr> 
    <td nowrap class=info align="center" colspan=5><b><font size=2>Notícias Cadastrados</b></td>
 </tr>
 <tr> 
	<td nowrap class=cat align="center"><font size="2" face="Arial, Helvetica, sans-serif">ID</td>
	<td nowrap class=cat align="center"><font size="2" face="Arial, Helvetica, sans-serif">Titulo</td>
	<td nowrap class=cat align="center"><font size="2" face="Arial, Helvetica, sans-serif">Autor</td>
	<td nowrap class=cat align="center"><font size="2" face="Arial, Helvetica, sans-serif">Data</td>
	<td nowrap class=cat align="center"><font size="2" face="Arial, Helvetica, sans-serif">&nbsp; &nbsp; Status &nbsp; &nbsp;</td>
 </tr>
<?
$sql = "select IDnoticia, titulo, autor, DATE_FORMAT(data,'%d/%m/%Y') data from $mysql_noticias_table order by IDnoticia limit 10";
$result = execsql($sql);
while ($row = mysql_fetch_array($result)) {
?>
 <tr> 
 	<td class=subcat align="center"><?=$row[0]?></td>
	<td class=subcat align="left"><?=$row[1]?></td>
	<td class=subcat align="center"><?=$row[2]?></td>
	<td class=subcat align="center"><?=$row[3]?></td>
	<td class=subcat align="center"><a href="?t=notic&act=alterar&id=<?=$row[0]?>"><img border=0 src=../images/edit.gif></a> <a href="?t=notic&act=del&id=<?=$row[0]?>"><img border=0 src=../images/editdelete.gif></a> <a href="?t=notic&act=img&id=<?=$row[0]?>"><img border=0 src=../images/img.gif></a></td>
 </tr>
<?}?>
</table>
<? }


// Funções
function createsimnao($flag = 0,$name)
{
  echo "<select name=$name>
		<option value=1 "; if($flag == '1') echo "selected"; echo">Sim</option>
		<option value=0 "; if($flag == '0') echo "selected"; echo">Não</option>
		</select>";
}


?>
