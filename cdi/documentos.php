<?
$transacao = "CDIDOCUMEN";
include "../common/data.php";

if (isset($act)) {
	$mtime1 = explode(" ", microtime());
	$starttime = $mtime1[0] + $mtime1[1];

	require_once "../common/config.php";
	require_once "../common/common.php";
	require_once "../common/config.cdi.php";
	require_once "../common/common.cdi.php";
	require "../common/login.php";

	if($act == "sqlnovo") {
		if (($titulo == '') || ($local == '') || ($dtinicio == '') || ($dtfim == '') || ($dtarq == '')) {
			erro("Preencha todos os campos!");
			echo "<br>";
			$act = "adicionar";
		} else {

			$sub = mysql_fetch_array(execsql("select iditem from $mysql_item_table where nome = '".$subcategoria."' and idsetor = '".substr($categoria,3)."'"));
			execsql("INSERT INTO $mysql_documentos_table VALUES ('','$idunidade','".substr($categoria,3)."','$sub[0]','$titulo','".datatobanco($dtinicio)."','".datatobanco($dtfim)."','$local','".datatobanco($dtarq)."','$observacao','0')");
			$row = mysql_fetch_row(execsql("SELECT iddocumento, titulo from $mysql_documentos_table order by iddocumento desc"));
			execsql("INSERT INTO $mysql_log_table VALUES ('$row[0]','Documento: <b>$row[1]</b> Criado!','$datalog','$cookie_name')");
		?>
		<SCRIPT LANGUAGE="JavaScript">
			self.opener.reload();
			window.close();
		</script>
		<?
		}

	} elseif($act == "sqlalter") {
		if (($titulo == '') || ($local == '') || ($dtinicio == '') || ($dtfim == '') || ($dtarq == '')) {
			erro("Preencha todos os campos!");
			echo "<br>";
			$act = "alter";
		} else {

			$iddoc = mysql_fetch_row(execsql("select a.iddocumento, a.titulo, a.idunidade, b.nome, a.idsetor, c.nome, a.iditem, d.nome,
			DATE_FORMAT(dtinicio,'%d/%m/%Y'), DATE_FORMAT(dtfim,'%d/%m/%Y'), a.local, DATE_FORMAT(dtentrada,'%d/%m/%Y'), obs 
			from $mysql_documentos_table a 
			left join $mysql_unidade_table b on (a.idunidade  = b.idunidade)
			left join $mysql_setor_table c on (a.idsetor  = c.idsetor)
			left join $mysql_item_table d on (a.iditem  = d.iditem)				
			where iddocumento = '$iddocumento'"));

			$sub = mysql_fetch_array(execsql("select iditem from $mysql_item_table where nome = '".$subcategoria."' and idsetor = '".substr($categoria,3)."'"));
			execsql("UPDATE $mysql_documentos_table SET idunidade = '$idunidade', idsetor = '".substr($categoria,3)."', iditem = '$sub[0]',	titulo = '$titulo', dtinicio = '".datatobanco($dtinicio)."', dtfim = '".datatobanco($dtfim)."', local = '$local', dtentrada = '".datatobanco($dtarq)."', obs = '$observacao' WHERE iddocumento = '$iddocumento'");
				
			if($iddoc[1] != $titulo){			execsql("INSERT INTO $mysql_log_table VALUES ('$iddocumento','Título do Documento alterado de <b>$iddoc[1]</b> para <b>$titulo</b>','$datalog','$cookie_name')");	}
			if($iddoc[2] != $idunidade){		execsql("INSERT INTO $mysql_log_table VALUES ('$iddocumento','Unidade do Documento alterado de <b>$iddoc[3]</b> para <b>".getunidade($idunidade)."</b>','$datalog','$cookie_name')");	}
			if($iddoc[4] != substr($categoria,3)){	execsql("INSERT INTO $mysql_log_table VALUES ('$iddocumento','Setor do Documento alterado de <b>$iddoc[5]</b> para <b>".getsetor(substr($categoria,3))."</b>','$datalog','$cookie_name')");	}
			if($iddoc[7] != $subcategoria){		execsql("INSERT INTO $mysql_log_table VALUES ('$iddocumento','Item do Documento alterado de <b>$iddoc[7]</b> para <b>$subcategoria</b>','$datalog','$cookie_name')");	}
			if($iddoc[8] != $dtinicio){			execsql("INSERT INTO $mysql_log_table VALUES ('$iddocumento','Data do Documento início alterada de <b>$iddoc[8]</b> para <b>".$dtinicio."</b>','$datalog','$cookie_name')");	}
			if($iddoc[9] != $dtfim){			execsql("INSERT INTO $mysql_log_table VALUES ('$iddocumento','Data do Documento fim alterada de <b>$iddoc[9]</b> para <b>".$dtfim."</b>','$datalog','$cookie_name')");	}
			if($iddoc[10] != $local){			execsql("INSERT INTO $mysql_log_table VALUES ('$iddocumento','Local do Documento alterado de <b>$iddoc[10]</b> para <b>".$local."</b>','$datalog','$cookie_name')");	}
			if($iddoc[11] != $dtarq){			execsql("INSERT INTO $mysql_log_table VALUES ('$iddocumento','Data da Entrada do Documento alterada de <b>$iddoc[11]</b> para <b>".$dtarq."</b>','$datalog','$cookie_name')");	}
			if($iddoc[12] != $observacao){		execsql("INSERT INTO $mysql_log_table VALUES ('$iddocumento','Observação do Documento alterada de <b>$iddoc[12]</b> para <b>".$observacao."</b>','$datalog','$cookie_name')");	}

		?>
		<SCRIPT LANGUAGE="JavaScript">
			self.opener.reload();
			window.close();
		</script>
		<?
		}

	} elseif($act == "sqldelete") {


		$iddoc = mysql_fetch_row(execsql("select a.titulo from $mysql_documentos_table a where iddocumento = '$iddocumento'"));

		execsql("INSERT INTO $mysql_log_table VALUES ('$iddocumento','Documento excluído <b>$iddoc[0]</b>','$datalog','$cookie_name')");
		execsql("UPDATE $mysql_documentos_table SET eliminado = '1' where iddocumento = '".$iddocumento."'");
		?>
		<SCRIPT LANGUAGE="JavaScript">
			location = "documentos.php?filtrar=<?=$filtrar?>";
		</script>
		<?
	}

	?>
	<html>
	<head>
	<title>CDI</title>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<BODY  class=body>
	<link href="../common/relatorios/blue.css" rel="stylesheet" type="text/css">
	<link href="../../Intranet_Style.css" rel="stylesheet" type="text/css">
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
	
	<script language="JavaScript">
		<!--
		function MM_jumpMenu(targ,selObj,restore){ //v3.0
		  eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
		  if (restore) selObj.selectedIndex=0;
		}
	</script>

	<?
	if ($act == "adicionar") {
	?>
		<TABLE class=border cellSpacing=0 cellPadding=0 width="100%" align=center border=0>
			<TR> <form name="adicionar" method="post" enctype="multipart/form-data">
			<TD> 
				<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				<TR> 
				<TD  class="tdcabecalho" align=middle><B>Adicionar Documento</B></TD>
				</TR>
			<tr>
			<td class=tdfundo align=center>
			  <table border="0" align="center" cellspacing="2" cellpadding="3" width="95%">
				<tr> 
				  <td align="right" class="tddetalhe1"><b>Unidade: </b></td>
				  <td><?=selectunidade($idunidade)?></td>
				  <td align="right" class="tddetalhe1"><b>Setor: </b></td>
				  <td>

			<select name="categoria" onChange="populatesubcategoria(document.adicionar,document.adicionar.categoria.options[document.adicionar.categoria.selectedIndex].value)">
				<option selected value="">Selecione</option>
				<?
					$sql = "select nome, idsetor from $mysql_setor_table order by nome";
					$result = execsql($sql);
					while($row = mysql_fetch_row($result)){
						echo "<option value='".substr($row[0],0,3).str_pad($row[1], 3, "0", STR_PAD_LEFT)."' ".($row[1] == substr($categoria,3)?"selected":"")."> $row[0] </option>";
					}
				?>
				</select>

				  </td>
				</tr>
				<tr> 
				  <td align="right" class="tddetalhe1"><b>Item Doc.: </b></td>
				  <td colspan="3">
					<select name="subcategoria" onChange="populateUSstate(document.adicionar,document.adicionar.subcategoria.options[document.adicionar.subcategoria.selectedIndex].text)">
					<option value="">Selecione</option>
				<?
					$sql = "select nome, iditem from $mysql_item_table where idsetor = '".substr($categoria,3)."' order by nome";

					$result = execsql($sql);
					while($row = mysql_fetch_row($result)){
						echo "<option value='$row[0]' ".($row[0] == $subcategoria?"selected":"")."> $row[0] </option>";
					}
				?>
					</select>
				  </td>
				</tr>

				<tr> 
				  <td align="right" class="tddetalhe1"><b>Título: </b></td>
				  <td colspan="3"><input type=text name=titulo size=65 value="<?=$titulo?>"></td>
				</tr>
				<tr> 
				  <td align="right" class="tddetalhe1"><b>Dt. Doc.: </b></td>
				  <td colspan="3"><input type=text name=dtinicio size=11 value="<?=$dtinicio?>"onFocus="javascript:vDateType='3';" onKeyUp="DateFormat(this,this.value,event,false,'3');" onBlur="DateFormat(this,this.value,event,true,'3');"> até 
				  <input type=text name=dtfim size=11 value="<?=$dtfim?>"onFocus="javascript:vDateType='3';" onKeyUp="DateFormat(this,this.value,event,false,'3');" onBlur="DateFormat(this,this.value,event,true,'3');"></td>
				</tr>


				<tr> 
				  <td align="right" class="tddetalhe1"><b>Local Arquivo: </b></td>
				  <td><input type=text name=local size=10 value="<?=$local?>"></td>
				  <td align="right" class="tddetalhe1"><b>Dt. Arquivo: </b></td>
				  <td><input type=text name=dtarq size=11 value="<?=$dtarq?>"onFocus="javascript:vDateType='3';" onKeyUp="DateFormat(this,this.value,event,false,'3');" onBlur="DateFormat(this,this.value,event,true,'3');"></td>
				</tr>

				<tr> 
				  <td align="right" class="tddetalhe1"><b>Obs.: </b></td>
				  <td colspan="3"><textarea cols=65 rows=6 name=observacao><?=$observacao?></textarea></td>
				</tr>
				<tr height="40">
				  <td colspan="4" align=center><input name="salvar" type="image" src="../images/btsalvar.gif"></td>
				</tr>
			  </table>
			</td>
		  </tr>
		</table>
		<input type=hidden name=act value="sqlnovo" size=20>
		</form>	
<?	} elseif ($act == "alter") {
		$result = execsql("select a.iddocumento, a.titulo, a.idunidade, a.idsetor, a.iditem, DATE_FORMAT(dtinicio,'%d/%m/%Y'), DATE_FORMAT(dtfim,'%d/%m/%Y'), a.local, DATE_FORMAT(dtentrada,'%d/%m/%Y'), obs from $mysql_documentos_table a where iddocumento = '$iddocumento'");
		$iddoc = mysql_fetch_row($result);

	?>
		<TABLE class=border cellSpacing=0 cellPadding=0 width="100%" align=center border=0>
			<TR> <form name="adicionar" method="post" enctype="multipart/form-data">
			<TD> 
				<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				<TR> 
				<TD  class="tdcabecalho" align=middle><B>Alterar Documento: <?=$iddocumento?></B></TD>
				</TR>
			<tr>
			<td class=tdfundo align=center>
			  <table border="0" align="center" cellspacing="2" cellpadding="3" width="95%">
				<tr> 
				  <td align="right" class="tddetalhe1"><b>Unidade: </b></td>
				  <td><?=selectunidade($iddoc[2])?></td>
				  <td align="right" class="tddetalhe1"><b>Setor: </b></td>
				  <td>

			<select name="categoria" onChange="populatesubcategoria(document.adicionar,document.adicionar.categoria.options[document.adicionar.categoria.selectedIndex].value)">
				<option selected value="">Selecione</option>
				<?
					$sql = "select nome, idsetor from $mysql_setor_table order by nome";
					$result = execsql($sql);
					while($row = mysql_fetch_row($result)){
						echo "<option value='".substr($row[0],0,3).str_pad($row[1], 3, "0", STR_PAD_LEFT)."' ".($row[1] == $iddoc[3]?"selected":"")."> $row[0] </option>";
					}
				?>
				</select>

				  </td>
				</tr>
				<tr> 
				  <td align="right" class="tddetalhe1"><b>Item Doc.: </b></td>
				  <td colspan="3">
					<select name="subcategoria" onChange="populateUSstate(document.adicionar,document.adicionar.subcategoria.options[document.adicionar.subcategoria.selectedIndex].text)">
					<option value="">Selecione</option>
				<?
					$sql = "select nome, iditem from $mysql_item_table where idsetor = '".$iddoc[3]."' order by nome";
					$result = execsql($sql);
					while($row = mysql_fetch_row($result)){
						echo "<option value='$row[0]' ".($row[1] == $iddoc[4]?"selected":"")."> $row[0] </option>";
					}
				?>
					</select>
				  </td>
				</tr>

				<tr> 
				  <td align="right" class="tddetalhe1"><b>Título: </b></td>
				  <td colspan="3"><input type=text name=titulo size=65 value="<?=$iddoc[1]?>"></td>
				</tr>
				<tr> 
				  <td align="right" class="tddetalhe1"><b>Dt. Doc.: </b></td>
				  <td colspan="3"><input type=text name=dtinicio size=11 value="<?=$iddoc[5]?>"onFocus="javascript:vDateType='3';" onKeyUp="DateFormat(this,this.value,event,false,'3');" onBlur="DateFormat(this,this.value,event,true,'3');"> até 
				  <input type=text name=dtfim size=11 value="<?=$iddoc[6]?>"onFocus="javascript:vDateType='3';" onKeyUp="DateFormat(this,this.value,event,false,'3');" onBlur="DateFormat(this,this.value,event,true,'3');"></td>
				</tr>


				<tr> 
				  <td align="right" class="tddetalhe1"><b>Local Arquivo: </b></td>
				  <td><input type=text name=local size=10 value="<?=$iddoc[7]?>"></td>
				  <td align="right" class="tddetalhe1"><b>Dt. Arquivo: </b></td>
				  <td><input type=text name=dtarq size=11 value="<?=$iddoc[8]?>"onFocus="javascript:vDateType='3';" onKeyUp="DateFormat(this,this.value,event,false,'3');" onBlur="DateFormat(this,this.value,event,true,'3');"></td>
				</tr>

				<tr> 
				  <td align="right" class="tddetalhe1"><b>Obs.: </b></td>
				  <td colspan="3"><textarea cols=65 rows=6 name=observacao><?=$iddoc[9]?></textarea></td>
				</tr>
				<tr height="40">
				  <td colspan="4" align=center><input name="salvar" type="image" src="../images/btsalvar.gif"></td>
				</tr>
			  </table>
			</td>
		  </tr>
		</table>
		<input type=hidden name=act value="sqlalter" size=20>
		</form>	
<?	} elseif($act == "log") {
	if (!isset($ordem)) { $ordem = "DESC"; }
	if (!isset($campo)) { $campo = "data"; }

	if ($ordem == "DESC") { 
		$ordemi = ""; 
		$img = "<img src='images/baixo.gif' border=0>";
	} else {
		$ordemi = "DESC";
		$img = "<img src='images/cima.gif' border=0>";
	}

	$url = "documentos.php?iddocumento=$iddocumento&act=log&ordem=$ordemi";

 ?>
	<table width="530" border="0" align="center">
	  <tr> 
		<td colspan=8 align="center" class="tdcabecalho1"><b>CDI - Visão Geral do Documento<br>Documento: <?=$iddocumento?></b></td>
	  </tr>
	  <tr> 
		<td>&nbsp;</td>
	  </tr>
	  <tr class="tdsubcabecalho1"> 
		<td align="center" <? if ($campo == "descricao") echo "class=\"tddetalhe1\"";?>><a href="<?=$url?>&campo=descricao">Log <? if ($campo == "descricao") echo $img;?></a></td>
		<td align="center" <? if ($campo == "usuario") echo "class=\"tddetalhe1\"";?>><a href="<?=$url?>&campo=usuario">Usuário <? if ($campo == "usuario") echo $img;?></a></td>
		<td align="center" <? if ($campo == "data") echo "class=\"tddetalhe1\"";?>><a href="<?=$url?>&campo=data">Data <? if ($campo == "data") echo $img;?></a></td>
	  </tr>
	  <?
	  $result = execsql("select descricao, usuario, DATE_FORMAT(data,'%d/%m/%Y %H:%i:%s') from $mysql_log_table where iddocumento = '$iddocumento' order by $campo $ordem");
	  while($row = mysql_fetch_array($result)) {
	?>
	  <tr class="tddetalhe1"> 
		<td align="left" <? if ($campo == "descricao") echo "bgcolor=\"#F5F5F5\"";?>><font size="1"><?=$row[0]?></td>
		<td align="center" <? if ($campo == "usuario") echo "bgcolor=\"#F5F5F5\"";?>><font size="1"><?=$row[1]?></td>
		<td nowrap align="center" <? if ($campo == "data") echo "bgcolor=\"#F5F5F5\"";?>><font size="1"><?=$row[2]?></td>
	  </tr>  
	<?  }  ?>
	</table>

<?
	} elseif($act == "importar") {
?>
		<TABLE class=border cellSpacing=0 cellPadding=0 width="100%" align=center border=0>
			<TR> <form method="post" enctype="multipart/form-data">
			<TD> 
				<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				<TR> 
				<TD  class="tdcabecalho" align=middle><B>Importar Documentos</B></TD>
				</TR>
			<tr>
			<td class=tdfundo align=center>
<?
		if($file == "") {
	?>
			  <table border="0" align="center" cellspacing="2" cellpadding="3" width="95%">
				<tr> 
				  <td align="right" class="tddetalhe1"><b>Arquivo: </b></td>
				  <td colspan="3"><input type="file" name="file" size="50"></td>
				</tr>
				<tr height="40">
				  <td colspan="4" align=center><input name="salvar" type="image" src="../images/btavancar.gif"></td>
				</tr>
				<input type=hidden name=act value="importar" size=20>
			  </table>
		<?
		} else {

			include "Excel/reader.php";
			copy($file, "file/documentos.xls");
			$xls = new Spreadsheet_Excel_Reader();
			$xls->setOutputEncoding('CP1251');
			$xls->read('file/documentos.xls');
			error_reporting(E_ALL ^ E_NOTICE);

			for ($s = 0; $s <= 5; $s++) {
				if(is_array($xls->sheets[$s])) {
					for ($i = 0; $i <= $xls->sheets[$s]['numRows']; $i++) {
						if ($xls->sheets[$s]['cells'][$i][1] == "Data Arquivamento") {
							$sheets = $s;
							$cell = $i+1;
							break;
						}
					}
				}
			}


		$result = execsql("select idunidade, nome from $mysql_unidade_table a order by nome");
		while($row = mysql_fetch_row($result)){
			$unidade[$row[0]] = maiusculo($row[1]);
		}

		$result = execsql("select idsetor, nome from $mysql_setor_table a order by nome");
		while($row = mysql_fetch_row($result)){
			$setor[$row[0]] = maiusculo($row[1]);
		}

		$result = execsql("select a.nome, a.iditem from $mysql_item_table a order by a.nome");
		while($row = mysql_fetch_row($result)){
			$item[$row[1]] = str_replace(" ","",maiusculo($row[0]));
		}



$arrunidade = array();
$rsunidade = execsql("select * from $mysql_unidade_table");
while($row = mysql_fetch_row($rsunidade)) {
	$arrunidade[$row[1]] = $row[0];
}

$arrsetor = array();
$rssetor = execsql("select * from $mysql_setor_table");
while($row = mysql_fetch_row($rssetor)) {
	$arrsetor[$row[1]] = $row[0];
}

$arritem = array();
$rsitem = execsql("select * from $mysql_item_table");
while($row = mysql_fetch_row($rsitem)) {
	$arritem[$row[2]] = $row[0];
}

//print_r($xls->sheets[$sheets]['cells'][5]);
//exit;
// verificar setor, unidade, item
echo "<table>";
			for ($i = $cell; $i <= $xls->sheets[$sheets]['numRows']; $i++) {
				if($xls->sheets[$sheets]['cells'][$i][1] != "") {

					if(array_search(maiusculo($xls->sheets[$sheets]['cells'][$i][2]),$unidade) == "" || array_search(maiusculo($xls->sheets[$sheets]['cells'][$i][3]),$setor) == "" || array_search(str_replace(" ","",maiusculo($xls->sheets[$sheets]['cells'][$i][4])),$item) == "" || ($xls->sheets[$sheets]['cells'][$i][6]=="") || ($xls->sheets[$sheets]['cells'][$i][7]=="") || ($xls->sheets[$sheets]['cells'][$i][5]=="") || ($xls->sheets[$sheets]['cells'][$i][3]=="")) {
						echo "<tr>";
						echo "<td>".$xls->sheets[$sheets]['cells'][$i][1]."</td>";
						echo "<td>".(array_search(maiusculo($xls->sheets[$sheets]['cells'][$i][2]),$unidade) == ""?"<b>":"").$xls->sheets[$sheets]['cells'][$i][2].(array_search(maiusculo($xls->sheets[$sheets]['cells'][$i][2]),$unidade) == ""?"</b>":"")."</td>";
						echo "<td>".(array_search(maiusculo($xls->sheets[$sheets]['cells'][$i][3]),$setor) == ""?"<b>":"").maiusculo($xls->sheets[$sheets]['cells'][$i][3]).(array_search(maiusculo($xls->sheets[$sheets]['cells'][$i][3]),$setor) == ""?"</b>":"")."</td>";
						echo "<td>".
							(array_search(str_replace(" ","",maiusculo($xls->sheets[$sheets]['cells'][$i][4])),$item) == ""?"<b>":"").
							maiusculo($xls->sheets[$sheets]['cells'][$i][4]).
							(array_search(str_replace(" ","",maiusculo($xls->sheets[$sheets]['cells'][$i][4])),$item) == ""?"</b>":"").
							"</td>";
						echo "<td>".$xls->sheets[$sheets]['cells'][$i][5]."</td><td>".$xls->sheets[$sheets]['cells'][$i][6]."</td><td>".$xls->sheets[$sheets]['cells'][$i][7]."</td><td>".$xls->sheets[$sheets]['cells'][$i][8]."</td><td>".$xls->sheets[$sheets]['cells'][$i][9]."</td>";
						echo "</tr>";
					} else {
						//echo "INSERT INTO $mysql_documentos_table VALUES ('','".$arrunidade[$xls->sheets[$sheets]['cells'][$i][2]]."','".$arrsetor[maiusculo($xls->sheets[$sheets]['cells'][$i][3])]."','".$arritem[maiusculo(trim($xls->sheets[$sheets]['cells'][$i][4]))]."','".$xls->sheets[$sheets]['cells'][$i][5]."','".DataToBancoInc($xls->sheets[$sheets]['cells'][$i][6])."','".DataToBancoInc($xls->sheets[$sheets]['cells'][$i][7])."','".$xls->sheets[$sheets]['cells'][$i][8]."','".DataToBancoInc($xls->sheets[$sheets]['cells'][$i][1])."','".$xls->sheets[$sheets]['cells'][$i][9]."',0)<br>";
						//echo "INSERT INTO $mysql_documentos_table VALUES ('','".$arrunidade[$xls->sheets[$sheets]['cells'][$i][2]]."','".$arrsetor[maiusculo($xls->sheets[$sheets]['cells'][$i][3])]."','".$arritem[maiusculo(trim($xls->sheets[$sheets]['cells'][$i][4]))]."','".$xls->sheets[$sheets]['cells'][$i][5]."','".DataToBanco($xls->sheets[$sheets]['cells'][$i][6])."','".DataToBanco($xls->sheets[$sheets]['cells'][$i][7])."','".$xls->sheets[$sheets]['cells'][$i][8]."','".DataToBanco($xls->sheets[$sheets]['cells'][$i][1])."','".$xls->sheets[$sheets]['cells'][$i][9]."',0)<br>";
						execsql("INSERT INTO $mysql_documentos_table VALUES ('','".$arrunidade[$xls->sheets[$sheets]['cells'][$i][2]]."','".$arrsetor[maiusculo($xls->sheets[$sheets]['cells'][$i][3])]."','".$arritem[maiusculo(trim($xls->sheets[$sheets]['cells'][$i][4]))]."','".$xls->sheets[$sheets]['cells'][$i][5]."','".DataToBancoInc($xls->sheets[$sheets]['cells'][$i][6])."','".DataToBancoInc($xls->sheets[$sheets]['cells'][$i][7])."','".$xls->sheets[$sheets]['cells'][$i][8]."','".DataToBancoInc($xls->sheets[$sheets]['cells'][$i][1])."','".$xls->sheets[$sheets]['cells'][$i][9]."',0)");
						//echo "";
					}
				}
			}
echo "</table>";
		}
?>
			</td>
		  </tr>
		</table>
		</form>	
<?
	}
	exit();
}
require_once "cabecalhocdi.php";
?>
<script language="javascript">	
	function reload() {
		location = "documentos.php";
	}
	function small_window(myurl,tela) {
		var newWindow;
		var props = 'scrollBars=yes,resizable=yes,toolbar=no,menubar=no,location=no,directories=no,width=570,height=400';
		newWindow = window.open(myurl, tela, props);
	}
	function deletar(documento,filtrar) {
		doyou = confirm("Tem certeza que deseja eliminar o documento do sistema?"); //Your question.
		if (doyou == true)
			location = "?filtrar=<?=$filtrar?>&act=sqldelete&iddocumento="+documento+"&filtrar"+filtrar;
	}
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

<?
if($eliminado == 0) {
	$eliminadoo = 1;
} else {
	$eliminadoo = 0;
}

echo '
<TABLE class=border cellSpacing=0 cellPadding=0 width="90%" align=center border=0>
		<TR> 
		<TD> 
		<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
			<TR> 
			<TD class="tdfundo" align=right colspan="100%"><a href="javascript:small_window(\'?act=importar\');">[Importar da Planilha]</a></TD>
			</TR>
			<TR> 
			<TD class="tdcabecalho" align=middle colspan="100%"><B>Controle dos Documentos</B></TD>
			</TR><form method="post" action="documentos.php?linhas='.$linhas.'&eliminado='.$eliminado.'">
			 <tr>
			 <td class="tddetalhe1" width="50%" align="center"><a href="?linhas='.$linhas.'&filtrar='.$filtrar.'&eliminado='.$eliminadoo.'">[Exibir arquivos Excluídos]</td>
			 <td class="tddetalhe1" width="50%" align="center"><a href="javascript:small_window(\'?act=adicionar\');"><img src="images/novo.gif" border=0><br>[Adicionar Documento]</a></td>
			</tr></form>';
//inicio do codigo da busca (add)
echo '
		<TR> 
		  <td align="center" class="tdcabecalho" colspan="100%"><b>Pesquisar Documentos - <a href="javascript:clickS2();"><font color="white"><span id="nomep">[ocultar]</span></font></a></b></td>
		</TR>
		<tr>		<form method="post" action="documentos.php?linhas='.$linhas.'&eliminado='.$eliminado.'" name="adicionar">
		  <td class="tddetalhe1" align="center" colspan="100%">
	  <span id="tablep">

			Unidade:';
			echo selectunidade($idunidade,1);
			echo '
				Setor: 
			<select name="categoria" onChange="populatesubcategoria(document.adicionar,document.adicionar.categoria.options[document.adicionar.categoria.selectedIndex].value)">
				<option selected value="">Selecione</option>';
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
		  <input type="text" name="de" maxlength=10 size=11 value="<?=$de?>" onFocus="javascript:vDateType='3';" onKeyUp="javascript:DateFormat(this,this.value,event,false,'3');" onBlur="javascript:DateFormat(this,this.value,event,true,'3');">
		  até 		  <input type="text" maxlength=10 name="ate" size=11 value="<?=$ate?>" onFocus="javascript:vDateType='3';" onKeyUp="javascript:DateFormat(this,this.value,event,false,'3');" onBlur="javascript:DateFormat(this,this.value,event,true,'3');">
		  <br>Título: <input type="text" name="filtrar" size="40" value="<?=$filtrar?>">
		  <br>Local: <input type="text" name="local" size="16" value="<?=$local?>">

		  <input type=submit name=submit value="Filtrar">
	  </span>
</td>
		</tr></form>
<?
//inicio do codigo antigo
echo '
			<tr><td class=tdfundo align=center colspan="100%">';
			if($idunidade != '')	$filtro .= " and a.idunidade='$idunidade'";
			if($categoria != '')	$filtro .= " and a.idsetor='".substr($categoria,3,6)."'";
			if($subcategoria != '')	$filtro .= " and d.nome='$subcategoria'";
			if($de!='')				$filtro .= " and a.dtinicio>='".DataToBanco($de)."'";
			if($ate!='')			$filtro .= " and a.dtfim<='".DataToBanco($ate)."'";
			if($filtrar!='')		$filtro .= " and a.titulo like '%".$filtrar."%'";
			if($local!='')		    $filtro .= " and a.local ='".$local."'";

			if ($filtro != '') { echo "Filtrando por: <b>$filtro</b> <a href='documentos.php?linhas=".$linhas."&eliminado=".$eliminado."'>[Remover Filtro]</a><br>"; }
			if ($eliminado == '1') { echo "<font color='red'><b>Documentos excluídos <a href='documentos.php?linhas=".$linhas."&eliminado=".$eliminadoo."&filtrar=".$filtrar."'>[Remover Filtro]</a></font><br>"; }
			echo '<br>
			<table width="95%" align="center"  class="tdsubcabecalho2" cellSpacing=1 cellPadding=3>
			<tr>
			  <td align="center"><b>Título</b></td>
			  <td align="center"><b>Unidade</b></td>
			  <td align="center"><b>Setor</b></td>
			  <td align="center"><b>Local</b></td>
			  <td align="center"><b>Item Doc.</b></td>
			  <td align="center"><b>Período</b></td>
			  <td align="center"><b>Ações</b></td>
			</tr>';

			
/*			$posbarra = strpos($filtrar,"/");
			if($posbarra==false) {
				$filtro = ($filtrar != "") ? " and (a.titulo like '%".$filtrar."%' or b.nome like '%".$filtrar."%' or c.nome like '%".$filtrar."%' or d.nome like '%".$filtrar."%')" : "";
			} else {
				if((is_numeric(substr($filtrar,$posbarra-1,1))) && (is_numeric(substr($filtrar,$posbarra+1,1)))) {
					$posa = strpos($filtrar," a ") or strpos($filtrar," à ");
					if($posa) { //então é um período
						$dt1 = substr($filtrar,0,strpos($filtrar," "));
						if(strpos($filtrar," a ")) $pos = strpos($filtrar," a ");
						else						$pos =strpos($filtrar," à ");
						$dt2 = substr($filtrar,$pos+3,strlen($filtrar));
						$filtro = " and (a.dtinicio>='".DataToBanco($dt1)."' and a.dtfim<='".DataToBanco($dt2)."')";
					} else
						$filtro = " and (a.dtinicio='".DataToBanco($filtrar)."' or a.dtfim='".DataToBanco($filtrar)."')";
				} else
					$filtro = ($filtrar != "") ? " and (a.titulo like '%".$filtrar."%' or b.nome like '%".$filtrar."%' or c.nome like '%".$filtrar."%' or d.nome like '%".$filtrar."%')" : "";
			}*/


			//print $filtro;

			$total = mysql_num_rows(execsql("select * from $mysql_documentos_table a left join $mysql_unidade_table b on (a.idunidade  = b.idunidade) left join $mysql_setor_table c on (a.idsetor  = c.idsetor) left join $mysql_item_table d on (a.iditem  = d.iditem) where eliminado = '$eliminado'	$filtro"));
			if($total != 0) {
				$result = execsql("select a.iddocumento , a.titulo, b.nome, c.nome, d.nome, a.eliminado, DATE_FORMAT(dtinicio,'%d/%m/%Y'), DATE_FORMAT(dtfim,'%d/%m/%Y'), a.local from $mysql_documentos_table a
				left join $mysql_unidade_table b on (a.idunidade  = b.idunidade)
				left join $mysql_setor_table c on (a.idsetor  = c.idsetor)
				left join $mysql_item_table d on (a.iditem  = d.iditem)
				where eliminado = '$eliminado'
				$filtro order by a.titulo LIMIT $pagina , $linhas");
				$i = 0;
				while($row = mysql_fetch_row($result)){
					echo "<tr>
							<td class=tdfundo align=left>$row[1]</td>
							<td class=tdfundo>".$row[2]."</td>
							<td class=tdfundo>".$row[3]."</td>
							<td class=tdfundo>".$row[8]."</td>
							<td class=tdfundo>".$row[4]."</td>
							<td class=tdfundo align=center>".$row[6]." à ".$row[7]."</td>
							<td class=tdfundo align=center>".
								($row[5]==0?"
								<a href=\"javascript:small_window('?act=alter&iddocumento=".$row[0]."','editar');\"><img src='images/alterar.gif' border='0' alt='Editar'></a>
								<a href=\"javascript:deletar('".$row[0]."','".$filtrar."');\"><img src='images/deletar.gif' border='0' alt='Deletar'></a>":"")."
								<a href=\"javascript:small_window('?act=log&iddocumento=".$row[0]."','log');\"><img src='images/log.gif' border='0' alt='Log'></a></td>
						  </tr>";
					$i++;
				}
			} else {
			  echo "<tr><td colspan='100%' class=tdfundo align='center'>Nenhum registro encontrado!</td></tr>";
			}
echo '		</table><br></td></tr>
			 <tr><td class="tddetalhe1" align="center" colspan="100%">'.paginas("documentos.php?filtrar=$filtrar", $total, $linhas, $pagina).'Exibir #'.exibir($linhas,"?t=prei").'</td></tr>
			 </table>
	</td>
	</tr>
</table>';

function maiusculo( $documento ) { 
	$documento = strtoupper($documento);
	$acentos    = array( "á", "à", "â", "ã", "ä", "é", "è", "ê", "ë", "í", "ì", "î", "ï", "ó", "ò", "ô", "õ", "ö", "ú", "ù", "û", "ü", "ç"); 
	$rm_acentos = array( "Á", "À", "Â", "Ã", "Ä", "É", "È", "Ê", "Ë", "Í", "Ì", "Î", "Ï", "Ó", "Ò", "Ô", "Õ", "Ö", "Ú", "Ù", "Û", "Ü", "Ç" ); 
	return str_replace( $acentos, $rm_acentos, $documento ); 
} 

include "rodape.php";
?>
