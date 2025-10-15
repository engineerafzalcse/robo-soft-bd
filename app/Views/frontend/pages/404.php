<?php $this->extend('frontend/layouts/app'); ?>
<?php $this->section('content'); ?>

<section class="wrapper">
    <section class="page_head">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="page_title">
                        <h2>404</h2>
                    </div>
                    <nav id="breadcrumbs">
                        <ul>
                            <li><a href="<?= route_to('home.page') ?>">Home</a>/</li>
                            <li>Pages</li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <section class="content not_found">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 col-lg-12 col-md-12">
                    <div class="page_404">
                        <h1>404</h1>
                        <p>Sorry, Page you're looking for is not found</p>
                        <a href="<?= route_to('home.page') ?>" class="btn btn-default btn-lg">
                            <i class="fa fa-arrow-circle-o-left"></i>
                            Go to Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</section>


<?php $this->endSection(); ?>