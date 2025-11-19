<?

$tableWidth=175;

$cellSpacing=1;
$cellPadding=0;

$readSQL=1;

$readFile=0;

$displayEmptyRows=1;


$popupWidth=250;
$popupHeight=220;

// DAY NAMES
// Edit the calendar day name column headers below
$day[0]="S";
$day[1]="M";
$day[2]="T";
$day[3]="W";
$day[4]="T";
$day[5]="F";
$day[6]="S";

// MONTH NAMES
// Edit the calendar month names below
$mth[1]="January";
$mth[2]="February";
$mth[3]="March";
$mth[4]="April";
$mth[5]="May";
$mth[6]="June";
$mth[7]="July";
$mth[8]="August";
$mth[9]="September";
$mth[10]="October";
$mth[11]="November";
$mth[12]="December";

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

// LOAD MARKING INFO FROM FILE
if ($readFile==1) {
  if (file_exists("esdates.txt")) {
	  $fp = fopen ("esdates.txt","r");
		Do {
      $datas = fgetcsv ($fp, 1000, ",");
      if (!$datas) break;
			$es .= "$datas[0]x";
			if ($datas[1]!="") {
			  $ee .= "$datas[1]x";
			  }
			else {
			  $ee .= "$datas[0]x";
			  }
			if ($datas[2]) {
			  $datas[2] = eregi_replace("\"","''",$datas[2]);
			  $eTitle .= "$datas[2]||";
			  }
			} WHILE ($datas);
    fclose ($fp);
		}
	}

// LOAD EVENTS INFO FROM mySQL DATABASE
if ($readSQL==1) {

  // SET THE NUMBER OF DAYS IN THE MONTH FOR SQL EXECUTION
  $daysSQL = $nd-1;
  
  // SET UP DATABASE CONNECTION
  require ("escalDB.php");
  $db = mysql_connect($dbHost, $dbUserLogin, $dbPassword);
  mysql_select_db($dbName, $db);

  // READ DATA INTO VARIABLES
  $result = mysql_query("SELECT * FROM escEvents WHERE startDate<='$yr-$mo-$daysSQL' AND endDate>='$yr-$mo-01'",$db);
  $myrow = mysql_fetch_array($result);

  do {

    $es .= $myrow[startDate]."x";
    $ee .= $myrow[endDate]."x";
    $eTitle .= $myrow[description]."||";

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
	  else {$et[$start] = ">> Multiple Events <<";}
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
	  else {$et[$start] = ">> Multiple Events <<";}
	  if (!$et[$end]) {$et[$end] = $eTitle[$i];}
	  else {$et[$end] = ">> Multiple Events <<";}

      for ($n = ($start+1); $n < $end; $n++) {
        $bgc[$n] = 2;
	    if (!$et[$n]) $et[$n] = $eTitle[$i];
		else {$et[$n] = ">> Multiple Events <<";}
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
  win = window.open("escalEV.php?ev=" + ev + "&readFile=<? echo $readFile ?>&readSQL=<? echo $readSQL ?>","ESCalendar","scrollbars=yes,status=no,location=no,toolbar=no,menubar=no,directories=no,resizable=yes,width=" + w + ",height=" + h + ",top=" + wint + ",left=" + winl + "");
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
