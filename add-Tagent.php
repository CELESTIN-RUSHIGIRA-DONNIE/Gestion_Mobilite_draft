<?php 
  include 'includes/header.php'; 
?>

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-home"></i>
            </span> Ajout Agent
        </h3>
        <nav aria-label="breadcrumb">
            <ul class="breadcrumb">
                <li class="breadcrumb-item active" aria-current="page">
                    <span></span>Ajout Agent <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
                </li>
            </ul>
        </nav>
    </div>
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Ajouter un utilisateur</h4>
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
                            <label for="exampleInputMatricule" class="col-sm-3 col-form-label">Matricule</label>
                            <div class="col-sm-9">
                                <input type="text" name="matricule" class="form-control" id="exampleInputMatricule" placeholder="Matricule" required/>
                            </div>
                        </div>


                        <div class="form-group row">
                            <label for="exampleSelectGender" class="col-sm-3 col-form-label">ROLE</label>
                            <div class="col-sm-9">
                                <select class="form-select" id="exampleSelectGender" name="role">
                                    <option>agent</option>
                                    <option>sgr</option>
                                    <option>doyen</option>
                                    <option>sgac</option>
                                    <option>rectorat</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" name="add_agents" class="btn btn-gradient-primary me-2">Submit</button>
                        <button class="btn btn-light">Cancel</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- content-wrapper ends -->

<?php include 'includes/footer.php'; ?>