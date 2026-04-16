<?php
$membros = [
    "V" => [
        "nome"      => "Kim Tae-hyung",
        "funcao"    => "Vocalista e Dançarino",
        "idade"     => '30 anos',
        "cidade"    => "Daegu, Coreia do Sul",
        "curiosidade" => "É apaixonado por arte e pintura. Adora museus e toca saxofone nas horas vagas.",
        "foto" => '../IMAGENS/v.jpg',
    ],
    "Jimin" => [
        "nome"      => "Park Ji-min",
        "funcao"    => "Vocalista Principal e Dançarino",
        "idade"     => '30 anos',
        "cidade"    => "Busan, Coreia do Sul",
        "curiosidade" => "Formado em dança contemporânea. Conhecido pela expressividade e energia no palco.",
        "foto" => '../IMAGENS/jimin.jpg',
    ],
    "J-hope" => [
        "nome"      => "Jung Ho-seok",
        "funcao"    => "Rapper e Coreógrafo",
        "idade"     => '32 anos',
        "cidade"    => "Gwangju, Coreia do Sul",
        "curiosidade" => "É o diretor de dança do grupo. Tem um solo de palco que arrasa os fãs em todo show.",
        "foto" => '../IMAGENS/jhope.jpg',
    ],
    "JK" => [
        "nome"      => "Jeon Jung-kook",
        "funcao"    => "Vocalista Principal",
        "idade"     => '28 anos',
        "cidade"    => "Busan, Coreia do Sul",
        "curiosidade" => "O 'Golden Maknae' do grupo. É talentoso em tudo o que faz, desde esportes e desenho até edição de vídeo.",
        "foto" => '../IMAGENS/jk.jpg',
    ],
    "RM" => [
        "nome"      => "Kim Nam-joon",
        "funcao"    => "Líder e Rapper",
        "idade"     => '31 anos',
        "cidade"    => "Ilsan, Coreia do Sul",
        "curiosidade" => "Possui um QI de 148 e aprendeu inglês sozinho. É o principal compositor e porta-voz do grupo.",
        "foto" => '../IMAGENS/rm.jpg',
    ],
    "Suga" => [
        "nome"      => "Min Yoon-gi",
        "funcao"    => "Rapper e Produtor",
        "idade"     => '33 anos',
        "cidade"    => "Daegu, Coreia do Sul",
        "curiosidade" => "Produz músicas desde os 13 anos. É conhecido por suas letras profundas e por sua personalidade calma e sincera.",
        "foto" => '../IMAGENS/suga.jpg',
    ],
    "Jin" => [
        "nome"      => "Kim Seok-jin",
        "funcao"    => "Vocalista",
        "idade"     => '33 anos',
        "cidade"    => "Anyang, Coreia do Sul",
        "curiosidade" => "Conhecido como 'Worldwide Handsome'. Além de cantar, é um excelente cozinheiro e ama contar piadas de tio.",
        "foto" => '../IMAGENS/jin.jpg',
    ]
];
$escolhido = isset($_GET['membro']) ? $_GET['membro'] : null;
$membroAtual = ($escolhido && array_key_exists($escolhido, $membros))
               ? $membros[$escolhido]
               : null;
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>ARIRANG</title>
    <link rel="stylesheet" href="../CSS/STYLE2.CSS">
</head>

<body>
    <?php include '../INCLUDES/header.php'; ?>
    <div class="container">
        <h1>Sobre o BTS</h1>
        <p class="subtitulo">O BTS, também conhecido como Bangtan Boys,
            é um grupo sul-coreano que transcendeu as fronteiras do K-pop
            para se tornar um fenômeno global. Formado pela Big Hit Music
            em 2013, o septeto é composto por RM, Jin, Suga, J-Hope, Jimin, V e Jungkook.
            Reconhecidos por suas letras introspectivas que abordam saúde mental,
            juventude e amor-próprio, eles acumularam recordes na Billboard, discursaram
            na ONU e construíram uma conexão sem precedentes com seus fãs, conhecidos como ARMY.</p>

        <form method="GET" action="sobre.php">
            <?php foreach ($membros as $chave => $info): ?>
                <button
                    type="submit"
                    name="membro"
                    value="<?php echo $chave; ?>"
                    class="<?php echo ($escolhido === $chave) ? 'ativo' : ''; ?>">
                    <?php echo $info['nome']; ?>
                </button>
            <?php endforeach; ?>
        </form>

        <?php if ($membroAtual): ?>
            <div class="card">
                <img src="<?php echo $membroAtual['foto']; ?>" alt="<?php echo $membroAtual['nome']; ?>" />
                <div class="card-info">
                    <h2><?php echo $membroAtual['nome']; ?></h2>
                    <p class="funcao"><?php echo $membroAtual['funcao']; ?></p>
                    <p class="detalhe">Idade: <span><?php echo $membroAtual['idade']; ?> anos</span></p>
                    <p class="detalhe">Cidade: <span><?php echo $membroAtual['cidade']; ?></span></p>
                    <p class="curiosidade">💬 <?php echo $membroAtual['curiosidade']; ?></p>
                </div>
            </div>

        <?php else: ?>
            <p class="aviso">Selecione um membro acima para ver as informações.</p>
        <?php endif; ?>

    </div>

    <?php include '../INCLUDES/footer.php'; ?>
</body>

</html>