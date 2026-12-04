<section id="pedidos" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2"><?= $titleDlg ?></h2>
            <p class="text-muted">Proporciona los datos del pedido</p>

            <p class="text-error">
                <?php
                foreach ($errors as $error) { ?>
            <h5 style="color: #F54927;"><?= $error ?></h5>
            <?php
                } ?>
            </p>

            <form method="post" action="./new">
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="hidden" id="id" name="id" class="form-control" placeholder=""
                            value="<?= $objPedido->getId() ?>" required>
                        <input type="text" id="cliente" name="cliente" class="form-control"
                            placeholder="Proporciona el nombre del cliente" value="<?= $objPedido->getCliente() ?>"
                            required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <select id="producto" name="producto" class="form-select" required>
                            <option value="">Selecciona el producto</option>
                            <?php
                            foreach ($listProducto as $producto) { ?>
                            <option value="<?= $producto->getName() ?>"
                                <?= $objPedido->getProducto() === $producto->getName() ? "selected" : "" ?>>
                                <?= $producto->getName() ?></option>
                            <?php
                            } ?>
                        </select>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="number" id="cantidad" name="cantidad" class="form-control" min="1"
                            placeholder="Proporciona la cantidad" value="<?= $objPedido->getCantidad() ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="text" id="estado" name="estado" class="form-control"
                            placeholder="Proporciona el estado (ej. Pendiente)" value="<?= $objPedido->getEstado() ?>"
                            required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-2">
                        <input type="submit" class="btn btn-outline-primary" value="Guardar">
                    </div>
                    <div class="col-md-2">
                        <a href="./main">
                            <input type="button" class="btn btn-outline-secondary" value="Cancelar">
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
