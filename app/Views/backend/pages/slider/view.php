<?= $this->extend('backend/layouts/app'); ?>
<?= $this->section('content'); ?>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Slider Table</h5>

        <!-- Bordered Table -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">roll</th>
                    <th scope="col">phone</th>
                    <th scope="col">Status</th>
                </tr>
            </thead>
            <tbody>

                <?php $i = 1; // initialize serial number 
                ?>
                <?php foreach ($student_info as $slider): ?>
                    <tr>
                        <td><?= $i++; ?></td> <!-- SL number -->
                        <td><?= esc($slider['name']) ?></td>
                        <td><?= esc($slider['roll']) ?></td>
                        <td><?= esc($slider['phone']) ?></td>
                        <td>
                            <a href="<?= route_to('slider.edit', $slider['id']) ?>" class="btn btn-info">Edit</a>
                            <a href="<?= route_to('slider.delete', $slider['id']) ?>" class="btn btn-danger">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <!-- End Bordered Table -->



    </div>
</div>

<?= $this->endSection(); ?>