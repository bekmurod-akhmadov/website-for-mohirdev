
<?php require_once __DIR__ . '/widgets/header.php'?>
<!--begin::Sidebar-->
<!--end::Sidebar-->
<?php require_once __DIR__ . '/widgets/sidebar.php'?>
<!--begin::App Main-->
<main class="app-main">
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-sm-6"><h3 class="mb-0">Menular</h3></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="/admin">Asosiy</a></li>
                        <li class="breadcrumb-item"><a href="?acontroller=menu_index">Menular</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?=$_GET['acontroller'] == 'menu_create' ? 'Menu qo\'shish' : 'Menuni tahrirlash'?></li>
                    </ol>
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content Header-->
    <!--begin::App Content-->
    <div class="app-content">
        <!--begin::Container-->
        <div class="container-fluid">
            <div class="alert alert-danger">Sahifa topilmadi :(</div>
            <a href="/admin" class="btn-primary btn">Asosiy sahifa</a>
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content-->
</main>
<!--end::App Main-->
<!--begin::Footer-->
<?php require_once __DIR__ . '/widgets/footer.php'?>
<!--end::Footer-->
