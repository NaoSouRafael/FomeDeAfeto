<?php $nome_padrao_relato = $_SESSION['usuario_nome'] ?? ''; ?>

<div style="margin-top: 12px;">
    <button type="button" onclick="abrirModalRelato()" style="background: transparent; border: 1.5px solid #d32f2f; color: #d32f2f; padding: 7px 16px; border-radius: 20px; font-size: 13px; font-weight: 700; cursor: pointer; transition: 0.2s;">
        🚨 Relatar um Problema ou Denúncia
    </button>
</div>

<!-- Modal Global de Relatar Problema -->
<div id="modalRelatoProblema" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.65); justify-content: center; align-items: center; z-index: 2000; padding: 16px;">
    <div style="background: var(--bg-card, #fff); padding: 28px; border-radius: 18px; width: 100%; max-width: 460px; position: relative; box-shadow: 0 10px 30px rgba(0,0,0,0.25); text-align: left;">
        <span onclick="fecharModalRelato()" style="position: absolute; top: 14px; right: 18px; cursor: pointer; font-size: 26px; color: #666; line-height: 1;">&times;</span>

        <h3 style="color: #d32f2f; font-size: 22px; font-weight: 800; margin-bottom: 6px;">🚨 Relatar Problema</h3>
        <p style="font-size: 13px; color: var(--text-muted, #666); margin-bottom: 18px;">
            Encontrou um erro no site, anúncio suspeito ou precisa de ajuda? Avise nossa equipe de administradores.
        </p>

        <form id="formRelatoProblema" onsubmit="enviarRelatoProblema(event)">
            <?php if (empty($_SESSION['usuario_id'])): ?>
                <div class="form-group" style="margin-bottom: 14px;">
                    <label for="relato-nome" style="display: block; font-weight: 700; font-size: 13px; margin-bottom: 5px;">Seu Nome ou E-mail (Opcional):</label>
                    <input type="text" id="relato-nome" name="nome_contato" placeholder="Para podermos retornar se necessário" style="width: 100%; padding: 10px; border-radius: 10px; border: 1px solid #ccc;">
                </div>
            <?php endif; ?>

            <div class="form-group" style="margin-bottom: 14px;">
                <label for="relato-tipo" style="display: block; font-weight: 700; font-size: 13px; margin-bottom: 5px;">Qual é o tipo do problema? *</label>
                <select id="relato-tipo" name="tipo_problema" required style="width: 100%; padding: 10px; border-radius: 10px; border: 1px solid #ccc;">
                    <option value="">Selecione...</option>
                    <option value="Bug / Erro técnico no site">🐞 Bug / Erro técnico no site</option>
                    <option value="Anúncio suspeito ou falso">⚠️ Anúncio suspeito ou falso</option>
                    <option value="Maus-tratos ou conteúdo impróprio">🚫 Maus-tratos ou conteúdo impróprio</option>
                    <option value="Problema no chat ou cadastro">💬 Problema no chat ou cadastro</option>
                    <option value="Sugestão / Outro">💡 Sugestão / Outro</option>
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 16px;">
                <label for="relato-desc" style="display: block; font-weight: 700; font-size: 13px; margin-bottom: 5px;">Descreva o que aconteceu *</label>
                <textarea id="relato-desc" name="descricao" rows="4" required placeholder="Explique os detalhes (ex: nome do animal, página onde ocorreu o erro...)" style="width: 100%; padding: 10px; border-radius: 10px; border: 1px solid #ccc;"></textarea>
            </div>

            <button type="submit" id="btnEnviarRelato" style="width: 100%; padding: 12px; background: #d32f2f; color: #fff; border: none; border-radius: 10px; font-weight: 800; font-size: 15px; cursor: pointer;">
                Enviar Relato aos Administradores
            </button>
        </form>
    </div>
</div>

<script>
    function abrirModalRelato() {
        document.getElementById('modalRelatoProblema').style.display = 'flex';
    }

    function fecharModalRelato() {
        document.getElementById('modalRelatoProblema').style.display = 'none';
    }

    async function enviarRelatoProblema(event) {
        event.preventDefault();
        const form = document.getElementById('formRelatoProblema');
        const btn  = document.getElementById('btnEnviarRelato');
        const formData = new FormData(form);
        formData.append('pagina_origem', window.location.pathname + window.location.search);

        btn.disabled = true;
        btn.textContent = 'Enviando...';

        try {
            const resp = await fetch('salvar_relato.php', { method: 'POST', body: formData });
            const dados = await resp.json();
            alert(dados.mensagem);
            if (dados.sucesso) {
                form.reset();
                fecharModalRelato();
            }
        } catch (e) {
            alert('Erro de conexão ao enviar o relato.');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Enviar Relato aos Administradores';
        }
    }
</script>