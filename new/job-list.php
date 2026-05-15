<?php include('inc/header.php'); ?>
<style>
    .job-role-text {
        padding-left: 20px;
    }

    .job-sub-heading-text {
        color: black;
        margin-bottom: 5px;
    }

    .job-sub-heading {
        color: black;
        margin-bottom: 5px;
    }

    .icon-job-role {
        color: rgb(142, 142, 142) !important;
    }

    .twm-job-post-duration {
        color: rgb(7, 24, 212);
        font-size: 14px;
        float: right !important;
    }

    .widget {
        margin: 0px !important;
    }

    .widget .section-head-small {
        font-size: 18px !important;
        font-weight: 500;
        padding-left: 10px;
        border-left: 3px solid #1967d2;
    }

    .similar-job-text {
        font-size: 13px;
    }
    .similar-job-lists{
        background:rgb(255, 255, 255);
        border-bottom:1px solid rgb(240, 240, 240) ;
        padding: 15px 0px;
    }
</style>
<!-- CONTENT START -->
<div class="page-content">

    <!-- OUR BLOG START -->
    <div class="section-full p-t120  p-b90 " style="background-color: #f4f2f6;">


        <div class="container">
            <div class="row">

                <div class="col-lg-3 col-md-12 rightSidebar">

                    <div class="side-bar">

                        <div class="sidebar-elements search-bx">

                            <form>

                                <div class="form-group ">
                                    <h4 class="section-head-small ">Category</h4>
                                    <select class="wt-select-bar-large selectpicker" data-live-search="true"
                                        data-bv-field="size">
                                        <option>All Category</option>
                                        <option>Web Designer</option>
                                        <option>Developer</option>
                                        <option>Acountant</option>
                                    </select>
                                </div>

                                <div class="form-group ">
                                    <h4 class="section-head-small ">Keyword</h4>
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Job Title or Keyword">
                                        <button class="btn" type="button"><i class="feather-search"></i></button>
                                    </div>
                                </div>

                                <div class="form-group ">
                                    <h4 class="section-head-small ">Location</h4>
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Search location">
                                        <button class="btn" type="button"><i class="feather-map-pin"></i></button>
                                    </div>
                                </div>

                                <div class="twm-sidebar-ele-filter">
                                    <h4 class="section-head-small ">Job Type</h4>
                                    <ul>
                                        <li>
                                            <div class=" form-check">
                                                <input type="checkbox" class="form-check-input" id="exampleCheck1">
                                                <label class="form-check-label" for="exampleCheck1">Freelance</label>
                                            </div>
                                            <span class="twm-job-type-count">09</span>
                                        </li>

                                        <li>
                                            <div class=" form-check">
                                                <input type="checkbox" class="form-check-input" id="exampleCheck2">
                                                <label class="form-check-label" for="exampleCheck2">Full Time</label>
                                            </div>
                                            <span class="twm-job-type-count">07</span>
                                        </li>

                                        <li>
                                            <div class=" form-check">
                                                <input type="checkbox" class="form-check-input" id="exampleCheck3">
                                                <label class="form-check-label" for="exampleCheck3">Internship</label>
                                            </div>
                                            <span class="twm-job-type-count">15</span>
                                        </li>

                                        <li>
                                            <div class=" form-check">
                                                <input type="checkbox" class="form-check-input" id="exampleCheck4">
                                                <label class="form-check-label" for="exampleCheck4">Part Time</label>
                                            </div>
                                            <span class="twm-job-type-count">20</span>
                                        </li>

                                        <li>
                                            <div class=" form-check">
                                                <input type="checkbox" class="form-check-input" id="exampleCheck5">
                                                <label class="form-check-label" for="exampleCheck5">Temporary</label>
                                            </div>
                                            <span class="twm-job-type-count">22</span>
                                        </li>

                                        <li>
                                            <div class=" form-check">
                                                <input type="checkbox" class="form-check-input" id="exampleCheck6">
                                                <label class="form-check-label" for="exampleCheck6">Volunteer</label>
                                            </div>
                                            <span class="twm-job-type-count">25</span>
                                        </li>

                                    </ul>
                                </div>

                                <div class="twm-sidebar-ele-filter">
                                    <h4 class="section-head-small ">Date Posts</h4>
                                    <ul>
                                        <li>
                                            <div class="form-check">
                                                <input type="radio" class="form-check-input" id="exampleradio1">
                                                <label class="form-check-label" for="exampleradio1">Last hour</label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="form-check">
                                                <input type="radio" class="form-check-input" id="exampleradio2">
                                                <label class="form-check-label" for="exampleradio2">Last 24
                                                    hours</label>
                                            </div>
                                        </li>

                                        <li>
                                            <div class="form-check">
                                                <input type="radio" class="form-check-input" id="exampleradio3">
                                                <label class="form-check-label" for="exampleradio3">Last 7 days</label>
                                            </div>
                                        </li>

                                        <li>
                                            <div class="form-check">
                                                <input type="radio" class="form-check-input" id="exampleradio4">
                                                <label class="form-check-label" for="exampleradio4">Last 14 days</label>
                                            </div>
                                        </li>

                                        <li>
                                            <div class="form-check">
                                                <input type="radio" class="form-check-input" id="exampleradio5">
                                                <label class="form-check-label" for="exampleradio5">Last 30 days</label>
                                            </div>
                                        </li>

                                        <li>
                                            <div class="form-check">
                                                <input type="radio" class="form-check-input" id="exampleradio6">
                                                <label class="form-check-label" for="exampleradio6">All</label>
                                            </div>
                                        </li>

                                    </ul>
                                </div>

                                <div class="twm-sidebar-ele-filter">
                                    <h4 class="section-head-small ">Type of employment</h4>
                                    <ul>
                                        <li>
                                            <div class="form-check">
                                                <input type="radio" class="form-check-input" id="Freelance1">
                                                <label class="form-check-label" for="Freelance1">Freelance</label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="form-check">
                                                <input type="radio" class="form-check-input" id="FullTime1">
                                                <label class="form-check-label" for="FullTime1">Full Time</label>
                                            </div>
                                        </li>

                                        <li>
                                            <div class="form-check">
                                                <input type="radio" class="form-check-input" id="Intership1">
                                                <label class="form-check-label" for="Intership1">Intership</label>
                                            </div>
                                        </li>

                                        <li>
                                            <div class="form-check">
                                                <input type="radio" class="form-check-input" id="Part-Time1">
                                                <label class="form-check-label" for="Part-Time1">Part Time</label>
                                            </div>
                                        </li>

                                    </ul>
                                </div>

                            </form>

                        </div>

                        <div class="widget tw-sidebar-tags-wrap">
                            <h4 class="section-head-small ">Tags</h4>

                            <div class="tagcloud">
                                <a href="">General</a>
                                <a href="">Jobs </a>
                                <a href="">Payment</a>
                                <a href="">Application </a>
                                <a href="">Work</a>
                                <a href="">Recruiting</a>
                                <a href="">Employer</a>
                                <a href="">Income</a>
                                <a href="">Tips</a>
                            </div>
                        </div>


                    </div>

                    <div class="twm-advertisment" style="background-image:url(images/add-bg.jpg);">
                        <div class="overlay"></div>
                        <h4 class="twm-title">Recruiting?</h4>
                        <p>Get Best Matched Jobs On your <br>
                            Email. Add Resume NOW!</p>
                        <a href="about-1.html" class="site-button white">Read More</a>
                    </div>

                </div>
                <div class="col-lg-6 col-md-12">
                    <!--Filter Short By-->
                    <div class="product-filter-wrap d-flex justify-content-between align-items-center ">
                        <span class="woocommerce-result-count-left">Showing 2,150 jobs</span>
                    </div>

                    <div class="twm-jobs-list-wrap">
                        <ul>
                            <li>
                                <div class="twm-jobs-list-style1 mb-2">
                                    <div class="twm-media">
                                        <img src="images/jobs-company/pic1.jpg" alt="#">
                                    </div>
                                    <div class="twm-mid-content">
                                        <a href="job-detail.php" class="twm-job-title">
                                            <h4>Senior Web Designer<span class="twm-job-post-duration">/ 1 days
                                                    ago</span></h4>
                                        </a>
                                        <p class="twm-job-address">1363-1385 Sunset Blvd Los Angeles, CA 90026, USA</p>
                                    </div>
                                    <div class="twm-right-content">
                                        <div class="twm-jobs-category green"><span class="twm-bg-green">New</span></div>
                                        <div class="twm-jobs-amount">$2500 <span>/ Month</span></div>
                                        <a href="job-detail.php" class="twm-jobs-browse site-text-primary">Browse
                                            Job</a>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="twm-jobs-list-style1 mb-2">
                                    <div class="twm-media">
                                        <img src="images/jobs-company/pic2.jpg" alt="#">
                                    </div>
                                    <div class="twm-mid-content">
                                        <a href="job-detail.php" class="twm-job-title">
                                            <h4>Sr. Rolling Stock Technician<span class="twm-job-post-duration">/ 15
                                                    days ago</span></h4>
                                        </a>
                                        <p class="twm-job-address">1363-1385 Sunset Blvd Los Angeles, CA 90026, USA</p>
                                       
                                    </div>
                                    <div class="twm-right-content">
                                        <div class="twm-jobs-category green"><span class="twm-bg-brown">Intership</span>
                                        </div>
                                        <div class="twm-jobs-amount">$2500 <span>/ Month</span></div>
                                        <a href="job-detail.php" class="twm-jobs-browse site-text-primary">Browse
                                            Job</a>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="twm-jobs-list-style1 mb-2">
                                    <div class="twm-media">
                                        <img src="images/jobs-company/pic3.jpg" alt="#">
                                    </div>
                                    <div class="twm-mid-content">
                                        <a href="job-detail.php" class="twm-job-title">
                                            <h4 class="twm-job-title">IT Department Manager<span
                                                    class="twm-job-post-duration"> / 6 Month ago</span></h4>
                                        </a>
                                        <p class="twm-job-address">1363-1385 Sunset Blvd Los Angeles, CA 90026, USA</p>
                                        
                                    </div>
                                    <div class="twm-right-content">
                                        <div class="twm-jobs-category green"><span class="twm-bg-purple">Fulltime</span>
                                        </div>
                                        <div class="twm-jobs-amount">$2500 <span>/ Month</span></div>
                                        <a href="job-detail.php" class="twm-jobs-browse site-text-primary">Browse
                                            Job</a>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="twm-jobs-list-style1 mb-2">
                                    <div class="twm-media">
                                        <img src="images/jobs-company/pic4.jpg" alt="#">
                                    </div>
                                    <div class="twm-mid-content">
                                        <a href="job-detail.php" class="twm-job-title">
                                            <h4 class="twm-job-title">Art Production Specialist <span
                                                    class="twm-job-post-duration">/ 2 days ago</span></h4>
                                        </a>
                                        <p class="twm-job-address">1363-1385 Sunset Blvd Los Angeles, CA 90026, USA</p>
                                        
                                    </div>
                                    <div class="twm-right-content">
                                        <div class="twm-jobs-category green"><span class="twm-bg-sky">Freelancer</span>
                                        </div>
                                        <div class="twm-jobs-amount">$1500 <span>/ Month</span></div>
                                        <a href="job-detail.php" class="twm-jobs-browse site-text-primary">Browse
                                            Job</a>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="twm-jobs-list-style1 mb-2">
                                    <div class="twm-media">
                                        <img src="images/jobs-company/pic5.jpg" alt="#">
                                    </div>
                                    <div class="twm-mid-content">
                                        <a href="job-detail.php" class="twm-job-title">
                                            <h4 class="twm-job-title">Recreation &amp; Fitness Worker <span
                                                    class="twm-job-post-duration">/ 1 days ago</span></h4>
                                        </a>
                                        <p class="twm-job-address">1363-1385 Sunset Blvd Los Angeles, CA 90026, USA</p>
                                        
                                    </div>
                                    <div class="twm-right-content">
                                        <div class="twm-jobs-category green"><span
                                                class="twm-bg-golden">Temporary</span></div>
                                        <div class="twm-jobs-amount">$800 <span>/ Month</span></div>
                                        <a href="job-detail.php" class="twm-jobs-browse site-text-primary">Browse
                                            Job</a>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="twm-jobs-list-style1 mb-2">
                                    <div class="twm-media">
                                        <img src="images/jobs-company/pic1.jpg" alt="#">
                                    </div>
                                    <div class="twm-mid-content">
                                        <a href="job-detail.php" class="twm-job-title">
                                            <h4>Senior Web Designer<span class="twm-job-post-duration">/ 1 days
                                                    ago</span></h4>
                                        </a>
                                        <p class="twm-job-address">1363-1385 Sunset Blvd Los Angeles, CA 90026, USA</p>
                                        
                                    </div>
                                    <div class="twm-right-content">
                                        <div class="twm-jobs-category green"><span class="twm-bg-green">New</span></div>
                                        <div class="twm-jobs-amount">$1000 <span>/ Month</span></div>
                                        <a href="job-detail.php" class="twm-jobs-browse site-text-primary">Browse
                                            Job</a>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="twm-jobs-list-style1 mb-2">
                                    <div class="twm-media">
                                        <img src="images/jobs-company/pic2.jpg" alt="#">
                                    </div>
                                    <div class="twm-mid-content">
                                        <a href="job-detail.php" class="twm-job-title">
                                            <h4>Sr. Rolling Stock Technician<span class="twm-job-post-duration">/ 15
                                                    days ago</span></h4>
                                        </a>
                                        <p class="twm-job-address">1363-1385 Sunset Blvd Los Angeles, CA 90026, USA</p>
                                        
                                    </div>
                                    <div class="twm-right-content">
                                        <div class="twm-jobs-category green"><span class="twm-bg-brown">Intership</span>
                                        </div>
                                        <div class="twm-jobs-amount">$1500 <span>/ Month</span></div>
                                        <a href="job-detail.php" class="twm-jobs-browse site-text-primary">Browse
                                            Job</a>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="twm-jobs-list-style1 mb-2">
                                    <div class="twm-media">
                                        <img src="images/jobs-company/pic3.jpg" alt="#">
                                    </div>
                                    <div class="twm-mid-content">
                                        <a href="job-detail.php" class="twm-job-title">
                                            <h4 class="twm-job-title">IT Department Manager<span
                                                    class="twm-job-post-duration"> / 6 Month ago</span></h4>
                                        </a>
                                        <p class="twm-job-address">1363-1385 Sunset Blvd Los Angeles, CA 90026, USA</p>
                                      
                                    </div>
                                    <div class="twm-right-content">
                                        <div class="twm-jobs-category green"><span class="twm-bg-purple">Fulltime</span>
                                        </div>
                                        <div class="twm-jobs-amount">$2500 <span>/ Month</span></div>
                                        <a href="job-detail.php" class="twm-jobs-browse site-text-primary">Browse
                                            Job</a>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="twm-jobs-list-style1 mb-2">
                                    <div class="twm-media">
                                        <img src="images/jobs-company/pic4.jpg" alt="#">
                                    </div>
                                    <div class="twm-mid-content">
                                        <a href="job-detail.php" class="twm-job-title">
                                            <h4 class="twm-job-title">Art Production Specialist <span
                                                    class="twm-job-post-duration">/ 2 days ago</span></h4>
                                        </a>
                                        <p class="twm-job-address">1363-1385 Sunset Blvd Los Angeles, CA 90026, USA</p>
                                       
                                    </div>
                                    <div class="twm-right-content">
                                        <div class="twm-jobs-category green"><span class="twm-bg-sky">Freelancer</span>
                                        </div>
                                        <div class="twm-jobs-amount">$3000 <span>/ Month</span></div>
                                        <a href="job-detail.php" class="twm-jobs-browse site-text-primary">Browse
                                            Job</a>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="twm-jobs-list-style1 mb-2">
                                    <div class="twm-media">
                                        <img src="images/jobs-company/pic1.jpg" alt="#">
                                    </div>
                                    <div class="twm-mid-content">
                                        <a href="job-detail.php" class="twm-job-title">
                                            <h4>Senior Web Designer<span class="twm-job-post-duration">/ 1 days
                                                    ago</span></h4>
                                        </a>
                                        <p class="twm-job-address">1363-1385 Sunset Blvd Los Angeles, CA 90026, USA</p>
                                        
                                    </div>
                                    <div class="twm-right-content">
                                        <div class="twm-jobs-category green"><span class="twm-bg-green">New</span></div>
                                        <div class="twm-jobs-amount">$2000 <span>/ Month</span></div>
                                        <a href="job-detail.php" class="twm-jobs-browse site-text-primary">Browse
                                            Job</a>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="twm-jobs-list-style1 mb-2">
                                    <div class="twm-media">
                                        <img src="images/jobs-company/pic2.jpg" alt="#">
                                    </div>
                                    <div class="twm-mid-content">
                                        <a href="job-detail.php" class="twm-job-title">
                                            <h4>Sr. Rolling Stock Technician<span class="twm-job-post-duration">/ 15
                                                    days ago</span></h4>
                                        </a>
                                        <p class="twm-job-address">1363-1385 Sunset Blvd Los Angeles, CA 90026, USA</p>
                                       
                                    </div>
                                    <div class="twm-right-content">
                                        <div class="twm-jobs-category green"><span class="twm-bg-brown">Intership</span>
                                        </div>
                                        <div class="twm-jobs-amount">$2000 <span>/ Month</span></div>
                                        <a href="job-detail.php" class="twm-jobs-browse site-text-primary">Browse
                                            Job</a>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="twm-jobs-list-style1 mb-2">
                                    <div class="twm-media">
                                        <img src="images/jobs-company/pic3.jpg" alt="#">
                                    </div>
                                    <div class="twm-mid-content">
                                        <a href="job-detail.php" class="twm-job-title">
                                            <h4 class="twm-job-title">IT Department Manager<span
                                                    class="twm-job-post-duration"> / 6 Month ago</span></h4>
                                        </a>
                                        <p class="twm-job-address">1363-1385 Sunset Blvd Los Angeles, CA 90026, USA</p>
                                      
                                    </div>
                                    <div class="twm-right-content">
                                        <div class="twm-jobs-category green"><span class="twm-bg-purple">Fulltime</span>
                                        </div>
                                        <div class="twm-jobs-amount">$1800 <span>/ Month</span></div>
                                        <a href="job-detail.php" class="twm-jobs-browse site-text-primary">Browse
                                            Job</a>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="twm-jobs-list-style1 mb-2">
                                    <div class="twm-media">
                                        <img src="images/jobs-company/pic4.jpg" alt="#">
                                    </div>
                                    <div class="twm-mid-content">
                                        <a href="job-detail.php" class="twm-job-title">
                                            <h4 class="twm-job-title">Art Production Specialist <span
                                                    class="twm-job-post-duration">/ 2 days ago</span></h4>
                                        </a>
                                        <p class="twm-job-address">1363-1385 Sunset Blvd Los Angeles, CA 90026, USA</p>
                                      
                                    </div>
                                    <div class="twm-right-content">
                                        <div class="twm-jobs-category green"><span class="twm-bg-sky">Freelancer</span>
                                        </div>
                                        <div class="twm-jobs-amount">$1000 <span>/ Month</span></div>
                                        <a href="job-detail.php" class="twm-jobs-browse site-text-primary">Browse
                                            Job</a>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="twm-jobs-list-style1 mb-2">
                                    <div class="twm-media">
                                        <img src="images/jobs-company/pic5.jpg" alt="#">
                                    </div>
                                    <div class="twm-mid-content">
                                        <a href="job-detail.php" class="twm-job-title">
                                            <h4 class="twm-job-title">Recreation &amp; Fitness Worker <span
                                                    class="twm-job-post-duration">/ 1 days ago</span></h4>
                                        </a>
                                        <p class="twm-job-address">1363-1385 Sunset Blvd Los Angeles, CA 90026, USA</p>
                                       
                                    </div>
                                    <div class="twm-right-content">
                                        <div class="twm-jobs-category green"><span
                                                class="twm-bg-golden">Temporary</span></div>
                                        <div class="twm-jobs-amount">$1000 <span>/ Month</span></div>
                                        <a href="job-detail.php" class="twm-jobs-browse site-text-primary">Browse
                                            Job</a>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="twm-jobs-list-style1 mb-2">
                                    <div class="twm-media">
                                        <img src="images/jobs-company/pic1.jpg" alt="#">
                                    </div>
                                    <div class="twm-mid-content">
                                        <a href="job-detail.php" class="twm-job-title">
                                            <h4>Senior Web Designer<span class="twm-job-post-duration">/ 1 days
                                                    ago</span></h4>
                                        </a>
                                        <p class="twm-job-address">1363-1385 Sunset Blvd Los Angeles, CA 90026, USA</p>
                                       
                                    </div>
                                    <div class="twm-right-content">
                                        <div class="twm-jobs-category green"><span class="twm-bg-green">New</span></div>
                                        <div class="twm-jobs-amount">$1000 <span>/ Month</span></div>
                                        <a href="job-detail.php" class="twm-jobs-browse site-text-primary">Browse
                                            Job</a>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="twm-jobs-list-style1 mb-2">
                                    <div class="twm-media">
                                        <img src="images/jobs-company/pic2.jpg" alt="#">
                                    </div>
                                    <div class="twm-mid-content">
                                        <a href="job-detail.php" class="twm-job-title">
                                            <h4>Sr. Rolling Stock Technician<span class="twm-job-post-duration">/ 15
                                                    days ago</span></h4>
                                        </a>
                                        <p class="twm-job-address">1363-1385 Sunset Blvd Los Angeles, CA 90026, USA</p>
                                       
                                    </div>
                                    <div class="twm-right-content">
                                        <div class="twm-jobs-category green"><span class="twm-bg-brown">Intership</span>
                                        </div>
                                        <div class="twm-jobs-amount">$1000 <span>/ Month</span></div>
                                        <a href="job-detail.php" class="twm-jobs-browse site-text-primary">Browse
                                            Job</a>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="twm-jobs-list-style1 mb-2">
                                    <div class="twm-media">
                                        <img src="images/jobs-company/pic3.jpg" alt="#">
                                    </div>
                                    <div class="twm-mid-content">
                                        <a href="job-detail.php" class="twm-job-title">
                                            <h4 class="twm-job-title">IT Department Manager<span
                                                    class="twm-job-post-duration"> / 6 Month ago</span></h4>
                                        </a>
                                        <p class="twm-job-address">1363-1385 Sunset Blvd Los Angeles, CA 90026, USA</p>
                                       
                                    </div>
                                    <div class="twm-right-content">
                                        <div class="twm-jobs-category green"><span class="twm-bg-purple">Fulltime</span>
                                        </div>
                                        <div class="twm-jobs-amount">$1000 <span>/ Month</span></div>
                                        <a href="job-detail.php" class="twm-jobs-browse site-text-primary">Browse
                                            Job</a>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="twm-jobs-list-style1 mb-2">
                                    <div class="twm-media">
                                        <img src="images/jobs-company/pic4.jpg" alt="#">
                                    </div>
                                    <div class="twm-mid-content">
                                        <a href="job-detail.php" class="twm-job-title">
                                            <h4 class="twm-job-title">Art Production Specialist <span
                                                    class="twm-job-post-duration">/ 2 days ago</span></h4>
                                        </a>
                                        <p class="twm-job-address">1363-1385 Sunset Blvd Los Angeles, CA 90026, USA</p>
                                     
                                    </div>
                                    <div class="twm-right-content">
                                        <div class="twm-jobs-category green"><span class="twm-bg-sky">Freelancer</span>
                                        </div>
                                        <div class="twm-jobs-amount">$1000 <span>/ Month</span></div>
                                        <a href="job-detail.php" class="twm-jobs-browse site-text-primary">Browse
                                            Job</a>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="pagination-outer">
                        <div class="pagination-style1">
                            <ul class="clearfix">
                                <li class="prev"><a href="javascript:;"><span> <i class="fa fa-angle-left"></i>
                                        </span></a></li>
                                <li><a href="javascript:;">1</a></li>
                                <li class="active"><a href="javascript:;">2</a></li>
                                <li><a href="javascript:;">3</a></li>
                                <li><a class="javascript:;" href="javascript:;"><i class="fa fa-ellipsis-h"></i></a>
                                </li>
                                <li><a href="javascript:;">5</a></li>
                                <li class="next"><a href="javascript:;"><span> <i class="fa fa-angle-right"></i>
                                        </span></a></li>
                            </ul>
                        </div>
                    </div>

                </div>
                <div class="col-lg-3 col-md-12 rightSidebar"
                    style="position: relative; overflow: visible; box-sizing: border-box; min-height: 1px;">
                    <div class="side-bar">
                            <div class=" recent-posts-entry">
                                <h4 class="section-head-small ">Similar jobs</h4>
                                <div class="section-content">
                                    <div class="similar-job-lists mb-3">
                                        <div class="widget-post-bx">
                                            <a href="#" >
                                                <div class="widget-post clearfix">
                                                    <div class="wt-post-media">
                                                        <img src="images/blog/recent-blog/pic2.jpg" alt="">
                                                    </div>
                                                    <div class="wt-post-info">
                                                        <div class="wt-post-header">
                                                            <h5 class="mb-0">Back Office Executive </h5>
                                                            <span class="post-title">
                                                                <a href="">Kotak Life Insurance..</a>
                                                            </span>
                                                            <p class="twm-candidate-address mb-0"><i
                                                                    class="feather-map-pin me-1"></i>New York</p>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="wt-post-header clearfix">
                                                    <div class="">

                                                        <p class="mb-0 similar-job-text"><i
                                                                class="fas fa-money-bill-wave me-1"></i>₹20,000 -
                                                            ₹70,000 <span>/ monthly</span></p>
                                                        <span class="mb-0"><i class="fas fa-home me-1"></i>work from
                                                            home</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="similar-job-lists mb-3">
                                        <div class="widget-post-bx">
                                            <a href="#" >
                                                <div class="widget-post clearfix">
                                                    <div class="wt-post-media">
                                                        <img src="images/blog/recent-blog/pic2.jpg" alt="">
                                                    </div>
                                                    <div class="wt-post-info">
                                                        <div class="wt-post-header">
                                                            <h5 class="mb-0">Back Office Executive </h5>
                                                            <span class="post-title">
                                                                <a href="">Kotak Life Insurance..</a>
                                                            </span>
                                                            <p class="twm-candidate-address mb-0"><i
                                                                    class="feather-map-pin me-1"></i>New York</p>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="wt-post-header clearfix">
                                                    <div class="">

                                                        <p class="mb-0 similar-job-text"><i
                                                                class="fas fa-money-bill-wave me-1"></i>₹20,000 -
                                                            ₹70,000 <span>/ monthly</span></p>
                                                        <span class="mb-0"><i class="fas fa-home me-1"></i>work from
                                                            home</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="similar-job-lists mb-3">
                                        <div class="widget-post-bx">
                                            <a href="#" >
                                                <div class="widget-post clearfix">
                                                    <div class="wt-post-media">
                                                        <img src="images/blog/recent-blog/pic2.jpg" alt="">
                                                    </div>
                                                    <div class="wt-post-info">
                                                        <div class="wt-post-header">
                                                            <h5 class="mb-0">Back Office Executive </h5>
                                                            <span class="post-title">
                                                                <a href="">Kotak Life Insurance..</a>
                                                            </span>
                                                            <p class="twm-candidate-address mb-0"><i
                                                                    class="feather-map-pin me-1"></i>New York</p>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="wt-post-header clearfix">
                                                    <div class="">

                                                        <p class="mb-0 similar-job-text"><i
                                                                class="fas fa-money-bill-wave me-1"></i>₹20,000 -
                                                            ₹70,000 <span>/ monthly</span></p>
                                                        <span class="mb-0"><i class="fas fa-home me-1"></i>work from
                                                            home</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                </div>
            </div>
        </div>
    </div>
    <!-- OUR BLOG END -->



</div>
<!-- CONTENT END -->
<?php include('inc/footer.php'); ?>