<?php
/**************************************************************************************************
**	file:	relauto.php
**
**		Relação de pagamento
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
$ano = date("Y");
$mes = date("m");
$dia = date("d");
$dtrec = $dia.'/'.$mes.'/'.$ano;
$dataini = date("Ymd");
$dtauto = date("Y-m-d");
$hoje = date('d-m-Y');
//$infot = getProcessoInfod($codigo);
//$infox = getProcessoInfod($codigo);
include "../common/data.php";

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
<body>
<?

  include "../common/data.php";
  echo "<form action=monitorar.php name=incdes method=post>";

    ?>
   <table width="1000" border="1" align="center" cellpadding="0" cellspacing="0">  

   <?
	echo '
			<TR> 
	        	<td align="right" class="tdsubcabecalho1" width="30%">Tipo de Movimento:</td>
			 <td width=50% class=back><select name=tpmov>';createSelectTpmovimento();echo '</select></td>
			</tr>';
	
     echo ' <tr>
			  <td class=tdsubcabecalho1 width=20% align=right>Data Inicial:</td>';
			?>
			   <td width="25%"><input type="text" name="data1" size="11" maxlength="11" onFocus="javascript:vDateType='3'" onKeyUp="DateFormat(this,this.value,event,false,'3')" onBlur="DateFormat(this,this.value,event,true,'3')" value="<?=$data1?>"> <INPUT onclick="return showCalendar('data1', 'dd/mm/y');" type=reset value=" ... "></td></tr>
			<?
     echo ' <tr>
			  <td class=tdsubcabecalho1 width=20% align=right>Data Final:</td>';
			?>
			   <td width="25%"><input type="text" name="data2" size="11" maxlength="11" onFocus="javascript:vDateType='3'" onKeyUp="DateFormat(this,this.value,event,false,'3')" onBlur="DateFormat(this,this.value,event,true,'3')" value="<?=$data2?>"> <INPUT onclick="return showCalendar('data2', 'dd/mm/y');" type=reset value=" ... "></td></tr>
			<?
	?>
	 <tr><td align="right" class="tdsubcabecalho1" width="30%">Empresa:</td>
	 <td>    <input type="radio" name="loc" value=""      <?if ($motivo == "" || !isset($motivo)) echo "checked";?>> <b>Geral</b>
  	         <input type="radio" name="loc" value="1006"  <?if ($motivo == "1006")                echo "checked";?>> <b>Palmeira</b>
   	         <input type="radio" name="loc" value="1008"  <?if ($motivo == "1008")                echo "checked";?>> <b>Itapetinga</b>
  	         <input type="radio" name="loc" value="1016"  <?if ($motivo == "1016")                echo "checked";?>> <b>Ipirá</b>
   	         <input type="radio" name="loc" value="1011"  <?if ($motivo == "1011")                echo "checked";?>> <b>Maiquinique</b>
   	         <input type="radio" name="loc" value="1012"  <?if ($motivo == "1012")                echo "checked";?>> <b>Campanário</b>

	 </td></tr>
	<?


    echo "<input type=\"image\" src=\"images/avancar.gif\" onclick=\"javascript:selectBotao();selectBotao2();\">";
    echo "<input type=hidden name=inext value=\"Avançar\">";
	echo "</form>";
	echo "</center>";
    echo "<input type=hidden name=data1 value=".$data1.">";
    echo "<input type=hidden name=data2 value=".$data2.">";


echo '</table>';
$dti = $data1;
$dtf = $data2;
$data1 = substr($data1,6,4).substr($data1,3,2).substr($data1,0,2);
$data2 = substr($data2,6,4).substr($data2,3,2).substr($data2,0,2);

if ($tpmov == '' || $tpmov == '0') {
   $where = ' data >= '.$data1." and dataf <= '2099-12-31'";
}else{
   $where = 'm.tpmov = '.$tpmov.' and ';
   if ($tpmov == '2'){
	   $where = $where.' data >= '.$data1." and dataf = '2099-12-31'";
   }else{
       $where = $where.' data >= '.$data1.' and dataf <= '.$data2;
   }  

}
if ($inext <> ''){
   $nmtpmv = mysql_fetch_row(execsql("select nome from $mysql_tpmov_table where tpmov = '".$tpmov."'"));
   if ($loc == "1006") $emp = "Palmeira dos Índios";
   if ($loc == "1008") $emp = "Itapetinga";
   if ($loc == "1016") $emp = "Ipirá";
   if ($loc == "1011") $emp = "Maiquinique";
   if ($loc == "")     $emp = "Geral";


//////////////////
echo '</table>
<table width="1000" border="1" align="center" cellpadding="0" cellspacing="0">
  <tr class="tdsubcabecalho3">
	    	<td align="center" bgcolor="#20B2AA"><font size="3" ><b>'.$centrom.'</b></td><td></td>
   </table><br>
   	<table width="1900" border="1" align="center" cellpadding="0" cellspacing="0">
    	<td align="center" bgcolor="#20B2AA"><font size="3" ><b> MOVIMENTAÇÃO </b></td>
		<td bgcolor="#F0B2AA" align="center">'.$nmtpmv[0].'</td>
    	<td bgcolor="#30B2A2" align="center">'.$emp.'</td>
		<td></td>
		<td></td><td></td>
	 <tr class="tdsubcabecalho1">
		  <td  align="center"><b>Equipamento</b><a href="index.php?act=incequip&dtl=<?=$hoje?>&loc=<?$loc?>"><img src="images/plus.gif" title="Incluir Equipamento" border="0"></a></td>
		  <td  align="center"><b>Fabricante</b></td>
		  <td  align="center"><b>Capacidade</b></td>
		  <td  align="center"><b>Série</b></td>
          <td  align="center"><b>Plaqueta</b></td>
		  <td  align="center"><b>Código SAP</b></td>
		  <td  align="center"><b>Beneficiário</b><a href="index.php?act=incresp&dtl=<?=$hoje?>"><img src="images/plus.gif" title="Incluir Responsável" border="0"></a></td>
		  <td  align="center"><b>Local</b></td>
		  <td  align="center"><b>Logradouro</b></td>
		  <td  align="center"><b>Bairro</b></td>
		  <td  align="center"><b>Município</b></td>
		  <td  align="center"><b>Estado</b></td>
		  <td  align="center"><b>Centro</b></td>
		  <td  align="center"><b>Dt.Fornecimento</b></td>
		  <td  align="center"><b>Status</b></td>
		  <td  align="center"><b>Situação SAP</b></td>';
    if ($loc <> ''){
       $result3 = execsql("select e.codigo, e.categoria, e.nome, e.marca, e.capacidade, e.serie, e.imobilizado, e.plaqueta, r.sap, r.nome,r.lograd ,r.bairro,r.cidade,
	         r.uf,r.local, m.tpmov, m.status, m.centro, m.data
             from $mysql_equipamento_table  as e
	   inner join $mysql_movto_table        as m ON e.codigo = m.codigo
       inner join $mysql_responsavel_table  as r ON r.resp   = m.resp 
       where $where and centro = $loc order by r.nome,e.nome" );
	}else{
       $result3 = execsql("select e.codigo, e.categoria, e.nome, e.marca, e.capacidade, e.serie, e.imobilizado, e.plaqueta, r.sap, r.nome,r.lograd ,r.bairro,r.cidade,
	         r.uf,r.local, m.tpmov, m.status, m.centro, m.data
             from $mysql_equipamento_table  as e
	   inner join $mysql_movto_table        as m ON e.codigo = m.codigo
       inner join $mysql_responsavel_table  as r ON r.resp   = m.resp 
	   where $where  order by r.nome,e.nome" );

   }
   if ($act == '') {
	  while($row = mysql_fetch_row($result3)){	
         $stat = mysql_fetch_row(execsql("select nome from $mysql_status_table where status = '".$row[16]."'"));
         $tpmv = mysql_fetch_row(execsql("select nome from $mysql_tpmov_table where tpmov = '".$row[15]."'"));

		 ?>
	     <tr class="$$tdsubcabecalho2">
	      <td align="center"><?=$row[2]?></td>
	      <td align="center"><?=$row[3]?></td>
	      <td align="center"><?=$row[4]?></td>
	      <td align="center"><?=$row[5]?></td>
          <td align="center"><?=$row[7]?></td>
	      <td align="center"><?=$row[6]?></td>
	      <td align="center"><?=$row[9]?></td>
          <td align="center"><?=$row[14]?></td>
	      <td align="center"><?=$row[10]?></td>
	      <td align="center"><?=$row[11]?></td>
          <td align="center"><?=$row[12]?></td>
	      <td align="center"><?=$row[13]?></td>
	      <td align="center"><?=$row[17]?></td>
          <td align="center"><?=$row[18]?></td>
          <td align="center"><?=$tpmv[0]?></td>
          <td align="center"><?=$stat[0]?></td>
          </tr>
		  <?
      }
   }

}

?>
</body>
</html>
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
