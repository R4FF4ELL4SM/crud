<?php 
require_once $_SERVER['DOCUMENT_ROOT'] . "/CRUD_YT/templates/_cabecalho.php"; ?>

    <section class="d-flex justify-content-center"> 
        <section class="m-3 w-50 d-flex justify-content-center">
            <form action="/CRUD_YT/controlers/usuario_add_controler.php" method="post">
                <input type="hidden" name="id" value="<?= $id; ?>">

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email">
                </div>

                <div class="mb-3">
                    <label for="senha" class="form-label">Senha</label>
                    <input type="password" class="form-control" id="senha" name="senha">
                </div>

                <div class="mb-3">
                    <label for="foto" class="form-label">Foto</label>
                   <input type="file" class="form-control" id="foto" name="foto">
                </div>

                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">Cadastre-se</button>
                </div>

            </form>
        </section>
    </section>
    
<?php require_once $_SERVER['DOCUMENT_ROOT'] . "/CRUD_YT/templates/_rodape.php"; ?>