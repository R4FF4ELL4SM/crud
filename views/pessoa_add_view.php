<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/CRUD_YT/templates/_cabecalho.php"; ?>

<section class="d-flex justify-content-center"> 
    <section class="m-3 w-50 d-flex justify-content-center">
        <form action="/CRUD_YT/controlers/pessoa_add_controler.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $id; ?>">

            <div class="mb-3">
                <label for="nome" class="form-label">Nome</label>
                <input type="text" class="form-control" id="nome" name="nome" autofocus required>
            </div>

            <div class="mb-3">
                <label for="foto" class="form-label">Foto</label>
                <input type="file" class="form-control" id="foto" name="foto">
            </div>

            <div class="mb-3">
                <button type="submit" class="btn btn-primary">Adicionar</button>
            </div>
        </form>
    </section>
</section>

<?php require_once $_SERVER['DOCUMENT_ROOT'] . "/CRUD_YT/templates/_rodape.php"; ?>