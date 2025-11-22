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
                    <span></span>add-profile <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
                </li>
            </ul>
        </nav>
    </div>
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Ajouter</h4>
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
                    <form class="forms-sample" action="code.php" method="POST" enctype="multipart/form-data">
                        <div class="form-group row">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Nom</label>
                            <div class="col-sm-9">
                                <input type="text" name="nom" class="form-control" id="exampleInputUsername2" placeholder="nom" required/>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Postnom</label>
                            <div class="col-sm-9">
                                <input type="text" name="postnom" class="form-control" id="exampleInputUsername2" placeholder="postnom" required/>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Prenom</label>
                            <div class="col-sm-9">
                                <input type="text" name="prenom" class="form-control" id="exampleInputUsername2" placeholder="prenom" required/>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">sexe</label>
                            <div class="col-sm-9">
                                <input type="text" name="sexe" class="form-control" id="exampleInputUsername2" placeholder="sexe" required/>
                            </div>
                        </div>


                        <div class="form-group row">
                            <label for="exampleInputMatricule" class="col-sm-3 col-form-label">Date de naissance</label>
                            <div class="col-sm-9">
                                <input type="date" name="date" class="form-control" id="exampleInputMatricule" placeholder="date de naissance" required/>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="exampleTextarea1">Adresse</label>
                            <textarea class="form-control" name="adress" id="exampleTextarea1" rows="4"></textarea>
                        </div>

                        <div class="form-group row">
                            <label for="exampleInputMatricule" class="col-sm-3 col-form-label">Image</label>
                            <div class="col-sm-9">
                                <input type="file" name="image" class="form-control" id="exampleInputMatricule" placeholder="Upload Image" required/>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="exampleSelectGender" class="col-sm-3 col-form-label">Faculté</label>
                            <div class="col-sm-9">
                                <?php
                                    $category = "SELECT * FROM faculte";
                                    $category_run = mysqli_query($con,$category);

                                    if(mysqli_num_rows($category_run) > 0)
                                    {
                                        ?>
                                        <select class="form-select" id="exampleSelectGender" name="id_faculte">
                                            <option value="">--Select Faculte--</option>
                                            <?php
                                                foreach($category_run as $categoryitem)
                                                {
                                                ?>
                                                    <option value="<?= $categoryitem['id']; ?>"><?= $categoryitem['nom']; ?></option>
                                                <?php
                                                }
                                            ?>
                                        </select>
                                        <?php
                                    }
                                    else
                                    {
                                        ?>
                                            <h5>Pas de faculte enregistrer</h5>
                                        <?php
                                    }
                                ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="exampleSelectGender" class="col-sm-3 col-form-label">Departement</label>
                            <div class="col-sm-9">
                                <?php
                                    $category = "SELECT * FROM departement";
                                    $category_run = mysqli_query($con,$category);

                                    if(mysqli_num_rows($category_run) > 0)
                                    {
                                        ?>
                                        <select class="form-select" id="exampleSelectGender" name="id_departement">
                                            <option value="">--Select Departement--</option>
                                            <?php
                                                foreach($category_run as $categoryitem)
                                                {
                                                ?>
                                                    <option value="<?= $categoryitem['id']; ?>"><?= $categoryitem['nom']; ?></option>
                                                <?php
                                                }
                                            ?>
                                        </select>
                                        <?php
                                    }
                                    else
                                    {
                                        ?>
                                            <h5>Pas de faculte enregistrer</h5>
                                        <?php
                                    }
                                ?>
                            </div>
                        </div>

                        <button type="submit" name="add_profile" class="btn btn-gradient-primary me-2">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- content-wrapper ends -->

<?php include 'includes/footer.php'; ?>