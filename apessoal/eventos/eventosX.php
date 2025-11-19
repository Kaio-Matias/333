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
require "../common/login.php";
require_once "../common/style.php";
include "../common/data.php";
///////////////////////////////////////////
////////// BEGIN CALENDAR CODE ////////////
///////////////////////////////////////////

// SET WIDTH OF CALENDAR TABLE
// *** Make sure the width is set to a multiple of 7.
// *** This will ensure you have evenly spaced columns.
$tableWidth=154;

// CALENDAR CELL SPACING AND PADDING
// Set $cellSpacing to the number of pixels of cell spacing (space between each cell)
// Set $cellPadding to the number of pixels of cell padding (space around names and numbers inside cells)
$cellSpacing=1;
$cellPadding=0;

// READ EVENTS CALENDAR FROM mySQL DATABASE
// $readSQL=1 :: Read dates and events for marking the calendar from a mySQL database.
// Setting $readSQL to any number but one (1), the script will NOT attempt to read mySQL data.
$readSQL=0;

// READ EVENTS CALENDAR FROM FILE
// $readFile=1 :: Read dates and events for marking the calendar from the esdates.txt file.
// That file sould be located in the same directory as this script.
// Setting $readFile to any number but one (1), the script will NOT attempt to read the estates.txt file.
$readFile=1;

// DISPLAY EMPTY CALENDAR ROWS
// $displayEmptyRows=1 :: Display the sixth row of the calendar even if there are not dates on that row.
// Setting $displayEmptyRows to any number but one (1), the script will NOT display empty calendar rows.
$displayEmptyRows=1;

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

// DISPLAY YEAR
// $displayYear=1 :: Will display the year number after the month name
// By setting $displayYear to any number other than 1, the script will NOT display the year
$displayYear=1;

// HIGHLIGHT TODAY
// $highlightToday=1 :: Highlight today's date
// By setting $highlightToday to any number other than 1, the script will NOT highlight todays date
$highlightToday=1;

// HOURS TO OFFSET TIME +/-
// To add hours, enter a positive value. To substract hours, enter a "-" negative value
// If there is no offset, you MUST set the $offsetTime variable to "-0", including the quote marks.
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



  // SET THE NUMBER OF DAYS IN THE MONTH FOR SQL EXECUTION
  $daysSQL = $nd-1;


  // READ DATA INTO VARIABLES
  $result = execsql("SELECT CONCAT( SUBSTRING( nascimento, 4, 2  ) ,'-', LEFT( nascimento, 2  )  )  AS  DATA , nome FROM usuarios ORDER by nascimento");
  $myrow = mysql_fetch_array($result);

  do {
    if  ($myrow[DATA]!="-"){
    $es .= $myrow[DATA]."x";
    $ee .= $myrow[DATA]."x";
    $eTitle .= $myrow[nome]."||";
                            }
    } while ($myrow = mysql_fetch_array($result));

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

   	  $bgc[$start] = 2; // MARK SINGLE DAY
      if (!$et[$start]) {$et[$start] = $eTitle[$i];}
	  else {$et[$start] = "Múltiplos Aniversários";}

     }
 $i++;
}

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
if (strlen($cd)<2) {$ddh="0".$cd;} else {$ddh=$cd;}
if (strlen($mo)<2) {$mdh="0".$mo;} else {$mdh=$mo;}
		  echo " title=\"$et[$daycount]\" onclick=\"top.location.href('aniversariantes.php?today=$ddh/$mdh/$yr')\" style=\"cursor:hand;\"";
		  }
		echo ">$cd</td>\n";$daycount++;$cd++;
  		  }
    else {
  	  if ($cd>0 && $cd<$nd) {
  	    echo "  <td class=s2$bgc[$daycount]";
		if ($et[$daycount]!="") {
          $et[$daycount] = htmlspecialchars($et[$daycount],ENT_QUOTES);
if (strlen($cd)<2) {$ddh="0".$cd;} else {$ddh=$cd;}
if (strlen($mo)<2) {$mdh="0".$mo;} else {$mdh=$mo;}
		  echo " title=\"$et[$daycount]\" onclick=\"top.location.href('aniversariantes.php?today=$ddh/$mdh/$yr')\" style=\"cursor: pointer; cursor: hand;\"";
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

// ARQUIVO 2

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
    <td><font face="Verdana, Arial, Helvetica, sans-serif" size="1"><a href="<? echo "$PHP_SELF?mo=$mb&yr=$yb" ?>" target="_self">&lt;&lt;</a></font></td>
    <td align="center"><font face="Verdana, Arial, Helvetica, sans-serif" size="1"><a href="<? echo "$PHP_SELF"; ?>" target="_self">-=-</a></font></td>
    <td align="right"><font face="Verdana, Arial, Helvetica, sans-serif" size="1"><a href="<? echo "$PHP_SELF?mo=$mf&yr=$yf" ?>" target="_self">&gt;&gt;</a></font></td>
  </tr>
</table>
