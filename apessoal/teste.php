<HTML>
<HEAD>
 <TITLE>Documento PHP</TITLE>
</HEAD>
<BODY>
<?
$dia_da_compra = date('d');
$mes_da_compra = date('m');
$ano_da_compra = date('Y');
$parcela = 30; // primeira parcela daqui a 30 dias

    $ts = mktime($hora,$min,$seg,$mes_da_compra,$dia_da_compra + $parcela,$ano_da_compra);
    echo "Data de Pagamento da °  parcela : ".date('d-m-Y',$ts)."<br>";
    $parcela = $parcela + 30;


?>
</BODY>
</HTML>
