<?
$transacao = "CDINDEX";
require "cabecalhocdi.php";
include "../common/data.php";

if($unsol != "") {
	unset($solicitados[$unsol]);
	session_register ("solicitados");
}

if($sol != "") {
	$solicitados[$sol] = $sol;
	session_register ("solicitados");
}

?>
<script language="javascript">	
  	function clickS()
  	{
  		if(tableh.style.display == 'none') {
  			tableh.style.display = 'block';
			nome.innerText = '[ocultar]';
  		} else {
  			tableh.style.display = 'none';
			nome.innerText = '[exibir]';
  		}  			 
  	}
</script>

<script language="javascript">	
  	function clickS2()
  	{
  		if(tablep.style.display == 'none') {
  			tablep.style.display = 'block';
			nomep.innerText = '[ocultar]';
  		} else {
  			tablep.style.display = 'none';
			nomep.innerText = '[exibir]';
  		}  			 
  	}
</script>

	<SCRIPT LANGUAGE="JavaScript">
	<?
		$result = execsql("select nome, idsetor from $mysql_setor_table order by nome");
		while($row = mysql_fetch_row($result)){
		 echo "var ".substr($row[0],0,3).str_pad($row[1], 3, "0", STR_PAD_LEFT)."Array =  new Array(\"('Selecione','',true,true)\"";
			$sql = "select nome, iditem from $mysql_item_table where idsetor = $row[1] order by nome";
			$result1 = execsql($sql);
			while($row1 = mysql_fetch_row($result1)){
				echo ",\"('$row1[0]')\"";
			}
			echo ");\n";
		}
	?>
	function populatesubcategoria(inForm,selected) {
	var selectedArray = eval(selected + "Array");
	while (selectedArray.length < inForm.subcategoria.options.length) {
	inForm.subcategoria.options[(inForm.subcategoria.options.length - 1)] = null;
	}
	for (var i=0; i < selectedArray.length; i++) {
	eval("inForm.subcategoria.options[i]=" + "new Option" + selectedArray[i]);
	}
	if (inForm.categoria.options[0].value == '') {
	inForm.categoria.options[0]= null;
	if ( navigator.appName == 'Netscape') {
	if (parseInt(navigator.appVersion) < 4) {
	window.history.go(0);
	}
	else {   	
	if (navigator.platform == 'Win32' || navigator.platform == 'Win16') {
	window.history.go(0);
				}
			 }
		  }
	   }
	}
	function populateUSstate(inForm,selected) {  
	var stateArray =  new Array("('Select State','',true,true)","('Wyoming')");
	if (selected == 'USA') {
	for (var i=0; i < stateArray.length; i++) {
	eval("inForm.subcategoria.options[i]=" + "new Option" + stateArray[i]);
	}
	if ( navigator.appName == 'Netscape') {
	if (parseInt(navigator.appVersion) < 4) {
	window.history.go(0)
	}
	else {    	
	if (navigator.platform == 'Win32' || navigator.platform == 'Win16') {
	window.history.go(0)
			 }
		  }
	   }
	}
	else {
	}  
	if(inForm.subcategoria.options[0].text == 'Select subcategoria') {
	inForm.subcategoria.options[0]= null;
	   }
	}
	// End -->
	</script>



	  <TABLE cellSpacing=1 cellPadding=5 width="780" border=0 align="center">
		<TR> 
		  <td align="center"><b>
		  <? if(count($solicitados) == 0) {
			  echo "Nenhum documento solicitado!";
		  } elseif (count($solicitados) == 1) {
			  echo "<a href='?lista=sol&filtrar='>[Verificar lista de solicitados]</a><br>1 documento solicitado!";
		  } else {
			  echo '<a href="?lista=sol&filtrar=">[Verificar lista de solicitados]</a><br>'.count($solicitados)." documentos solicitados!";
		  }

		  ?></b>
		  <br><br></td>
		</TR>
		<TR> 
		  <td align="center" class="tdcabecalho"><b>Pesquisar Documentos - <a href='javascript:clickS2();'><font color="white"><span id="nomep">[ocultar]</span></font></a></b></td>
		</TR>
		<tr>		<form method="post" action="?linhas=<?=$linhas?>" name="adicionar">
		  <td class="tddetalhe1" align="center" colspan="100%">
	  <span id="tablep">

			Unidade: <?=selectunidade($idunidade,1);?>  / Setor: 
		  
			<select name="categoria" onChange="populatesubcategoria(document.adicionar,document.adicionar.categoria.options[document.adicionar.categoria.selectedIndex].value)">
				<option selected value="">Selecione</option>
				<?
					$result = execsql("select nome, idsetor from $mysql_setor_table order by nome");
					while($row = mysql_fetch_row($result)){
						echo "<option value='".substr($row[0],0,3).str_pad($row[1], 3, "0", STR_PAD_LEFT)."' ".($row[1] == substr($categoria,3)?"selected":"")."> $row[0] </option>";
					}
				?>
				</select>
		  
		  <br>Item:
		  
					<select name="subcategoria" onChange="populateUSstate(document.adicionar,document.adicionar.subcategoria.options[document.adicionar.subcategoria.selectedIndex].text)">
					<option value="">Selecione</option>
				<?
					$result = execsql("select nome, iditem from $mysql_item_table where idsetor = '".substr($categoria,3)."' order by nome");
					while($row = mysql_fetch_row($result)){
						echo "<option value='$row[0]' ".($row[0] == $subcategoria?"selected":"")."> $row[0] </option>";
					}
				?>
					</select>		  
		  
		  
  		  <br>Data do Documento: 
		  <input type=text name=de size=11 value="<?=$de?>"onFocus="javascript:vDateType='3';" onKeyUp="DateFormat(this,this.value,event,false,'3');" onBlur="DateFormat(this,this.value,event,true,'3');">
		  até 		  <input type=text name=ate size=11 value="<?=$ate?>"onFocus="javascript:vDateType='3';" onKeyUp="DateFormat(this,this.value,event,false,'3');" onBlur="DateFormat(this,this.value,event,true,'3');">
		  <br>Pesquisar: <input name="filtrar" size="40" value="<?=$filtrar?>">
		  <input type=submit name=submit value="Filtrar">
	  </span>
</td>
		</tr></form>
		<TR> 
		  <td align="center" class="tdcabecalho"><b>Plano de Arquivo - <a href='javascript:clickS();'><font color="white"><span id="nome">[ocultar]</span></font></a></b></td>
		</TR>
		<tr><td class="tddetalhe1" align="center">
		  <span id="tableh">
		  <table width="95%" class="tdfundo">
		    <tr class="tdsubcabecalho2"><td align="center" width="35%"><b>Setores</b></td><td align="center"><b>Itens Doc.</b></td></tr>
		    <tr><td align="left" valign="top">
		  <?
				$result = execsql("select * from $mysql_setor_table order by nome");
				while($row = mysql_fetch_row($result)){
					echo "<a href='?idsetor=$row[0]'>".$row[0]." - ".$row[1]."</a><br>";
				}
		  ?>
		  </td>
		  <td align="left" valign="top">
		  <?
			if($idsetor) {

				$result = execsql("select * from $mysql_item_table where idsetor = '$idsetor' order by nome");
				while($row = mysql_fetch_row($result)){
					echo "<a href='?iditem=$row[0]&idsetor=$idsetor'>".$row[0]." - ".$row[2]."</a><br>";
				}

			}

		  ?>
		  </td></tr>
		  </table>
		  </span>
		</tr>
		<TR> 
		  <td align="center" class="tdcabecalho"><b>Lista de Documento(s)</b></td>
		</TR>
		<tr><td align="center" class="tdfundo">
<?
if(isset($iditem) && $iditem != "") {
	$filtro = " and a.iditem = '$iditem'";
}

if($submit == "Filtrar" || isset($filtrar)) {
	$filtro .= " and a.titulo like '%".$filtrar."%'";
	if($idunidade != "") {
		$filtro .= " and b.idunidade = '$idunidade'";
	}
	if($categoria != "") {
		$filtro .= " and c.idsetor = '".substr($categoria,3)."'";
	}	
	if($subcategoria != "") {
		$sub = mysql_fetch_array(execsql("select iditem from $mysql_item_table where nome = '".$subcategoria."' and idsetor = '".substr($categoria,3)."'"));
		$filtro .= " and d.iditem = '".$sub[0]."'";
	}
	if($lista == "sol" && is_array($solicitados)) {
		foreach ($solicitados as $cod) {
			$in .= "'$cod',";
		}
		$filtro .= " and a.iddocumento in (".substr($in,0,-1).")";
		?>
		<script language="javascript">	
			clickS2();
		</script>
	<?
	} elseif($lista == "sol" && !is_array($solicitados)) {
		$filtro .= " and a.iddocumento = ''";
	}
	
?>
	<script language="javascript">	
		tableh.style.display = 'none';
		nome.innerText = '[exibir]';
	</script>
<?
}

if($_GET[linhas]) {
?>
	<script language="javascript">	
		tableh.style.display = 'none';
		nome.innerText = '[exibir]';
	</script>
<?
}

if(isset($filtro) && $filtro != "") {
echo '
<form method="post" action="requisitar.php" name="requisitar">
	<input type=hidden name="filtrar" value="'.$filtrar.'">
	<input type=hidden name="iditem" value="'.$iditem.'">
	<input type=hidden name="idsetor" value="'.$idsetor.'">
	<input type=hidden name="idunidade" value="'.$idunidade.'">
	<input type=hidden name="categoria" value="'.$categoria.'">
	<input type=hidden name="subcategoria" value="'.$subcategoria.'">
	<input type=hidden name="lista" value="'.$lista.'">


	<table width="95%" align="center"  class="tdsubcabecalho2" cellSpacing=1 cellPadding=3>
	<tr>
	  <td align="center"><b>Título</b></td>
	  <td align="center"><b>Unidade</b></td>
	  <td align="center"><b>Setor</b></td>
	  <td align="center"><b>Item Doc.</b></td>
	  <td align="center"><b>Ações</b></td>
	</tr>';
			$total = mysql_num_rows(execsql("select * from $mysql_documentos_table a left join $mysql_unidade_table b on (a.idunidade  = b.idunidade) left join $mysql_setor_table c on (a.idsetor  = c.idsetor) left join $mysql_item_table d on (a.iditem  = d.iditem) where eliminado = '$eliminado'	$filtro"));
			if($total != 0) {
				$result = execsql("select a.iddocumento , a.titulo, b.nome, c.nome, d.nome, a.eliminado from $mysql_documentos_table a
				left join $mysql_unidade_table b on (a.idunidade  = b.idunidade)
				left join $mysql_setor_table c on (a.idsetor  = c.idsetor)
				left join $mysql_item_table d on (a.iditem  = d.iditem)
				where eliminado = '0'
				$filtro order by a.titulo LIMIT $pagina , $linhas");
				$i = 0;
				while($row = mysql_fetch_row($result)){
					echo "<tr>
							<td class=tdfundo align=left>$row[1]</td>
							<td class=tdfundo>".$row[2]."</td>
							<td class=tdfundo>".$row[3]."</td>
							<td class=tdfundo>".$row[4]."</td>
							<td class=tdfundo align=center>".($row[0] == $solicitados[$row[0]]?"<input value=Retirar type=submit onclick='javascript:unsol.value=\"$row[0]\"'>":"<input value=Solicitar type=submit onclick='javascript:sol.value=\"$row[0]\"'>")."</td>
						  </tr>";
					$i++;
				}
			} else {
			  echo "<tr><td colspan='100%' class=tdfundo align='center'>Nenhum registro encontrado!</td></tr>";
			}
echo '
<input type=hidden value="" name=sol>
<input type=hidden value="" name=unsol>
</form>
			 <tr><td class="tddetalhe1" align="center" colspan="100%">'.paginas("?filtrar=$filtrar&iditem=$iditem&lista=$lista&idsetor=$idsetor&idunidade=$idunidade&categoria=$categoria&subcategoria=$subcategoria", $total, $linhas, $pagina).'
			 Exibir #'.exibir($linhas,"?iditem=".$iditem."&idsetor=".$idsetor."&idunidade=$idunidade&categoria=$categoria&subcategoria=$subcategoria&lista=$lista").'</td></tr>
	</table>';
}

if($lista == "sol" && is_array($solicitados)) {
?>

<br>
<table>
<tr><td align="right">Descrição da solicitação:</td><td><textarea name="desc" cols="60" rows="4"></textarea></td></tr>
<tR><td align="right">Observação:</td><td><textarea name="obs" cols="60" rows="4"></textarea></td></tr>
</table>
<br>
<img src="../images/btsalvar.gif">

<? } ?>
		  <br></td>
		</tr>
	  </table>

<?
require "rodape.php";
?>