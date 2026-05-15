<?php include('inc/dashboard-nav.php'); ?>
<!-- Page Content Holder -->
<div id="content">

    <div class="content-admin-main">

        <h3>Post a Job</h3>

        <!--Basic Information-->
        <div class="panel panel-default">
            <div class="panel-heading wt-panel-heading p-a20">
                <h4 class="panel-tittle m-a0"><i class="fa fa-suitcase"></i>Job Details</h4>
            </div>
            <div class="panel-body wt-panel-body p-a20 m-b30 ">

                <form action="" method="get">
                    <div class="row">
                        <!--Company you're hiring for -->
                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-group">
                                <label for="Company You'r hiring for" class="from-label">Company you're hiring for <span
                                        style="color:red;">*</span></label>
                                <div class="ls-inputicon-box">
                                    <select class="wt-select-box selectpicker" data-live-search="true"
                                        title="Company Name" id="company_name" data-bv-field="size" required>
                                        <option value="Company 1">Company 1</option>
                                        <option value="Company 2">Company 2</option>
                                    </select>
                                    <i class="fs-input-icon fa fa-building pt-2"></i>
                                </div>
                            </div>
                        </div>

                        <!--Job title-->
                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-group city-outer-bx has-feedback">
                                <label class="from-label" for="job title">Job title / Designation <span
                                        style="color:red;">*</span></label>
                                <div class="ls-inputicon-box">
                                    <select class="wt-select-box selectpicker" data-live-search="true"
                                        title="Select Job tile" id="Job_title" data-bv-field="size" required>
                                        <option value="Accounting and Finance ">Accounting and Finance</option>
                                        <option value="Clerical &amp; Data Entry ">Clerical &amp; Data Entry</option>
                                        <option value="Counseling ">Counseling</option>
                                        <option value="Court Administration ">Court Administration</option>
                                        <option value="Human Resources ">Human Resources</option>
                                        <option value="Investigative ">Investigative</option>
                                        <option value="IT and Computers ">IT and Computers</option>
                                        <option value="Law Enforcement ">Law Enforcement</option>
                                        <option value="Management ">Management</option>
                                        <option value="Miscellaneous ">Miscellaneous</option>
                                        <option value="Public Relations">Public Relations</option>
                                    </select>
                                    <i class="fs-input-icon fa fa-border-all pt-2"></i>
                                </div>

                            </div>
                        </div>

                        <!--Type of Job-->
                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-group">
                                <label for="type_job" class="from-label">Type of Job <span
                                        style="color:red;">*</span></label>
                                <div class="ls-inputicon-box">
                                    <select class="wt-select-box selectpicker" data-live-search="true" title=""
                                        id="job_type" data-bv-field="size" required>
                                        <option value="Full Time">Full Time</option>
                                        <option value="Freelance">Freelance</option>
                                        <option value="Part Time">Part Time</option>
                                        <option value="Internship">Internship</option>
                                        <option value="Temporary">Temporary</option>
                                    </select>
                                    <i class="fs-input-icon fa fa-file-alt pt-2"></i>
                                </div>
                            </div>
                        </div>

                        <!--Work location type-->
                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-group">
                                <label class="from-label" for="work_location">Work location type <span
                                        style="color:red;">*</span></label>
                                <div class="ls-inputicon-box">
                                    <select class="wt-select-box selectpicker" data-live-search="true"
                                        title="location type" id="w_location_type" data-bv-field="size" required>
                                        <option value="Work From offic">Work From office</option>
                                        <option value="Work From Home">Work From Home</option>
                                        <option value="field JOb">field JOb</option>
                                    </select>
                                    <i class="fs-input-icon fa fa-map-marker-alt pt-2"></i>
                                </div>
                            </div>
                        </div>

                        <!--Receive applications from-->
                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-group">
                                <label class="from-label" for="Receive applications from ">Receive applications from
                                    <span style="color:red;">*</span></label>
                                <div class="ls-inputicon-box">
                                    <select class="wt-select-box selectpicker" data-live-search="true" title="Receive applications from"
                                        id="r_application" data-bv-field="size">
                                        <option value="Salem Region">Salem Region</option>
                                        <option value="Salem Region">Bangalore Region</option>
                                    </select>
                                    <i class="fs-input-icon fa fa-map-marker-alt pt-2"></i>
                                </div>
                            </div>
                        </div>

                        <!--Do you offer any additional perks ?-->
                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-group">
                                <label class="from-label" for="Do you offer any additional perks ?">Do you offer any
                                    additional perks ?</label>
                                <div class="ls-inputicon-box">
                                    <select class="wt-select-box selectpicker" data-live-search="true" title=""
                                        id="addition_perks" data-bv-field="size">
                                        <option class="bs-title-option" value="Additional perks">Additional perks
                                        </option>
                                        <option value="Mobile Allowance">Mobile Allowance</option>
                                        <option value="Flexible Working Hours">Flexible Working Hours</option>
                                        <option value="Weekly Payout">Weekly Payout</option>
                                        <option value="Overtime Pay">Overtime Pay</option>
                                        <option value="Joining Bonus">Joining Bonus</option>
                                    </select>
                                    <i class="fs-input-icon fa fa-user-edit pt-2"></i>
                                </div>
                            </div>
                        </div>

                        <!--Minimum Education-->
                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-group">
                                <label class="form-label" for="Minimum Education">Minimum Education <span
                                        style="color:red;">*</span></label>
                                <div class="ls-inputicon-box">
                                    <select class="wt-select-box selectpicker" data-live-search="true"
                                        title="Qualification" id="minimum_educ" data-bv-field="size" required>
                                        <option value="10th">10th</option>
                                        <option value="12th Padd">12th Pass </option>
                                        <option value="Diploma">Diploma</option>
                                        <option value="UG">UG</option>
                                        <option value="PG">PG</option>
                                    </select>
                                    <i class="fs-input-icon fa fa-user-graduate pt-2"></i>
                                </div>
                            </div>
                        </div>

                        <!--English level required  -->
                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-group">
                                <label class="form-label" for="English level requirede">English level required <span
                                        style="color:red;">*</span></label>
                                <div class="ls-inputicon-box">
                                    <select class="wt-select-box selectpicker" data-live-search="true"
                                        title="level required" id="e_level_required" data-bv-field="size" required>
                                        <option value="No English">No English</option>
                                        <option value="Basic English">Basic English</option>
                                        <option value="Good English">Good English</option>
                                    </select>
                                    <i class="fs-input-icon fa fa-user-graduate pt-2"></i>
                                </div>
                            </div>
                        </div>

                        <!--Total experience required  -->
                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-group">
                                <label>Total experience required <span style="color:red;">*</span></label>
                                <div class="ls-inputicon-box">
                                    <select class="wt-select-box selectpicker" data-live-search="true"
                                        title="Total experience" id="total_experience_requi" data-bv-field="size"
                                        required>
                                        <option value="">Any</option>
                                        <option value="">Experienced Only</option>
                                        <option value="">Fresher Only</option>
                                    </select>
                                    <i class="fs-input-icon fa fa-user-edit pt-2"></i>
                                </div>
                            </div>
                        </div>

                        <!--Description-->
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" rows="3" name="description_company"
                                    placeholder="Company about Description" required></textarea>
                            </div>
                        </div>

                        <!--Interview method and address-->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="interview address" class="from-label">Interview address</label>
                                <div class="ls-inputicon-box">
                                    <input class="form-control" name="interview_address" type="text"
                                        placeholder="Interview  address" required>
                                    <i class="fs-input-icon fa fa-home"></i>
                                </div>
                            </div>
                        </div>

                        <!--Company Address-->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Company Address</label>
                                <div class="ls-inputicon-box">
                                    <input class="form-control" name="company_address" type="text"
                                        placeholder="Company Address" required>
                                    <i class="fs-input-icon fa fa-home"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12 col-md-12">
                            <div class="float-end">
                                <a href="" name="preview_data_form" data-bs-toggle="modal" data-bs-target="#edit-new-job-post"
                                    class="btn btn-secondary"></span>Preview</a>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="form-submit-new-job-post mt-3">
                            <input type="submit" name="submit_new-job_post"  class="btn btn-success w-100" required>
                        </div>
                    </div>
                </form>

            </div>
        </div>

    </div>
    

</div>

<!-- Edit new job post -->
<div class="modal fade" id="edit-new-job-post" tabindex="-1" aria-labelledby="Edit-experienceLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg  modal-dialog-centered">
        <div class="modal-content" style="border-radius:15px !important;">
            <div class="modal-header">
                <h3 class="modal-title fs-5" id="Edit-experienceLabel">Edit New Job Post</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="get">
                <div class="modal-body">
                    <div class="row">
                        <!--Company you're hiring for -->
                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-group">
                                <label for="Company You'r hiring for" class="from-label">Company you're hiring for <span
                                        style="color:red;">*</span></label>
                                <div class="ls-inputicon-box">
                                    <select class="wt-select-box selectpicker" data-live-search="true"
                                        title="Company Name" id="company_name" data-bv-field="size" required>
                                        <option value="Company 1">Company 1</option>
                                        <option value="Company 2">Company 2</option>
                                    </select>
                                    <i class="fs-input-icon fa fa-building pt-2"></i>
                                </div>
                            </div>
                        </div>

                        <!--Job title-->
                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-group city-outer-bx has-feedback">
                                <label class="from-label" for="job title">Job title / Designation <span
                                        style="color:red;">*</span></label>
                                <div class="ls-inputicon-box">
                                    <select class="wt-select-box selectpicker" data-live-search="true"
                                        title="Select Job tile" id="Job_title" data-bv-field="size" required>
                                        <option value="Accounting and Finance ">Accounting and Finance</option>
                                        <option value="Clerical &amp; Data Entry ">Clerical &amp; Data Entry</option>
                                        <option value="Counseling ">Counseling</option>
                                        <option value="Court Administration ">Court Administration</option>
                                        <option value="Human Resources ">Human Resources</option>
                                        <option value="Investigative ">Investigative</option>
                                        <option value="IT and Computers ">IT and Computers</option>
                                        <option value="Law Enforcement ">Law Enforcement</option>
                                        <option value="Management ">Management</option>
                                        <option value="Miscellaneous ">Miscellaneous</option>
                                        <option value="Public Relations">Public Relations</option>
                                    </select>
                                    <i class="fs-input-icon fa fa-border-all pt-2"></i>
                                </div>

                            </div>
                        </div>

                        <!--Type of Job-->
                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-group">
                                <label for="type_job" class="from-label">Type of Job <span
                                        style="color:red;">*</span></label>
                                <div class="ls-inputicon-box">
                                    <select class="wt-select-box selectpicker" data-live-search="true" title=""
                                        id="job_type" data-bv-field="size" required>
                                        <option value="Full Time">Full Time</option>
                                        <option value="Freelance">Freelance</option>
                                        <option value="Part Time">Part Time</option>
                                        <option value="Internship">Internship</option>
                                        <option value="Temporary">Temporary</option>
                                    </select>
                                    <i class="fs-input-icon fa fa-file-alt pt-2"></i>
                                </div>
                            </div>
                        </div>

                        <!--Work location type-->
                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-group">
                                <label class="from-label" for="work_location">Work location type <span
                                        style="color:red;">*</span></label>
                                <div class="ls-inputicon-box">
                                    <select class="wt-select-box selectpicker" data-live-search="true"
                                        title="location type" id="w_location_type" data-bv-field="size" required>
                                        <option value="Work From offic">Work From office</option>
                                        <option value="Work From Home">Work From Home</option>
                                        <option value="field JOb">field JOb</option>
                                    </select>
                                    <i class="fs-input-icon fa fa-map-marker-alt pt-2"></i>
                                </div>
                            </div>
                        </div>

                        <!--Receive applications from-->
                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-group">
                                <label class="from-label" for="Receive applications from ">Receive applications from
                                    <span style="color:red;">*</span></label>
                                <div class="ls-inputicon-box">
                                    <select class="wt-select-box selectpicker" data-live-search="true" title="Receive applications from"
                                        id="r_application" data-bv-field="size">
                                        <option value="Salem Region">Salem Region</option>
                                        <option value="Salem Region">Bangalore Region</option>
                                    </select>
                                    <i class="fs-input-icon fa fa-map-marker-alt pt-2"></i>
                                </div>
                            </div>
                        </div>

                        <!--Do you offer any additional perks ?-->
                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-group">
                                <label class="from-label" for="Do you offer any additional perks ?">Do you offer any
                                    additional perks ?</label>
                                <div class="ls-inputicon-box">
                                    <select class="wt-select-box selectpicker" data-live-search="true" title=""
                                        id="addition_perks" data-bv-field="size">
                                        <option class="bs-title-option" value="Additional perks">Additional perks
                                        </option>
                                        <option value="Mobile Allowance">Mobile Allowance</option>
                                        <option value="Flexible Working Hours">Flexible Working Hours</option>
                                        <option value="Weekly Payout">Weekly Payout</option>
                                        <option value="Overtime Pay">Overtime Pay</option>
                                        <option value="Joining Bonus">Joining Bonus</option>
                                    </select>
                                    <i class="fs-input-icon fa fa-user-edit pt-2"></i>
                                </div>
                            </div>
                        </div>

                        <!--Minimum Education-->
                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-group">
                                <label class="form-label" for="Minimum Education">Minimum Education <span
                                        style="color:red;">*</span></label>
                                <div class="ls-inputicon-box">
                                    <select class="wt-select-box selectpicker" data-live-search="true"
                                        title="Qualification" id="minimum_educ" data-bv-field="size" required>
                                        <option value="10th">10th</option>
                                        <option value="12th Padd">12th Pass </option>
                                        <option value="Diploma">Diploma</option>
                                        <option value="UG">UG</option>
                                        <option value="PG">PG</option>
                                    </select>
                                    <i class="fs-input-icon fa fa-user-graduate pt-2"></i>
                                </div>
                            </div>
                        </div>

                        <!--English level required  -->
                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-group">
                                <label class="form-label" for="English level requirede">English level required <span
                                        style="color:red;">*</span></label>
                                <div class="ls-inputicon-box">
                                    <select class="wt-select-box selectpicker" data-live-search="true"
                                        title="level required" id="e_level_required" data-bv-field="size" required>
                                        <option value="No English">No English</option>
                                        <option value="Basic English">Basic English</option>
                                        <option value="Good English">Good English</option>
                                    </select>
                                    <i class="fs-input-icon fa fa-user-graduate pt-2"></i>
                                </div>
                            </div>
                        </div>

                        <!--Total experience required  -->
                        <div class="col-xl-4 col-lg-6 col-md-12">
                            <div class="form-group">
                                <label>Total experience required <span style="color:red;">*</span></label>
                                <div class="ls-inputicon-box">
                                    <select class="wt-select-box selectpicker" data-live-search="true"
                                        title="Total experience" id="total_experience_requi" data-bv-field="size"
                                        required>
                                        <option value="">Any</option>
                                        <option value="">Experienced Only</option>
                                        <option value="">Fresher Only</option>
                                    </select>
                                    <i class="fs-input-icon fa fa-user-edit pt-2"></i>
                                </div>
                            </div>
                        </div>

                        <!--Description-->
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" rows="3" name="description_company"
                                    placeholder="Company about Description" required></textarea>
                            </div>
                        </div>

                        <!--Interview method and address-->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="interview address" class="from-label">Interview address</label>
                                <div class="ls-inputicon-box">
                                    <input class="form-control" name="interview_address" type="text"
                                        placeholder="Interview  address" required>
                                    <i class="fs-input-icon fa fa-home"></i>
                                </div>
                            </div>
                        </div>

                        <!--Company Address-->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Company Address</label>
                                <div class="ls-inputicon-box">
                                    <input class="form-control" name="company_address" type="text"
                                        placeholder="Company Address" required>
                                    <i class="fs-input-icon fa fa-home"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border-radius:15px !important; border: 1px solid #ffffff;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="edit_save_new_post_job" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include('inc/dashboard-footer.php'); ?>