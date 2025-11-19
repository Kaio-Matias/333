<?
/* aplicacoes.php (c) 2002 Saulo Felipe (saulo.calvacante@ilpisa.com.br)
 *
 *  Setar as configurações da maquina para todo o sistema da Empresa
 *
 *  Criado em: 09/04/2002
 *  Última alteração: 09/04/2002
 */

error_reporting(15);

/* definindo um objeto universal */
class object {};

/* setando configurações do sistema no objeto */
$CFG = new object;

$CFG->dbhost = "localhost";
$CFG->dbname = "cockpit";
$CFG->dbuser = "root";
$CFG->dbpass = "ilpisa";
$CFG->diretorio = "./";
$CFG->log = "log/";

/* conectando ao banco de dados */
db_connect($CFG->dbhost, $CFG->dbname, $CFG->dbuser, $CFG->dbpass);

/* Funções utilizadas */

function db_connect($dbhost, $dbname, $dbuser, $dbpass) {
/* conecta ao $dbname em $dbhost com usuario/senha igual a $dbuser e $dbpass. */

	if (! $dbh = mysql_pconnect($dbhost, $dbuser, $dbpass)) {
			echo "<h2>Não foi possivel conectar ao $dbhost com $dbuser</h2>";
			echo "<p><b>MySQL Erro</b>: ", mysql_error();
			echo "<p>Este script não pode continuar, parando.";
			die();
	}

	if (! mysql_select_db($dbname)) {
			echo "<h2>Não foi possivel selecionar o banco de dados $dbname</h2>";
			echo "<p><b>MySQL Erro</b>: ", mysql_error();
			echo "<p>Este script não pode continuar, parando.";
			die();
	}

	return $dbh;
}

function db_query($query) {
/* roda a query $query */
GLOBAL $ruim; 
	$qid = mysql_query($query);
	if (!$qid) {
			echo "\nLinha com Problema:" . htmlspecialchars($query) ." , Mysql erro:".mysql_error();
			$ruim++;
	}  
	return $qid;
}

function valortobd($valor) {
	if ($valor == "              ") { $valor = "0"; }
	$sinal = substr($valor,-1);
	$valor = substr($valor,0,-1);

	$valor2 = str_replace(",",".",substr($valor,-3));
	$valor1 = str_replace(".","",substr($valor,0,-3));
	$valor = $valor1.$valor2;

	return str_replace(" ","",$sinal.$valor);

}
