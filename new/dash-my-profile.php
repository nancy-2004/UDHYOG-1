<?php include('inc/dashboard-nav.php'); ?>

<!-- Page Content Holder -->
<div id="content">

    <div class="content-admin-main">

        <form>
            <!--Basic Information-->
            <div class="panel panel-default">
                <div class="panel-heading wt-panel-heading p-a20">
                    <a href="" data-bs-toggle="modal" data-bs-target="#profile-dashboard-edit" class="fs-6 ">
                        <h4 class="fw-bold">Profile :<span class="float-end ">
                                <div class="btn btn-danger">Edit </div> 
                            </span>
                        </h4>
                    </a>
                </div>
                <div class="panel-body wt-panel-body p-a20 m-b30 ">

                    <div class="row">
                        <h4 class="mb-3">Basic Details</h4>

                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-group">
                                <label>Name</label>
                                <div class="ls-inputicon-box">
                                    <input class="form-control" name="company_name" type="text"
                                        placeholder="Enter your name">
                                    <i class="fs-input-icon fa fa-user "></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-group">
                                <label>Phone</label>
                                <div class="ls-inputicon-box">
                                    <input class="form-control" name="company_phone" type="text"
                                        placeholder="+91 00000 00000">
                                    <i class="fs-input-icon fa fa-phone-alt"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-group">
                                <label>Email</label>
                                <div class="ls-inputicon-box">
                                    <input class="form-control" name="company_Email" type="email"
                                        placeholder="Enter your email ">
                                    <i class="fs-input-icon fas fa-at"></i>
                                </div>
                            </div>
                        </div>
                        
                        <h4 class="mt-3">GST Details</h4>

                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-group">
                                <label>GST NO:</label>
                                <div class="ls-inputicon-box">
                                    <input class="form-control" name="company_name" type="text"
                                        placeholder="33AAHCR4468B2ZI">
                                    <i class="fs-input-icon fa fa-user "></i>
                                </div>
                            </div>
                        </div>

                       <div class="col-lg-12 col-md-12">
                            <div class="text-left">
                                <input type="submit" class="btn btn-success">
                            </div>
                        </div>

                    </div>

                </div>
            </div>

        </form>


    </div>

</div>

<!--Delete Profile Popup-->
<div class="modal fade twm-model-popup" id="delete-dash-profile" data-bs-backdrop="static" data-bs-keyboard="false"
    tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4 class="modal-title">Do you want to delete your profile?</h4>
            </div>
            <div class="modal-footer">
                <button type="button" class="site-button" data-bs-dismiss="modal">No</button>
                <button type="button" class="site-button outline-primary">Yes</button>
            </div>
        </div>
    </div>
</div>


<!--Logout Profile Popup-->
<div class="modal fade twm-model-popup" id="logout-dash-profile" data-bs-backdrop="static" data-bs-keyboard="false"
    tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4 class="modal-title">Do you want to Logout your profile?</h4>
            </div>
            <div class="modal-footer">
                <button type="button" class="site-button" data-bs-dismiss="modal">No</button>
                <button type="button" class="site-button outline-primary">Yes</button>
            </div>
        </div>
    </div>
</div>

</div>
<!-- Profile Details -->
<div class="modal fade" id="profile-dashboard-edit" tabindex="-1" aria-labelledby="top-profile-editLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg  modal-dialog-centered">
        <div class="modal-content" style="border-radius:15px !important;">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="top-profile-editLabel">Basic Details</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form>
            <!--Basic Information-->
            <div class="panel panel-default">
                               <div class="panel-body wt-panel-body p-a20 m-b30 ">

                    <div class="row">
                        <h4 class="mb-3">Basic Details</h4>

                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-group">
                                <label>Name</label>
                                <div class="ls-inputicon-box">
                                    <input class="form-control" name="company_name" type="text"
                                        placeholder="Enter your name">
                                    <i class="fs-input-icon fa fa-user "></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-group">
                                <label>Phone</label>
                                <div class="ls-inputicon-box">
                                    <input class="form-control" name="company_phone" type="text"
                                        placeholder="+91 00000 00000">
                                    <i class="fs-input-icon fa fa-phone-alt"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-group">
                                <label>Email</label>
                                <div class="ls-inputicon-box">
                                    <input class="form-control" name="company_Email" type="email"
                                        placeholder="Enter your email ">
                                    <i class="fs-input-icon fas fa-at"></i>
                                </div>
                            </div>
                        </div>
                        
                        <h4 class="mt-3">GST Details</h4>

                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-group">
                                <label>GST NO:</label>
                                <div class="ls-inputicon-box">
                                    <input class="form-control" name="company_name" type="text"
                                        placeholder="33AAHCR4468B2ZI">
                                    <i class="fs-input-icon fa fa-user "></i>
                                </div>
                            </div>
                        </div>

                       <div class="col-lg-12 col-md-12">
                            <div class="text-left">
                                <input type="submit" class="btn btn-success">
                            </div>
                        </div>

                    </div>

                </div>
            </div>

        </form>
        </div>
    </div>
</div>
<?php include('inc/dashboard-footer.php'); ?>