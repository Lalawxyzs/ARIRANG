<?php 
$albuns = [
    'Map of the Soul: 7' => [
        'ano' => 2020,
        'descricao' => 'Álbum mais vendido da história da Coreia do Sul, com hits como "ON" e "Black Swan".',
        'capa' => "../IMAGENS/map of the soul.jpg",
        'link' => 'https://www.youtube.com/watch?v=YgBlISXhoP8&list=OLAK5uy_nzEPBPA0x5BxgeWmvfkSQMqSoLL9MH1G4',
    ],
    'Love Yourself: Tear' => [
        'ano' => 2018,
        'descricao' => 'Marcado pelo sucesso global "Fake Love" e por ser o primeiro álbum de K-pop a atingir o topo da Billboard 200.',
        'capa' => "../IMAGENS/love yourself.jpg",
        'link' => 'https://www.youtube.com/watch?v=zdLvqiOmWq4&list=PLgNAVqTsP7odsw1WoIkj4D_w8NAqm9-2Q',
    ],
    'Wings' => [
        'ano' => 2016,
        'descricao' => 'Consolidou o grupo internacionalmente com o sucesso "Blood Sweat & Tears", marcando uma fase mais madura e sombria.',
        'capa' => "../IMAGENS/wings.jpg",
        'link' => 'https://www.youtube.com/watch?v=v5LtIAyWc8A&list=PLgNAVqTsP7oeJtjz92wbG0RuHfFh3vH0n',
    ],
    'ARIRANG' => [
        'ano' => 2026,
        'descricao' => 'O álbum ARIRANG celebra o retorno triunfal do BTS em 2026, unindo raízes coreanas e sonoridade pop moderna para marcar o início de uma nova era global do grupo.',
        'capa' => "../IMAGENS/arirang.jpg",
        'link' => 'https://www.youtube.com/watch?v=RBaSiVjtKR4&list=PLxA687tYuMWh5kVzLXuL8VGeb0sS8dayD',
    ],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>ARIRANG</title>
    <LINK rel="stylesheet" href="../CSS/STYEL3.CSS"
</head>
<body>
    <?php include '../INCLUDES/header.php'; ?>
<main>
    <h1>Conheça os álbuns mais famosos!</h1>
    <div class="lista-albuns">

    <?php foreach ($albuns as $titulo => $info): ?>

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