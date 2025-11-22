<?php include 'includes/header.php'; ?>
<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-home"></i>
            </span> Fac
        </h3>
        <nav aria-label="breadcrumb">
            <ul class="breadcrumb">
                <li class="breadcrumb-item active" aria-current="page">
                    <span></span>Departement <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
                </li>
            </ul>
        </nav>
    </div>
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Departement</h4>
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
                            <label for="exampleSelectGender" class="col-sm-3 col-form-label">Faculty</label>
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
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Departement</label>
                            <div class="col-sm-9">
                                <input type="text" name="departement" class="form-control" id="exampleInputUsername2" placeholder="Departement" required/>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Designation</label>
                            <div class="col-sm-9">
                                <input type="text" name="designation" class="form-control" id="exampleInputUsername2" placeholder="Designation" required/>
                            </div>
                        </div>
                        <button type="submit" name="add_departement" class="btn btn-gradient-primary me-2">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>