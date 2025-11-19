<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
"http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>ESCalendar Database Installation</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<body>
<?
// GET DATABASE INFORMATION
require("escalDB.php");

// SET UP DATABASE CONNECTION
$db = @mysql_connect($dbHost, $dbUserLogin, $dbPassword) or $error = (mysql_error()."<br>");
@mysql_select_db($dbName, $db) or $error .= (mysql_error());

if ($error) {
  echo "* There was an error connecting to the database.<br><br>";
  echo "Please check the settings in the 'escalDB.php' file and try again.<br><br>";
  echo "The error was reported as:<br>$error";
  exit;
  }

echo ">> The connection to the database was successful!<br><br>";

$dbString = "CREATE TABLE `escEvents` (
  `id` int(6) NOT NULL auto_increment,
  `startDate` date NOT NULL default '0000-00-00',
  `endDate` date NOT NULL default '0000-00-00',
  `description` text NOT NULL,
  UNIQUE KEY `id` (`id`)
) TYPE=MyISAM AUTO_INCREMENT=95 ;";

// ADD TABLE TO DATABASE
$result = mysql_query($dbString) or $error = (mysql_error());

if ($error) {
  echo "* There was an error creating the database table.<br><br>";
  echo "The error was reported as:<br>$error";
  exit;
  }

echo ">>The table was added to the database!<br><br>";
echo "You should now be able to use the ESCalendar Script with it's SQL functions.";

?>
</body>
</html>
