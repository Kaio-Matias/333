<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>ESCalendar Event Viewer</title>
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
	color: #446B93;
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
.style8 {color: #003366}
.style9 {font-size: 10px}
.style11 {color: #A4A4A4}
.style12 {color: #CCCCCC}
-->
</style>
</head>
<body>
<? 
// FORMAT DATE OF EVENT
$eDate = date("F d, Y",($ev*86400)+86400);

// LOAD EVENT INFORMATION FROM SQL DATABASE
if ($readSQL==1)  {

  // SET DATE FOR SQL QUERY
  $SQLdate = date("Y-m-d",($ev*86400)+86400);

  // SET UP DATABASE CONNECTION
  require ("escalDB.php");
  $db = mysql_connect($dbHost, $dbUserLogin, $dbPassword);
  mysql_select_db($dbName, $db);

  // READ DATA INTO VARIABLES
  $result = mysql_query("SELECT * FROM escEvents WHERE startDate <= '$SQLdate' AND endDate >= '$SQLdate'",$db);
  $myrow = mysql_fetch_array($result);

  if ($myrow) {

    do {

      $es .= $myrow[startDate]."x";
      $ee .= $myrow[endDate]."x";
      $eTitle .= $myrow[description]."||";

      } while ($myrow = mysql_fetch_array($result));
	}
  }

// LOAD EVENT INFORMATION FROM FILE
if ($readFile==1) {

  if (file_exists("esdates.txt")) {
	  $fp = fopen ("esdates.txt","r");
		Do {
      $datas = fgetcsv ($fp, 1000, ",");
      if (!$datas) break;
			$es .= "$datas[0]x";
			if ($datas[1]!="") $ee .= "$datas[1]x"; else $ee .= "$datas[0]x";
			$eTitle .= "$datas[2]||";
			} WHILE ($datas);
    fclose ($fp);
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
    }
  }
?>
<table width="100%"  border="0" cellpadding="2" cellspacing="0">
  <tr valign="middle">
    <td align="left" bgcolor="#336699" class="eventDate"><? echo $eDate ?></td>
    <td align="right" bgcolor="#336699" class="dates"><span class="style8">[</span><a href="javascript:window.close();"><span class="style7">Close</span></a><span class="style8">]</span></td>
  </tr>
</table>
<br>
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
    $eStart = date("m/d/y",($start*86400)+86400);
	$eEnd = date("m/d/y",($end*86400)+86400);
	if ($eStart == $eEnd) $eDates = "$eStart"; else $eDates = "$eStart :: $eEnd";
?>
<table width="100%"  border="0" cellpadding="3" cellspacing="0">
  <tr bgcolor="#DDE7F0" class="events">
    <td bgcolor="#B6CEE7"><? echo $eTitle[$i] ?></td>
  </tr>
</table>
<?
if ($eStart != $eEnd) {
  $eDate = "Starts: ".$eStart." .::. Ends: ".$eEnd;
  }
else {
  $eDate = "Single Day Event";
  }
?>
<table width="100%"  border="0" cellpadding="0" cellspacing="0">
  <tr align="center" bgcolor="#EDEEEA" class="dates">
    <td bgcolor="#E9EFF5"><? echo $eDate ?></td>
  </tr>
</table>
<br>	
<?
}
$i++;
}

?>
<div align="center">
  <p class="style5"><span class="style11">-- End of Events --</span><br>
    <br>
  <span class="style9"><a href="http://calendar.esscripts.com/" target="_blank"><span class="style12">&copy; 2003 Easily Simple Calendar 4.0</span></a></span></p>
</div>
</body>
</html>
