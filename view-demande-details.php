<?php
include 'includes/header.php';
?>

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-home"></i>
            </span>Demande
        </h3>
        <nav aria-label="breadcrumb">
            <ul class="breadcrumb">
                <li class="breadcrumb-item active" aria-current="page">
                    <span></span>Voir les Demandes <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
                </li>
            </ul>
        </nav>
    </div>
    <div class="card">
        <div class="card-body">
            <?php
            if (isset($_GET['id'])) {
                $demande_id = $_GET['id'];
                $query = "SELECT agents.*, demande_Bourse.*
                            FROM demande_Bourse
                            INNER JOIN agents ON demande_bourse.id_ut_bour_fk = agents.id
                             WHERE demande_bourse.id_ut_bour_fk='$demande_id'";
                $query_run = mysqli_query($con, $query);
                if (mysqli_num_rows($query_run) > 0) {
                    foreach ($query_run as $list) {
            ?>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="student-profile-head">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4">
                                            <div class="profile-user-box">
                                                <div class="profile-user-img">
                                                <?php echo'<img class="avatar-img rounded-circle" src="uploads/'.$list['photo'].'" alt="User Image">'?>
                                                </div>
                                                <div class="names-profiles">
                                                    <h4><?= $list['nom']; ?> <?= $list['postnom']; ?></h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="student-personals-grp">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="heading-detail">
                                                <h4>Personal Details :</h4>
                                            </div>
                                            <div class="personal-activity">
                                                <div class="personal-icons">
                                                    <i class="feather-user"></i>
                                                </div>
                                                <div class="views-personal">
                                                    <h4>Name</h4>
                                                    <h5 class="text-primary"><?= $list['nom']; ?> <?= $list['postnom']; ?></h5>
                                                </div>
                                            </div>
                                            <div class="personal-activity">
                                                <div class="personal-icons">
                                                    <img src="assets/img/icons/buliding-icon.svg" alt="">
                                                </div>
                                                <div class="views-personal">
                                                    <h4>Date de naissance</h4>
                                                    <h5 class="text-primary"><?= $list['date_nais']; ?></h5>
                                                </div>
                                            </div>
                                            <div class="personal-activity">
                                                <div class="personal-icons">
                                                    <i class="feather-phone-call"></i>
                                                </div>
                                                <div class="views-personal">
                                                    <h4>Mobile</h4>
                                                    <h5 class="text-primary">+91 89657 48512</h5>
                                                </div>
                                            </div>
                                            <div class="personal-activity">
                                                <div class="personal-icons">
                                                    <i class="feather-mail"></i>
                                                </div>
                                                <div class="views-personal">
                                                    <h4>Email</h4>
                                                    <h5 class="text-primary">
                                                        <?= $list['email']; ?>
                                                    </h5>
                                                </div>
                                            </div>
                                            <div class="personal-activity">
                                                <div class="personal-icons">
                                                    <i class="feather-user"></i>
                                                </div>
                                                <div class="views-personal">
                                                    <h4>Gender</h4>
                                                    <h5 class="text-primary"><?= $list['sexe']; ?></h5>
                                                </div>
                                            </div>
                                            <div class="personal-activity">
                                                <div class="personal-icons">
                                                    <i class="feather-calendar"></i>
                                                </div>
                                                <div class="views-personal">
                                                    <h4>Date envoie</h4>
                                                    <h5 class="text-primary"><?= $list['date_enre_bourse']; ?></h5>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-8">
                                <div class="student-personals-grp">
                                    <div class="card mb-0">
                                        <div class="card-body">
                                            <div class="heading-detail">
                                                <h4>About Me</h4>
                                            </div>
                                            <div class="hello-park">
                                                <h5>Hello I am Daisy Parks</h5>
                                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do
                                                    eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim
                                                    ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut
                                                    aliquip ex commodo consequat. Duis aute irure dolor in reprehenderit
                                                    in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
                                                    Excepteur officia deserunt mollit anim id est laborum.</p>
                                                <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem
                                                    accusantium doloremque laudantium, totam inventore veritatis et
                                                    quasi architecto beatae vitae dicta sunt explicabo. </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php if ($_SESSION['auth_user']['role'] == 'doyen'): ?>
                            <form action="code.php" method="POST">
                                <button type="submit" name="ver_doyen" value="<?=$list['id_ut_bour_fk']; ?>" class="btn btn-gradient-primary btn-sm me-2">Valider</button>
                            </form>
                        <?php endif; ?>
                        <?php if ($_SESSION['auth_user']['role'] == 'sgr'): ?>
                            <form action="code.php" method="POST">
                                <button type="submit" name="ver_sgr" value="<?=$list['id_ut_bour_fk']; ?>" class="btn btn-gradient-primary btn-sm me-2">Valider</button>
                            </form>
                        <?php endif; ?>
                        <?php if ($_SESSION['auth_user']['role'] == 'sgac'): ?>
                            <form action="code.php" method="POST">
                                <button type="submit" name="ver_sgac" value="<?=$list['id_ut_bour_fk']; ?>" class="btn btn-gradient-primary btn-sm me-2">Valider</button>
                            </form>
                        <?php endif; ?>
                        <?php if ($_SESSION['auth_user']['role'] == 'rectorat'): ?>
                            <form action="code.php" method="POST">
                                <button type="submit" name="ver_rectorat" value="<?=$list['id_ut_bour_fk']; ?>" class="btn btn-gradient-primary btn-sm me-2">Valider</button>
                            </form>
                        <?php endif; ?>
            <?php
                    }
                }
            }
            ?>
        </div>
    </div>

</div>
<!-- content-wrapper ends -->

<?php include 'includes/footer.php'; ?>