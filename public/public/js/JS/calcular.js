document.addEventListener("DOMContentLoaded", () => {
    
    // 1. DATA DE EMISSÃO (Sempre Hoje - Corrigido para Fuso Local)
    const inputEmissao = document.getElementById('Data_Emissao');
    if (inputEmissao) {
        const agora = new Date();
        // O segredo está aqui: ajustamos os minutos de diferença do fuso
        const offset = agora.getTimezoneOffset() * 60000;
        const dataLocal = new Date(agora.getTime() - offset);
        const hojeFormatado = dataLocal.toISOString().split('T')[0];
        
        inputEmissao.value = hojeFormatado;
    }

    // 2. CÁLCULO DE 5 ANOS
    const inputUltima = document.getElementById('Ultima_Revisao');
    const inputProxima = document.getElementById('Proxima_Revisao');

    if (inputUltima && inputProxima) {
        inputUltima.addEventListener('input', function() {
            if (this.value) {
                const partes = this.value.split('-'); 
                const novoAno = parseInt(partes[0]) + 5;
                inputProxima.value = `${novoAno}-${partes[1]}-${partes[2]}`;
            }
        });
    }

    // 3. VALIDAÇÃO DO CÓDIGO
    const campoCodigo = document.getElementById("codigo");
    if (campoCodigo) {
        const feedback = document.createElement("span");
        feedback.style.cssText = "display:block; font-size:0.78rem; margin-top:4px; font-weight:500;";
        campoCodigo.parentNode.appendChild(feedback);

        campoCodigo.addEventListener("input", function() {
            this.value = this.value.toUpperCase();
            const regex = /^[A-Z]{2}\s?\d{3}$/;
            if (this.value.trim() === "") {
                this.style.borderColor = "";
                feedback.textContent = "";
            } else if (regex.test(this.value)) {
                this.style.borderColor = "#22c55e";
                feedback.style.color = "#22c55e";
                feedback.textContent = "✔ Código válido";
            } else {
                this.style.borderColor = "#ef4444";
                feedback.style.color = "#ef4444";
                feedback.textContent = "✖ Use 2 letras e 3 números (Ex: AL 001)";
            }
        });
    }
});

// --- FUNÇÕES GLOBAIS (FORA DO DOM PARA OS BOTÕES ACHAREM) ---

window.limparFormulario = function() {
    document.querySelectorAll("input, select, textarea").forEach(el => {
        // Não apaga a data de hoje ao limpar
        if (el.id !== 'Data_Emissao') {
            el.value = "";
            el.style.borderColor = "";
        }
    });
};

window.salvarPOP = function() {
    const cod = document.getElementById('codigo');
    if (!cod || cod.value.length < 5) {
        alert("Verifique o código antes de salvar!");
        return;
    }
    alert("POP salvo com sucesso!");
};