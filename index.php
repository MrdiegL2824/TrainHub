<?php
require_once 'config.php';
if (usuarioLogado()) { redirecionar('inicio.php'); }
$mensagens = [
    'credenciais_invalidas' => 'E-mail, nome de usuário ou senha inválidos.',
    'campos_vazios' => 'Informe e-mail ou nome de usuário e senha.',
    'solicitacao' => 'A solicitação expirou. Tente novamente.',
    'erro_interno' => 'Não foi possível concluir o login agora.',
    'suporte_campos' => 'Escreva uma mensagem para solicitar suporte.',
    'muitas_tentativas' => 'Muitas tentativas de acesso. Aguarde 15 minutos e tente novamente.',
];
$mensagensSucesso = [
    'enviado' => 'Pedido de suporte enviado ao administrador.',
    'redefinida' => 'Senha redefinida. Você já pode entrar com a nova senha.',
];
$erro = $mensagens[$_GET['erro'] ?? ''] ?? '';
$sucesso = $mensagensSucesso[$_GET['suporte'] ?? $_GET['senha'] ?? ''] ?? '';
$bloqueado = !empty($_SESSION['usuario_bloqueado_id']);
?><!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrainHub - Login</title>
    <style>
        :root { font-family: Arial, Helvetica, sans-serif; color: #f4f5f8; --azul:#3159b2; --azul-claro:#5577dc; --painel:#202838; --texto-suave:#b5bdcb; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; background: #293346; overflow: auto; }
        .tela-login { position: relative; min-height: 100vh; display: grid; grid-template-columns: 1fr 1fr; background: #202838; }
        .painel-acesso { position: relative; z-index: 1; display:flex; flex-direction:column; justify-content:center; width:100%; min-height:100vh; padding: clamp(34px, 6vw, 84px) clamp(32px, 11.2vw, 145px); background:#202838; }
        .marca { position: absolute; top: 22px; left: clamp(30px, 5vw, 72px); width: 68px; height: 52px; object-fit: contain; object-position: left center; }
        .titulo-login { margin:0 0 12px; font-size:clamp(32px,3.8vw,49px); letter-spacing:-1.1px; white-space:nowrap; }
        .subtitulo-login { margin:0 0 42px; color:var(--texto-suave); line-height:1.6; }
        .cartao-login { width:min(440px,100%); }
        .rotulo-campo { display:block; margin:0 0 8px; color:#d5dbea; font-size:13px; }
        .campo { display: block; width: 100%; height: 54px; margin: 0 0 24px; padding: 8px 15px; border: 1px solid transparent; border-image:linear-gradient(105deg,#3159b2,#6889e7,#b38a45) 1; border-radius: 10px; outline: none; background: #1e2430; color: #f4f5f8; font-size: 16px; }
        .campo::placeholder { color: #9da8bc; opacity: 1; }
        .campo:focus { border-color:var(--azul-claro); box-shadow: 0 0 0 3px rgba(85,119,220,.18); }
        .esqueci { display: block; margin: -9px 0 20px; color: #b9c9ff; font-size: 13px; text-align:right; text-decoration: none; }
        .esqueci:hover { text-decoration: underline; }
        .botao-entrar { width: 100%; height: 50px; border: 0; border-radius: 10px; background: var(--azul); color: #fff; font-size: 17px; font-weight: 700; line-height: 1; cursor: pointer; transition:background .18s,transform .18s; }
        .botao-entrar:hover { background: #436bc7; transform:translateY(-1px); }
        .lembrar { display: flex; align-items: center; gap: 8px; margin: -4px 0 14px; color: var(--texto-suave); font-size: 13px; cursor: pointer; }
        .lembrar input { width: 15px; height: 15px; margin: 0; accent-color: var(--azul-claro); }
        .cadastro-restrito { display: block; margin-top: 18px; color: var(--texto-suave); font-size: 13px; }
        .painel-educacional { position:relative; min-height:100vh; overflow:hidden; display:grid; place-items:center; padding:50px; background:radial-gradient(ellipse at 70% 30%,rgba(85,119,220,.32),transparent 48%),linear-gradient(145deg,#273143,#151d2b); }
        .painel-educacional:before,.painel-educacional:after { content:'';position:absolute;border:1px solid rgba(181,195,226,.12);border-radius:50%;width:min(52vw,650px);aspect-ratio:1; }
        .painel-educacional:after { width:min(40vw,490px); }
        .ilustracao-estudo { position:relative;z-index:1;width:min(550px,100%);aspect-ratio:1.15;display:grid;place-items:center; }
        .simbolo-centro { width:190px;height:190px;display:grid;place-items:center;border:1px solid rgba(181,195,226,.28);border-radius:38px;background:linear-gradient(145deg,rgba(60,73,97,.94),rgba(32,40,56,.96));box-shadow:0 25px 80px rgba(0,0,0,.28);font-size:92px;transform:rotate(-5deg); }
        .bolha-estudo { position:absolute;display:grid;place-items:center;border:1px solid rgba(181,195,226,.2);border-radius:16px;background:rgba(32,40,56,.94);box-shadow:0 16px 38px rgba(0,0,0,.22);color:#e5eaf5; }
        .bolha-estudo span { display:block;color:#b5bdcb;font-size:12px;margin-top:5px; }
        .bolha-aula { top:13%;left:8%;padding:15px 19px;font-size:30px;transform:rotate(-8deg); }
        .bolha-progresso { top:18%;right:6%;padding:15px 17px;font-size:25px;transform:rotate(7deg); }
        .bolha-livro { bottom:15%;left:7%;padding:15px 20px;font-size:29px;transform:rotate(6deg); }
        .bolha-certificado { bottom:12%;right:7%;padding:15px 19px;font-size:31px;transform:rotate(-7deg); }
        .decoracao-ponto { position:absolute;width:8px;height:8px;border-radius:50%;background:#6f8fe8;box-shadow:0 0 20px #6f8fe8; }
        .ponto-um{top:23%;left:32%}.ponto-dois{right:30%;top:38%;width:5px;height:5px}.ponto-tres{left:38%;bottom:25%;width:5px;height:5px}
        .painel-legenda { position:absolute;bottom:38px;left:35px;right:35px;text-align:center;color:#c5cfe1;font-size:14px;letter-spacing:.2px; }
        .aviso-erro { margin: 0 0 12px; padding: 7px 9px; border-radius: 8px; background: rgba(180, 20, 20, .82); color: #fff; font-size: 11px; font-weight: 700; }
        .aviso-sucesso { margin: 0 0 12px; padding: 7px 9px; border-radius: 8px; background: rgba(24, 126, 79, .88); color: #fff; font-size: 11px; font-weight: 700; }
        .modal-fundo { position: fixed; inset: 0; z-index: 5; display: grid; place-items: center; padding: 20px; background: rgba(0, 0, 0, .62); }
        .modal { width: min(430px, 100%); padding: 26px; border: 1px solid #31558b; border-radius: 16px; background: #101a2b; box-shadow: 0 12px 40px rgba(0, 0, 0, .45); }
        .modal h2 { margin: 0 0 10px; font-size: 22px; }
        .modal p { margin: 0 0 18px; color: #c7d2e7; line-height: 1.5; }
        .modal textarea { display: block; width: 100%; min-height: 110px; margin-bottom: 14px; padding: 11px; border: 0; border-radius: 10px; resize: vertical; }
        .modal button { width: 100%; padding: 11px; border: 0; border-radius: 9px; background: #3159b2; color: #fff; font-weight: 700; cursor: pointer; }
        .modal-suporte { display: none; }
        .modal-suporte.ativo { display: block; }
        .modal-fechar { display: block; margin-top: 13px; color: #9db2d8; text-align: center; font-size: 13px; text-decoration: none; }
        @media (max-width: 900px) { .tela-login{grid-template-columns:1fr}.painel-acesso{min-height:100vh;padding:105px 28px 45px}.painel-educacional{display:none}.marca{top:22px;left:28px}.cartao-login{margin:auto}.titulo-login{white-space:normal} }
    </style>
</head>
<body>
    <main class="tela-login">
        <section class="painel-acesso">
        <img class="marca" src="assets/logo.png" alt="TrainHub">
        <div class="cartao-login" aria-label="Formulário de login">
            <h1 class="titulo-login">Faça seu login<span style="color:#6f8fe8">.</span></h1>
            <p class="subtitulo-login">Entre para continuar seus treinamentos.</p>
            <?php if ($erro !== ''): ?><p class="aviso-erro"><?php echo esc($erro); ?></p><?php endif; ?>
            <?php if ($sucesso !== ''): ?><p class="aviso-sucesso"><?php echo esc($sucesso); ?></p><?php endif; ?>
            <form action="api/auth.php" method="POST">
                <?php echo csrfInput(); ?>
                <label class="rotulo-campo" for="email">E-mail ou usuário</label>
                <input class="campo" type="text" id="email" name="email" placeholder="E-mail ou nome de usuário" aria-label="E-mail ou nome de usuário" required>
                <label class="rotulo-campo" for="senha">Senha</label>
                <input class="campo" type="password" id="senha" name="senha" placeholder="Senha" aria-label="Senha" required>
                <label class="lembrar"><input type="checkbox" name="lembrar" value="1"> Lembrar de mim neste dispositivo</label>
                <a class="esqueci" href="recuperar-senha.php">Esqueci minha senha</a>
                <button class="botao-entrar" type="submit">ENTRAR</button>
            </form>
            <span class="cadastro-restrito">O cadastro é realizado somente pelo administrador.</span>
        </div>
        </section>
        <aside class="painel-educacional" aria-label="Elementos de aprendizagem TrainHub"><div class="ilustracao-estudo"><div class="simbolo-centro" aria-hidden="true">🎓</div><div class="bolha-estudo bolha-aula" aria-hidden="true">▤<span>Aulas</span></div><div class="bolha-estudo bolha-progresso" aria-hidden="true">◔<span>Progresso</span></div><div class="bolha-estudo bolha-livro" aria-hidden="true">▣<span>Materiais</span></div><div class="bolha-estudo bolha-certificado" aria-hidden="true">✦<span>Certificados</span></div><i class="decoracao-ponto ponto-um"></i><i class="decoracao-ponto ponto-dois"></i><i class="decoracao-ponto ponto-tres"></i></div><p class="painel-legenda">Aprenda no seu ritmo. Avance a cada aula.</p></aside>
        <?php if ($bloqueado): ?><div class="modal-fundo"><section class="modal" role="dialog" aria-modal="true" aria-labelledby="titulo-bloqueio"><div id="aviso-bloqueio"><h2 id="titulo-bloqueio">Acesso bloqueado</h2><p>Seu acesso ao TrainHub está bloqueado no momento. Se acredita que isso aconteceu por engano, solicite suporte à equipe.</p><button id="abrir-suporte" type="button">Solicitar suporte</button></div><div class="modal-suporte" id="formulario-suporte"><h2>Pedido de suporte</h2><p>Explique o que aconteceu para que o administrador possa analisar seu acesso.</p><form action="api/suporte.php" method="POST"><?php echo csrfInput(); ?><textarea name="mensagem" required maxlength="2000" placeholder="Escreva sua mensagem para o administrador..."></textarea><button type="submit">Enviar solicitação</button></form></div><a class="modal-fechar" href="logout.php">Voltar para o login</a></section></div><script>document.getElementById('abrir-suporte').addEventListener('click',function(){document.getElementById('aviso-bloqueio').hidden=true;document.getElementById('formulario-suporte').classList.add('ativo');document.querySelector('#formulario-suporte textarea').focus();});</script><?php endif; ?>
    </main>
</body>
</html>
