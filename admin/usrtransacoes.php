<?php
/*****************************************************************************************
**	file:	ulist.php
**
**	This file lists the users/supporters/admins from the database and provides the links
**	to edit their information.
**
******************************************************************************************
	**
	**	author:	JD Bottorf
	**	date:	09/25/01
	**************************************************************************************/

require_once "../common/config.php";
require_once "../common/common.php";
require_once "../common/style.php";
echo '
	<TABLE class=border cellSpacing=0 cellPadding=0 width="100%" align=center border=0>
			<TR> 
			<TD> 
			<TABLE cellSpacing=1 cellPadding=5 width="100%" border=0>
				<TR> 
				<TD class=info align=middle><B>Usuário / Transações</B></TD>
				</TR>
				<tr><td class=cat><br>
					Usuário / Transações do Sistema
					<br><br>
				</td>
				</tr>
				<TR>
				<TD class=back align=middle>';

if ($itemlist) {
echo "	<form action=index.php?t=usrtran method=post name=salvar>";
	if (isset($autorizacoes)) {

	execsql("delete from $mysql_utransacao_table where id = '$itemlist'");
//		$autorizacoes = explode("\"",substr($autorizacoes,0,-2));
		$autorizacoes = explode("\"",$autorizacoes);

		for($i = 0; $i <= sizeof($autorizacoes); $i++) {
			if ($autorizacoes[$i] != NULL) {
				$sql = "insert into $mysql_utransacao_table values('".$itemlist."','".getautorizacaonome($autorizacoes[$i])."')";
			execsql($sql);
		}
	}


	}

	$user = getUserInfo($itemlist);

	echo "<b>Login: </b>".$itemlist." - ".$user["login"];
	echo "<br><br><B>Transações:</b><br>";
	echo '<select size=10 name="parentList[]" style="width: 550px;" multiple>';
	transacoesusr($itemlist);
	echo'</select><br><br>
	<input type=button value="Adicionar Transações" onclick = "javascript:small_window(\'menu.php\');"> <input type=button value="Deletar" onclick = "javascript:deleteSelectedItemsFromList(elements[\'parentList[]\']);">
	<input size=80 type=hidden name=autorizacoes>';
	echo "<br>";
echo '	<br>
				<input type=hidden name=itemlist value="'.$itemlist.'">
				<input type=submit name=salvar value="Salvar" onclick="javascript:selectBotao();">';


} else {
echo '
	<form action=index.php?t=usrtran method=post name="menuform">
			<b>Usuário:</b>
		<input type="memo" name="entry" size="30" onKeyUp="javascript:obj1.bldUpdate();">				
				<br>
				<select name="itemlist" size=5 style="width: 200px;"';

$sql = "select id, login from $mysql_users_table where login != '' and login != 'fila_suporte' order by login";
$result = execsql($sql);
	while($row = mysql_fetch_array($result)){
					echo "<option value=\"$row[0]\"> $row[1] </option>";
	}
echo '			</select><bR><br>
				<input type=submit name=usuario value="Selecionar">';

}			
echo '				
				</TD>
				</TR>
			</table>
			</td>
			</tr>
		</table>';

function transacoesusr($id) {
	global $mysql_utransacao_table, $mysql_autorizacoes_table;
	$sql = "select a.cod_autorizacao, b.descricao from $mysql_utransacao_table a, $mysql_autorizacoes_table b where a.cod_autorizacao = b.cod_autorizacao and id = '$id' order by descricao asc";
	$result = execsql($sql);
		while($row = mysql_fetch_row($result)){
			echo "<option value=\"$row[0]\"> $row[1]";
	}
}

function getautorizacaonome($descricao) {
	global $mysql_autorizacoes_table;
	$sql = "select cod_autorizacao from $mysql_autorizacoes_table where descricao = '$descricao'";
	$result = execsql($sql);
	$row = mysql_fetch_row($result);
	return $row[0];
}
?>


<SCRIPT LANGUAGE="JavaScript">
<!-- Begin
function SelObj(formname,selname,textname,str) {
this.formname = formname;
this.selname = selname;
this.textname = textname;
this.select_str = str || '';
this.selectArr = new Array();
this.initialize = initialize;
this.bldInitial = bldInitial;
this.bldUpdate = bldUpdate;
}

function initialize() {
if (this.select_str =='') {
for(var i=0;i<document.forms[this.formname][this.selname].options.length;i++) {
this.selectArr[i] = document.forms[this.formname][this.selname].options[i];
this.select_str += document.forms[this.formname][this.selname].options[i].value+":"+
document.forms[this.formname][this.selname].options[i].text+",";
   }
}
else {
var tempArr = this.select_str.split(',');
for(var i=0;i<tempArr.length;i++) {
var prop = tempArr[i].split(':');
this.selectArr[i] = new Option(prop[1],prop[0]);
   }
}
return;
}
function bldInitial() {
this.initialize();
for(var i=0;i<this.selectArr.length;i++)
document.forms[this.formname][this.selname].options[i] = this.selectArr[i];
document.forms[this.formname][this.selname].options.length = this.selectArr.length;
return;
}

function bldUpdate() {
var str = document.forms[this.formname][this.textname].value.replace('^\\s*','');
if(str == '') {this.bldInitial();return;}
this.initialize();
var j = 0;
pattern1 = new RegExp("^"+str,"i");
for(var i=0;i<this.selectArr.length;i++)
if(pattern1.test(this.selectArr[i].text)) 
document.forms[this.formname][this.selname].options[j++] = this.selectArr[i];
document.forms[this.formname][this.selname].options.length = j;
if(j==1){
document.forms[this.formname][this.selname].options[0].selected = true;
//document.forms[this.formname][this.textname].value = document.forms[this.formname][this.selname].options[0].text;
   }
}
function setUp() {
obj1 = new SelObj('menuform','itemlist','entry');
// menuform is the name of the form you use
// itemlist is the name of the select pulldown menu you use
// entry is the name of text box you use for typing in
obj1.bldInitial(); 
}
//  End -->
</script>
<SCRIPT LANGUAGE="JavaScript">
function small_window(myurl) {
var newWindow;
var props = 'scrollBars=yes,resizable=yes,toolbar=no,menubar=no,location=no,directories=no,width=600,height=500';
newWindow = window.open(myurl, "Add_from_Src_to_Dest", props);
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
	window.document.forms[0].autorizacoes.value = teste;
}


function deleteSelectedItemsFromList(sourceList) {
var maxCnt = sourceList.options.length;
for(var i = maxCnt - 1; i >= 0; i--) {
if ((sourceList.options[i] != null) && (sourceList.options[i].selected == true)) {
sourceList.options[i] = null;
      }
   }
}
</script>

<SCRIPT LANGUAGE="JavaScript">
function small_window2(myurl) {
var newWindow;
var props = 'scrollBars=yes,resizable=yes,toolbar=no,menubar=no,location=no,directories=no,width=600,height=500';
newWindow = window.open(myurl, "Add_from_Src_to_Dest", props);
}
function addToParentList2(sourceList) {
destinationList = window.document.forms[0].elements['parentList2[]'];
for(var count = destinationList.options.length - 1; count >= 0; count--) {
destinationList.options[count] = null;
}
for(var i = 0; i < sourceList.options.length; i++) {
if (sourceList.options[i] != null)
destinationList.options[i] = new Option(sourceList.options[i].text, sourceList.options[i].value );
   }
}

function selectList2(sourceList) {
sourceList = window.document.forms[0].elements['parentList2[]'];
for(var i = 0; i < sourceList.options.length; i++) {
if (sourceList.options[i] != null)
sourceList.options[i].selected = true;
}
return true;
}

function selectBotao2() {
var teste = '';
var srcList = window.document.forms[0].elements['parentList2[]'];
for(var i = 0; i < srcList.options.length; i++) { 
if (srcList.options[i] != null)
	teste = teste + srcList.options[i].text + "\"";
   }
if (teste != '')
	window.document.forms[0].usuarios.value = teste;
}


function deleteSelectedItemsFromList2(sourceList) {
var maxCnt = sourceList.options.length;
for(var i = maxCnt - 1; i >= 0; i--) {
if ((sourceList.options[i] != null) && (sourceList.options[i].selected == true)) {
sourceList.options[i] = null;
      }
   }
}
</script>

<BODY OnLoad="javascript:setUp()">