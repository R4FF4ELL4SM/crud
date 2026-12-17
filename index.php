<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/CRUD_YT/templates/_cabecalho.php";
$lista = Pessoa::listar();
?>

<?php if (isset($_COOKIE['aviso'])): ?>
<?php setcookie('aviso', '', time() - 10000, "/CRUD_YT/)")?>
    <section class="m-3">
        <table class="table table-striped table-hover align-middle">
            <tr>
                <th>Foto</th>
                <th>Nome</th>
                <th colspan="2">
                    <a href="/CRUD_YT/views/pessoa_add_view.php" class="btn btn-success"><span class="material-symbols-outlined">add</span>Adicionar</a>
                </th>
            </tr>
            <?php foreach($lista as $pessoa): ?>
            <tr>
                <td><img src="data:image;base64,<?= base64_encode($pessoa['foto']); ?>" alt="" style="width: 70px; height: 70px; object-fit: cover;"></td>
                <td><?= $pessoa['nome']; ?></td>
                <td>
                    <a href="/CRUD_YT/views/pessoa_edit_view.php?id=<?= $pessoa['id_pessoa']; ?>" class="btn btn-warning"><span class="material-symbols-outlined">edit</span>Editar</a>
                </td>
                <td>
                    <form action="/CRUD_YT/controlers/pessoa_del_controler.php" method="post" onsubmit="return confirm('Tem certeza que deseja deletar o registro?');">
                        <input type="hidden" name="id" value="<?= $pessoa['id_pessoa']; ?>">
                        <button type="submit" class="btn btn-danger"><span class="material-symbols-outlined">delete</span>Deletar</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </section>
<?php endif; ?>

    <?php if (Auth::estaAutenticado()): ?>
        <section class="m-3">
            <table class="table table-striped table-hover align-baseline">
                <tr>
                    <th>Foto</th>
                    <th>Nome</th>
                    <th colspan="2">
                        <a href="/CRUD_YT/views/pessoa_add_view.php" class="btn btn-success"><span class="material-symbols-outlined">add</span>Adicionar</a>
                    </th>
                </tr>
                <?php foreach($lista as $pessoa): ?>
                <tr>
                    <td><img src="data:image;base64,<?= base64_encode($pessoa['foto']); ?>" alt="" width="100px" height="100px"></td>
                    <td><?= $pessoa['nome']; ?></td>
                    <?php if($_SESSION['nivel'] > 1) : ?>
                    <td>
                        <a href="/CRUD_YT/views/pessoa_edit_view.php?id=<?= $pessoa['id_pessoa']; ?>" class="btn btn-warning"><span class="material-symbols-outlined">edit</span>Editar</a>
                    </td>
                    <td>
                        <form action="/CRUD_YT/controlers/pessoa_del_controler.php" method="post" onsubmit="return confirm('Tem certeza que deseja deletar o registro?');">
                            <input type="hidden" name="id" value="<?= $pessoa['id_pessoa']; ?>">
                            <button type="submit" class="btn btn-danger"><span class="material-symbols-outlined">delete</span>Deletar</button>
                        </form>
                    </td>
                    <?php else: ?>
                        <td></td>
                        <td></td>
                    <?php endif; ?>
                </tr>

                <?php endforeach; ?>
            </table>
        </section>
    <?php else: ?>
        <h1 class="text-center">Você precisa estar logado para acessar essa página.</h1>
    <?php endif; ?>
    
<?php require_once $_SERVER['DOCUMENT_ROOT'] . "/CRUD_YT/templates/_rodape.php"; ?>