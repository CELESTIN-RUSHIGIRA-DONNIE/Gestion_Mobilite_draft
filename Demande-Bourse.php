<?php include 'includes/header.php'; ?>
<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-home"></i>
            </span> Profiles
        </h3>
        <nav aria-label="breadcrumb">
            <ul class="breadcrumb">
                <li class="breadcrumb-item active" aria-current="page">
                    <span></span>Demande Bourse <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
                </li>
            </ul>
        </nav>
    </div>
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Demande</h4>
                    <?php
                    if (isset($_SESSION['message'])) {
                    ?>
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <strong>Hey! </strong><?= $_SESSION['message']; ?>.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php
                        unset($_SESSION['message']);
                    }
                    ?>
                    <form class="forms-sample" action="function.php" method="POST" enctype="multipart/form-data">
                        <div class="form-group row">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">type de mobilite</label>
                            <div class="col-sm-9">
                                <input type="text" name="type_mobilite" class="form-control" id="exampleInputUsername2" placeholder="type_mobilite" required/>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">objectif de mobilite</label>
                            <div class="col-sm-9">
                                <input type="text" name="objectif_mobilite" class="form-control" id="exampleInputUsername2" placeholder="objectif mobilite" required/>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Duree de sejour</label>
                            <div class="col-sm-9">
                                <input type="text" name="dure_sejour" class="form-control" id="exampleInputUsername2" placeholder="Duree de sejour" required/>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Organisation d'acceuil</label>
                            <div class="col-sm-9">
                                <input type="text" name="organisation_acceuil" class="form-control" id="exampleInputUsername2" placeholder=" Organisation d'acceuil" required/>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Programme d'intervention</label>
                            <div class="col-sm-9">
                                <input type="text" name="programme_intervention" class="form-control" id="exampleInputUsername2" placeholder="programme_intervention" required/>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Date de Depart</label>
                            <div class="col-sm-9">
                                <input type="date" name="date_depart" class="form-control" id="exampleInputUsername2" required/>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Date de Retour</label>
                            <div class="col-sm-9">
                                <input type="date" name="date_retour" class="form-control" id="exampleInputUsername2" required/>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Financement</label>
                            <div class="col-sm-9">
                                <input type="text" name="finance_mobilite" class="form-control" id="exampleInputUsername2" placeholder="Financement mobilite" required/>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Soutient UEA</label>
                            <div class="col-sm-9">
                                <input type="text" name="soutient_uea" class="form-control" id="exampleInputUsername2" placeholder="soutient uea" required/>
                            </div>
                        </div>
                        <button type="submit" name="send_demande" class="btn btn-gradient-primary me-2">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>