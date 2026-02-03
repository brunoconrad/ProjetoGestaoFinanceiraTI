function fornecedor_cadastro() {

	const validators = [
		{ id: 'inputNome', check: v => v.trim() !== '', msg: 'Preencha o campo de Nome' },
		{ id: 'inputCnpj', check: v => v.trim() !== '', msg: 'Preencha o campo da CPF/CNPJ' },
		{ id: 'inputEndereco', check: v => v.trim() !== '', msg: 'Preencha o campo de Endereço' },
		{ id: 'inputEmail', check: v => /\S+@\S+\.\S+/.test(v), msg: 'Preencha com um E-mail válido' },
		{ id: 'inputTelefone', check: v => v.trim() !== '', msg: 'Preencha o campo de Telefone' },
		{ id: 'inputSite', check: v => v.trim() !== '', msg: 'Preencha o campo de Site' },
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
