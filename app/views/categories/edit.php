<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="">edit Category</h5>
                    <a href="<?= URL_ROOT ?>/categories" class="btn btn-dark">back</a>
                </div>

                <div class="card-body">
                    <form action="<?= URL_ROOT ?>/categories/update/<?=$categories->id?>" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" VALUE="<?= $categories->title ?>" class="form-control">
                            <div class="form-text text-danger">
                            <?php if(isset($_SESSION['form_errors']['title'])): ?>
                                <?= $_SESSION['form_errors']['title'] ?>
                                <?php endif; ?>
                            </div>
                            <?php if(isset($_SESSION['form_errors'])) : ?>
                                <?php unset($_SESSION['form_errors']) ?>
                                <?php endif; ?>
                        </div>
                        
                        <button type="submit" class="btn btn-secondary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>