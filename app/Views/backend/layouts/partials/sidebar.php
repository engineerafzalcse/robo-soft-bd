<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item">
            <a class="nav-link " href="<?php echo base_url() ?>admin-deshboard">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
        </li><!-- End Dashboard Nav -->


        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#forms-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-journal-text"></i><span>Slider</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="forms-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                <li>
                    <a href="<?php echo base_url() ?>slider-create">
                        <i class="bi bi-circle"></i><span>Create Slider</span>
                    </a>
                </li>
                <li>
                    <a href="<?= route_to('slider.view') ?>">
                        <i class="bi bi-circle"></i><span>Manage Slider</span>
                    </a>
                </li>

            </ul>
        </li><!-- End Forms Nav -->


    </ul>

</aside>