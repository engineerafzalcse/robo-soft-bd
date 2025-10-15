<?php $this->extend('backend/layouts/app'); ?>
<?php $this->section('content'); ?>

<section class="section">
    <div class="row">
        <div class="col-lg-6">

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Slider Update Form</h5>

                    <!-- General Form Elements -->
                    <form action="<?= route_to('slider.update', $slider['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="row mb-3">
                            <label for="inputText" class="col-sm-2 col-form-label">Student Name</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="name" value="<?= esc($slider['name'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputEmail" class="col-sm-2 col-form-label">Student Roll</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="roll" value="<?= esc($slider['roll'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputPassword" class="col-sm-2 col-form-label">Student Phone</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="phone" value="<?= esc($slider['phone'] ?? '') ?>">
                            </div>
                        </div>


                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label">Submit Button</label>
                            <div class="col-sm-10">
                                <button type="submit" class="btn btn-primary">Update Info</button>
                            </div>
                        </div>

                    </form><!-- End General Form Elements -->

                </div>
            </div>

        </div>


    </div>
</section>

<?php $this->endSection(); ?>