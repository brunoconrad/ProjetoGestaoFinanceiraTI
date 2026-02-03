function fMasc(objeto, mascara) {
  obj = objeto
  masc = mascara
  setTimeout("aplicarMascara()", 1)
}

	function aplicarMascara() {
		obj.value = masc(obj.value)
	}

  function mCPF(cpf) {
  		cpf = cpf.replace(/\D/g, "")
  		cpf = cpf.replace(/(\d{3})(\d)/, "$1.$2")
  		cpf = cpf.replace(/(\d{3})(\d)/, "$1.$2")
  		cpf = cpf.replace(/(\d{3})(\d{1,2})$/, "$1-$2")
  		return cpf
  	}
function mCNPJ(cnpj) {
		cnpj = cnpj.replace(/\D/g, "")
		cnpj = cnpj.replace(/^(\d{2})(\d)/, "$1.$2")
		cnpj = cnpj.replace(/^(\d{2})\.(\d{3})(\d)/, "$1.$2.$3")
		cnpj = cnpj.replace(/\.(\d{3})(\d)/, ".$1/$2")
		cnpj = cnpj.replace(/(\d{4})(\d)/, "$1-$2")
		return cnpj
	}

  function mTel(tel) {
    tel = tel.replace(/\D/g, "")
    tel = tel.replace(/^(\d)/, "($1")
    tel = tel.replace(/(.{3})(\d)/, "$1)$2")

    const actions = {
      9: s => s.replace(/(.{1})$/, "-$1"),
      10: s => s.replace(/(.{2})$/, "-$1"),
      11: s => s.replace(/(.{3})$/, "-$1"),
      12: s => s.replace(/(.{4})$/, "-$1"),
    };
    const fn = actions[tel.length] || (tel.length > 12 ? actions[12] : null);
    if (fn) tel = fn(tel);
    return tel;
  }
