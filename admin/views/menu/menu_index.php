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
                        <li class="breadcrumb-item active" aria-current="page">Menular</li>
                    </ol>
                </div>
                <div class="col-sm-12 d-flex justify-content-end my-2">
                    <a href="?acontroller=menu_create" class="btn btn-success">+ Qo'shish</a>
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
                        <table class="table table-bordered" role="table">
                            <thead>
                            <tr>
                                <th style="width: 10px" scope="col">#</th>
                                <th>ID</th>
                                <th>Nomi</th>
                                <th>Pozitsiya</th>
                                <th>Url</th>
                                <th>Status</th>
                                <th>Amal</th>
                            </tr>
                            </thead>
                            <tbody>
                                <?php $i=1; if (!empty($menus)): ?>
                                    <?php foreach ($menus as $menu): ?>
                                        <tr>
                                            <td style="width: 10px" scope="col"><?=$i++?></td>
                                            <td><?=$menu['id']?></td>
                                            <td><?=$menu['name']?></td>
                                            <td><?=$menu['position']?></td>
                                            <td><?=$menu['url']?></td>
                                            <td>
                                                <?php if ($menu['status'] == STATUS_ACTIVE): ?>
                                                    <span class="badge badge-success bg-success text-light">Aktiv</span>
                                                <?php else: ?>
                                                    <span class="badge badge-danger bg-danger text-light">O'chirilgan</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="?acontroller=menu_update&id=<?=$menu['id']?>" class="btn btn-success">
                                                    <i class="fas fa-pencil"></i>
                                                </a>
                                                <a href="?acontroller=menu_delete&id=<?=$menu['id']?>" class="btn btn-danger">
                                                   <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <!-- /.card-body -->
<!--                    <div class="card-footer clearfix">-->
<!--                        <ul class="pagination pagination-sm m-0 float-end">-->
<!--                            <li class="page-item"><a class="page-link" href="#">«</a></li>-->
<!--                            <li class="page-item"><a class="page-link" href="#">1</a></li>-->
<!--                            <li class="page-item"><a class="page-link" href="#">2</a></li>-->
<!--                            <li class="page-item"><a class="page-link" href="#">3</a></li>-->
<!--                            <li class="page-item"><a class="page-link" href="#">»</a></li>-->
<!--                        </ul>-->
<!--                    </div>-->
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
