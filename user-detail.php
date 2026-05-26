<?php require_once "inc/header.php";
if (!$user) {
    Helper::redirect('index.php');
}
?>
<div class="page-wrapper" style="min-height: 250px;">
    <div class="page-breadcrumb bg-white">
        <div class="row align-items-center">
            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                <h4 class="page-title">Sala de Exame</h4>
            </div>
            <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
                <div class="d-md-flex">
                    <ol class="breadcrumb ms-auto">
                        <li><a href="#" class="fw-normal">Painel de Controlo</a></li>
                    </ol>
                    <a href="https://www.wrappixel.com/templates/ampleadmin/" target="_blank"
                        class="btn btn-danger  d-none d-md-block pull-right ms-3 hidden-xs hidden-sm waves-effect waves-light text-white">Atualizar
                        para Pro</a>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="white-box">
                    <h3 class="box-title">Sala de Exame</h3>
                </div>
            </div>
        </div>
    </div>
    <footer class="footer text-center"> 2021 © Ample Admin trazido até si por <a
            href="https://www.wrappixel.com/">wrappixel.com</a>
    </footer>
</div>
<?php require_once "inc/footer.php" ?>