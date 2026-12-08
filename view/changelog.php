<?php
$base = '../';
$active = 'changelog';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Histórico de atualizações e correções do WrathSMP.">
    <meta name="theme-color" content="#0E0F0F">
    <!-- Prévia do link em Discord e redes sociais -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="pt_BR">
    <meta property="og:title" content="WrathSMP - Atualizações">
    <meta property="og:description" content="Histórico de atualizações e correções do WrathSMP.">
    <meta property="og:image" content="../assets/img/background.webp">
    <meta name="twitter:card" content="summary_large_image">
    <title>WrathSMP - Atualizações</title>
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
            <span aria-current="page">Atualizações</span>
        </nav>

        <h1>🧾 Atualizações</h1>
        <p><a href="wiki.php">Voltar ao guia do jogador</a></p>
<h3 id="1-de-dezembro-de-2026">1 de dezembro de 2026</h3>
<p>Hoje estamos ajustando quatro partes importantes da experiência: o <strong>Nível de Jornada</strong>, o <strong>Spawn de Baús Aleatórios</strong>, as <strong>Missões</strong> e a <strong>Pesca Recompensada</strong>.</p>
<p>A ideia é simples: fazer o progresso parecer mais recompensador. Os baús ficaram mais raros e mais difíceis de encontrar, e os itens mais poderosos agora aparecem com muito mais critério. Já as recompensas de nível foram trocadas por coisas que continuam úteis mesmo depois que você já tem diamante, encantamentos e território. Nas missões, tiramos o papel inútil, cortamos o excesso de esmeraldas e deixamos as tarefas do dia a dia mais leves. Na pesca, diminuímos a chuva de baús e trocamos o XP de jornada por XP que serve para encantar.</p>
<p>Nada foi resetado. Você mantém tudo o que já conquistou. As mudanças valem daqui para frente.</p>

<h4>Resumo rápido</h4>
<ul>
<li>Baús agora demoram mais para aparecer e desaparecem mais rápido.</li>
<li>Baús lendários e míticos ficaram muito mais raros.</li>
<li>Netherite e itens muito fortes agora pertencem quase que exclusivamente aos baús míticos.</li>
<li>Baús comuns e raros ganharam mais variedade, com itens úteis em vez de pilhas enormes.</li>
<li>Mímicos não dão um saque extra.</li>
<li>Não há mais maçãs douradas nas recompensas de nível.</li>
<li>Recompensas de nível agora são XP, esmeraldas, blocos de esmeralda e blocos de diamante.</li>
<li>Nível 5 entrega exatamente os materiais para sua primeira <strong>Célula de Energia</strong> de território.</li>
<li>Nether libera no nível 10 e o End libera no nível 20.</li>
<li>Ganhar XP ficou mais lento, e conversar não gera mais XP.</li>
<li>Missões diárias e semanais pagam metade das esmeraldas e agora também dão XP.</li>
<li>Insígnias e medalhas de papel foram trocadas por XP.</li>
<li>Objetivos das missões ficaram cerca de 50% menores.</li>
<li>Baús de pesca caíram de 32,7% para 10% por peixe.</li>
<li>A pesca agora dá XP vanilla, não XP de Nível de Jornada.</li>
<li>Não há mais maçãs douradas, buffos longos ou saques aleatórios na pesca.</li>
</ul>

<h4>Spawn de Baús Aleatórios</h4>
<p><strong>Encontrando baús</strong></p>
<table>
<thead><tr><th scope="col">O que mudou</th><th scope="col">Antes</th><th scope="col">Agora</th></tr></thead>
<tbody>
<tr><th scope="row">Tempo entre aparecimentos</th><td>20 a 40 minutos</td><td>40 a 80 minutos</td></tr>
<tr><th scope="row">Distância do jogador</th><td>16 a 40 blocos</td><td>24 a 56 blocos</td></tr>
<tr><th scope="row">Máximo de baús por mundo</th><td>60</td><td>30</td></tr>
<tr><th scope="row">Tempo até desaparecer</th><td>10 minutos</td><td>5 minutos</td></tr>
<tr><th scope="row">Aviso ao aparecer</th><td>Som e partículas</td><td>Sem som e sem partículas</td></tr>
<tr><th scope="row">Letreiro acima do baú</th><td>Sim</td><td>Continua sim</td></tr>
</tbody></table>
<p>Os baús não ficam se anunciando mais. Você ainda vai ver o letreiro quando chegar perto, mas o aparecimento não faz mais barulho nem partículas.</p>

<p><strong>Frequência das raridades</strong></p>
<table>
<thead><tr><th scope="col">Raridade</th><th scope="col">Antes</th><th scope="col">Agora</th></tr></thead>
<tbody>
<tr><th scope="row">Comum</th><td>60%</td><td>82%</td></tr>
<tr><th scope="row">Raro</th><td>25%</td><td>15%</td></tr>
<tr><th scope="row">Lendário</th><td>12%</td><td>2,5%</td></tr>
<tr><th scope="row">Mítico</th><td>3%</td><td>0,5%</td></tr>
</tbody></table>
<p>Em palavras simples: baús comuns continuam sendo a base do sistema, enquanto lendários e míticos agora são eventos raros de verdade.</p>

<p><strong>O que muda dentro dos baús</strong></p>
<p><em>Baús comuns:</em> pilhas menores e mais variedade (ferro 1–3, carvão 2–6, cobre 2–5, tochas 4–8). Novos itens: ferro cru, corda, pena, sílex, pó de redstone, cana-de-açúcar, livros, bolas de argila, lã branca e feno.</p>
<p><em>Baús raros:</em> maçã dourada (20% → 10%) e diamante (12% → 6%), com quantidades menores de ouro, lápis, XP e esmeraldas. Novos itens úteis: mesa de encantamento, estantes, sela, etiqueta, mel em garrafa, bloco de ouro, glowstone, bloco de redstone e lanterna marinha.</p>
<p><em>Baús lendários:</em> não há mais ancient debris (a progressão de netherite agora pertence aos míticos). Maçã dourada encantada (8% → 3%), espada de diamante (12%, Afiada II/Durabilidade I), peitoral de diamante (10%, Proteção II/Durabilidade I), picareta de diamante (8%, Eficiência III/Durabilidade I). Adicionados estantes, mesa de encantamento, bloco de ouro, cenoura dourada e lanterna marinha.</p>
<p><em>Baús míticos:</em> itens de fim de jogo em quantidades menores — lingote de netherite (25% → 8%), espada de netherite (3%, Afiada III/Durabilidade II), elytra (8% → 2%), totem (18% → 5%), farol (8% → 4%), ancient debris (1, 20%), sucata de netherite (1, 10%). Adicionados pernas/botas de diamante, mesa de encantamento, estantes, baú de shulker, bloco de ouro e lanterna marinha.</p>
<p><em>Mímicos:</em> não rolam mais um segundo saque. Continuam perigosos, mas não rendem o dobro de itens.</p>

<h4>Nível de Jornada</h4>
<p><strong>Recompensas dos marcos</strong> (XP vanilla em pontos, não níveis de uma vez):</p>
<table>
<thead><tr><th scope="col">Nível</th><th scope="col">Recompensa</th></tr></thead>
<tbody>
<tr><th scope="row">5</th><td>4 diamantes + 5 lingotes de ferro + 50 XP — exatamente uma Célula de Energia</td></tr>
<tr><th scope="row">10</th><td>150 XP + 8 esmeraldas + 2 livros + liberação do <strong>Nether</strong></td></tr>
<tr><th scope="row">15</th><td>250 XP + 12 esmeraldas + 4 obsidiana</td></tr>
<tr><th scope="row">20</th><td>400 XP + 1 bloco de esmeralda + liberação do <strong>End</strong></td></tr>
<tr><th scope="row">25</th><td>750 XP + 1 bloco de esmeralda + 16 esmeraldas</td></tr>
<tr><th scope="row">30</th><td>1000 XP + 2 blocos de esmeralda + 2 diamantes</td></tr>
<tr><th scope="row">35</th><td>1400 XP + 2 blocos de esmeralda + 1 bloco de diamante</td></tr>
<tr><th scope="row">40</th><td>2000 XP + 3 blocos de esmeralda + 1 bloco de diamante</td></tr>
<tr><th scope="row">45</th><td>2800 XP + 4 blocos de esmeralda + 1 bloco de diamante</td></tr>
<tr><th scope="row">50</th><td>4000 XP + 5 blocos de esmeralda + 2 blocos de diamante + título de Veterano</td></tr>
<tr><th scope="row">55</th><td>5500 XP + 6 blocos de esmeralda + 2 blocos de diamante + 1 casca de shulker</td></tr>
<tr><th scope="row">60</th><td>8000 XP + 8 blocos de esmeralda + 3 blocos de diamante + 1 sucata de netherite + 1 Totem da Imortalidade + título máximo</td></tr>
</tbody></table>
<p>O que saiu: maçãs douradas, comida, efeitos longos, pilhas grandes de diamante e o Totem do nível 50. O Totem agora é exclusivo do nível máximo.</p>

<p><strong>Desbloqueio das dimensões</strong></p>
<table>
<thead><tr><th scope="col">Dimensão</th><th scope="col">Antes</th><th scope="col">Agora</th></tr></thead>
<tbody>
<tr><th scope="row">Nether</th><td>Nível 15</td><td>Nível 10</td></tr>
<tr><th scope="row">End</th><td>Nível 30</td><td>Nível 20</td></tr>
</tbody></table>
<p>Quem já tinha liberado uma dimensão continua com acesso.</p>

<p><strong>Como a XP é ganha agora:</strong> níveis demoram mais, mas cada um significa mais. XP por tempo online caiu (1–3 a cada 10 min), XP por conversar foi desativado, e ganhos de combate/mineração/fabricação/encantamento foram reduzidos (ex.: diamante 6–10, ancient debris 12–18, matar monstros 2–10). O level-up de 2–50 ficou em +14% por nível e a curva geral ficou mais suave (expoente 1,60).</p>

<h4>Missões</h4>
<p><strong>Recompensas:</strong> missões diárias e semanais pagam metade das esmeraldas e agora também dão XP de Nível de Jornada. Tarefas fáceis pagam 4 esmeraldas + 80 XP (diária) / 10 + 240 XP (semanal); médias 6 + 140 XP / 16 + 420 XP; difíceis 10 + 260 XP / 26 + 780 XP. Insígnias e medalhas de papel foram trocadas por XP (ex.: Novato 100 XP, Emblema 500 XP, Completista 4000 XP). Recompensas globais também ganharam XP e tiveram esmeraldas reduzidas.</p>
<p><strong>Metas menores (cerca de 50%):</strong> objetivos diários/semanais e metas globais foram reduzidos para caber melhor em sessões normais de jogo (ex.: mineração diária 96→48, monstros 24→12, caçador semanal 450→220, marcos globais proporcionais).</p>

<h4>Pesca Recompensada</h4>
<table>
<thead><tr><th scope="col">O que mudou</th><th scope="col">Antes</th><th scope="col">Agora</th></tr></thead>
<tbody>
<tr><th scope="row">Chance de baú por peixe</th><td>32,7%</td><td>10%</td></tr>
<tr><th scope="row">XP de jornada por peixe</th><td>4 a 28</td><td>Desativado</td></tr>
<tr><th scope="row">XP vanilla por peixe</th><td>Não</td><td>Sim (orb normal de pesca)</td></tr>
<tr><th scope="row">Buffos especiais</th><td>Sim (até 25 min)</td><td>Não</td></tr>
<tr><th scope="row">Maçã dourada na pesca</th><td>2,2%</td><td>Removida</td></tr>
<tr><th scope="row">Saques aleatórios</th><td>Sim</td><td>Não</td></tr>
</tbody></table>
<p>A pesca volta a ser uma forma tranquila de ganhar XP vanilla para encantar. Os baús continuam existindo, mas como surpresa ocasional (comum 70%, raro 22%, épico 7%, lendário 1%). O baú mítico de pesca foi removido.</p>

<h4>O que observar nos próximos dias</h4>
<ul>
<li>Se o ritmo de nível ficou lento demais ou ainda rápido demais.</li>
<li>Se baús míticos ficaram raros na medida certa.</li>
<li>Se o Nether no nível 10 e o End no nível 20 ficaram confortáveis para jogadores novos.</li>
<li>Se as missões diárias agora cabem melhor em uma sessão normal de jogo.</li>
<li>Se a pesca está em um lugar bom: útil, calma e sem virar fábrica de loot.</li>
</ul>
<p>Se algo parecer fora do ponto, vamos ajustar. O objetivo é um servidor mais gostoso de jogar no longo prazo.</p>
<h3 id="3-de-novembro-de-2026">3 de novembro de 2026</h3>
<ul><li>Corrigidos os limites documentados de proteção de bases: agora são 32 chunks, com energia inicial de 24 horas e consumo ajustado ao tamanho da área.</li><li>Atualizados os dados dos túmulos: duração de 24 horas, armazenamento de 70% do XP, limite de 18 por jogador e proteção inicial de cinco minutos.</li><li>Corrigidos os níveis de acesso às dimensões: Nether no nível 15 e End no nível 30.</li><li>Atualizada a bússola de explorador com os 16 alvos atualmente definidos, incluindo vilas, minas, ruínas, fortalezas e destinos do Nether e do End.</li><li>Revisados os baús de tesouro: frequência, distância, duração, reserva inicial, chance de mimic e recompensas conforme as configurações atuais.</li><li>Incluído o NPC Guia e detalhados os recursos atuais de chat, guildas, nametags, lista de jogadores e placar.</li><li>Documentados a Pedra do Regresso, o localizador de chunks de slime e as aparições misteriosas em áreas selvagens.</li><li>Atualizada a documentação das melhorias de geração, receitas, agricultura, decoração e personalização.</li><li>Corrigidas informações desatualizadas sobre efeitos de armadura e entrega de mochila inicial; removidos recursos que não constam mais nas configurações atuais.</li><li>Registrados ajustes recentes de economia, XP de pesca do mcMMO e XP de jornada por colocação de blocos.</li></ul>
<h3 id="2-de-novembro-de-2026">2 de novembro de 2026</h3>
<ul><li>Guia de recursos do servidor consolidado em português, com progressão, Codex, bases, combate, exploração, recompensas e utilidades.</li></ul>
        </article>
    </main>

<?php require __DIR__ . '/footer.php'; ?>

</body>
</html>
