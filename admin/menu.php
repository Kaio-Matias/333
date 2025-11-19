<?
require "../common/config.php";
require "../common/common.php";
$transacao = "ININDEX";
require "../common/login.php";
require_once "../common/style.php";
?>
<html>
<head>
<script language="JavaScript">
 Begin
<!--
// Add the selected items in the parent by calling method of parent
function addSelectedItemsToParent() {
self.opener.addToParentList(window.document.forms[0].destList);
window.close();
}
// Fill the selcted item list with the items already present in parent.
function fillInitialDestList() {
var destList = window.document.forms[0].destList; 
var srcList = self.opener.window.document.forms[0].elements['parentList[]'];
for (var count = destList.options.length - 1; count >= 0; count--) {
destList.options[count] = null;
}
for(var i = 0; i < srcList.options.length; i++) { 
if (srcList.options[i] != null)
destList.options[i] = new Option(srcList.options[i].text);
   }
}
// Add the selected items from the source to destination list
function addSrcToDestList() {
destList = window.document.forms[0].destList;
srcList = window.document.forms[0].srcList; 
var len = destList.length;
for(var i = 0; i < srcList.length; i++) {
if ((srcList.options[i] != null) && (srcList.options[i].selected)) {
//Check if this value already exist in the destList or not
//if not then add it otherwise do not add it.
var found = false;
for(var count = 0; count < len; count++) {
if (destList.options[count] != null) {
if (srcList.options[i].text == destList.options[count].text) {
found = true;
break;
      }
   }
}
if (found != true) {
destList.options[len] = new Option(srcList.options[i].text); 
len++;
         }
      }
   }
}
// Deletes from the destination list.
function deleteFromDestList() {
var destList  = window.document.forms[0].destList;
var len = destList.options.length;
for(var i = (len-1); i >= 0; i--) {
if ((destList.options[i] != null) && (destList.options[i].selected == true)) {
destList.options[i] = null;
      }
   }
}
// End -->
</SCRIPT>
</head>
<body onLoad="javascript:fillInitialDestList();">
<center>
<form method="POST">
<?	startTable("Transações", "left"); ?>
<tr><td class=back2 align=center><b>Transações Cadastradas</td></tr>
<tr><td class=back><? 
if (isset($aplicacao)) {
	$where = "where cod_aplicacao = '$aplicacao'";
} else {
	$where = "";
}
	$sql = "select a.cod_autorizacao, a.descricao from $mysql_autorizacoes_table a $where order by a.descricao asc";
	$result = execsql($sql);
	echo "<select size=10 name='srcList' multiple style='width: 550px;'>";
	while($row = mysql_fetch_row($result)){
			echo "<option value=\"$row[0]\"> $row[1]";
	}
echo "</select>";

 ?></td></tr>
<tr><td class=back align=center><input type="button" value=" Adicionar " onClick="javascript:addSrcToDestList()"> <input type="button" value=" Remover " onclick="javascript:deleteFromDestList();"></td></tr>
<tr><td class=back2 align=center><b>Transações Selecionadas</td></tr>
<tr><td class=back><select size="10" name="destList" style='width: 550px;' multiple></select></td></tr>
<tr><td class=back align="center"><input type="button" value="Ok" onClick = "javascript:addSelectedItemsToParent()"></td></tr>
<?	endTable();?>
</form>
</body>
</html>