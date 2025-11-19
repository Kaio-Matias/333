 <body leftmargin="0" topmargin="0" rightmargin="0" bottommargin="0" marginwidth="0" marginheight="0">
 <link href="calStyleDefault2.css" rel="stylesheet" type="text/css">
<style type="text/css">
<!--
.style1 {font-size: 12px}
-->
</style>
 <?
$transacao = "LIVRE";
require_once "../common/config.php";
require_once "../common/common.php";


$tableWidth=154;
$cellSpacing=1;
$cellPadding=0;
$readSQL=1;
$displayEmptyRows=1;

$popupWidth=500;
$popupHeight=200;

// DAY NAMES
// Edit the calendar day name column headers below
$day[0]="D";
$day[1]="S";
$day[2]="T";
$day[3]="Q";
$day[4]="Q";
$day[5]="S";
$day[6]="S";

// MONTH NAMES
// Edit the calendar month names below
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

// FIRST DAY OF THE CALENDAR WEEK
// 0=Sunday; 1=Monday; 2=Tuesday; 3=Wednesday; 4=Thursday; 5=Friday; 6=Saturday
$weekDayStart=0;
$displayYear=1;
$highlightToday=1;
$offsetTime="-0";

////////////////////////////////////////
///// DO NOT EDIT BELOW THIS POINT /////
////////////////////////////////////////

// DETERMINE TODAYS DAY NUMBER
$offsetTime = $offsetTime*3600;
$tmo = date("m", time()+$offsetTime);
$tda = date("j", time()+$offsetTime);
$tyr = date("Y", time()+$offsetTime);
$tnum = (intval((date ("U", mktime(0,0,0,$tmo,$tda,$tyr)-(intval(date("O", mktime(0,0,0,$tmo,$tda,$tyr)))*36))/86400))); // TODAY'S DAY NUMBER

// CHECK FOR COMMAND LINE DATE VARIABLES
if (!$mo) $mo=$tmo;
if (!$yr) $yr=$tyr;

$daycount = (intval((date ("U", mktime(0,0,0,$mo,1,$yr)-(intval(date("O", mktime(0,0,0,$mo,1,$yr)))*36))/86400)))-$weekDayStart; // FIRST OF MONTH DAY NUMBER
$daycount=$daycount+$weekDayStart; // ADJUST FOR DAY START VARIABLE

$mo=intval($mo);
$mn = $mth[$mo]; // SET MONTH NAME
if ($displayYear==1) {$mn = $mn." ".$yr;} // ADD YEAR TO MONTH NAME?

// ON WHAT DAY DOES THE FIRST FALL
$sd = date ("w", mktime(0,0,0,$mo,1-$weekDayStart,$yr));
$cd = 1-$sd;

// NUMBER OF DAYS IN MONTH
$nd = mktime (0,0,0,$mo+1,0,$yr);
$nd = (strftime ("%d",$nd))+1;

if ($readSQL==1) {

  // SET THE NUMBER OF DAYS IN THE MONTH FOR SQL EXECUTION
  $daysSQL = $nd-1;

  // SET UP DATABASE CONNECTION
  $result = mysql_query("select * from $mysql_eventos_table WHERE startdate<='$yr-$mo-$daysSQL' AND enddate>='$yr-$mo-01'");

  $myrow = mysql_fetch_array($result);

  do {

    $es .= $myrow[startdate]."x";
    $ee .= $myrow[enddate]."x";
    $eTitle .= $myrow[evento]."||";

    } while ($myrow = mysql_fetch_array($result));
  }

// FIGURE TABLE CELL WIDTH
$cellWidth = $tableWidth/7;

////////////////////////////////////////
// PROCESS DAY MARKING /////////////////
////////////////////////////////////////

if ($es) {

$es = explode ("x",$es);
$smc = count ($es);
$ee = explode ("x",$ee);
$eTitle = explode ("||",$eTitle);

if ($smc==1) {
$es[1]="3000-01-01";
$ee[1]="3000-01-01";
}
}

$i=0;

while ($i < $smc) {

  if (!$es[$i]) break;

  $es[$i] = ereg_replace('-','/', $es[$i]);
  $ee[$i] = ereg_replace('-','/', $ee[$i]);
  $start = intval((strtotime($es[$i])+(date("O", strtotime($es[$i]))*36))/86400);
  $end = intval((strtotime($ee[$i])+(date("O", strtotime($ee[$i]))*36))/86400);

	if ($end>($daycount-1) && $start<($daycount+$nd+1)) {

    if (!$ee[$i] || ($es[$i]==$ee[$i])) {
	  $bgc[$start] = 2; // MARK SINGLE DAY
      if (!$et[$start]) {$et[$start] = $eTitle[$i];}
	  else {$et[$start] = "Múltiplos Eventos<";}
  	  }
    else {
      if (!$bgc[$start]) {
	    $bgc[$start]=1;
	    }
	  else {
	    $bgc[$start]=4;
	    }

      $bgc[$end]=3;

	  if (!$et[$start]) {$et[$start] = $eTitle[$i];}
	  else {$et[$start] = "Múltiplos Eventos";}
	  if (!$et[$end]) {$et[$end] = $eTitle[$i];}
	  else {$et[$end] = "Múltiplos Eventos";}

      for ($n = ($start+1); $n < $end; $n++) {
        $bgc[$n] = 2;
	    if (!$et[$n]) $et[$n] = $eTitle[$i];
		else {$et[$n] = "Múltiplos Eventos";}
  	    }
      }
   }
 $i++;
}
?>
<script language="JavaScript" type="text/JavaScript">
<!--
function popupEvent(ev, w, h) {
  var winl = (screen.width - w) / 2;
  var wint = (screen.height - h) / 2;
  win = window.open("mostraevento.php?ev=" + ev + "&readSQL=<? echo $readSQL ?>","Eventos","scrollbars=yes,status=no,location=no,toolbar=no,menubar=no,directories=no,resizable=no,width=" + w + ",height=" + h + ",top=" + wint + ",left=" + winl + "");
  if (parseInt(navigator.appVersion) >= 4) { win.window.focus(); }
  }
//-->
</script>
<?
////////////////////////////////////////////
// DISPLAY CALENDAR ////////////////////////
////////////////////////////////////////////

echo "<table class=mainTable WIDTH=$tableWidth CELLSPACING=$cellSpacing CELLPADDING=$cellPadding BORDER=0>\n";
echo " <tr>\n";
echo "  <td CLASS=\"monthYearText monthYearRow\" colspan=7>\n    $mn\n  </td>\n";
echo " </tr>\n";

echo " <tr CLASS=dayNamesText>\n";

for ($I=0;$I<7;$I++) {
  $dayprint=$weekDayStart+$I;
  if ($dayprint>6) $dayprint=$dayprint-7;
  echo"  <td class=dayNamesRow WIDTH=$cellWidth>$day[$dayprint]</td>\n";
  }

echo " </tr>\n";

// PRINT CALENDAR TO BROWSER
for ($i = 1; $i<7; $i++) {

  if ($cd>=$nd && $displayEmptyRows!=1) {
    break;
    }

  echo " <tr class=rows>\n";

  for ($prow = 1; $prow<8; $prow++) {
    if ($daycount==$tnum && $highlightToday==1 && $cd>0 && $cd<$nd) {
  	    echo "  <td class=\"s2$bgc[$daycount] today\"";
		if ($et[$daycount]!="") {
		  $et[$daycount] = htmlspecialchars($et[$daycount],ENT_QUOTES);
		  echo " title=\"$et[$daycount]\" onClick=\"popupEvent($daycount,$popupWidth,$popupHeight)\" style=\"cursor:hand;\"";
		  }
		echo ">$cd</td>\n";$daycount++;$cd++;
  		  }
    else {
  	  if ($cd>0 && $cd<$nd) {
  	    echo "  <td class=s2$bgc[$daycount]";
		if ($et[$daycount]!="") {
          $et[$daycount] = htmlspecialchars($et[$daycount],ENT_QUOTES);
		  echo " title=\"$et[$daycount]\" onClick=\"popupEvent($daycount,$popupWidth,$popupHeight)\" style=\"cursor: pointer; cursor: hand;\"";
		  }
		echo ">$cd</td>\n";$daycount++;
  		  }
  	  else {
  	    echo "  <td class=s20>&nbsp;</td>\n";
  		  }
    $cd++;
    }
  }
  echo "</tr>\n";
  }

echo "</table>\n";
?>
</div>
<?
if (!$mo) $mo=date("m");
if (!$yr) $yr=date("Y");
$yb=$yr;
$yf=$yr;
$mb=$mo-1;
if ($mb<1) {$mb=12; $yb=$yr-1;}
$mf=$mo+1;
if ($mf>12) {$mf=1; $yf=$yr+1;}
?>
<table width="154" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><font face="Verdana, Arial, Helvetica, sans-serif" size="1"><a href="<? echo "$PHP_SELF?mo=$mb&yr=$yb" ?>" target="_self"><img src=images/prev.gif border=0 vspace=4></a></font></td>
    <td align="center"><font face="Verdana, Arial, Helvetica, sans-serif" size="1"><a href="<? echo "$PHP_SELF"; ?>" target="_self"><img src=images/today.gif border=0 vspace=4></a></font></td>
    <td align="right"><font face="Verdana, Arial, Helvetica, sans-serif" size="1"><a href="<? echo "$PHP_SELF?mo=$mf&yr=$yf" ?>" target="_self"><img src=images/next.gif border=0 vspace=4></a></font></td>
  </tr>
</table>
