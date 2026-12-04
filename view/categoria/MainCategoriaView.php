<section id="categorias" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2">Categorías del Menú</h2>
            <p class="text-muted">Listado de categorías que organizan los productos</p>
            <div class="row justify-content-center mt-3">
                <div class="col-md-6">
                    <input type="text" id="filter-categoria" class="form-control"
                        placeholder="🔍 Filtrar categoría (ej. Panadería)...">
                </div>
                <div class="col-md-3">
                    <a href="./new">
                        <button class="btn btn-outline-primary btn-sm mt-2">Agregar nueva categoría</button>
                    </a>
                </div>
                <div class="col-md-12">
                    <p class="text-error">
                        <?php foreach ($errors as $error) { ?>
                    <h5 style="color: #F54927;"><?= $error ?></h5><?php } ?>
                </p>
                </div>
            </div>
        </div>

        <div class="row g-4" id="categoria-list">
            <?php
            foreach ($listCategoria as $categoria) { ?>
                <div class="col-md-4 categoria-card" data-nombre="<?= $categoria->getName() ?>">
                    <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                        <div class="card-body p-4">
                            <div class="bg-cafe text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                                style="width: 60px; height: 60px;">
                                <i class="fa-solid fa-tags fs-4"></i>
                            </div>
                            <h3 class="h5 fw-bold mb-2"><?= $categoria->getName() ?></h3>
                            <p class="text-muted small"><?= $categoria->getDescription() ?></p>

                            <div class="d-flex justify-content-center align-items-center gap-2 mt-3">
                                <button class="btn btn-outline-primary btn-sm btn-info-card"
                                    data-info="Categoría: <?= $categoria->getName() ?> | Descripción: <?= $categoria->getDescription() ?>">Ver</button>

                                <form method="post" action="./edit" class="m-0">
                                    <input type="hidden" name="id" value="<?= $categoria->getId() ?>" required>
                                    <button type="submit" class="btn btn-outline-warning btn-sm">Editar</button>
                                </form>

                                <form method="post" action="./delete" class="m-0">
                                    <input type="hidden" name="id" value="<?= $categoria->getId() ?>" required>
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
</section>