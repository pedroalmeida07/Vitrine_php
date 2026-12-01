<?php
/** @var array $listaDeCarros */

$imagensDosCarros = [
    'https://mundodoautomovelparapcd.com.br/wp-content/uploads/2025/04/Novo-Renault-Kwid-2026.jpg',
    'https://www.clubalfa.it/en/assets/media/2025/07/Fiat-mobi.jpg',
    'https://www.webmotors.com.br/wp-content/uploads/2020/05/06093403/volkswagen_gol_bluemotion_5-door_1.jpg',
    'https://www.chevrolet.com.br/content/dam/chevrolet/south-america/brazil/portuguese/index/portable-navigation/jellys/02-images/onix.jpg?imwidth=1200',
    'https://carroarretado.com.br/wp-content/uploads/2022/12/Novo-Hyundai-HB20-Edicao-Especial-scaled.jpg',
    'https://cdn.motor1.com/images/mgl/6ZzYpG/s1/toyota-corolla-hybrid-2024.jpg',
    'https://tse3.mm.bing.net/th/id/OIP.Z3ilMRtEXk38nCwX-yP8RQHaEI?r=0&rs=1&pid=ImgDetMain&o=7&rm=3',
    'https://carroemotos.com.br/wp-content/uploads/2025/07/instagram-batmobile-e1752620715292.jpg',
    'https://cdn.autopapo.com.br/box/uploads/2024/04/15110138/jeep-compass-2025-s-5-1920x1080.jpg',
    'https://static1.hotcarsimages.com/wordpress/wp-content/uploads/2024/03/porsche-911_carrera_gts_uk-version-2023-1600-06.jpg',
    'https://mundodoautomovelparapcd.com.br/wp-content/uploads/2025/07/nissan-kicks-advance-2026-08.webp',
    'https://www.usnews.com/object/image/00000193-892b-d222-a997-a97be28d0000/usnpx-2025fordranger-angularfront-zd.jpg?update-time=1733173574540&size=responsiveGallery',
    'https://images.carexpert.com.au/resize/3000/-/app/uploads/2023/02/BMW-320i-Sedan-M-Sport-HERO-16x9-1.jpg',
    'https://www.byd.com/material/byd-site/eu/electric-cars/dolphin/xl/Dolphin-exterior-01-xl.jpg',
    'https://www.hdcarwallpapers.com/walls/ferrari_f8_tributo_2019_4k-HD.jpg',
];
?>

<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Pedro Cars - Catálogo</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <style>
            .card-img-top {
                height: 200px;
                object-fit: cover;
            }
            .card {
                transition: transform 0.2s ease-in-out;
            }
            .card:hover {
                transform: translateY(-5px);
            }
        </style>
    </head>
    <body class="bg-light">
        <nav class="navbar navbar-dark bg-dark mb-4">
            <div class="container">
                <a class="navbar-brand fw-bold" href="#">Pedro Cars</a>
            </div>
        </nav>

        <div class="container pb-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Acelere seu sonho!</h2>
                <p class="text-muted">Confira nossos veículos disponíveis em estoque</p>
            </div>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <?php foreach ($listaDeCarros as $indice => $carro): ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="<?= htmlspecialchars($imagensDosCarros[$indice] ?? $imagensDosCarros[0], ENT_QUOTES, 'UTF-8'); ?>"
                                 class="card-img-top"
                                 alt="<?= htmlspecialchars($carro['marca'] . ' ' . $carro['modelo'], ENT_QUOTES, 'UTF-8'); ?>">
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge bg-secondary mb-1"><?= htmlspecialchars($carro['marca'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    <h5 class="card-title fw-bold mb-0"><?= htmlspecialchars($carro['modelo'], ENT_QUOTES, 'UTF-8'); ?></h5>
                                </div>
                                <p class="card-text text-muted small mb-3">
                                    <strong>Ano:</strong> <?= htmlspecialchars((string) $carro['ano'], ENT_QUOTES, 'UTF-8'); ?> •
                                    <strong>Motor:</strong> <?= htmlspecialchars($carro['motor'], ENT_QUOTES, 'UTF-8'); ?><br>
                                    <strong>Quilometragem:</strong> <?= number_format((float) $carro['km'], 0, ',', '.'); ?> km
                                </p>
                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted d-block">Valor</small>
                                        <span class="fs-5 fw-bold text-success">
                                            R$ <?= number_format((float) $carro['valor'], 2, ',', '.'); ?>
                                        </span>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <a class="btn btn-sm btn-outline-primary" href="editar.php?id=<?= urlencode((string) $carro['id']); ?>">Editar</a>
                                        <a class="btn btn-sm btn-outline-danger" href="excluir.php?id=<?= urlencode((string) $carro['id']); ?>">Excluir</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (empty($listaDeCarros)): ?>
                <div class="alert alert-info text-center mt-4" role="alert">
                    Nenhum veículo cadastrado no momento.
                </div>
            <?php endif; ?>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>
