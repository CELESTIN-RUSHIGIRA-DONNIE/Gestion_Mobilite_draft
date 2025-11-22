<?php
include 'includes/header.php';
?>

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-home"></i>
            </span>Validation
        </h3>
        <nav aria-label="breadcrumb">
            <ul class="breadcrumb">
                <li class="breadcrumb-item active" aria-current="page">
                    <span></span>Voir les Validations <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
                </li>
            </ul>
        </nav>
    </div>
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Verification demande valid</h4>
                    <?php
                        if (isset($_SESSION['message'])) {
                        ?>
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                <strong></strong><?= $_SESSION['message']; ?>.
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php
                            unset($_SESSION['message']);
                        }
                    ?>
                    <table class="table table-striped text-center">
                        <thead>
                            <tr>
                                <th> Agent </th>
                                <th> Nom </th>
                                <th> Matricule </th>
                                <th> Date de Demande </th>
                                <th> Date de Validation </th>
                                <th> View </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $demande = "SELECT agents.*, demande_Bourse.*
                            FROM demande_Bourse
                            INNER JOIN agents ON demande_bourse.id_ut_bour_fk = agents.id WHERE demande_bourse.ver_doyen='verify'";
                            $demande_run = mysqli_query($con, $demande);

                            if (mysqli_num_rows($demande_run) > 0) {
                                foreach ($demande_run as $list) {
                            ?>
                                    <tr>
                                        <td class="py-1">
                                            <?php echo'<img class="avatar-img rounded-circle" src="uploads/'.$list['photo'].'" alt="User Image">'?>
                                            <!-- <img src="assets/images/faces-clipart/pic-1.png" alt="image" /> -->
                                        </td>
                                        <td><?= $list['nom']; ?></td>
                                        <td><?= $list['matricule']; ?></td>
                                        <td><?= $list['date_enre_bourse']; ?></td>
                                        <td class="bg-success text-white"><?= $list['date_ver_doyen']; ?></td>
                                        <td> <a href="view-demande-details.php?id=<?= $list['id_ut_bour_fk']; ?>"><i class="mdi mdi-eye text-center"></i></a></td>
                                    </tr>

                                <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="7" class="bg-danger text-white text-center">Not record found</td>
                                </tr>

                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- content-wrapper ends -->

<?php include 'includes/footer.php'; ?>