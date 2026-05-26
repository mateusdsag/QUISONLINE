<?php require_once "inc/header.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $flag = User::register($_POST);
}

?>
<div class="page-wrapper">
    <div class="page-breadcrumb bg-white">
        <div class="row align-items-center">
            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                <h4 class="page-title">Registo</h4>
            </div>
            <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
                <div class="d-md-flex">
                    <ol class="breadcrumb ms-auto">
                        <li><a href="index.php" class="fw-normal">Painel de Controlo</a></li>
                    </ol>
                    <a href="login.php"
                        class="btn btn-danger  d-none d-md-block pull-right ms-3 hidden-xs hidden-sm waves-effect waves-light text-white">Iniciar Sessão
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">

            <div class="col-lg-12 col-xlg-12 col-md-12">
                <div class="card">
                    <div class="card-body">
                        <?php if (isset($flag) && $flag == "success"): ?>
                            <div class="alert alert-success">Registo bem sucedido!</div>
                            <?php Helper::redirect('index.php') ?>
                        <?php elseif (isset($flag) and is_array($flag)): ?>
                            <div class="alert alert-danger"><?php print_r(array_values($flag)) ?></div>
                        <?php endif; ?>

                        <form class="form-horizontal form-material" action="" method="POST">
                            <div class="form-group mb-4">
                                <label class="col-md-12 p-0" for="name">Nome Completo</label>
                                <div class="col-md-12 border-bottom p-0">
                                    <input type="text" placeholder="Johnathan Doe"
                                        class="form-control p-0 border-0" name="name">
                                </div>
                            </div>
                            <div class="form-group mb-4">
                                <label class="col-md-12 p-0" for="email">E-mail</label>
                                <div class="col-md-12 border-bottom p-0">
                                    <input type="email" placeholder="johnathan@admin.com"
                                        class="form-control p-0 border-0" name="email"
                                        id="email">
                                </div>
                            </div>
                            <div class="form-group mb-4">
                                <label class="col-md-12 p-0" for="password">Palavra-passe</label>
                                <div class="col-md-12 border-bottom p-0">
                                    <input type="password" name="password" class="form-control p-0 border-0" required>
                                </div>
                            </div>



                            <div class="form-group mb-4">
                                <div class="col-sm-4">
                                    <input type="reset" value="Cancelar" class="btn btn-outline-success">
                                    <input type="submit" value="Criar" class="btn btn-success">
                                </div>

                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <footer class="footer text-center"> 2021 © Ample Admin trazido até si por <a
            href="https://www.wrappixel.com/">wrappixel.com</a>
    </footer>
</div>
<?php require_once "inc/footer.php" ?>