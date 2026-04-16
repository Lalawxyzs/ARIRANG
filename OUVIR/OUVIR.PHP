<?php 
$grupos = [
    'STRAYKIDS' => [
        'ano' => 2018,
        'descricao' => 'Stray Kids é um grupo masculino sul-coreano formado pela JYP Entertainment. É composto por oito integrantes: Bang Chan, Lee Know, Changbin, Hyunjin, Han, Felix, Seungmin e I.N.',
        'capa' => "../IMAGENS/straykids.jpg",
        'link' => 'https://www.youtube.com/@StrayKids',
    ],
    'TXT' => [
        'ano' => 2019,
        'descricao' => 'Tomorrow X Together, comumente abreviado como TXT, é um grupo masculino sul-coreano formado pela Big Hit Entertainment. O grupo é composto por cinco integrantes: Yeonjun, Soobin, Beomgyu, Taehyun e HueningKai. ',
        'capa' => "../IMAGENS/txt.jpg",
        'link' => 'https://www.youtube.com/@TXT_bighit',
    ],
    'BLACKPINK' => [
        'ano' => 2016,
        'descricao' => 'Blackpink é um grupo feminino sul-coreano, formado pela YG Entertainment, composto por Jisoo, Jennie, Rosé e Lisa.',
        'capa' => "../IMAGENS/BLACKPINK.jpg",
        'link' => 'https://www.youtube.com/@BLACKPINK',
    ],
    'TWICE' => [
        'ano' => 2015,
        'descricao' => 'Twice é um grupo feminino sul-coreano formado por nove integrantes: Im Na-yeon, Yoo Jeong-yeon, Momo Hirai, Sana Minatozaki, Park Ji-hyo, Mina Myoi, Kim Da-hyun, Son Chae-young e Chou Tzu-yu.',
        'capa' => "../IMAGENS/twice.jpg",
        'link' => 'https://www.youtube.com/@TWICE',
    ],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
    <link rel="stylesheet" href="../CSS/STYEL3.CSS" />
</head>
<body>
    <?php include '../INCLUDES/header.php'; ?>
    <main>
        <h1>Ouça agora outros grupos de K-pop!</h1>
    <div class="lista-albuns">

    <?php foreach ($grupos as $titulo => $info): ?>

      <div class="card">
        <img src="<?php echo $info['capa']; ?>" alt="Capa do álbum <?php echo $titulo; ?>"/>
        <div class="card-info">
          <h2><?php echo $titulo; ?></h2>
          <p class="ano"><?php echo $info['ano']; ?></p>
          <p class="descricao"><?php echo $info['descricao']; ?></p>
          <a href="<?php echo $info['link']; ?>" target="_blank">CLIQUE AQUI PARA OUVIR</a>

        </div>
      </div>

    <?php endforeach; ?>

</main>

    <?php include '../INCLUDES/footer.php'; ?>
</body>
</html>