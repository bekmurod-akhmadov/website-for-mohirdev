<?php require_once __DIR__ . '/../widgets/header.php'?>
<!--begin::Sidebar-->
<!--end::Sidebar-->
<?php require_once __DIR__ . '/../widgets/sidebar.php'?>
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
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="post" action="?acontroller=<?=$_GET['acontroller'] == 'menu_create' ? 'menu_create' : 'menu_update&id=' . $_GET['id']?>">
                            <!--begin::Body-->
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Nomi</label>
                                    <input required name="name" type="text" class="form-control" value="<?=!empty($menuItem['name']) ? $menuItem['name']: ''?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Pozitsiya</label>
                                    <input required name="position" type="number" class="form-control" value="<?=!empty($menuItem['position']) ? $menuItem['position']: ''?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Url</label>
                                    <input required name="url" type="text" class="form-control" value="<?=!empty($menuItem['url']) ? $menuItem['url']: ''?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Url</label>
                                    <select name="status" class="form-select">
                                        <option <?= isset($menuItem) && $menuItem['status'] == STATUS_ACTIVE ? 'selected' : ''?> value="<?=STATUS_ACTIVE?>">Aktiv</option>
                                        <option <?= isset($menuItem) && $menuItem['status'] == STATUS_NOT_ACTIVE ? 'selected' : ''?> value="<?=STATUS_NOT_ACTIVE?>">O'chirilgan</option>
                                    </select>
                                </div>
                            </div>
                            <!--end::Body-->
                            <!--begin::Footer-->
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary"><?=$_GET['acontroller'] == 'menu_create' ? 'Qo\'shish' : 'Tahrirlash'?></button>
                            </div>
                            <!--end::Footer-->
                        </form>
                    </div>

                </div>
            </div>
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content-->
</main>
<!--end::App Main-->
<!--begin::Footer-->
<?php require_once __DIR__ . '/../widgets/footer.php'?>
<!--end::Footer-->
