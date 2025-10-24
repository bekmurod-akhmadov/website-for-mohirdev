<?php
if(isset($newsItem) && !empty($newsItem)){
    $image = getImage('news' , $newsItem['id'] , $newsItem['image']);
}
?>
<?php require_once __DIR__ . '/../widgets/header.php'?>
    <!--begin::Sidebar-->
<?php require_once __DIR__ . '/../widgets/sidebar.php'?>
    <!--end::Sidebar-->
    <!--begin::App Main-->
    <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Row-->
                <div class="row">
                    <div class="col-sm-6"><h3 class="mb-0">Yangiliklar</h3></div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="/admin">Asosiy</a></li>
                            <li class="breadcrumb-item"><a href="?acontroller=menu_index">Yangiliklar</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><?=isset($newsItem) ? 'Tahrirlash' : "Qo'shish"?></li>
                        </ol>
                    </div>
                    <?php if (isset($_SESSION['error'])  && !empty($_SESSION['error'])) :?>
                        <div class="col-sm-12 mt-2 errors_alert">
                            <div class="alert alert-danger"><?=$_SESSION['error']?></div>
                        </div>
                        <?php unset($_SESSION['error']) ?>
                    <?php endif; ?>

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
                <div class="card mb-4">
                    <div class="card-header"><h3 class="card-title">Yangiliklar</h3></div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <form method="post" action="?acontroller=<?=isset($newsItem) ? 'news_update&id=' . $newsItem['id'] : 'news_create'?>" enctype="multipart/form-data">
                            <!--begin::Body-->
                            <div class="card-body">
                                <div class="mb-3">
                                    <label  class="form-label">Sarlavha</label>
                                    <input required name="title" type="text" class="form-control" value="<?=isset($newsItem) && !empty($newsItem['title']) ? $newsItem['title'] : '' ?>">
                                </div>
                                <div class="mb-3">
                                    <label  class="form-label">Kategoriyasi</label>
                                    <select name="category_id" class="form-select" required>
                                        <option value="">Kategoriyani tanlang</option>
                                        <?php if (!empty($categories)): ?>
                                            <?php foreach ($categories as $category): ?>
                                                <option <?=isset($newsItem) && $newsItem['category_id'] == $category['id'] ? 'selected' : '' ?> value="<?=$category['id']?>"><?=$category['name']?></option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label  class="form-label">Description</label>
                                    <textarea name="description" id="" cols="30" rows="10" class="form-control"><?=isset($newsItem) && !empty($newsItem['description']) ? trim($newsItem['description']) : '' ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label  class="form-label">Asosiy matn</label>
                                    <textarea required name="body" id="" cols="30" rows="10" class="form-control"><?=isset($newsItem) && !empty($newsItem['body']) ? trim($newsItem['body']) : '' ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <div class="row">
                                        <div class="col-lg-<?=!empty($newsItem) ? '6' : '12'?>">
                                            <label  class="form-label">Rasmi</label>
                                            <input id="imageInput" name="image" type="file" class="form-control" accept="image/jpeg, image/png">
                                        </div>
                                        <div class="col-lg-<?=!empty($newsItem) ? '6' : '12'?>">
                                            <img style="width: 70px;height: 70px;object-fit: cover" src="<?=$image?>" alt="">
                                        </div>
                                    </div>

                                </div>
                                <div class="mb-3">
                                    <label  class="form-label">Status</label>
                                    <select name="status" class="form-select">
                                        <option <?=isset($newsItem) && $newsItem['status'] ==  STATUS_ACTIVE ?  'selected' : '' ?> value="<?=STATUS_ACTIVE?>">Aktiv</option>
                                        <option <?=isset($newsItem) && $newsItem['status'] ==  STATUS_NOT_ACTIVE ?  'selected' : '' ?>  value="<?=STATUS_NOT_ACTIVE?>">Aktiv emas</option>
                                    </select>
                                </div>
                            </div>
                            <!--end::Body-->
                            <!--begin::Footer-->
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary"><?=isset($newsItem) ? 'Tahrirlash' : "Qo'shish"?></button>
                            </div>
                            <!--end::Footer-->
                        </form>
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


