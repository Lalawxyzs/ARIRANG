<?php
function calcularTotal($preco, $quantidade, $taxaServico = 0.10)
{
    $subtotal    = $preco * $quantidade;
    $taxa        = $subtotal * $taxaServico;
    $total       = $subtotal + $taxa;
    return [
        "subtotal" => $subtotal,
        "taxa"     => $taxa,
        "total"    => $total
    ];
}

$shows = [
    [
        "cidade"  => "São Paulo",
        "pais"    => "Brasil",
        "local"   => "Morumbis",
        "data"    => "12/07/2026",
        "preco"   => 450.00,
        "status"  => "disponivel"
    ],
    [
        "cidade"  => "Buenos Aires",
        "pais"    => "Argentina",
        "local"   => "Estadio Monumental",
        "data"    => "16/07/2026",
        "preco"   => 380.00,
        "status"  => "disponivel"
    ],
    [
        "cidade"  => "Londres",
        "pais"    => "Reino Unido",
        "local"   => "Wembley Stadium",
        "data"    => "05/08/2026",
        "preco"   => 490.00,
        "status"  => "disponivel"
    ],
    [
        "cidade"  => "Seul",
        "pais"    => "Coreia do Sul",
        "local"   => "Seoul World Cup Stadium",
        "data"    => "30/08/2026",
        "preco"   => 350.00,
        "status"  => "disponivel"
    ],
];

$resultado   = null;
$showSel     = null;
$erroCampos  = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $idxShow    = isset($_POST["show"])       ? (int)$_POST["show"]       : -1;
    $quantidade = isset($_POST["quantidade"]) ? (int)$_POST["quantidade"] : 0;

    if ($idxShow >= 0 && $idxShow < count($shows) && $quantidade > 0 && $quantidade <= 10) {
        $showSel  = $shows[$idxShow];
        $resultado = calcularTotal($showSel["preco"], $quantidade);
    } else {
        $erroCampos = true;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ARIRANG</title>
    <link rel="stylesheet" href="../CSS/STYLE4.CSS" />
</head>

<body>
    <?php include '../INCLUDES/header.php'; ?>
    <main>
        <h1>BTS World Tour</h1>
    </main>
    <section class="secao">
        <h2>Datas da Turnê</h2>
        <div class="shows-lista">
            <?php foreach ($shows as $show): ?>
                <div class="show-card">
                    <div class="show-info">
                        <span class="show-data"><?= $show["data"] ?> — <?= $show["pais"] ?></span>
                        <span class="show-cidade"><?= $show["cidade"] ?></span>
                        <span class="show-local"><?= $show["local"] ?></span>
                    </div>
                    <div class="show-direita">
                        <div class="show-preco">
                            R$ <?= number_format($show["preco"], 2, ',', '.') ?>
                        </div>
                        <span class="badge <?= $show["status"] ?>">
                            <?= $show["status"] === "disponivel" ? "Disponível" : "Esgotado" ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="secao">
        <h2>Calcular Ingressos</h2>

        <div class="calc-box">
            <form method="POST" action="shows.php">

                <label for="show">Escolha o show</label>
                <select name="show" id="show" required>

                    <?php foreach ($shows as $i => $show): ?>
                        <?php if ($show["status"] === "disponivel"): ?>
                            <option value="<?= $i ?>"
                                <?= (isset($_POST["show"]) && $_POST["show"] == $i) ? "selected" : "" ?>>
                                <?= $show["cidade"] ?> — <?= $show["data"] ?>
                                (R$ <?= number_format($show["preco"], 2, ',', '.') ?>)
                            </option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>

                <label for="quantidade">Quantidade de ingressos (máx. 10)</label>
                <input
                    type="number"
                    name="quantidade"
                    id="quantidade"
                    min="1" max="10"

                    value="<?= isset($_POST["quantidade"]) ? (int)$_POST["quantidade"] : "" ?>"
                    required />

                <button type="submit" class="btn-calc">Calcular Total</button>
            </form>

            <?php if ($resultado): ?>
                <div class="resultado">
                    <h3>Resumo do Pedido</h3>
                    <div class="resultado-linha">
                        <span>Show</span>
                        <span><?= $showSel["cidade"] ?> — <?= $showSel["data"] ?></span>
                    </div>
                    <div class="resultado-linha">
                        <span>Preço unitário</span>
                        <span>R$ <?= number_format($showSel["preco"], 2, ',', '.') ?></span>
                    </div>
                    <div class="resultado-linha">
                        <span>Quantidade</span>
                        <span><?= (int)$_POST["quantidade"] ?> ingresso(s)</span>
                    </div>
                    <div class="resultado-linha">
                        <span>Subtotal</span>
                        <span>R$ <?= number_format($resultado["subtotal"], 2, ',', '.') ?></span>
                    </div>
                    <div class="resultado-linha">
                        <span>Taxa de serviço (10%)</span>
                        <span>R$ <?= number_format($resultado["taxa"], 2, ',', '.') ?></span>
                    </div>
                    <div class="resultado-linha">
                        <span>TOTAL</span>
                        <span>R$ <?= number_format($resultado["total"], 2, ',', '.') ?></span>
                    </div>
                </div>
            <?php elseif ($erroCampos): ?>
                <div class="erro">Preencha todos os campos corretamente. Quantidade entre 1 e 10.</div>
            <?php endif; ?>
        </div>
    </section>
    <?php include '../INCLUDES/footer.php'; ?>

</body>

</html>