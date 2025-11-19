<?php
include ("graficos/jpgraph.php");
include ("graficos/jpgraph_line.php");
require_once "../common/config.php";
require_once "../common/config.cockpit.php";
require_once "../common/common.php";
require_once "../common/common.cockpit.php";

$datay1 = getFaturamentoMes($ano1,$ames);
$datay2 = getFaturamentoMes($ano2,$ames);
$datay3 = getMetaMes($ano2,$ames);

$valor = 0;
for ($i= 1; $i <= date("t", mktime(0, 0, 0, $ames, 1, $ano1)); $i++) {
	$e = str_pad($i, 2, "0", STR_PAD_LEFT);
	$ii = $i-1;
	if ($datay1[$e] == NULL) {
		if ($e > date("t", mktime(0, 0, 0, $ames, 1, $ano1))) {
			$datayy2[$ii] = NULL;
		} else {
			$datayy1[$ii] = $valor;
		}
	} else {
		$valor = $datay1[$e];
		$datayy1[$ii] = $valor;
	}
}

$valor = 0;
for ($i= 1; $i <= date("t", mktime(0, 0, 0, $ames, 1, $ano2)); $i++) {
	$e = str_pad($i, 2, "0", STR_PAD_LEFT);
	$ii = $i-1;

	if ($datay2[$e] == NULL || $datay2[$e] == '') {

		if ($e <= $adia) {
			$datayy2[$ii] = $valor;
		} else {
			$datayy2[$ii] = NULL;
		}
		
	} else {
		$valor = $datay2[$e];
		$datayy2[$ii] = $valor;
	}
	$datax[] = $e;
}


// Setup the graph
$graph = new Graph(550,200);
$graph->SetMarginColor('white');
$graph->SetScale("textlin");
$graph->SetFrame(false);
$graph->SetMargin(60,100,30,30);


$graph->tabtitle->Set(' Faturamento Mês: '.$ames.' ' );
$graph->tabtitle->SetFont(FF_ARIAL,FS_BOLD,13);
$graph->yaxis->HideZeroLabel();
$graph->ygrid->SetFill(true,'#EFEFEF@0.5','#BBCCFF@0.5');
$graph->xgrid->Show();

$graph->xaxis->SetTickLabels($datax);

// Create the first line
$p1 = new LinePlot($datayy1);
$p1->SetColor("navy");
$p1->SetLegend($ano1);
$graph->Add($p1);

// Create the second line
$p2 = new LinePlot($datayy2);
$p2->SetColor("red");
$p2->SetLegend($ano2);
$graph->Add($p2);

// Create the second line
$p3 = new LinePlot($datay3);
$p3->SetColor("black");
$p3->SetLegend('Meta');
$graph->Add($p3);

$graph->legend->SetShadow('gray@0.2',1);
$graph->legend->SetPos(0.01,0.02,'right','top');
// Output line
$graph->Stroke();

?>