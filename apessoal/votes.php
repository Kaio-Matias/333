<?
#################################################################################################                      
#                                                                                                                      
#  Project           	: phpEnquete                                                                                        
#  File name         	: votes.php                                                                                    
#  Last Modified By  	: James                                                                                      
#  Purpose           	: Voting's                                                                                  
#  Version	     	    : 1.0
#
#################################################################################################                      


#################################################################################################                      
#  Configuration                                                                                                                    
$transacao = "LIVRE";
require_once "../common/config.php";
require_once "../common/common.php";
require "../common/login.php";
require_once "../common/style.php";
// Size Stuff
$vote_width		    = "200";
$votebar_width		= "80%";
$votebar_height		= "10";

// Language Stuff
$vote_question		= "JAMES REIG É ?";
$vote_answer		= "Respostas";		
$vote_vote		    = "Votar";
$vote_button		= "Votar";

// Optical Stuff
$htmlheader="
  <title>phpEnquete</title>                                                                                     
  <style type=text/css>
    body 		{ background:#E2E2E2; margin: 10px; font-family: Verdana; }                 
    a:link 		{ color:#333333; font-weight:bold; text-decoration:underline; font-family: Verdana; }                  
    a:visited 		{ color:#555555; font-weight:bold; text-decoration:underline; font-family: Verdana; }               
    a:active 		{ color:#FFCC00; font-weight:bold; text-decoration:underline; font-family: Verdana; }                
    a:hover 		{ color:#FF9900; font-weight:bold; text-decoration:none; font-family: Verdana; }                      
    td.votebarout 	{ background: #EEEEEE; border:0px; }                                                    
    td.votebarin 	{ background: #FFCC00; border:0px; }                                                     
    td.votetext 	{ font-size:8pt; }                                                                               
    td.votequest 	{ font-size:10pt; font-weight:bold; text-align:center;}                                                                               
    td.votefooter	{ font-size:8pt; text-align:center; }
    div.votespace	{ font-size:4pt; text-align:center; }
  </style>
";

$cookie_time	= 12;
$ver			= "1.0";
$idusuario = getUserID($cookie_name);
if ($vote) {                                                                                  
    $sql ="insert into $mysql_votes_table values(NULL,'$vote','$idusuario')";
    execsql($sql, $mysql_votes_table);
    mysql_close();
   	echo "    <tr>\n";                                                                                              
    echo "     <td > Sua resposta foi gravada com sucesso !</td>";                                                                                            
    echo "    </tr>\n";                                                                                             
}
?>

<DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">                                                 
                                                                                                              
<html>                                                                                                        
 <head>                                                                                                       
  <meta http-equiv="Content-Type" content="text/html; charset=windows-1252">                                  
  <meta name="robots" content="index, nofollow">                                                              
  <meta name="revisit-after" content="20 days">                                                               
<?
echo $htmlheader;
echo"</head><body>";	    

echo "<form action=\"$PHP_SELF\" method=\"POST\">";
    $result=execsql("select * from $mysql_perguntas_table");
    echo "<table border=0 width=$vote_width><tr><td class=\"votequest\" colspan=\"3\">$vote_question<br><br></td></tr><tr><td class=\"votetext\">$vote_vote</td><td class=\"votetext\">$vote_answer</td><td class=\"votetext\"></td></tr>\n";
    while($row=mysql_fetch_row($result)) {
	echo "<tr><td align=center><input type=radio name=vote value=\"$row[0]\"></td>";                   
    	echo "<td class=\"votetext\" colspan=\"2\">" .$row[0]."</td></tr><tr>
	<td class=\"votetext\" align=\"center\">".$row[1]."</td><td class=\"votetext\">";                                              

        if($sum && (int)$row[1]) {
    	    $per = (int)(100 * $row[1]/$sum);

	    echo "<table align=center border=0 cellspacing=0 cellpadding=1 width=\"$votebar_width\" height=\"$votebar_height\">\n"; 
        echo " <tr>\n";                                                                                                 
	    echo "  <td class=\"votebarout\">\n";                                                     
    	echo "   <table align=left border=0 cellspacing=0 cellpadding=0 width=\"$per%\" height=\"100%\">\n";
    	echo "    <tr>\n";                                                                                              
	    echo "     <td class=\"votebarin\">\n";                                                    
    	echo "        <div class=\"votespace\">&nbsp;</div>\n";
	    echo "     </td>\n";                                                                                            
	    echo "    </tr>\n";                                                                                             
	    echo "   </table>\n";                                                                                           
	    echo "  </td>\n";                                                                                               
	    echo " </tr>\n";                                                                                                
    	echo "</table>\n";                                                                                              
  	      
	    echo"</td><td class=\"votetext\">$per</td>";
      	    }
        echo "</tr>\n";
        }
    mysql_free_result($result);
    mysql_close();
echo "<tr><td class=\"votetext\" colspan=\"3\"><input type=submit value=\"$vote_button\"></form></td></tr>";
echo"<tr><td class=\"votefooter\" colspan=\"3\">Enquete $ver By T&D  <a href=\"http://portal.ilpisa.com.br\" target=\"_blank\">VOLTAR</a></td></tr>";
echo "</table>\n";
echo "</body></html>";
?>