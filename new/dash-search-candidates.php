<?php include('inc/dashboard-nav.php'); ?>
<!-- Page Content Holder -->
<div id="content">

    <div class="content-admin-main">

        <div class="container-fluid">

            <div class="row">
                <div class="col-md-12">
                    <div class="panel panel-default">
                        <div class="panel-heading wt-panel-heading p-a20">
                            <h4 class="panel-tittle m-a0">Search Candidates</h4>
                        </div>
                        <div class="panel-body wt-panel-body p-a20 m-b30 ">
                            <form>
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="Experience level" class="form-label d-block fw-bold mt-2">Searching
                                            for :</label>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="inlineRadioOptions"
                                                id="inlineRadio1" value="Freshers only">
                                            <label class="form-check-label" for="inlineRadio1">Freshers only</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="inlineRadioOptions"
                                                id="inlineRadio2" value="xperienced only">
                                            <label class="form-check-label" for="inlineRadio2">Experienced only</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="inlineRadioOptions"
                                                id="inlineRadio3" value="All">
                                            <label class="form-check-label" for="inlineRadio3">All</label>
                                        </div>
                                    </div>
                                    <!--Job title-->
                                    <div class="col-md-6">
                                        <div class="form-group city-outer-bx has-feedback mb-3 mt-3">
                                            <label class="from-label" for="job title">Keywords (Optional)</label>
                                            <div class="ls-inputicon-box">
                                                <select class="wt-select-box selectpicker" data-live-search="true"
                                                    title="Select Job tile & Skils" id="Job_title" data-bv-field="size"
                                                    required>
                                                    <option value="Web development">Web development</option>
                                                    <option value="Front End Developer">Front End Developer</option>
                                                    <option value="Full Stack Developer">Full Stack Developer</option>
                                                </select>
                                                <i class="fs-input-icon fa fa-border-all pt-2"></i>
                                            </div>

                                        </div>
                                    </div>
                                    <!--Current city/region-->
                                    <div class="col-md-6">
                                        <div class="form-group city-outer-bx has-feedback mb-3 mt-3">
                                            <label class="from-label" for="job title">Current city/region checkbox add
                                                panunu <span style="color:red;">*</span></label>
                                            <div class="ls-inputicon-box">
                                                <select class="wt-select-box selectpicker" data-live-search="true"
                                                    title="Select Current city/region" id="Job_title"
                                                    data-bv-field="size" required>
                                                    <option value="Web development">Web development</option>
                                                    <option value="Front End Developer">Front End Developer</option>
                                                    <option value="Full Stack Developer">Full Stack Developer</option>
                                                </select>
                                                <i class="fs-input-icon fa fa-border-all pt-2"></i>
                                            </div>

                                        </div>
                                    </div>
                                    <!--Minimum Education-->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label" for="Minimum Education">Minimum Education <span
                                                    style="color:red;">*</span></label>
                                            <div class="ls-inputicon-box">
                                                <select class="wt-select-box selectpicker" data-live-search="true"
                                                    title="Qualification" id="minimum_educ" data-bv-field="size"
                                                    required>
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
                                     <!-- Experience -->
                                     <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label" for="Experience">Experience <span
                                                    style="color:red;">*</span></label>
                                            <div class="ls-inputicon-box">
                                                <select class="wt-select-box selectpicker" data-live-search="true"
                                                    title="Select Experience" id="experience" data-bv-field="size"
                                                    required>
                                                    <option value="0 Month">0 Month</option>
                                                    <option value="3 Month">3 Month</option>
                                                    <option value="6 Month">6 Month</option>
                                                    <option value="1 Year">1 Year</option>
                                                    <option value="2 Years">2 Years</option>
                                                    <option value="3 Years">3 Years</option>
                                                    <option value="4 Years">4 Years</option>
                                                    <option value="5 Years">5 Years</option>
                                                    <option value="6 Years">6 Years</option>
                                                    <option value="7 Years">7 Years</option>
                                                    <option value="8 Years">8 Years</option>
                                                    <option value="9 Years">9 Years</option>
                                                    <option value="10 Years">10 Years</option>
                                                </select>
                                                <i class="fs-input-icon fa fa-suitcase pt-2"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Annual salary -->
                                     <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label" for="Annual salary">Annual salary <span
                                                    style="color:red;">*</span></label>
                                            <div class="ls-inputicon-box">
                                                <select class="wt-select-box selectpicker" data-live-search="true"
                                                    title="Minimum Experience" id="annual_salary" data-bv-field="size"
                                                    required>
                                                    <option value="0 Lakhs">0 Lakhs</option>
                                                    <option value="1 Lakhs">1 Lakhs</option>
                                                    <option value="2 Lakshs">2 Lakshs</option>
                                                    <option value="3 Lakshs">3 Lakshs</option>
                                                    <option value="4 Lakshs">4 Lakshs</option>
                                                    <option value="5 Lakshs">5 Lakshs</option>
                                                    <option value="6 Lakshs">6 Lakshs</option>
                                                </select>
                                                <i class="fs-input-icon fa fa-suitcase pt-2"></i>
                                            </div>
                                        </div>
                                    </div>   

                                </div>
                                <div class="row">
                                    <div class="submit-buttton">
                                        <input type="submit" name="search_candidates" class="btn btn-success">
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
<?php include('inc/dashboard-footer.php'); ?>