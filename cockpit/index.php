<?
$ames = date('m');
$aano = date('Y');
$adia = date('d');

$qntdia = "02";

$periodo[0] = "2003";
$periodo[1] = "2004";


if ($adia <= $qntdia) {
	$ames = date("m", mktime(0,0,0,date("m"),date("d")-$adia,date("Y")));
	$adia = date("t", mktime(0, 0, 0, $ames, 1, $aano));
}
?>
<script language=javascript>  
<!--  

function AtivaMenu(menu,x,y)  
{  
 	document.all(menu).style.pixelLeft = x;
	document.all(menu).style.pixelTop = y;
	document.all(menu).style.visibility = "visible";
}  

function Desativa(menu)  {
 	menu.style.visibility = "hidden";
}

function ativa(menu)  {
 	menu.style.visibility = "visible";
}

// -->  
</script> 
<table width="100%" border="0">
<tr>
	<td width="48%" align="center"><img src="fatanual.php?ano1=<?=$periodo[0]?>&ano2=<?=$periodo[1]?>" onclick="AtivaMenu('menubody1',event.clientX,event.clientY)" onmouseout="Desativa(menubody1);"></td>
	<td width="48%" align="center"><img src="despanual.php?ano1=<?=$periodo[0]?>&ano2=<?=$periodo[1]?>" onclick="AtivaMenu('menubody1',event.clientX,event.clientY)" onmouseout="Desativa(menubody1);"></td>
</tr>
<tr>
	<td width="48%" align="center" colspan="2"><img src="fatmensal.php?adia=<?=$adia;?>&ames=<?=$ames;?>&aano=<?=$aano;?>&ano1=<?=$periodo[0]?>&ano2=<?=$periodo[1]?>"></td>
</tr>
</table>
<br><br>
<SPAN id="menubody1" STYLE="position:absolute; visibility: hidden; background-color: #FFFFFF;" onmouseover="ativa(this)" onmouseout="Desativa(this);"> 
	<table border="1" cellpadding="3" cellspacing="0" bordercolor="#000000" width="120">
		<tr onmouseover="bgColor='#C1D2EE'" onmouseout="bgColor=''"><td><a class=menubody href="#">Filial </a></td></tr>
		<tr onmouseover="bgColor='#C1D2EE'" onmouseout="bgColor=''"><td><a class=menubody href="#">Canal </a></td></tr>
		<tr onmouseover="bgColor='#C1D2EE'" onmouseout="bgColor=''"><td><a class=menubody href="#">Grp. Produto </a></td></tr>
		<tr onmouseover="bgColor='#C1D2EE'" onmouseout="bgColor=''"><td><a class=menubody href="#">Estados </a></td></tr>
	</table>
</SPAN> 
<SPAN id="menubody2" STYLE="position:absolute; visibility: hidden; background-color: #FFFFFF;" onmouseover="ativa(this)" onmouseout="Desativa(this);"> 
	<table border="1" cellpadding="3" cellspacing="0" bordercolor="#000000" width="120">
		<tr onmouseover="bgColor='#C1D2EE'" onmouseout="bgColor=''"><td><a class=menubody href="#">Filial2 </a></td></tr>
		<tr onmouseover="bgColor='#C1D2EE'" onmouseout="bgColor=''"><td><a class=menubody href="#">Canal2 </a></td></tr>
		<tr onmouseover="bgColor='#C1D2EE'" onmouseout="bgColor=''"><td><a class=menubody href="#">Grp. Produto2 </a></td></tr>
		<tr onmouseover="bgColor='#C1D2EE'" onmouseout="bgColor=''"><td><a class=menubody href="#">Estados2 </a></td></tr>
	</table>
</SPAN>

<style type="text/css">  
<!--  
A.menubody { text-decoration: none; color: black; size = 8px; font-family: Verdana;	font-size: 8pt; }  
-->  
</style> 