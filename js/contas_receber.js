function cadastro_contas_receber() {
	const validators = [
		{ id: 'inputCliente', check: v => v.trim() !== '', msg: 'Preencha o campo de Cliente' },
		{ id: 'inputDespesa', check: v => v.trim() !== '', msg: 'Preencha o campo da Despesa' },
		{ id: 'inputValor', check: v => v.trim() !== '' && !isNaN(parseFloat(v)), msg: 'Preencha o Valor válido' },
		{ id: 'inputData', check: v => v.trim() !== '', msg: 'Preencha a data' },
	];

	for (const v of validators) {
		const el = document.getElementById(v.id);
		const val = el ? el.value : '';
		const ok = (typeof v.check === 'function') ? v.check(val) : true;
		if (!ok) {
			alert(v.msg);
			if (el && typeof el.focus === 'function') el.focus();
			return false;
		}
	}

	return true;
}
