<?php require_once "inc/header.php";
if (!$user) {
    Helper::redirect('index.php');
}

if (($_SERVER['REQUEST_METHOD'] == 'POST')) {
    $user = User::auth();
    $user = DB::update('users', [
        'role' => "Teacher",
    ], $user->id);

    if ($user) {
        $flag = "success";
    } else {
        $flag = false;
    }
}



?>
<div class="page-wrapper">
    <div class="page-breadcrumb bg-white">
        <div class="row align-items-center">
            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                <h4 class="page-title">Candidatura a Professor</h4>
            </div>
            <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
                <div class="d-md-flex">
                    <ol class="breadcrumb ms-auto">
                        <li><a href="index.php" class="fw-normal">Painel de Controlo</a></li>
                    </ol>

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
                            <div class="alert alert-success">Candidatura enviada com sucesso!</div>

                        <?php elseif (isset($flag) and $flag == false): ?>
                            <div class="alert alert-danger">Ocorreu um erro ao enviar a candidatura.</div>
                        <?php endif; ?>

                        <form class="form-horizontal form-material" action="" method="POST">
                            <div class="form-group mb-4">
                                <label class="col-md-12 p-0" for="field">A sua Área de Especialidade</label>
                                <div class="col-md-12 border-bottom p-0">
                                    <input type="text" placeholder="Ex: Desenvolvimento Web"
                                        class="form-control p-0 border-0" name="field">
                                </div>
                            </div>
                            <div class="form-group mb-4">
                                <label for="experience" class="col-md-12 p-0">Experiência</label>
                                <div class="col-md-12 border-bottom p-0">
                                    <input type="text" placeholder="Ex: 2 anos como desenvolvedor"
                                        class="form-control p-0 border-0" name="experience"
                                        id="experience">
                                </div>
                            </div>

                            <div class="form-group mb-4">
                                <label class="col-md-12 p-0" for="Education">Habilitações Literárias / Formação</label>
                                <div class="col-md-12 border-bottom p-0">
                                    <input type="text" name="Education" placeholder="Ex: Licenciatura ou Técnico Médio"
                                        class="form-control p-0 border-0">
                                </div>
                            </div>


                            <div class="form-group mb-4">
                                <div class="col-sm-4">
                                    <input type="reset" value="Cancelar" class="btn btn-outline-success">
                                    <input type="submit" value="Enviar" class="btn btn-success">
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