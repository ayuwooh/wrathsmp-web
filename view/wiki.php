<?php
$base = '../';
$active = 'wiki';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Guia do WrathSMP em linguagem simples: jornada, raças, habilidades, Codex, bases, combate e comandos.">
    <meta name="theme-color" content="#0E0F0F">
    <!-- Prévia do link em Discord e redes sociais -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="pt_BR">
    <meta property="og:title" content="WrathSMP - Wiki">
    <meta property="og:description" content="Guia do WrathSMP em linguagem simples: jornada, raças, habilidades, Codex, bases, combate e comandos.">
    <meta property="og:image" content="../assets/img/background.webp">
    <meta name="twitter:card" content="summary_large_image">
    <title>WrathSMP - Wiki</title>
    <link rel="icon" href="../assets/img/wrathsmp_icon.webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <script src="../js/script.js" defer></script>
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>

    <div class="reading-progress" aria-hidden="true"></div>

    <main id="content" class="wiki-layout">
    <aside class="wiki-sidebar">
<button type="button" class="sidebar-toggle" aria-expanded="true" aria-controls="wiki-index">Índice <span aria-hidden="true">▾</span></button>
<nav id="wiki-index" aria-label="Índice do guia">
<p class="side-title">Índice</p>
<ul class="side-list">
<li class="side-group"><a href="#progressao">📈 Progressão</a><ul>
<li><a href="#jornada-de-niveis-1-60">Jornada de níveis: 1 → 60</a></li>
<li><a href="#racas-e-origens">Raças e origens 🧬</a></li>
<li><a href="#habilidades-e-profissoes">Habilidades e profissões ⚔️</a></li>
<li><a href="#codex-o-compendio-de-descobertas">Codex: o compêndio de descobertas 📖</a></li>
<li><a href="#conquistas-xp-por-avancar">Conquistas: XP por avançar 🏆</a></li>
</ul></li>
<li class="side-group"><a href="#base-e-itens">🏡 Itens</a><ul>
<li><a href="#protecao-de-bases">Proteção de bases 🏠</a></li>
<li><a href="#mochilas">Mochilas 🎒</a></li>
<li><a href="#pedras-de-teleporte">Pedras de teleporte 🪨</a></li>
<li><a href="#pedra-do-regresso">Pedra do Regresso 🏡</a></li>
<li><a href="#missoes-e-contratos">Missões e contratos 📜</a></li>
<li><a href="#economia-e-comercio">Economia e comércio 💎</a></li>
<li><a href="#npcs-do-spawn">NPCs do Spawn 🧑‍🤝‍🧑</a></li>
<li><a href="#bussola-de-explorador">Bússola de Explorador 🧭</a></li>
</ul></li>
<li><a href="#tumulos">⚰️ Túmulos</a></li>
<li><a href="#combate-e-pvp">⚔️ Combate e PvP</a></li>
<li class="side-group"><a href="#o-mundo">🌍 O mundo</a><ul>
<li><a href="#terreno-e-exploracao">Terreno e exploração</a></li>
<li><a href="#datapacks-de-aventura-e-construcao">Datapacks de aventura e construção</a></li>
<li><a href="#dimensoes">Dimensões</a></li>
<li><a href="#mapa-e-conexao">Mapa e conexão</a></li>
<li><a href="#tesouros-e-recompensas-do-mundo">Tesouros e recompensas do mundo</a></li>
</ul></li>
<li class="side-group"><a href="#qualidade-de-vida">✨ Qualidade de vida</a><ul>
<li><a href="#agricultura">🌱 Agricultura</a></li>
<li><a href="#equipamentos-e-encantamentos">🛠️ Equipamentos e encantamentos</a></li>
<li><a href="#reciclagem">♻️ Reciclagem</a></li>
<li><a href="#blocos-e-utilidades">🔥 Blocos e utilidades</a></li>
</ul></li>
<li><a href="#chat-guildas-e-interface">💬 Chat, guildas e interface</a></li>
<li><a href="#comandos-essenciais">🧾 Comandos essenciais</a></li>
<li><a href="#ver-tambem">🔎 Ver também</a></li>
<li><a href="changelog.php">🧾 Atualizações</a></li>
</ul></nav></aside>

        <article id="wiki">
<nav class="wiki-breadcrumb" aria-label="Trilha de navegação">
    <a href="../index.php">Início</a> <span aria-hidden="true">›</span>
    <span aria-current="page">Wiki</span> <span aria-hidden="true">›</span>
    <span>Guia do Jogador</span>
</nav>

<header class="wiki-header">
    <h1 id="guia-do-jogador">Guia do Jogador</h1>
    <p class="wiki-subtitle">Guia em linguagem simples do WrathSMP, do primeiro login às grandes descobertas.</p>
    <p class="wiki-meta">Última atualização: <time datetime="2026-11-03">3 de novembro de 2026</time> · 12 seções · leitura aproximada de 15 min</p>
</header>

<p class="wiki-lead">Bem-vindo ao WrathSMP! Aqui você sobrevive, constrói e evolui no seu ritmo. Em vez de um único nível, a aventura é acompanhada por quatro sistemas: o <strong>Nível de Jornada</strong> (1 a 60), as <strong>raças</strong>, as <strong>habilidades e profissões</strong> e o <strong>Codex</strong>, um diário das suas descobertas. Não precisa conhecer plugins para começar: basta entrar e jogar. Este guia explica tudo com palavras do dia a dia e exemplos práticos.</p>

<blockquote><p><strong>Java ou Bedrock?</strong> As duas edições funcionam aqui. Alguns itens especiais usam modelos e efeitos visuais enviados pelo servidor, então a aparência pode mudar um pouco de uma plataforma para outra. As receitas extras aparecem no livro de receitas e nos avanços do jogo.</p></blockquote>

<details class="wiki-glossary">
    <summary>Termos que aparecem muito (clique para abrir)</summary>
    <p><strong>XP</strong> é a experiência que faz você subir de nível. <strong>Mob</strong> é qualquer criatura do jogo, amiga ou hostil. <strong>Spawn</strong> é o ponto onde você começa e onde ficam os NPCs. <strong>Chunk</strong> é uma "fatia" do mapa usada para proteger bases. <strong>Nametag</strong> é o nome que aparece sobre a cabeça dos jogadores e criaturas.</p>
</details>

<h2 id="progressao">📈 Progressão</h2>
<p class="section-lead">Quatro sistemas andam juntos (jornada, raça, habilidades e Codex), e cada um tem seu próprio contador. A ordem abaixo segue o caminho que você encontra ao começar a jogar.</p>
<h3 id="jornada-de-niveis-1-60">Jornada de níveis: 1 → 60</h3>
<p>Ao abrir o jogo, você vê a barra verde de experiência acima dos itens. Esse é o nível do Minecraft, usado para encantamentos. O <strong>Nível de Jornada</strong> é outro contador, separado. Ele mostra o quanto você já participou do WrathSMP e vai do <strong>nível 1 ao 60</strong>. Subir um não mexe no outro.</p>
<p><strong>Por que a jornada existe?</strong> Para a diversão durar mais do que o primeiro dia. Algumas metas só liberam lugares novos, como o <strong>Nether (nível 10)</strong> e o <strong>End (nível 20)</strong>. No futuro, outras dimensões podem entrar nessa lista. Assim, os itens poderosos são conquistados aos poucos, em vez de entregues logo de cara.</p>
<p><strong>Como ganhar XP de jornada:</strong> praticamente tudo o que você fizer no servidor conta:</p>
<ul><li><strong>Tempo de jogo</strong>: XP a cada 5 minutos;</li><li><strong>Caçada</strong>: quanto mais forte o mob, maior a recompensa;</li><li><strong>Coleta</strong>: minerar, cortar árvores, colher plantações, pescar e até colocar blocos;</li><li><strong>Avanços e descobertas do Codex</strong>: cada um rende XP de jornada.</li></ul>
<blockquote><p>💡 <strong>Não confunda os contadores:</strong> a barra verde do Minecraft, os níveis de habilidade (até 100) e a jornada (até 60) são três barras diferentes. O que você ganha no Codex e nos avanços vai para a <strong>jornada</strong>.</p></blockquote>
<p><strong>O que você ganha subindo de nível</strong> (XP vanilla em pontos, além de recursos úteis para encantar, trocar ou manter seu território):</p>
<table>
<thead><tr>
<th scope="col">Nível</th>
<th scope="col">O que você recebe</th>
</tr></thead>
<tbody>
<tr>
<th scope="row">5</th>
<td>4× Diamante + 5× Lingote de Ferro + 50 XP (materiais para a primeira <strong>Célula de Energia</strong>)</td>
</tr>
<tr>
<th scope="row">10</th>
<td>150 XP + 8× Esmeralda + 2× Livro + acesso ao <strong>Nether</strong></td>
</tr>
<tr>
<th scope="row">15</th>
<td>250 XP + 12× Esmeralda + 4× Obsidiana</td>
</tr>
<tr>
<th scope="row">20</th>
<td>400 XP + 1× Bloco de Esmeralda + acesso ao <strong>End</strong></td>
</tr>
<tr>
<th scope="row">25</th>
<td>750 XP + 1× Bloco de Esmeralda + 16× Esmeralda</td>
</tr>
<tr>
<th scope="row">30</th>
<td>1000 XP + 2× Blocos de Esmeralda + 2× Diamante</td>
</tr>
<tr>
<th scope="row">35</th>
<td>1400 XP + 2× Blocos de Esmeralda + 1× Bloco de Diamante</td>
</tr>
<tr>
<th scope="row">40</th>
<td>2000 XP + 3× Blocos de Esmeralda + 1× Bloco de Diamante</td>
</tr>
<tr>
<th scope="row">45</th>
<td>2800 XP + 4× Blocos de Esmeralda + 1× Bloco de Diamante</td>
</tr>
<tr>
<th scope="row">50</th>
<td>4000 XP + 5× Blocos de Esmeralda + 2× Blocos de Diamante + título de Veterano</td>
</tr>
<tr>
<th scope="row">55</th>
<td>5500 XP + 6× Blocos de Esmeralda + 2× Blocos de Diamante + 1× Casca de Shulker</td>
</tr>
<tr>
<th scope="row">60</th>
<td>8000 XP + 8× Blocos de Esmeralda + 3× Blocos de Diamante + 1× Sucata de Netherita + 1× Totem da Imortalidade, nível máximo, com celebração global 🎉</td>
</tr>
</tbody></table>
<ul><li><strong>Em todos os níveis:</strong> sua vida e sua fome voltam ao máximo e um aviso aparece na tela. É como parar para descansar no meio da aventura.</li></ul>
<h3 id="racas-e-origens">Raças e origens 🧬</h3>
<p>Assim como em <em>Dungeons &amp; Dragons</em>, <em>World of Warcraft</em> ou <em>O Senhor dos Anéis</em>, o WrathSMP tem raças de um universo de fantasia. Elas dão um "sabor" diferente ao jogo, porque cada uma tem vantagens próprias para certos jeitos de jogar.</p>
<p><strong>Para você ter uma ideia:</strong></p>
<ul><li><strong>Anão:</strong> minerador nato. Minera mais rápido, enxerga melhor no escuro depois de tanto tempo em cavernas e é mais baixo que os outros jogadores.</li><li><strong>Sereiano:</strong> ligado ao mar. Respira embaixo d'água sem precisar subir, nada mais rápido e vê melhor debaixo d'água, ideal para quem quer construir bases submersas.</li></ul>
<p>Na primeira entrada você escolhe sua raça. Depois, pode trocar quando quiser no NPC <strong>Mudar de Raça</strong>, no Spawn. São 12 opções: <strong>Anão, Elfo, Goblin, Halfling, Humano, Sereiano, Orc, Tiefling, Troll, Morto-Vivo, Vampiro e Lobisomem</strong>. Leia a descrição de cada uma no menu antes de decidir: não existe escolha errada, só estilos diferentes. Sua raça aparece na linha abaixo do seu nome, junto com a vida.</p>
<h3 id="habilidades-e-profissoes">Habilidades e profissões ⚔️</h3>
<p>Minerar, cortar madeira, pescar, usar espada, arco ou machado: tudo isso aumenta sua <strong>proficiência</strong> naquela área. É como treinar: quanto mais você pratica, melhor você fica.</p>
<p>Cada habilidade tem <strong>seu próprio nível, de 1 a 100</strong>, e metas ao longo do caminho desbloqueiam habilidades extras. O progresso vem apenas jogando, sem atalhos.</p>
<p>Cada jogador tem um jeito de jogar e uma atividade preferida. Quem escolhe um <strong>foco</strong> é recompensado por isso: recebe <strong>o dobro de recompensas</strong>, evolui <strong>mais rápido</strong> na profissão e causa <strong>mais dano</strong> no combate.</p>
<blockquote><p>🎯 <strong>Dica:</strong> em vez de tentar fazer tudo ao mesmo tempo, escolha o que você mais gosta e foque nisso. O resto vem naturalmente.</p></blockquote>
<p>Para acompanhar cada habilidade, use <strong><code>/fishing</code></strong>, <strong><code>/mining</code></strong>, <strong><code>/swords</code></strong> e assim por diante. O placar também mostra seu poder total em habilidades.</p>
<h3 id="codex-o-compendio-de-descobertas">Codex: o compêndio de descobertas 📖</h3>
<p>Pense no Codex como um <strong>diário de viagem</strong>: ele guarda o que você descobre no servidor. Abra com <strong><code>/codex</code></strong>. Entrar pela primeira vez em um bioma ou numa estrutura, derrotar uma criatura especial ou encontrar um item raro desbloqueia uma anotação permanente com informações e história sobre aquela descoberta.</p>
<p>Cada anotação rende <strong>XP de jornada</strong> e funciona como uma conquista extra, além dos avanços do Minecraft. Quando algo novo aparece, você vê o aviso <strong>“CÓDICE ATUALIZADO”</strong>. As categorias abaixo reúnem informações úteis, e novas podem ser adicionadas com o tempo.</p>
<table>
<thead><tr>
<th scope="col">Categoria</th>
<th scope="col">O que reúne</th>
<th scope="col">Por descoberta</th>
<th scope="col">Ao completar</th>
</tr></thead>
<tbody>
<tr>
<th scope="row">🟣 Monstros</th>
<td>33 inimigos hostis</td>
<td>+100 XP</td>
<td>+5000 XP</td>
</tr>
<tr>
<th scope="row">🟢 Vida Selvagem</th>
<td>37 animais e criaturas</td>
<td>+100 XP</td>
<td>+4000 XP</td>
</tr>
<tr>
<th scope="row">🔴 Lendas &amp; Monstruosidades</th>
<td>9 bosses e criaturas lendárias</td>
<td>+1000 XP</td>
<td>+15000 XP + <strong>Totem</strong></td>
</tr>
<tr>
<th scope="row">🌿 Biomas</th>
<td>48 paisagens do Overworld</td>
<td>+5 XP</td>
<td>+1000 XP</td>
</tr>
<tr>
<th scope="row">🌌 Biomas Exóticos</th>
<td>19 terras raras, Nether, End e Vazio</td>
<td>+10 XP</td>
<td>+800 XP</td>
</tr>
<tr>
<th scope="row">💎 Relíquias</th>
<td>24 itens difíceis de obter</td>
<td>+80 XP</td>
<td>+1500 XP</td>
</tr>
<tr>
<th scope="row">🐺 Domesticação</th>
<td>11 animais domáveis e montarias</td>
<td>+100 XP</td>
<td>+1000 XP</td>
</tr>
<tr>
<th scope="row">🎵 Música</th>
<td>19 discos</td>
<td>+50 XP</td>
<td>+1000 XP</td>
</tr>
<tr>
<th scope="row">🏺 Arqueologia</th>
<td>42 fragmentos e moldes</td>
<td>+30 XP</td>
<td>+1200 XP</td>
</tr>
<tr>
<th scope="row">🧪 Alquimia</th>
<td>20 efeitos e poções especiais</td>
<td>+40 XP</td>
<td>+1000 XP</td>
</tr>
<tr>
<th scope="row">⚔️ Mestres mcMMO</th>
<td>17 habilidades no nível 100</td>
<td>+150 XP</td>
<td>+2000 XP</td>
</tr>
<tr>
<th scope="row">⏳ Tempo de Casa</th>
<td>6 marcos, de 1 a 100 horas</td>
<td>+80 XP</td>
<td>+800 XP</td>
</tr>
<tr>
<th scope="row">🎣 Pescaria</th>
<td>10 peixes e tesouros fisgados</td>
<td>+50 XP</td>
<td>+1000 XP</td>
</tr>
</tbody></table>
<ul><li><strong>Como descobrir:</strong> derrote mobs, dome animais, visite biomas, obtenha itens, prepare poções, suba habilidades, acumule tempo de jogo e pesque.</li><li><strong>Onde ver:</strong> use <code>/codex</code>. As páginas já desbloqueadas ficam salvas para consultar quando quiser; as que faltam aparecem como <code>??</code>.</li></ul>
<h3 id="conquistas-xp-por-avancar">Conquistas: XP por avançar 🏆</h3>
<p>Cada avanço que você conclui rende XP automaticamente, uma única vez por jogador. É o sistema de conquistas do Minecraft, só que com um empurrão extra na sua jornada:</p>
<table>
<thead><tr>
<th scope="col">Tipo</th>
<th scope="col">XP</th>
</tr></thead>
<tbody>
<tr>
<th scope="row">História</th>
<td>25</td>
</tr>
<tr>
<th scope="row">Aventura</th>
<td>30</td>
</tr>
<tr>
<th scope="row">Agricultura e animais</th>
<td>30</td>
</tr>
<tr>
<th scope="row">Nether</th>
<td>40</td>
</tr>
<tr>
<th scope="row">Fim</th>
<td>60</td>
</tr>
<tr>
<th scope="row">Desafios especiais</th>
<td>80–300</td>
</tr>
</tbody></table>
<ul><li>Quando isso acontece, o chat mostra <code>[+N XP] Conquista desbloqueada: Nome da Conquista</code>.</li></ul>
<hr>
<h2 id="base-e-itens">🏡 Base e itens</h2>
<p class="section-lead">Tudo para chamar o mundo de seu: proteger a base, guardar itens, viajar e usar itens especiais. Cada sistema funciona por conta própria: comece pelo que precisar agora.</p>
<h3 id="protecao-de-bases">Proteção de bases 🏠</h3>
<ul><li>Reivindique o chunk onde está com <strong><code>/c</code></strong>. Os chunks da base precisam se tocar.</li><li>Limites: <strong>32 chunks</strong>, <strong>2 regiões</strong> e <strong>10 membros</strong> por base.</li><li>A base começa com <strong>24 horas</strong> de energia para você construir a powercell. Sem ela, a energia cai e a base acaba dissolvida.</li><li><strong>Powercell:</strong> monte a receita no centro de um <strong>baú único</strong> (não duplo) dentro da base e feche o baú.</li></ul>
<figure class="recipe"><img src="../assets/img/crafts/cell.webp" alt="Receita da Powercell" width="216" height="216" loading="lazy"><figcaption>Receita da Powercell</figcaption></figure>
<table>
<thead><tr>
<th scope="col">Combustível</th>
<th scope="col">Energia</th>
</tr></thead>
<tbody>
<tr>
<th scope="row">Diamante</th>
<td>48 h</td>
</tr>
<tr>
<th scope="row">Ouro</th>
<td>8 h</td>
</tr>
<tr>
<th scope="row">Ferro</th>
<td>6 h</td>
</tr>
<tr>
<th scope="row">Carvão</th>
<td>3 h</td>
</tr>
<tr>
<th scope="row">Cobre</th>
<td>2 h</td>
</tr>
<tr>
<th scope="row">Esmeralda</th>
<td>12 h</td>
</tr>
<tr>
<th scope="row">Lápis-lazúli, ametista, quartzo e pó de pedra luminosa</th>
<td>3–4 h</td>
</tr>
<tr>
<th scope="row">Redstone, carvão vegetal e bambu</th>
<td>2 h ou menos</td>
</tr>
<tr>
<th scope="row">Vara de blaze, pérola do Ender e prismarina</th>
<td>4–6 h</td>
</tr>
<tr>
<th scope="row">Sucata de netherita</th>
<td>96 h</td>
</tr>
<tr>
<th scope="row">Blocos de metais, gemas e minerais</th>
<td>de 18 h a 144 h</td>
</tr>
<tr>
<th scope="row">Troncos</th>
<td>30–45 min</td>
</tr>
<tr>
<th scope="row">Colheitas e plantas</th>
<td>20–60 min</td>
</tr>
</tbody></table>
<ul><li>Também podem ser usados troncos, bambu e colheitas, para que lenhadores e agricultores mantenham suas bases. Os valores indicados são antes do ajuste pelo tamanho da base. O consumo cresce conforme o número de chunks reivindicados.</li><li>Ficar sem energia por muito tempo dissolve a base.</li><li>Permissões separadas para <strong>dono, membro e visitante</strong>: quebrar, colocar, interagir, PVP, redstone, portas, trocas, mobs, fogo, TNT, voo e mais.</li><li>Convide, aceite, expulse, bana e desbane jogadores; tranque a base, renomeie e veja as bordas com <code>/c show</code>.</li><li>A base tem <strong>auditoria</strong> de ações (limpeza após 30 dias) e uma <strong>bossbar</strong> com nome e energia ao entrar.</li></ul>
<h3 id="mochilas">Mochilas 🎒</h3>
<p>Mochilas não são entregues automaticamente ao entrar. Segure uma mochila e clique com o botão direito para abrir. As melhorias preservam os itens guardados. O sistema também oferece um guia visual de receitas no jogo.</p>
<h4 id="mochila-inicial-couro">Mochila inicial: Couro</h4>
<p>Faça na bancada de trabalho:</p>
<figure class="recipe"><img src="../assets/img/crafts/bag.webp" alt="Receita da Mochila de Couro" width="216" height="216" loading="lazy"><figcaption>Receita da Mochila de Couro</figcaption></figure>
<h4 id="melhorias">Melhorias</h4>
<p>Para cada melhoria até Diamante, coloque a mochila atual no centro da bancada e cerque-a com <strong>8 materiais</strong> do próximo nível:</p>
<figure class="recipe"><img src="../assets/img/crafts/bag_upgrade.webp" alt="Receita de melhoria de mochila" width="216" height="216" loading="lazy"><figcaption>Receita de melhoria de mochila</figcaption></figure>
<table>
<thead><tr>
<th scope="col">Mochila atual</th>
<th scope="col">Próxima mochila</th>
<th scope="col">Material (8 unidades)</th>
</tr></thead>
<tbody>
<tr>
<th scope="row">Couro</th>
<td>Cobre</td>
<td>Lingote de cobre</td>
</tr>
<tr>
<th scope="row">Cobre</th>
<td>Ferro</td>
<td>Lingote de ferro</td>
</tr>
<tr>
<th scope="row">Ferro</th>
<td>Ouro</td>
<td>Lingote de ouro</td>
</tr>
<tr>
<th scope="row">Ouro</th>
<td>Diamante</td>
<td>Diamante</td>
</tr>
</tbody></table>
<p>Para a melhoria final, use a <strong>mesa de ferraria</strong>: Mochila de Diamante + <strong>molde de melhoria de netherita</strong> + <strong>lingote de netherita</strong> → Mochila de Netherita.</p>
<h4 id="mochila-de-terra">Mochila de Terra</h4>
<p>É uma alternativa menor, criada ao cercar uma Mochila de Couro com <strong>8 blocos de terra</strong> na bancada. Essa receita é uma redução de nível, não faz parte da sequência de melhorias.</p>
<h4 id="enderpack">Enderpack</h4>
<p>A Enderpack é uma mochila especial, criada na bancada:</p>
<figure class="recipe"><img src="../assets/img/crafts/ender_pack.webp" alt="Receita da Enderpack" width="216" height="216" loading="lazy"><figcaption>Receita da Enderpack</figcaption></figure>
<p>Também é possível colocar <strong>1 Enderpack + 1 Pérola do Ender</strong> em qualquer espaço da bancada para receber <strong>2 Enderpacks com o mesmo armazenamento compartilhado</strong>. Guarde isso em mente: são dois acessos ao mesmo inventário, não duas cópias dos itens.</p>
<p>Mochilas não podem ser colocadas dentro de outras mochilas.</p>
<h3 id="pedras-de-teleporte">Pedras de teleporte 🪨</h3>
<p>Pedras de teleporte craftáveis, com aparência de pedra de âncora.</p>
<figure class="recipe"><img src="../assets/img/crafts/waystone.webp" alt="Receita da Pedra de Teleporte" width="216" height="216" loading="lazy"><figcaption>Receita da Pedra de Teleporte</figcaption></figure>
<ul><li>Clique com o direito para abrir o menu de destinos e viajar.</li><li>Cada waystone é privada por padrão. Para renomeá-la, fique ao lado e use <code>/tw setname &lt;nome&gt;</code> (sem espaços); para permitir que qualquer pessoa viaje até ela sem ter visitado antes, olhe para a pedra e use <code>/tw setpublic true</code>. Use <code>false</code> para torná-la privada novamente.</li><li>Podem ser quebradas e levadas para outro lugar.</li></ul>
<h3 id="pedra-do-regresso">Pedra do Regresso 🏡</h3>
<p>Uma pedra que guarda um ponto de retorno escolhido por você. Agache e clique com o botão direito antes de usá-la para vincular sua localização; depois, clique com o botão direito para voltar. A ativação leva <strong>5 segundos</strong> e o item tem um tempo de recarga de <strong>60 segundos</strong>. Cada pedra fica vinculada ao primeiro jogador que a usar.</p>
<p>Receita na bancada:</p>
<figure class="recipe"><img src="../assets/img/crafts/hearthstone.webp" alt="Receita da Pedra do Regresso" width="216" height="216" loading="lazy"><figcaption>Receita da Pedra do Regresso</figcaption></figure>
<h3 id="missoes-e-contratos">Missões e contratos 📜</h3>
<p>No Spawn, interaja com o NPC <strong>Missões</strong> para abrir o menu de contratos.</p>
<ul><li><strong>Diárias:</strong> 2 missões fáceis, 2 médias e 2 difíceis por ciclo diário. Os objetivos variam entre mineração, combate, coleta, criação de animais, pesca, exploração, culinária e outras atividades; várias exigem uma quantidade planejada de recursos ou ações.</li><li><strong>Semanais:</strong> 2 de cada dificuldade por ciclo semanal, com tarefas de maior duração e metas acumuladas.</li><li><strong>Marcos globais:</strong> objetivos únicos da jornada, como contribuir com produção, exploração, combate e contratos. Eles ficam disponíveis no menu de missões e não substituem as descobertas permanentes do Codex.</li><li>Concluir missões concede recompensas e contribui para a progressão de cada trilha, que também concede insígnias em determinados níveis. As missões concluídas permanecem visíveis no menu.</li><li>Os objetivos disponíveis mudam conforme o ciclo; confira o menu para requisitos e recompensas atuais.</li></ul>
<h3 id="economia-e-comercio">Economia e comércio 💎</h3>
<ul><li>A moeda do servidor é a <strong>esmeralda</strong> mantida na carteira. As missões e a venda de itens são formas de obter dinheiro.</li><li>No Spawn, converse com o NPC <strong>Mercado</strong> para abrir a loja ou vender itens. O NPC <strong>Preço Rotativo</strong> abre a seleção de produtos com preço especial.</li><li>Para comprar ou vender com outros jogadores, use os NPCs <strong>Leilão</strong> e <strong>Pedidos</strong> no Spawn. Consulte os menus para publicar, comprar, atender pedidos ou recolher transações.</li><li>Nem todo item é vendável; os valores podem variar conforme o produto e eventos de loja.</li><li>O sistema de bancos entre jogadores está desativado; o dinheiro recebido vai para sua carteira.</li></ul>
<h3 id="npcs-do-spawn">NPCs do Spawn 🧑‍🤝‍🧑</h3>
<p>Aproxime-se e interaja com o NPC para abrir o serviço; quando houver mais de uma opção, use o botão indicado pelo próprio NPC.</p>
<table>
<thead><tr>
<th scope="col">NPC</th>
<th scope="col">Serviço</th>
</tr></thead>
<tbody>
<tr>
<th scope="row"><strong>Pedidos</strong></th>
<td>Quadro de pedidos de compra entre jogadores</td>
</tr>
<tr>
<th scope="row"><strong>Leilão</strong></th>
<td>Leilões e anúncios de itens entre jogadores</td>
</tr>
<tr>
<th scope="row"><strong>Mercado</strong></th>
<td>Loja geral (interação principal) e venda de itens (interação secundária)</td>
</tr>
<tr>
<th scope="row"><strong>Preço Rotativo</strong></th>
<td>Loja de itens com preços rotativos</td>
</tr>
<tr>
<th scope="row"><strong>PvP</strong></th>
<td>Abre a opção de alternar o PvP</td>
</tr>
<tr>
<th scope="row"><strong>Skins</strong></th>
<td>Menu de skins</td>
</tr>
<tr>
<th scope="row"><strong>Capas</strong></th>
<td>Menu de capas</td>
</tr>
<tr>
<th scope="row"><strong>Guildas</strong></th>
<td>Administração e menu de equipes</td>
</tr>
<tr>
<th scope="row"><strong>Missões</strong></th>
<td>Menu de missões e contratos</td>
</tr>
<tr>
<th scope="row"><strong>Trails</strong></th>
<td>Menu de rastros visuais</td>
</tr>
<tr>
<th scope="row"><strong>Mudar de Raça</strong></th>
<td>Menu para trocar sua origem/raça</td>
</tr>
<tr>
<th scope="row"><strong>Guia</strong></th>
<td>Orientação para começar; indica o quadro de Missões e o primeiro contrato</td>
</tr>
</tbody></table>
<p>Os nomes refletem o cadastro atual do Spawn; serviços e aparência podem mudar com atualizações.</p>
<h3 id="bussola-de-explorador">Bússola de Explorador 🧭</h3>
<p>Localiza estruturas do mundo. Botão direito vai para o <strong>próximo</strong> alvo; botão esquerdo, para o <strong>anterior</strong>. A agulha aponta para o alvo e as coordenadas aparecem no chat. Há <strong>2,5s</strong> entre os cliques.</p>
<figure class="recipe"><img src="../assets/img/crafts/explorer_compass.webp" alt="Receita da Bússola de Explorador" width="216" height="216" loading="lazy"><figcaption>Receita da Bússola de Explorador</figcaption></figure>
<p><strong>Alvos (16):</strong> Vila, Vila Medieval, Cidade Antiga, Câmaras de Prova, Pirâmide do Deserto, Mansão, Cabana da Bruxa, Posto de Saqueador, Fortaleza, Monumento Oceânico, Cripta, Mina, Fortaleza do Nether, Bastião, Cidade do End e Castelo do End. Alguns alvos só podem ser procurados na dimensão correspondente. A receita é aprendida automaticamente.</p>
<hr>
<h2 id="tumulos">⚰️ Túmulos</h2>
<p class="section-lead">Os túmulos guardam itens e experiência depois da morte, evitando que o conteúdo se perca no local da queda.</p>
<p>Ao morrer, seus itens e <strong>70% do XP</strong> ficam num túmulo no local da morte, em vez de espalhados pelo chão.</p>
<ul><li>O túmulo é uma <strong>cabeça de jogador</strong> com holograma do dono, tempo restante, causa da morte e proteção.</li><li><strong>Duração:</strong> 24 horas. Depois, o conteúdo cai no chão.</li><li><strong>Limite:</strong> 18 túmulos por jogador.</li><li><strong>Local seguro:</strong> se morrer no ar, na lava, no void ou dentro de um bloco, o túmulo vai para o último lugar seguro.</li><li><strong>Proteção:</strong> nos primeiros <strong>5 minutos</strong>, só você e quem te matou podem abrir; depois, qualquer pessoa pode acessar. Explosões não destroem o túmulo.</li><li>Ao renascer, você recebe uma <strong>bússola</strong> que aponta para seu túmulo por 5 minutos.</li><li><strong><code>/graves</code></strong> lista seus túmulos.</li><li>O inventário é preservado na ordem original. O túmulo armazena <strong>70% do XP</strong> que você tinha ao morrer.</li><li>Se o túmulo não puder ser criado, você mantém o inventário.</li></ul>
<hr>
<h2 id="combate-e-pvp">⚔️ Combate e PvP</h2>
<p class="section-lead">O combate conta com mobs de nível escalado, um Dragão do End adaptativo e PvP opcional, desligado por padrão.</p>
<ul><li><strong>Raça no nametag</strong>: sua raça aparece na linha abaixo do seu nome, junto à vida. Ela não aparece mais como prefixo na lista de jogadores.</li><li><strong>Níveis dos mobs</strong>: o nível acompanha o nível de jornada do jogador próximo, varia em até 2 níveis e aumenta em 1 por anel de 750 blocos após os primeiros 250 blocos do ponto de spawn da dimensão. O limite é nível 60. Ao mirar, acompanhar ou atacar um mob, o nametag mostra nível, nome e vida atual/máxima; animais passivos mostram essas informações quando são atacados.</li><li><strong>Dragão do End escalado</strong> 🐉: vida, dano e resistência crescem com o número de jogadores. Ele usa raios, sopro e bolas de fogo, e as recompensas são divididas pelo dano causado. <strong>Cristais do End explodem com mais força e causam fogo</strong>.</li><li><strong>PvP opt-in</strong>: começa <strong>desligado</strong>. Use o NPC <strong>PvP</strong> no Spawn para ligar ou desligar. Sem PvP, você não dá nem recebe dano de jogadores (leva knockback), e animais domados, fogo/lava próximos e efeitos hostis também são protegidos. Após entrar em combate, são <strong>30s</strong> para poder alternar. Sair do jogo durante o combate não mata seu personagem.</li><li><strong>Ovos de spawn</strong>: 2% de chance ao derrotar um mob, inclusive os de spawners.</li><li><strong>Efeitos de adornos</strong>: usar quatro peças de armadura com o mesmo padrão de trim concede um efeito passivo associado ao padrão. Exemplos: velocidade, pressa, visão noturna, resistência ao fogo e regeneração.</li><li><strong>Cabeças de mobs</strong>: chance de cair ao derrotar; Looting aumenta a chance. Também dá para fazer mini-blocos na pedra de corte ou comprar do vendedor ambulante.</li></ul>
<hr>
<h2 id="o-mundo">🌍 O mundo</h2>
<p class="section-lead">A geração personalizada adiciona estruturas, dimensões com acesso por nível, mapa 3D e recompensas ligadas à exploração.</p>
<h3 id="terreno-e-exploracao">Terreno e exploração</h3>
<p>A geração mantém a progressão de sobrevivência familiar, com mais detalhes naturais nos biomas e terrenos diferentes entre as dimensões. O Nether tem áreas mais amplas e rotas de viagem variadas; o End ganha ilhas e formações mais dramáticas.</p>
<ul><li>Há muitas estruturas adicionais ou reformuladas para descobrir: vilas, tavernas, ruínas, masmorras, fortalezas, minas, portais, monumentos e assentamentos no oceano.</li><li>A geração de biomas acrescenta detalhes como árvores caídas, clareiras, rochas e vegetação, sem substituir a identidade dos biomas conhecidos. Algumas vilas e masmorras oferecem mapas que ajudam a localizar outros pontos de interesse.</li></ul>
<h3 id="datapacks-de-aventura-e-construcao">Datapacks de aventura e construção</h3>
<ul><li><strong>A Jornada do Herói (Hero's Journey):</strong> uma coleção de <strong>16 Olhos especiais</strong> ligados a exploração e desafios. As pistas aparecem nos avanços com o tema <strong>Gateway / A Jornada do Herói</strong>. É preciso encontrar 12 olhos diferentes para abrir o portal do End; reunir os 16 completa o avanço <strong>Monomito</strong>. É conteúdo extra de exploração; não substitui a progressão de níveis do servidor.</li><li><strong>Ferramentas de Construção do Jake (Jake's Build Tools):</strong> adiciona ferramentas utilitárias para construção, como cinzel, chave de blocos, martelo, colher de pedreiro (trowel), fita métrica, escada de corda, magneto de itens, bolsa de mobs e frasco de experiência, além de itens especiais como balde e pacote do vazio. Cada ferramenta tem regras próprias; confira sua descrição e o avanço/receita correspondente antes de usar. O livro <strong>Owner's Manual</strong> reúne orientação do datapack.</li><li>A geração personalizada acrescenta estruturas, masmorras, minas, ruínas e povoados em diferentes biomas e dimensões. Esses conteúdos aparecem naturalmente durante a exploração e não precisam ser instalados pelo jogador.</li></ul>
<h3 id="dimensoes">Dimensões</h3>
<table>
<thead><tr>
<th scope="col">Dimensão</th>
<th scope="col">Acesso</th>
</tr></thead>
<tbody>
<tr>
<th scope="row">🌋 Nether</th>
<td>Nível 10</td>
</tr>
<tr>
<th scope="row">🔮 End</th>
<td>Nível 20: explore as Cidades do End e seus cofres</td>
</tr>
</tbody></table>
<p>O portal avisa o nível necessário. O End também usa o desafio de exploração dos Olhos especiais.</p>
<h3 id="mapa-e-conexao">Mapa e conexão</h3>
<ul><li><strong>Mapa 3D no navegador:</strong> <code>http://&lt;ip-do-servidor&gt;:8100</code>.</li><li><strong>Terreno distante:</strong> clientes compatíveis podem visualizar terreno além da distância normal; o alcance configurado chega a 512 chunks no Overworld e no End e 64 no Nether.</li></ul>
<h3 id="tesouros-e-recompensas-do-mundo">Tesouros e recompensas do mundo</h3>
<ul><li><strong>Baús de tesouro</strong> aparecem para jogadores ativos a cada <strong>40–80 minutos</strong>, a 24–56 blocos de distância. Cada jogador pode ter <strong>1 por vez</strong>; o baú desaparece após <strong>5 minutos</strong> (sem som ou partículas ao aparecer, mas com letreiro ao chegar perto).</li>
<li>O baú fica reservado para você por <strong>30 segundos</strong>. Depois, qualquer pessoa pode abri-lo. Abrir e fechar o baú consome a recompensa, então confira o conteúdo antes de sair.</li>
<li>Há <strong>quatro raridades</strong>: comum (82%), rara (15%), lendária (2,5%) e mítica (0,5%). A chance de um baú ser um mimic depende da raridade e é maior nos míticos. Derrotá-lo rende <strong>50 XP</strong>; alguns são amistosos, enquanto outros lutam ou tentam fugir. Mímicos não dão saque extra. Itens mais fortes (como netherite) ficam concentrados nos baús míticos.</li>
<li><strong>Recompensas de pesca:</strong> ao pescar, há <strong>10% de chance</strong> de receber um baú-recompensa (comum 70%, raro 22%, épico 7%, lendário 1%). A pesca dá XP vanilla para encantar, não XP de Jornada.</li>
<li><strong>Cofres das Cidades do End</strong> garantem elytra para mais de um jogador.</li></ul>
<hr>
<h2 id="qualidade-de-vida">✨ Qualidade de vida</h2>
<p class="section-lead">Ajustes de conveniência que reduzem tarefas repetitivas sem mudar as regras centrais de sobrevivência e progressão.</p>
<h3 id="agricultura">🌱 Agricultura</h3>
<ul><li>Colher plantações maduras concede XP.</li><li>Plantações continuam avançando enquanto você está offline; animais de criação também podem amadurecer nesse período e a lã das ovelhas volta a crescer.</li><li>Receitas alternativas permitem obter muitos drops de mobs sem precisar derrotá-los, como couro, penas, slime, canas de blaze, pólvora e itens de criaturas hostis.</li><li>Há receitas adicionais para aproveitar melhor materiais de construção, incluindo blocos e itens de Nether.</li></ul>
<h3 id="equipamentos-e-encantamentos">🛠️ Equipamentos e encantamentos</h3>
<ul><li><strong>Bigornas sem “Muito Caro!”</strong>: o limite de 40 níveis não existe; o custo real de XP é exibido e cobrado.</li><li><strong>Nomes coloridos na bigorna</strong>: use códigos de cor compatíveis ao renomear um item.</li><li><strong>Recuperação de Encantamentos</strong>: permite <strong>guardar encantamentos de itens em livros</strong> usando a pedra de amolar.</li></ul>
<h3 id="reciclagem">♻️ Reciclagem</h3>
<ul><li><strong>Agache e clique com o direito numa mesa de ferraria</strong> para abrir o reciclador.</li><li>Coloque uma <strong>ferramenta, arma ou armadura</strong> e clique em <strong>Reciclar Item</strong>: você recebe de <strong>40% a 80%</strong> dos materiais de crafting, sorteados a cada reciclagem.</li><li>Funciona com itens <strong>encantados, danificados ou renomeados</strong>. Itens com <strong>modelo customizado</strong> são bloqueados.</li><li>Itens sem receita de crafting têm retorno próprio: <strong>netherita</strong> → sucata de netherita + diamante, <strong>malha</strong> → ferro, <strong>tridente</strong> → fragmento de prismarinho, <strong>elytra</strong> → membrana de phantom.</li><li>Selas e armaduras de cavalo e de lobo também podem ser recicladas.</li></ul>
<h3 id="blocos-e-utilidades">🔥 Blocos e utilidades</h3>
<ul><li><strong>Forno em cima de lava</strong> funciona sem combustível: a fonte de lava embaixo é consumida.</li><li><strong>Creepers não destroem mais blocos</strong>: a explosão continua machucando jogadores e mobs, mas não abre crateras nem apaga construções.</li><li><strong>Pedra de corte</strong> machuca quem pisa nela: <strong>1 coração</strong> por passo.</li><li><strong>Beacons</strong> funcionam através de vidro tingido.</li><li>É possível colocar <strong>água no End</strong> com baldes.</li><li><strong>Mineração em cadeia</strong>: agache e quebre com a ferramenta certa para minerar blocos conectados compatíveis. O desgaste da ferramenta acompanha os blocos quebrados.</li><li><strong>Cortes e receitas expandidos</strong>: a pedra de corte aceita muitas receitas adicionais para trabalhar madeira, pedra e outros materiais com menos desperdício.</li><li><strong>Luz dinâmica</strong>: tochas e lanternas na mão iluminam ao redor.</li><li><strong>Localizador de slime chunks</strong>: use uma bola de slime: clique com o direito para alternar a visualização dos chunks de slime no mundo ou agache e clique com o direito para abrir o mapa.</li><li><strong>Fogueiras curam</strong> lentamente num raio de 3 blocos.</li><li><strong>Decaimento de folhas</strong>: folhas sem tronco próximo desaparecem mais rápido e ainda podem deixar seus drops.</li><li><strong>Votação de sono</strong>: deitar na cama inicia uma votação com bossbar; metade dos jogadores pula a noite. Tempestades também podem ser puladas.</li><li><strong>Interações visíveis</strong>: animações mostram itens e processos em várias bancadas e blocos funcionais, como crafting, fornos e encantamentos.</li><li><strong>Mobs que pegaram itens</strong> voltam a despawnar normalmente.</li><li><strong>Trocas de aldeões</strong> podem ser rerroladas na própria tela de troca.</li></ul>
<ul><li><strong>Poses e interações sociais</strong>: sente-se, deite-se ou rasteje, e use emotes para interagir com outras pessoas. Também há skins, capas, rastros visuais e sprays personalizados.</li></ul>
<hr>
<h2 id="chat-guildas-e-interface">💬 Chat, guildas e interface</h2>
<p class="section-lead">A interface social exibe nível, guilda e estado de PvP; os menus reúnem administração de equipes e personalização.</p>
<ul><li>O chat público mostra seu nível e, quando você pertence a uma guilda, sua tag ao lado do nome. Mensagens privadas e conversas de guilda continuam disponíveis pelos menus e recursos sociais.</li><li>A opção de PvP aparece na lista de jogadores e no placar. Os nametags acima dos jogadores mostram nível, tag da guilda e estado do PvP; abaixo do nome aparecem sua raça e vida.</li><li>A lista de jogadores mostra o nível e a dimensão; o placar alterna entre visão geral, profissões e combate. A visão geral inclui progresso de nível, poder total do mcMMO, saldo, guilda, tempo jogado e PvP.</li><li>O NPC <strong>Guildas</strong> dá acesso à administração da equipe. Guildas podem ter cargos, permissões, chat, banco, baú compartilhado (que pode aumentar de tamanho com melhorias), alianças, missões e evolução; os recursos disponíveis aparecem nos menus.</li><li><strong>Aparência pessoal:</strong> skins, capas, rastros de partículas e sprays decorativos. Alguns efeitos gráficos podem variar entre clientes Java e Bedrock.</li><li><strong>Exibição de itens:</strong> agache e interaja com um quadro de item colocado na face superior de um bloco para deixar o item flutuando como decoração. Clique no item exibido para removê-lo.</li><li>O canal público de HelpOP está desativado.</li></ul>
<h2 id="comandos-essenciais">🧾 Comandos essenciais</h2>
<p class="section-lead">Referência rápida dos comandos mais usados no dia a dia. Alguns exigem permissão de administrador ou só funcionam em certas situações.</p>
<table>
<thead><tr>
<th scope="col">Comando</th>
<th scope="col">Para quê</th>
</tr></thead>
<tbody>
<tr>
<th scope="row"><code>/codex</code></th>
<td>compêndio de descobertas</td>
</tr>
<tr>
<th scope="row"><code>/fishing</code></th>
<td>progresso da habilidade (ou <code>/mining</code>, <code>/swords</code>…)</td>
</tr>
<tr>
<th scope="row"><code>/c</code></th>
<td>proteção de bases</td>
</tr>
<tr>
<th scope="row"><code>/graves</code></th>
<td>seus túmulos e teleporte</td>
</tr>
<tr>
<th scope="row"><code>/sb</code></th>
<td>alterna o placar</td>
</tr>
</tbody></table>
<section id="ver-tambem" class="wiki-see-also" aria-labelledby="ver-tambem-titulo">
<h2 id="ver-tambem-titulo">🔎 Ver também</h2>
<ul>
<li><a href="changelog.php">Atualizações: histórico de mudanças e correções</a></li>
<li><a href="../index.php">Página inicial: como entrar no servidor e IPs de acesso</a></li>
<li><a href="suporte.php">Suporte: ajuda com problemas técnicos</a></li>
</ul>
</section>
<p class="wiki-end">Fim do guia. Bom jogo. 🎉</p>
        </article>
    </main>

<?php require __DIR__ . '/footer.php'; ?>

</body>
</html>
