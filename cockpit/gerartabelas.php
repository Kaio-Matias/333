DELETE FROM vendas where mes = '02' and ano = '2004';
INSERT INTO vendas
	SELECT
		substring(datafatura,5,2) mes,
		substring(datafatura,1,4) ano,
		datafatura,
		codfilial,
		codgrpcliente,
		uf,
		codgrpproduto,
		codproduto,
		sum(quantidade),
		sum(valorbruto),
		sum(valordesconto),
		sum(valoradicional),
		sum(valoricms),
		sum(valoricmssub),
		sum(valorpis),
		sum(valorcofins),
		sum(valoripi),
		sum(custoproduto*quantidade),
		client 
		FROM gvendas.vendas
		WHERE datafatura like '200402%'
		GROUP BY codfilial, codgrpcliente, codproduto, uf, datafatura;

DELETE FROM metas where mes = '02' and ano = '2004';
INSERT INTO metas
	SELECT
		mes,
		ano,
		codfilial,
		codgrpcliente,
		codproduto,
		sum(quantidade),
		avg(precomedio)
		FROM gvendas.metavendedor where ano = '2004' and mes = '02' GROUP BY mes, ano, codfilial, codgrpcliente, codproduto;
