<?
// SET CALENDAR LINK
$calendarLink = "index.php";

// CONNECT TO DATABASE
require ("escalDB.php");
$db = mysql_connect($dbHost, $dbUserLogin, $dbPassword);
mysql_select_db($dbName, $db);
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>ESCalendar Add Event</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style type="text/css">
<!--
.style1 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-weight: bold;
	font-size: 18px;
}
.style2 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
}
.style4 {font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 12px; font-weight: bold; }
.style7 {color: #000000}
.style8 {font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 12px; font-weight: bold; color: #000000; }
.style9 {font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 12px; color: #000000; }
-->
</style>
<script language="JavaScript" type="text/JavaScript">
<!--
function confirmDelete() { 
  return (confirm('Are you sure you want to delete this event? This is permanent and cannot be undone!'));
  } 
//-->
</script>
</head>

<body>
<div align="center" class="style1">
  <p class="style7">Easily Simple Calendar Event Manager</p>
  <p class="style2"><a href="<? echo "$PHP_SELF?event=add"; ?>">Add Event</a> | <a href="<? echo "$PHP_SELF?event=edit"; ?>">Edit Event</a>
  <? if ($calendarLink!="") echo" | <a href=\"$calendarLink\">View Calendar</a></p>"; ?>
</div>
<?
// SEE IF EVENT WAS ADDED
if ($Submit=="Add Event") {

  if ($description=="") {
    die ("There was no description entered. Please click back and try again.");
	}

  if ($startDate=="") {
    die ("There was no Start Date entered. Please click back and try again.");
	}

  if ($endDate=="") $endDate=$startDate;

    $startDate = eregi_replace("-","/",$startDate);
	$start = strtotime($startDate);

	$endDate = eregi_replace("-","/",$endDate);
	$end = strtotime($endDate);

    if ($end < $start) $end = $start;

    $startDate = date("m/d/Y",$start);
    $endDate = date("m/d/Y",$end);

    $description = htmlspecialchars(stripslashes($description),ENT_QUOTES);

    ?>
	<div align="center" class="style4"><strong><span class="style1">Confirm Event Add:</span>    <br>	
    </strong></div>
<form name="form2" method="post" action="<? echo $PHP_SELF ?>"><div align="center">
	<table width="300" border="1" align="center" cellpadding="4" cellspacing="0" bordercolor="#FFFFFF" bgcolor="#EBEEF1">
      <tr>
        <td width="25%" align="right" class="style8">Start Date:</td>
        <td align="left" class="style2">
          <? echo $startDate ?>        </td>
      </tr>
      <tr>
        <td align="right" class="style8">End Date:</td>
        <td align="left" class="style2">
          <? echo $endDate ?>        </td>
      </tr>
      <tr>
        <td align="center" class="style8">Description:</td>
        <td align="left" class="style2"><? echo $description ?></td>
      </tr>
      <tr align="center">
        <td colspan="2"><input type="submit" name="Submit" value="Save Event"> <input type="button" name="Button" value="Cancel" onClick="location='<? echo $PHP_SELF ?>'">
        <input name="start" type="hidden" id="start" value="<? echo $start ?>">
        <input name="end" type="hidden" id="end" value="<? echo $end ?>">
        <input name="description" type="hidden" id="description" value="<? echo $description ?>"></td>
      </tr>
    </table> 
</form>
<?
  }

if ($Submit=="Save Event") {

  $startDate = date("Y-m-d",$start);
  $endDate = date("Y-m-d",$end);

  $description = htmlspecialchars($description,ENT_QUOTES);
	
  // WRITE EVENT TO DATABASE
  $sql = "INSERT INTO escEvents (startDate,endDate,description) VALUES ('$startDate','$endDate','$description')";
  $result = mysql_query($sql);

  // DISPLAY RESULTS
  echo "<center>Event Added.</center>";
  }

if ($event=="add") {
?>
<form name="form1" method="post" action="<? echo $PHP_SELF ?>"><div align="center">
  <table width="300" border="1" align="center" cellpadding="4" cellspacing="0" bordercolor="#FFFFFF" bgcolor="#EBEEF1">
    <tr>
      <td width="25%" align="right"><span class="style1"><span class="style9">Start Date:</span></span></td>
      <td align="left"><span class="style1">
        <input name="startDate" type="text" id="startDate">
      </span></td>
    </tr>
    <tr>
      <td align="right"><span class="style8">End Date:</span></td>
      <td align="left"><span class="style2">
        <input name="endDate" type="text" id="endDate">
      </span></td>
    </tr>
    <tr>
      <td align="center"><span class="style8">Description:</span></td>
      <td align="left"><textarea name="description" cols="30" rows="5" id="description"></textarea></td>
    </tr>
    <tr align="center">
      <td colspan="2"><input type="submit" name="Submit" value="Add Event"></td>
    </tr>
  </table>
</form>
<?
}

if ($event=="edit") {

  // DISPLAY DATA
  $result = mysql_query("SELECT * FROM escEvents ORDER BY startDate",$db);
  $myrow = mysql_fetch_array($result);

  if ($myrow) {
    ?>
<table width="600"  border="1" align="center" cellpadding="1" cellspacing="0" bordercolor="#E4E4E4" class="style2">
  <tr bgcolor="#EBEEF1">
    <td width="35" align="center">Edit</td>
    <td width="90" align="center">Start</td>
    <td width="90" align="center">End</td>
    <td width="35" align="center">Days</td>
    <td>Description</td>
  </tr>
	<?

    do {
	  $first = intval(strtotime($myrow[startDate])/86400);
	  $start = date("m-d-Y",strtotime($myrow[startDate]));
	  $last  = intval(strtotime($myrow[endDate])/86400);
	  $end   = date("m-d-Y",strtotime($myrow[endDate]));
	  $days  = ($last - $first)+1;
      ?>
  <tr>
    <td align="center" bgcolor="#E4F3CF">[<a href="<? echo $PHP_SELF ?>?eid=<? echo $myrow[id] ?>">Edit</a>]</td>
    <td align="center"><? echo $start ?></td>
    <td align="center"><? echo $end ?></td>
    <td align="center" bgcolor="#ECF1EB"><? echo $days ?></td>
    <td><? echo $myrow[description] ?></td>
  </tr>
      <?
      } while ($myrow = mysql_fetch_array($result));
      ?>
</table>
	  <?
	}
  }

if ($eid) {

  // DISPLAY DATA
  $result = mysql_query("SELECT * FROM escEvents WHERE id='$eid'",$db);
  $myrow = mysql_fetch_array($result);

  ?>
<form name="form1" method="post" action="<? echo $PHP_SELF ?>"><div align="center">
  <table width="300" border="1" align="center" cellpadding="4" cellspacing="0" bordercolor="#FFFFFF" bgcolor="#EBEEF1">
    <tr>
      <td width="25%" align="right"><span class="style1"><span class="style9">Start Date:</span></span></td>
      <td align="left"><span class="style1">
        <input name="startDate" type="text" id="startDate" value="<? echo $myrow[startDate] ?>">
      </span></td>
    </tr>
    <tr>
      <td align="right"><span class="style8">End Date:</span></td>
      <td align="left"><span class="style2">
        <input name="endDate" type="text" id="endDate" value="<? echo $myrow[endDate] ?>">
      </span></td>
    </tr>
    <tr>
      <td align="center"><span class="style8">Description:</span></td>
      <td align="left"><textarea name="description" cols="30" rows="5" id="description"><? echo $myrow[description] ?></textarea></td>
    </tr>
    <tr align="center">
      <td colspan="2"><input type="submit" name="Submit" value="Change Event">
      <input name="id" type="hidden" id="id" value="<? echo $myrow[id] ?>"></td>
    </tr>
  </table>
</form>	
<center>[<a href="<? echo "$PHP_SELF?del=$myrow[id]"; ?>" onCLick="return confirmDelete();">Delete Event Data</a>]</center>
  <?
  }

if ($del) {
  $delsql = "DELETE from escEvents WHERE id='$del';";
  $delresult = mysql_query($delsql);
  
  echo "<center>Event was deleted.</center>";
  }

if ($Submit=="Change Event") {

  $startDate = eregi_replace("-","/",$startDate);
  $start = strtotime($startDate);

  $endDate = eregi_replace("-","/",$endDate);
  $end = strtotime($endDate);

  if ($end < $start) $end = $start;

  $startDate = date("Y-m-d",$start);
  $endDate = date("Y-m-d",$end);

  $description = htmlspecialchars(stripslashes($description),ENT_QUOTES);

  ?>
<form name="form2" method="post" action="<? echo $PHP_SELF ?>"><div align="center">
	<table width="300" border="1" align="center" cellpadding="4" cellspacing="0" bordercolor="#FFFFFF" bgcolor="#EBEEF1">
      <tr>
        <td width="25%" align="right" class="style8">Start Date:</td>
        <td align="left" class="style2">
          <? echo $startDate ?>        </td>
      </tr>
      <tr>
        <td align="right" class="style8">End Date:</td>
        <td align="left" class="style2">
          <? echo $endDate ?>        </td>
      </tr>
      <tr>
        <td align="center" class="style8">Description:</td>
        <td align="left" class="style2"><? echo $description ?></td>
      </tr>
      <tr align="center">
        <td colspan="2"><input type="submit" name="Submit" value="Save Changes"> 
        <input type="button" name="Button" value="Cancel" onClick="location='<? echo $PHP_SELF ?>'">
        <input name="start" type="hidden" id="start" value="<? echo $start ?>">
        <input name="end" type="hidden" id="end" value="<? echo $end ?>">
		<input name="id" type="hidden" id="id" value="<? echo $id ?>">
        <input name="description" type="hidden" id="description" value="<? echo $description ?>"></td>
      </tr>
    </table> 
</form>
<?
  }

if ($Submit=="Save Changes") {

  $startDate = date("Y-m-d",$start);
  $endDate = date("Y-m-d",$end);

  $description = htmlspecialchars($description,ENT_QUOTES);

  $sql = "UPDATE escEvents SET startDate='$startDate', endDate='$endDate', description='$description' WHERE id='$id';";
  $result = mysql_query($sql);
  echo "<center>Changed Event #: $id</center>";

  }
?>
</body>
</html>