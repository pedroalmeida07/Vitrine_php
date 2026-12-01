<?php
/** @var array $listaDeCarros */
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
                
                <!-- Carro 1 -->
                <?php if (isset($listaDeCarros[0])): ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="https://mundodoautomovelparapcd.com.br/wp-content/uploads/2025/04/Novo-Renault-Kwid-2026.jpg" 
                                 class="card-img-top" 
                                 alt="<?= htmlspecialchars($listaDeCarros[0]['marca'] . ' ' . $listaDeCarros[0]['modelo']); ?>">
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge bg-secondary mb-1"><?= htmlspecialchars($listaDeCarros[0]['marca']); ?></span>
                                    <h5 class="card-title fw-bold mb-0"><?= htmlspecialchars($listaDeCarros[0]['modelo']); ?></h5>
                                </div>
                                <p class="card-text text-muted small mb-3">
                                    <strong>Ano:</strong> <?= htmlspecialchars($listaDeCarros[0]['ano']); ?> • 
                                    <strong>Motor:</strong> <?= htmlspecialchars($listaDeCarros[0]['motor']); ?> <br>
                                    <strong>Quilometragem:</strong> <?= number_format((float)$listaDeCarros[0]['km'], 0, ',', '.'); ?> km
                                </p>
                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted d-block">Valor</small>
                                        <span class="fs-5 fw-bold text-success">
                                            R$ <?= number_format((float)$listaDeCarros[0]['valor'], 2, ',', '.'); ?>
                                        </span>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <a class="btn btn-sm btn-outline-primary" href="editar.php?id=<?= $listaDeCarros[0]['id']; ?>">Editar</a>
                                        <a class="btn btn-sm btn-outline-danger" href="excluir.php?id=<?= $listaDeCarros[0]['id']; ?>">Excluir</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Carro 2 -->
                <?php if (isset($listaDeCarros[1])): ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="https://www.clubalfa.it/en/assets/media/2025/07/Fiat-mobi.jpg" 
                                 class="card-img-top" 
                                 alt="<?= htmlspecialchars($listaDeCarros[1]['marca'] . ' ' . $listaDeCarros[1]['modelo']); ?>">
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge bg-secondary mb-1"><?= htmlspecialchars($listaDeCarros[1]['marca']); ?></span>
                                    <h5 class="card-title fw-bold mb-0"><?= htmlspecialchars($listaDeCarros[1]['modelo']); ?></h5>
                                </div>
                                <p class="card-text text-muted small mb-3">
                                    <strong>Ano:</strong> <?= htmlspecialchars($listaDeCarros[1]['ano']); ?> • 
                                    <strong>Motor:</strong> <?= htmlspecialchars($listaDeCarros[1]['motor']); ?> <br>
                                    <strong>Quilometragem:</strong> <?= number_format((float)$listaDeCarros[1]['km'], 0, ',', '.'); ?> km
                                </p>
                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted d-block">Valor</small>
                                        <span class="fs-5 fw-bold text-success">
                                            R$ <?= number_format((float)$listaDeCarros[1]['valor'], 2, ',', '.'); ?>
                                        </span>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <a class="btn btn-sm btn-outline-primary" href="editar.php?id=<?= $listaDeCarros[1]['id']; ?>">Editar</a>
                                        <a class="btn btn-sm btn-outline-danger" href="excluir.php?id=<?= $listaDeCarros[1]['id']; ?>">Excluir</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Carro 3 -->
                <?php if (isset($listaDeCarros[2])): ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="https://www.webmotors.com.br/wp-content/uploads/2020/05/06093403/volkswagen_gol_bluemotion_5-door_1.jpg" 
                                 class="card-img-top" 
                                 alt="<?= htmlspecialchars($listaDeCarros[2]['marca'] . ' ' . $listaDeCarros[2]['modelo']); ?>">
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge bg-secondary mb-1"><?= htmlspecialchars($listaDeCarros[2]['marca']); ?></span>
                                    <h5 class="card-title fw-bold mb-0"><?= htmlspecialchars($listaDeCarros[2]['modelo']); ?></h5>
                                </div>
                                <p class="card-text text-muted small mb-3">
                                    <strong>Ano:</strong> <?= htmlspecialchars($listaDeCarros[2]['ano']); ?> • 
                                    <strong>Motor:</strong> <?= htmlspecialchars($listaDeCarros[2]['motor']); ?> <br>
                                    <strong>Quilometragem:</strong> <?= number_format((float)$listaDeCarros[2]['km'], 0, ',', '.'); ?> km
                                </p>
                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted d-block">Valor</small>
                                        <span class="fs-5 fw-bold text-success">
                                            R$ <?= number_format((float)$listaDeCarros[2]['valor'], 2, ',', '.'); ?>
                                        </span>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <a class="btn btn-sm btn-outline-primary" href="editar.php?id=<?= $listaDeCarros[2]['id']; ?>">Editar</a>
                                        <a class="btn btn-sm btn-outline-danger" href="excluir.php?id=<?= $listaDeCarros[2]['id']; ?>">Excluir</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Carro 4 -->
                <?php if (isset($listaDeCarros[3])): ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="https://www.chevrolet.com.br/content/dam/chevrolet/south-america/brazil/portuguese/index/portable-navigation/jellys/02-images/onix.jpg?imwidth=1200" 
                                 class="card-img-top" 
                                 alt="<?= htmlspecialchars($listaDeCarros[3]['marca'] . ' ' . $listaDeCarros[3]['modelo']); ?>">
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge bg-secondary mb-1"><?= htmlspecialchars($listaDeCarros[3]['marca']); ?></span>
                                    <h5 class="card-title fw-bold mb-0"><?= htmlspecialchars($listaDeCarros[3]['modelo']); ?></h5>
                                </div>
                                <p class="card-text text-muted small mb-3">
                                    <strong>Ano:</strong> <?= htmlspecialchars($listaDeCarros[3]['ano']); ?> • 
                                    <strong>Motor:</strong> <?= htmlspecialchars($listaDeCarros[3]['motor']); ?> <br>
                                    <strong>Quilometragem:</strong> <?= number_format((float)$listaDeCarros[3]['km'], 0, ',', '.'); ?> km
                                </p>
                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted d-block">Valor</small>
                                        <span class="fs-5 fw-bold text-success">
                                            R$ <?= number_format((float)$listaDeCarros[3]['valor'], 2, ',', '.'); ?>
                                        </span>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <a class="btn btn-sm btn-outline-primary" href="editar.php?id=<?= $listaDeCarros[3]['id']; ?>">Editar</a>
                                        <a class="btn btn-sm btn-outline-danger" href="excluir.php?id=<?= $listaDeCarros[3]['id']; ?>">Excluir</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Carro 5 -->
                <?php if (isset($listaDeCarros[4])): ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="https://carroarretado.com.br/wp-content/uploads/2022/12/Novo-Hyundai-HB20-Edicao-Especial-scaled.jpg" 
                                 class="card-img-top" 
                                 alt="<?= htmlspecialchars($listaDeCarros[4]['marca'] . ' ' . $listaDeCarros[4]['modelo']); ?>">
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge bg-secondary mb-1"><?= htmlspecialchars($listaDeCarros[4]['marca']); ?></span>
                                    <h5 class="card-title fw-bold mb-0"><?= htmlspecialchars($listaDeCarros[4]['modelo']); ?></h5>
                                </div>
                                <p class="card-text text-muted small mb-3">
                                    <strong>Ano:</strong> <?= htmlspecialchars($listaDeCarros[4]['ano']); ?> • 
                                    <strong>Motor:</strong> <?= htmlspecialchars($listaDeCarros[4]['motor']); ?> <br>
                                    <strong>Quilometragem:</strong> <?= number_format((float)$listaDeCarros[4]['km'], 0, ',', '.'); ?> km
                                </p>
                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted d-block">Valor</small>
                                        <span class="fs-5 fw-bold text-success">
                                            R$ <?= number_format((float)$listaDeCarros[4]['valor'], 2, ',', '.'); ?>
                                        </span>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <a class="btn btn-sm btn-outline-primary" href="editar.php?id=<?= $listaDeCarros[4]['id']; ?>">Editar</a>
                                        <a class="btn btn-sm btn-outline-danger" href="excluir.php?id=<?= $listaDeCarros[4]['id']; ?>">Excluir</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Carro 6 -->
                <?php if (isset($listaDeCarros[5])): ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="https://cdn.motor1.com/images/mgl/6ZzYpG/s1/toyota-corolla-hybrid-2024.jpg" 
                                 class="card-img-top" 
                                 alt="<?= htmlspecialchars($listaDeCarros[5]['marca'] . ' ' . $listaDeCarros[5]['modelo']); ?>">
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge bg-secondary mb-1"><?= htmlspecialchars($listaDeCarros[5]['marca']); ?></span>
                                    <h5 class="card-title fw-bold mb-0"><?= htmlspecialchars($listaDeCarros[5]['modelo']); ?></h5>
                                </div>
                                <p class="card-text text-muted small mb-3">
                                    <strong>Ano:</strong> <?= htmlspecialchars($listaDeCarros[5]['ano']); ?> • 
                                    <strong>Motor:</strong> <?= htmlspecialchars($listaDeCarros[5]['motor']); ?> <br>
                                    <strong>Quilometragem:</strong> <?= number_format((float)$listaDeCarros[5]['km'], 0, ',', '.'); ?> km
                                </p>
                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted d-block">Valor</small>
                                        <span class="fs-5 fw-bold text-success">
                                            R$ <?= number_format((float)$listaDeCarros[5]['valor'], 2, ',', '.'); ?>
                                        </span>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <a class="btn btn-sm btn-outline-primary" href="editar.php?id=<?= $listaDeCarros[5]['id']; ?>">Editar</a>
                                        <a class="btn btn-sm btn-outline-danger" href="excluir.php?id=<?= $listaDeCarros[5]['id']; ?>">Excluir</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            
                <!-- Carro 7 -->
                <?php if (isset($listaDeCarros[6])): ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="https://tse3.mm.bing.net/th/id/OIP.Z3ilMRtEXk38nCwX-yP8RQHaEI?r=0&rs=1&pid=ImgDetMain&o=7&rm=3" 
                                 class="card-img-top" 
                                 alt="<?= htmlspecialchars($listaDeCarros[6]['marca'] . ' ' . $listaDeCarros[6]['modelo']); ?>">
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge bg-secondary mb-1"><?= htmlspecialchars($listaDeCarros[6]['marca']); ?></span>
                                    <h5 class="card-title fw-bold mb-0"><?= htmlspecialchars($listaDeCarros[6]['modelo']); ?></h5>
                                </div>
                                <p class="card-text text-muted small mb-3">
                                    <strong>Ano:</strong> <?= htmlspecialchars($listaDeCarros[6]['ano']); ?> • 
                                    <strong>Motor:</strong> <?= htmlspecialchars($listaDeCarros[6]['motor']); ?> <br>
                                    <strong>Quilometragem:</strong> <?= number_format((float)$listaDeCarros[6]['km'], 0, ',', '.'); ?> km
                                </p>
                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted d-block">Valor</small>
                                        <span class="fs-5 fw-bold text-success">
                                            R$ <?= number_format((float)$listaDeCarros[6]['valor'], 2, ',', '.'); ?>
                                        </span>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <a class="btn btn-sm btn-outline-primary" href="editar.php?id=<?= $listaDeCarros[6]['id']; ?>">Editar</a>
                                        <a class="btn btn-sm btn-outline-danger" href="excluir.php?id=<?= $listaDeCarros[6]['id']; ?>">Excluir</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Carro 8 -->
                <?php if (isset($listaDeCarros[7])): ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="https://carroemotos.com.br/wp-content/uploads/2025/07/instagram-batmobile-e1752620715292.jpg" 
                                 class="card-img-top" 
                                 alt="<?= htmlspecialchars($listaDeCarros[7]['marca'] . ' ' . $listaDeCarros[7]['modelo']); ?>">
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge bg-secondary mb-1"><?= htmlspecialchars($listaDeCarros[7]['marca']); ?></span>
                                    <h5 class="card-title fw-bold mb-0"><?= htmlspecialchars($listaDeCarros[7]['modelo']); ?></h5>
                                </div>
                                <p class="card-text text-muted small mb-3">
                                    <strong>Ano:</strong> <?= htmlspecialchars($listaDeCarros[7]['ano']); ?> • 
                                    <strong>Motor:</strong> <?= htmlspecialchars($listaDeCarros[7]['motor']); ?> <br>
                                    <strong>Quilometragem:</strong> <?= number_format((float)$listaDeCarros[7]['km'], 0, ',', '.'); ?> km
                                </p>
                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted d-block">Valor</small>
                                        <span class="fs-5 fw-bold text-success">
                                            R$ <?= number_format((float)$listaDeCarros[7]['valor'], 2, ',', '.'); ?>
                                        </span>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <a class="btn btn-sm btn-outline-primary" href="editar.php?id=<?= $listaDeCarros[7]['id']; ?>">Editar</a>
                                        <a class="btn btn-sm btn-outline-danger" href="excluir.php?id=<?= $listaDeCarros[7]['id']; ?>">Excluir</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Carro 9 -->
                <?php if (isset($listaDeCarros[8])): ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="https://cdn.autopapo.com.br/box/uploads/2024/04/15110138/jeep-compass-2025-s-5-1920x1080.jpg" 
                                 class="card-img-top" 
                                 alt="<?= htmlspecialchars($listaDeCarros[8]['marca'] . ' ' . $listaDeCarros[8]['modelo']); ?>">
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge bg-secondary mb-1"><?= htmlspecialchars($listaDeCarros[8]['marca']); ?></span>
                                    <h5 class="card-title fw-bold mb-0"><?= htmlspecialchars($listaDeCarros[8]['modelo']); ?></h5>
                                </div>
                                <p class="card-text text-muted small mb-3">
                                    <strong>Ano:</strong> <?= htmlspecialchars($listaDeCarros[8]['ano']); ?> • 
                                    <strong>Motor:</strong> <?= htmlspecialchars($listaDeCarros[8]['motor']); ?> <br>
                                    <strong>Quilometragem:</strong> <?= number_format((float)$listaDeCarros[8]['km'], 0, ',', '.'); ?> km
                                </p>
                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted d-block">Valor</small>
                                        <span class="fs-5 fw-bold text-success">
                                            R$ <?= number_format((float)$listaDeCarros[8]['valor'], 2, ',', '.'); ?>
                                        </span>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <a class="btn btn-sm btn-outline-primary" href="editar.php?id=<?= $listaDeCarros[8]['id']; ?>">Editar</a>
                                        <a class="btn btn-sm btn-outline-danger" href="excluir.php?id=<?= $listaDeCarros[8]['id']; ?>">Excluir</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Carro 10 -->
                <?php if (isset($listaDeCarros[9])): ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="https://static1.hotcarsimages.com/wordpress/wp-content/uploads/2024/03/porsche-911_carrera_gts_uk-version-2023-1600-06.jpg" 
                                 class="card-img-top" 
                                 alt="<?= htmlspecialchars($listaDeCarros[9]['marca'] . ' ' . $listaDeCarros[9]['modelo']); ?>">
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge bg-secondary mb-1"><?= htmlspecialchars($listaDeCarros[9]['marca']); ?></span>
                                    <h5 class="card-title fw-bold mb-0"><?= htmlspecialchars($listaDeCarros[9]['modelo']); ?></h5>
                                </div>
                                <p class="card-text text-muted small mb-3">
                                    <strong>Ano:</strong> <?= htmlspecialchars($listaDeCarros[9]['ano']); ?> • 
                                    <strong>Motor:</strong> <?= htmlspecialchars($listaDeCarros[9]['motor']); ?> <br>
                                    <strong>Quilometragem:</strong> <?= number_format((float)$listaDeCarros[9]['km'], 0, ',', '.'); ?> km
                                </p>
                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted d-block">Valor</small>
                                        <span class="fs-5 fw-bold text-success">
                                            R$ <?= number_format((float)$listaDeCarros[9]['valor'], 2, ',', '.'); ?>
                                        </span>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <a class="btn btn-sm btn-outline-primary" href="editar.php?id=<?= $listaDeCarros[9]['id']; ?>">Editar</a>
                                        <a class="btn btn-sm btn-outline-danger" href="excluir.php?id=<?= $listaDeCarros[9]['id']; ?>">Excluir</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Carro 11 -->
                <?php if (isset($listaDeCarros[10])): ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="https://mundodoautomovelparapcd.com.br/wp-content/uploads/2025/07/nissan-kicks-advance-2026-08.webp" 
                                 class="card-img-top" 
                                 alt="<?= htmlspecialchars($listaDeCarros[10]['marca'] . ' ' . $listaDeCarros[10]['modelo']); ?>">
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge bg-secondary mb-1"><?= htmlspecialchars($listaDeCarros[10]['marca']); ?></span>
                                    <h5 class="card-title fw-bold mb-0"><?= htmlspecialchars($listaDeCarros[10]['modelo']); ?></h5>
                                </div>
                                <p class="card-text text-muted small mb-3">
                                    <strong>Ano:</strong> <?= htmlspecialchars($listaDeCarros[10]['ano']); ?> • 
                                    <strong>Motor:</strong> <?= htmlspecialchars($listaDeCarros[10]['motor']); ?> <br>
                                    <strong>Quilometragem:</strong> <?= number_format((float)$listaDeCarros[10]['km'], 0, ',', '.'); ?> km
                                </p>
                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted d-block">Valor</small>
                                        <span class="fs-5 fw-bold text-success">
                                            R$ <?= number_format((float)$listaDeCarros[10]['valor'], 2, ',', '.'); ?>
                                        </span>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <a class="btn btn-sm btn-outline-primary" href="editar.php?id=<?= $listaDeCarros[10]['id']; ?>">Editar</a>
                                        <a class="btn btn-sm btn-outline-danger" href="excluir.php?id=<?= $listaDeCarros[10]['id']; ?>">Excluir</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Carro 12 -->
                <?php if (isset($listaDeCarros[11])): ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="https://www.usnews.com/object/image/00000193-892b-d222-a997-a97be28d0000/usnpx-2025fordranger-angularfront-zd.jpg?update-time=1733173574540&size=responsiveGallery" 
                                 class="card-img-top" 
                                 alt="<?= htmlspecialchars($listaDeCarros[11]['marca'] . ' ' . $listaDeCarros[11]['modelo']); ?>">
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge bg-secondary mb-1"><?= htmlspecialchars($listaDeCarros[11]['marca']); ?></span>
                                    <h5 class="card-title fw-bold mb-0"><?= htmlspecialchars($listaDeCarros[11]['modelo']); ?></h5>
                                </div>
                                <p class="card-text text-muted small mb-3">
                                    <strong>Ano:</strong> <?= htmlspecialchars($listaDeCarros[11]['ano']); ?> • 
                                    <strong>Motor:</strong> <?= htmlspecialchars($listaDeCarros[11]['motor']); ?> <br>
                                    <strong>Quilometragem:</strong> <?= number_format((float)$listaDeCarros[11]['km'], 0, ',', '.'); ?> km
                                </p>
                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted d-block">Valor</small>
                                        <span class="fs-5 fw-bold text-success">
                                            R$ <?= number_format((float)$listaDeCarros[11]['valor'], 2, ',', '.'); ?>
                                        </span>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <a class="btn btn-sm btn-outline-primary" href="editar.php?id=<?= $listaDeCarros[11]['id']; ?>">Editar</a>
                                        <a class="btn btn-sm btn-outline-danger" href="excluir.php?id=<?= $listaDeCarros[11]['id']; ?>">Excluir</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Carro 13 -->
                <?php if (isset($listaDeCarros[12])): ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="https://images.carexpert.com.au/resize/3000/-/app/uploads/2023/02/BMW-320i-Sedan-M-Sport-HERO-16x9-1.jpg" 
                                 class="card-img-top" 
                                 alt="<?= htmlspecialchars($listaDeCarros[12]['marca'] . ' ' . $listaDeCarros[12]['modelo']); ?>">
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge bg-secondary mb-1"><?= htmlspecialchars($listaDeCarros[12]['marca']); ?></span>
                                    <h5 class="card-title fw-bold mb-0"><?= htmlspecialchars($listaDeCarros[12]['modelo']); ?></h5>
                                </div>
                                <p class="card-text text-muted small mb-3">
                                    <strong>Ano:</strong> <?= htmlspecialchars($listaDeCarros[12]['ano']); ?> • 
                                    <strong>Motor:</strong> <?= htmlspecialchars($listaDeCarros[12]['motor']); ?> <br>
                                    <strong>Quilometragem:</strong> <?= number_format((float)$listaDeCarros[12]['km'], 0, ',', '.'); ?> km
                                </p>
                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted d-block">Valor</small>
                                        <span class="fs-5 fw-bold text-success">
                                            R$ <?= number_format((float)$listaDeCarros[12]['valor'], 2, ',', '.'); ?>
                                        </span>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <a class="btn btn-sm btn-outline-primary" href="editar.php?id=<?= $listaDeCarros[12]['id']; ?>">Editar</a>
                                        <a class="btn btn-sm btn-outline-danger" href="excluir.php?id=<?= $listaDeCarros[12]['id']; ?>">Excluir</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Carro 14 -->
                <?php if (isset($listaDeCarros[13])): ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="https://www.byd.com/material/byd-site/eu/electric-cars/dolphin/xl/Dolphin-exterior-01-xl.jpg" 
                                 class="card-img-top" 
                                 alt="<?= htmlspecialchars($listaDeCarros[13]['marca'] . ' ' . $listaDeCarros[13]['modelo']); ?>">
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge bg-secondary mb-1"><?= htmlspecialchars($listaDeCarros[13]['marca']); ?></span>
                                    <h5 class="card-title fw-bold mb-0"><?= htmlspecialchars($listaDeCarros[13]['modelo']); ?></h5>
                                </div>
                                <p class="card-text text-muted small mb-3">
                                    <strong>Ano:</strong> <?= htmlspecialchars($listaDeCarros[13]['ano']); ?> • 
                                    <strong>Motor:</strong> <?= htmlspecialchars($listaDeCarros[13]['motor']); ?> <br>
                                    <strong>Quilometragem:</strong> <?= number_format((float)$listaDeCarros[13]['km'], 0, ',', '.'); ?> km
                                </p>
                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted d-block">Valor</small>
                                        <span class="fs-5 fw-bold text-success">
                                            R$ <?= number_format((float)$listaDeCarros[13]['valor'], 2, ',', '.'); ?>
                                        </span>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <a class="btn btn-sm btn-outline-primary" href="editar.php?id=<?= $listaDeCarros[13]['id']; ?>">Editar</a>
                                        <a class="btn btn-sm btn-outline-danger" href="excluir.php?id=<?= $listaDeCarros[13]['id']; ?>">Excluir</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Carro 15 -->
                <?php if (isset($listaDeCarros[14])): ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="https://www.hdcarwallpapers.com/walls/ferrari_f8_tributo_2019_4k-HD.jpg" 
                                 class="card-img-top" 
                                 alt="<?= htmlspecialchars($listaDeCarros[14]['marca'] . ' ' . $listaDeCarros[14]['modelo']); ?>">
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge bg-secondary mb-1"><?= htmlspecialchars($listaDeCarros[14]['marca']); ?></span>
                                    <h5 class="card-title fw-bold mb-0"><?= htmlspecialchars($listaDeCarros[14]['modelo']); ?></h5>
                                </div>
                                <p class="card-text text-muted small mb-3">
                                    <strong>Ano:</strong> <?= htmlspecialchars($listaDeCarros[14]['ano']); ?> • 
                                    <strong>Motor:</strong> <?= htmlspecialchars($listaDeCarros[14]['motor']); ?> <br>
                                    <strong>Quilometragem:</strong> <?= number_format((float)$listaDeCarros[14]['km'], 0, ',', '.'); ?> km
                                </p>
                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted d-block">Valor</small>
                                        <span class="fs-5 fw-bold text-success">
                                            R$ <?= number_format((float)$listaDeCarros[14]['valor'], 2, ',', '.'); ?>
                                        </span>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <a class="btn btn-sm btn-outline-primary" href="editar.php?id=<?= $listaDeCarros[14]['id']; ?>">Editar</a>
                                        <a class="btn btn-sm btn-outline-danger" href="excluir.php?id=<?= $listaDeCarros[14]['id']; ?>">Excluir</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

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