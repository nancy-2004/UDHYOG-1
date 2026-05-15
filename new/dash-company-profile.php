<?php include('inc/dashboard-nav.php'); ?>

<!-- Page Content Holder -->
<div id="content">

    <div class="content-admin-main">

        <!--Logo and Cover image-->
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading wt-panel-heading p-a20">
                                <h4 class="panel-tittle m-a0">Basic Informations</h4>
                            </div>
                            <div class="panel-body wt-panel-body p-a20 m-b30 ">
                                <form>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="card" style="border: solid 0px #ffffff !important;">
                                                <div class="card-body " style="border: solid 0px #ffffff !important;">
                                                    <div class="form-group">
                                                        <div class="dashboard-profile-pic text-center">
                                                            <div class="dashboard-profile-photo ">
                                                                <img src="images/jobs-company/pic1.jpg" alt="">
                                                                <div class="upload-btn-wrapper">
                                                                    <div id="upload-image-grid"></div>
                                                                    <button class="site-button button-sm">Upload
                                                                        Photo</button>
                                                                    <input type="file" name="myfile" id="file-uploader"
                                                                        accept=".jpg, .jpeg, .png">
                                                                </div>
                                                            </div>
                                                            <p><b class="d-block">Company Logo :- </b> Max file size is
                                                                1MB,
                                                                Minimum
                                                                dimension:
                                                                136 x 136
                                                                And Suitable files are .jpg & jpeg &.png</p>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="form-label ">Company Name :</label>
                                                <div class="ls-inputicon-box">
                                                    <input class="form-control" name="company_name" type="text"
                                                        placeholder="Company Name">
                                                    <i class="fs-input-icon fa fa-user "></i>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label">Founded :</label>
                                                <div class="ls-inputicon-box">
                                                    <input class="form-control" name="company_founded" type="month"> <i
                                                        class="fs-input-icon fa flaticon-project-management"></i>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label">Website :</label>
                                                <div class="ls-inputicon-box">
                                                    <input class="form-control" name="company_website" type="text"
                                                        placeholder="https://.../">
                                                    <i class="fs-input-icon fa fa-globe-americas"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group city-outer-bx has-feedback">
                                                <label>Company size :</label>
                                                <div class="ls-inputicon-box">
                                                    <select class="wt-select-box selectpicker" name="team-size"
                                                        data-live-search="true" title="Company size" id="city"
                                                        data-bv-field="size">
                                                        <option class="" value="">1-10 employees</option>
                                                        <option class="" value="">20-200 employees</option>
                                                        <option class="" value="">3-300 employees</option>
                                                        <option class="" value="">4-400 employees</option>

                                                    </select>
                                                    <i class="fs-input-icon fa fa-sort-numeric-up pt-2"></i>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group city-outer-bx has-feedback">
                                                <label>Type of company :</label>
                                                <div class="ls-inputicon-box">
                                                    <select class="wt-select-box selectpicker" name="team-size"
                                                        data-live-search="true" title="Type of company" id="city"
                                                        data-bv-field="size">
                                                        <option class="" value="Companu type 1">Companu type 1</option>
                                                      

                                                    </select>
                                                    <i class="fs-input-icon fs-input-icon fa fa-building pt-2 "></i>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>About Company :</label>
                                                <textarea class="form-control" rows="3"
                                                    placeholder="Greetings! We are Galaxy Software Development Company."
                                                    required></textarea>
                                            </div>
                                        </div>

                                        <div class="row">

                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label>Facebook</label>
                                                    <div class="ls-inputicon-box">
                                                        <input class="form-control wt-form-control" name="company_name"
                                                            type="text" placeholder="https://www.facebook.com/">
                                                        <i class="fs-input-icon fab fa-facebook-f"></i>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label>Twitter</label>
                                                    <div class="ls-inputicon-box">
                                                        <input class="form-control wt-form-control" name="company_name"
                                                            type="text" placeholder="https://twitter.com/">
                                                        <i class="fs-input-icon fab fa-twitter"></i>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label>linkedin</label>
                                                    <div class="ls-inputicon-box">
                                                        <input class="form-control wt-form-control" name="company_name"
                                                            type="text" placeholder="https://in.linkedin.com/">
                                                        <i class="fs-input-icon fab fa-linkedin-in"></i>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label>Whatsapp</label>
                                                    <div class="ls-inputicon-box">
                                                        <input class="form-control wt-form-control" name="company_name"
                                                            type="text" placeholder="https://www.whatsapp.com/">
                                                        <i class="fs-input-icon fab fa-whatsapp"></i>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label>Instagram</label>
                                                    <div class="ls-inputicon-box">
                                                        <input class="form-control wt-form-control" name="company_name"
                                                            type="text" placeholder="https://www.instagram.com/">
                                                        <i class="fs-input-icon fab fa-instagram"></i>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label>Pinterest</label>
                                                    <div class="ls-inputicon-box">
                                                        <input class="form-control wt-form-control" name="company_name"
                                                            type="text" placeholder="https://in.pinterest.com/">
                                                        <i class="fs-input-icon fab fa-pinterest-p"></i>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label>Tumblr</label>
                                                    <div class="ls-inputicon-box">
                                                        <input class="form-control wt-form-control" name="company_name"
                                                            type="text" placeholder="https://www.tumblr.com/">
                                                        <i class="fs-input-icon fab fa-tumblr"></i>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label>Youtube</label>
                                                    <div class="ls-inputicon-box">
                                                        <input class="form-control wt-form-control" name="company_name"
                                                            type="text" placeholder="https://www.youtube.com/">
                                                        <i class="fs-input-icon fab fa-youtube"></i>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="col-lg-12 col-md-12">
                                            <div class="text-left">
                                                <input type="submit" class="btn btn-success">
                                            </div>
                                        </div>

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>


<?php include('inc/dashboard-footer.php'); ?>