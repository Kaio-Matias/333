<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Eventos</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style type="text/css">
<!--
body {
	font-family: Geneva, Arial, Helvetica, sans-serif;
	font-size: 13px;
	background-color: #FFFFFF;
	color: #FFFFFF;
	margin: 0px;
}
.dates {
	font-family: Geneva, Arial, Helvetica, sans-serif;
	font-size: 10px;
	color: #440000;
	font-weight: bold;
}
.events {
	font-family: Geneva, Arial, Helvetica, sans-serif;
	font-size: 12px;
	color: #000000;
	font-weight: bold;
}
.style5 {
	font-size: 10px;
	color: #B9B9B9;
}
.eventDate {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 13px;
	font-weight: bold;
	color: #FFFFFF;
}
.style7 {color: #FFFFFF}
a:link {
 text-decoration: none
 }
a:visited {
 text-decoration: none
 }
a:hover {
 text-decoration: underline
 }
.style8 {color: #006602}
.style9 {font-size: 10px}
.style11 {color: #A4A4A4}
.style12 {color: #CCCCCC}
-->
</style>
</head>
<body>
<? 
$transacao = "LIVRE";
require_once "../common/config.php";
require_once "../common/common.php";
$mth[1]="Janeiro";
$mth[2]="Fevereiro";
$mth[3]="Março";
$mth[4]="Abril";
$mth[5]="Maio";
$mth[6]="Junho";
$mth[7]="Julho";
$mth[8]="Agosto";
$mth[9]="Setembro";
$mth[10]="Outubro";
$mth[11]="Novembro";
$mth[12]="Dezembro";
$eDate = date("d",($ev*86400)+86400). " de " . $mth[date("m",($ev*86400)+86400)] . " de " . date("Y",($ev*86400)+86400);

// LOAD EVENT INFORMATION FROM SQL DATABASE
if ($readSQL==1)  {

  // SET DATE FOR SQL QUERY
  $SQLdate = date("Y-m-d",($ev*86400)+86400);

  // READ DATA INTO VARIABLES
  $result = mysql_query("select * from $mysql_eventos_table WHERE startdate <= '$SQLdate' AND enddate >= '$SQLdate'");
  $myrow = mysql_fetch_array($result);

  if ($myrow) {

    do {

      $es .= $myrow[startdate]."x";
      $ee .= $myrow[enddate]."x";
      $eTitle .= $myrow[evento]."||";

      } while ($myrow = mysql_fetch_array($result));
	}
  }

////////////////////////////////////
// PROCESS DISPLAY /////////////////
////////////////////////////////////

if ($es) {

  $es = explode ("x",$es);
  $smc = count ($es);
  $ee = explode ("x",$ee);
  $eTitle = explode ("||",$eTitle);

  if ($smc==1) {
    $es[1]="3000-01-01";
    $ee[1]="3000-01-01";
    $size='height=186';
    }
  }

  if ($smc==2){$size='height=186';}
?>
<table bgcolor="#b6e7b7" width="100%"  border="0" cellpadding="0" cellspacing="0"><tr><td <?=$size?> valign=top>
<table width="100%"  border="0" cellpadding="2" cellspacing="0">
  <tr valign="middle">
    <td align="left" bgcolor="#4d9933" class="eventDate"><? echo $eDate ?></td>
    <td align="right" bgcolor="#4d9933" class="dates"><span class="style8">[</span><a href="javascript:window.close();"><span class="style7">Fechar</span></a><span class="style8">]</span></td>
  </tr>
</table>
<?
// DISPLAY EVENTS

$i=0;

while ($i < $smc) {

  if (!$es[$i]) break;

  $es[$i] = ereg_replace('-','/', $es[$i]);
  $ee[$i] = ereg_replace('-','/', $ee[$i]);
  $start = intval((strtotime($es[$i])+(date("O", strtotime($es[$i]))*36))/86400);
  $end = intval((strtotime($ee[$i])+(date("O", strtotime($ee[$i]))*36))/86400);
  
  if ($ev>=$start && $ev<=$end) {
    $eStart = date("d/m/y",($start*86400)+86400);
	$eEnd = date("d/m/y",($end*86400)+86400);
	if ($eStart == $eEnd) $eDates = "$eStart"; else $eDates = "$eStart :: $eEnd";
?>
<table width="100%"  border="0" cellpadding="3" cellspacing="0">
  <tr bgcolor="#def0dd" class="events">
    <td bgcolor="#b6e7b7"><? echo nl2br($eTitle[$i]) ?></td>
  </tr>
</table>
<?
if ($eStart != $eEnd) {
  $eDate = "Vai de ".$eStart." até ".$eEnd;
  }
else {
  $eDate = "&nbsp;";
  }
?> </td></tr><tr><td valign=baseline>
<table  width="100%"  border="0" cellpadding="0" cellspacing="0">
  <tr align="center" bgcolor="#EDEEEA" class="dates">
    <td bgcolor="#ecf5e9"><? echo $eDate ?></td>
  </tr>
</table>
</td></tr></table>
<?
}
$i++;
}

?>
</body>
</html>
