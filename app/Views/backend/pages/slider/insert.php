<?php $this->extend('backend/layouts/app'); ?>
<?php $this->section('content'); ?>

<section class="section">
    <div class="row">
        <div class="col-lg-6">

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Slider Insert Form</h5>

                    <!-- General Form Elements -->
                    <form action="<?= route_to('slider.store') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="row mb-3">
                            <label for="inputText" class="col-sm-2 col-form-label">Student Name</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="name" placeholder="Student Name">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputEmail" class="col-sm-2 col-form-label">Student Roll</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="roll" placeholder="Student Roll">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputPassword" class="col-sm-2 col-form-label">Student Phone</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="phone" placeholder="Student Phone">
                            </div>
                        </div>


                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label">Submit Button</label>
                            <div class="col-sm-10">
                                <button type="submit" class="btn btn-primary">Submit Info</button>
                            </div>
                        </div>

                    </form><!-- End General Form Elements -->

                </div>
            </div>

        </div>


    </div>
</section>

<?php $this->endSection(); ?>