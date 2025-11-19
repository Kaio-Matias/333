<?php
include ("graficos/jpgraph.php");
include ("graficos/jpgraph_line.php");
require_once "../common/config.php";
require_once "../common/config.cockpit.php";
require_once "../common/common.php";
require_once "../common/common.cockpit.php";

$datay1 = getFaturamentoAno($ano1);
$datay2 = getFaturamentoAno($ano2);

// Setup the graph
$graph = new Graph(450,200);
$graph->SetMarginColor('white');
$graph->SetScale("textlin");
$graph->SetFrame(false);
$graph->SetMargin(60,100,30,30);


$graph->tabtitle->Set(' Faturamento Anual ' );
$graph->tabtitle->SetFont(FF_ARIAL,FS_BOLD,13);
$graph->yaxis->HideZeroLabel();
$graph->ygrid->SetFill(true,'#EFEFEF@0.5','#BBCCFF@0.5');
$graph->xgrid->Show();

$graph->xaxis->SetTickLabels($gDateLocale->GetShortMonth());

// Create the first line
$p1 = new LinePlot($datay1);
$p1->SetColor("navy");
$p1->SetLegend($ano1);
$graph->Add($p1);

// Create the second line
$p2 = new LinePlot($datay2);
$p2->SetColor("red");
$p2->SetLegend($ano2);
$graph->Add($p2);

$graph->legend->SetShadow('gray@0.2',1);
$graph->legend->SetPos(0.01,0.02,'right','top');
// Output line
$graph->Stroke();

?>