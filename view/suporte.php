<?php
$base = '../';
$active = 'suporte';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Ajuda e suporte do WrathSMP: como entrar, IPs, versões e contato com a equipe.">
    <meta name="theme-color" content="#0E0F0F">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="pt_BR">
    <meta property="og:title" content="WrathSMP - Suporte">
    <meta property="og:description" content="Ajuda e suporte do WrathSMP: como entrar, IPs, versões e contato com a equipe.">
    <meta property="og:image" content="../assets/img/background.webp">
    <meta name="twitter:card" content="summary_large_image">
    <title>WrathSMP - Suporte</title>
    <link rel="icon" href="../assets/img/wrathsmp_icon.webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <script src="../js/script.js" defer></script>
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>

    <main id="content">
        <article id="changelog">
        <nav class="wiki-breadcrumb" aria-label="Trilha de navegação">
            <a href="../index.php">Início</a> <span aria-hidden="true">›</span>
            <span aria-current="page">Suporte</span>
        </nav>

        <h1>🛠️ Suporte</h1>
        <p>Não conseguiu entrar ou tem dúvidas sobre o servidor? Confira as respostas abaixo antes de chamar a equipe.</p>

        <h2 id="problemas-comuns">Problemas comuns</h2>
        <ul>
            <li><strong>Não conecta:</strong> confira se copiou o IP correto para a sua edição (Java ou Bedrock) e se a porta foi informada quando necessário.</li>
            <li><strong>Versão incompatível:</strong> use as versões listadas na <a href="../index.php#versoes">página inicial</a>.</li>
            <li><strong>Resourcepack não carrega:</strong> aguarde o download terminar e aceite o pacote quando o servidor perguntar.</li>
            <li><strong>VIP não apareceu:</strong> a ativação acontece após a confirmação do pagamento; se demorar, entre em contato com o pedido e o nick.</li>
        </ul>

        <h2 id="duvidas">Dúvidas frequentes</h2>
        <details>
            <summary>Preciso instalar mods?</summary>
            <p>Não. O servidor usa plugins e resourcepacks gerenciados por ele.</p>
        </details>
        <details>
            <summary>Onde vejo as regras e comandos?</summary>
            <p>Na <a href="wiki.php">Wiki</a>, há um guia com progressão, comandos e utilidades do servidor.</p>
        </details>
        <details>
            <summary>Como acompanho as mudanças?</summary>
            <p>Acesse <a href="changelog.php">Atualizações</a> para ver o histórico de correções e novidades.</p>
        </details>

        <h2 id="contato">Contato</h2>
        <p>Para ajuda presencial, use o Discord ou o e-mail abaixo. Ao escrever, informe seu nick, a edição do Minecraft e uma descrição do problema.</p>
        <p><a href="https://discord.gg/4fkjS7FFP8">Discord</a> &middot;
        <a href="mailto:SEU_EMAIL@EXEMPLO.COM">Contato</a></p>

        <p><a href="wiki.php">Ver a Wiki</a> &middot; <a href="../index.php">Voltar à página inicial</a></p>
        </article>
    </main>

<?php require __DIR__ . '/footer.php'; ?>

</body>
</html>
