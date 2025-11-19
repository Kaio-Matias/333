<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>CSS Calendar Test</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="calStyleDefault.css" rel="stylesheet" type="text/css">
<style type="text/css">
<!--
.style1 {font-size: 12px}
-->
</style>
</head>
<body>
<div align="center">
  <? require ("escal.php"); ?>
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
<table width="175" border="0" cellspacing="0" cellpadding="0" align="center">
  <tr> 
    <td><font face="Verdana, Arial, Helvetica, sans-serif" size="1"><a href="<? echo "$PHP_SELF?mo=$mb&yr=$yb" ?>">&lt;&lt;</a></font></td>
    <td align="center"><font face="Verdana, Arial, Helvetica, sans-serif" size="1"><a href="<? echo $PHP_SELF ?>">-=-</a></font></td>
    <td align="right"><font face="Verdana, Arial, Helvetica, sans-serif" size="1"><a href="<? echo "$PHP_SELF?mo=$mf&yr=$yf" ?>">&gt;&gt;</a></font></td>
  </tr>
</table>
<p align="center" class="rows"><a href="escalAE.php">&gt;&gt; Edit Events &lt;&lt; </a></p>
</body>
</html>
