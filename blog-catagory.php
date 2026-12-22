<?php 
    ob_start();
    session_start();
    if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
    {
        echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
    }
    else
    {
        include 'base/databaseConnection.php';
                
        $mainPageName = "Blog Category";
        $subPageName = "";
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<!-- BEGIN: Head-->

<?php include 'base/head.php' ?>
<!-- END: Head-->

<!-- BEGIN: Body-->

<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
    <?php include 'base/header.php'; ?>
    <?php include 'base/menubar.php'; ?>
    <!-- END: Main Menu-->

    <!-- BEGIN: Content-->
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            
            <div class="content-header row">
                <div class="content-header-left col-md-9 col-12 mb-2">
                    <div class="row breadcrumbs-top">
                        <div class="col-12">
                            <h2 class="content-header-title float-left mb-0">Blog Category</h2>
                            <div class="breadcrumb-wrapper col-12">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index">Home</a>
                                    </li>
                                    <!--<li class="breadcrumb-item"><a href="#">Data List</a>-->
                                    <!--</li>-->
                                    <li class="breadcrumb-item active">Blog Config
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-right col-md-3 col-12 d-md-block d-none">
                    <div class="form-group breadcrum-right">
                        <div class="dropdown">
                            <button class="btn-icon btn btn-primary btn-round btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="feather icon-settings"></i></button>
                            <div class="dropdown-menu dropdown-menu-right"><a class="dropdown-item" href="#">Chat</a><a class="dropdown-item" href="#">Email</a><a class="dropdown-item" href="#">Calendar</a></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <!-- Dashboard Analytics Start -->
                <section id="dashboard-analytics">                   
                    <div class="row">
                        <div class="col-12">

                            <section id="data-list-view" class="data-list-view-header">
                                                                       
                                <div class="card no-b  no-r">
                                    <div class="card-body">
                                    <h5 class="card-title">Blog Category</h5>

                                    <form method="post" action="blog-write-3.php" name="form1">
                                        <div class="row">
                                            <div class="col-3">
                                            <label class="mb-1">Department <span style="color:red">*</span> </label>
                                            <a href="#create_category_modal" data-toggle="modal" class="badge badge-pills badge-dark" style="position: absolute;top: 3px;right: 15px;">Create</a>
                                            <select required="" name="categoryId" required id="categoryId" onchange="getCatByCategory();" class="form-control">
                                                <option disabled="" selected="">Select Department</option>
                                            </select>
                                            </div>
                                           
                                         <div class="col-3">
                                            <label class="mb-1">Sub Department <span style="color:red">*</span></label>
                                            <a href="#create_subDept_modal" data-toggle="modal" class="badge badge-pills badge-dark" style="position: absolute;top: 3px;right: 15px;">Create</a>
                                            <select required="" class="form-control" name="subCategoryId" onchange="getSubCatByCategory();" id="subCategoryId" >
                                                <option disabled="" selected="">Select Sub Department</option>
                                            </select>
                                        </div>
                                        <div class="col-3">
                                            <label class="mb-1">Blog Catagory<span style="color:red">*</span></label>
                                            <a href="#create_finalcategory_modal" data-toggle="modal" class="badge badge-pills badge-dark" style="position: absolute;top: 3px;right: 15px;">Create</a>
                                            <select required="" class="form-control" name="subcategory"  id="subcategory" > 
                                                <option disabled="" selected="">Select Blog Category</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <input type="submit" name="submit" value="Next" class="btn btn-primary btn-md">
                                    </div>
                                    </form>

                                    </div>                          

                                </div>
                            </section>
                        </div>
                    </div>
                </section>
                <!-- Dashboard Analytics end -->

            </div>


         








        </div>
    </div>
    <!-- END: Content-->
    
    <!-- add new sidebar starts -->
 
    
 
    
    <!-- add new sidebar ends -->

    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>

    <!-- BEGIN: Footer-->
    <footer class="footer footer-static footer-light">
        <p class="clearfix blue-grey lighten-2 mb-0"><span class="float-md-left d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2019<a class="text-bold-800 grey darken-2" href="https://1.envato.market/pixinvent_portfolio" target="_blank">Pixinvent,</a>All rights Reserved</span><span class="float-md-right d-none d-md-block">Hand-crafted & Made with<i class="feather icon-heart pink"></i></span>
            <button class="btn btn-primary btn-icon scroll-top" type="button"><i class="feather icon-arrow-up"></i></button>
        </p>
    </footer>
    <!-- END: Footer-->
    
    
    
    <div class="modal" id="create_category_modal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create new category</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <input class="form-control" type="text" id="categoryTitle" placeholder="Enter category title here *">
                        </div>
                        <div class="col-12">
                            <p class="small mt-2"> Create New category to configure Blog listing properly. Sub-categories can be added anytime under the primary category. </p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="categoryTitle_btn" onclick="create_cat(0);">Save changes</button>
                </div>
            </div>
        </div>
    </div>
    
    
    
    <div class="modal" id="create_subDept_modal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create Sub Departent category</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-1">
                            <select required="" name="categoryId" required id="primary_id" onchange="getid();" class="form-control">
                                <option disabled="" selected="">Select Content Code</option>
                            </select>
                            <!--<select required="" name="categoryId" required id="primary_id" onchange="getid();" class="form-control">-->
                            <!--    <option disabled="" selected="">Select Content Code</option>-->
                                <?php
                                    // include 'config/database.php'; 
                                    // $select = "SELECT * FROM content_code WHERE parent_name='0'";
                                    // $cate = mysqli_query($conn, $select);
                                    // while($option = mysqli_fetch_assoc($cate)){
                                    //     echo '<option value="'.$option['id'].'">'.$option['con_code_name'].'</option>';
                                    // }
                                ?>
                            <!--</select>-->
                        </div>
                        <div class="col-md-6">
                            <input class="form-control" type="text" id="categorysubTitle" placeholder="Enter category title here *">
                        </div>
                        <div class="col-12">
                            <p class="small mt-2"> Create New Sub-category to configure Blog listing properly. Sub-categories can be updated anytime under the primary category. </p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="subcategoryTitle_btn" onclick="create_subcat();">Save changes</button>
                </div>
            </div>
        </div>
    </div>
    
    
    
    <div class="modal" id="create_finalcategory_modal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create new blog category</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-1">
                            <select required="" name="categoryId" required id="cat1" onchange="getcat1id();" class="form-control">
                                <option disabled="" selected="">Select Content Code</option>
                            </select>
                            <!--<select required="" name="categoryId" required id="cat1" onchange="getcat1id();" class="form-control">-->
                            <!--    <option disabled="" selected="">Select Content Code</option>-->
                                <?php
                                    // include 'config/database.php';
                                    // $select = "SELECT * FROM content_code WHERE parent_name='0'";
                                    // $cate = mysqli_query($conn, $select);
                                    // while($option = mysqli_fetch_assoc($cate)){
                                    //     echo '<option value="'.$option['id'].'">'.$option['con_code_name'].'</option>';
                                    // }
                                ?>
                            <!--</select>-->
                        </div>
                        <div class="col-md-6 mb-1">
                            <select required="" class="form-control" name="cat2" onchange="getcat2id();" id="cat2" >
                                <option disabled="" selected="">Select Sub Department</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <input class="form-control" type="text" id="categoryblogTitle" placeholder="Enter category title here *">
                        </div>
                        <div class="col-12">
                            <p class="small mt-2"> Create New Sub-category to configure Blog listing properly. Sub-categories can be updated anytime under the primary category. </p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="blogcategoryTitle_btn" onclick="create_blogcat();">Save changes</button>
                </div>
            </div>
        </div>
    </div>
    
    


    <!-- BEGIN: Vendor JS-->
    <script src="app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->

    <!-- BEGIN: Page Vendor JS-->
    <script src="app-assets/vendors/js/extensions/dropzone.min.js"></script>
    <script src="app-assets/vendors/js/charts/apexcharts.min.js"></script>
    <script src="app-assets/vendors/js/extensions/tether.min.js"></script>
    <script src="app-assets/vendors/js/extensions/shepherd.min.js"></script>
    <!-- END: Page Vendor JS-->

    <!-- BEGIN: Theme JS-->
    <script src="app-assets/js/core/app-menu.js"></script>
    <script src="app-assets/js/core/app.js"></script>
    <script src="app-assets/js/scripts/components.js"></script>
    <!-- <script src="app-assets/js/scripts/ui/data-list-view.js"></script> -->
    <script src="app-assets/js/scripts/ui/data-list-view-customer.js"></script>
    <!-- END: Theme JS-->

    <!-- BEGIN: Page JS-->
    <script src="app-assets/js/scripts/pages/dashboard-analytics.js"></script>
    <!-- END: Page JS-->
    
    <!--<script src="../../../app-assets/vendors/js/vendors.min.js"></script>-->
    <!-- BEGIN Vendor JS-->

    <!-- BEGIN: Page Vendor JS-->
    <!--<script src="../../../app-assets/vendors/js/extensions/dropzone.min.js"></script>-->
    <script src="app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
    <script src="app-assets/vendors/js/tables/datatable/datatables.buttons.min.js"></script>
    <script src="app-assets/vendors/js/tables/datatable/datatables.bootstrap4.min.js"></script>
    <script src="app-assets/vendors/js/tables/datatable/buttons.bootstrap.min.js"></script>
    <script src="app-assets/vendors/js/tables/datatable/dataTables.select.min.js"></script>
    <script src="app-assets/vendors/js/tables/datatable/datatables.checkboxes.min.js"></script>
    <!-- END: Page Vendor JS-->

    <!-- BEGIN: Theme JS-->
    <!--<script src="../../../app-assets/js/core/app-menu.js"></script>-->
    <!--<script src="../../../app-assets/js/core/app.js"></script>-->
    <!--<script src="../../../app-assets/js/scripts/components.js"></script>-->
    <!-- END: Theme JS-->

    <!-- BEGIN: Page JS-->
    <!--<script src="../../../app-assets/js/scripts/ui/data-list-view.js"></script>-->
<!-- <script>
var service = 'https://<?php echo $_SERVER['HTTP_HOST']; ?>/module/order_fetch.php';
$(document).ready(function(){    
    $('.modal-open').on('click', function () {
        // alert("clicked");
        // console.log("ji");
        $("#modal").addClass("show");
        $("#overlaybg").addClass("show");
    });
</script> -->

</body>
<!-- END: Body-->
</html>





<script type="text/javascript">
    // $('#create_finalcategory_modal').modal('show');

    function getPrimarycategory() {
        $.post("backendFilesFolders/getBlogCatbyID",{parent_id:0},function (response) {
            $("#categoryId").html(response);
            $("#primary_id").html(response);
            $("#cat1").html(response);
        });
    }

    getPrimarycategory();

    function getCatByCategory() {
        var categoryId = $("#categoryId").val();
        $.post("backendFilesFolders/getBlogCatbyID",{parent_id:categoryId},function (response) {
            $("#subCategoryId").html(response);
        });
    }

    function getcat1id() {
        var categoryId = $("#cat1").val();
        $.post("backendFilesFolders/getBlogCatbyID",{parent_id:categoryId},function (response) {
            $("#cat2").html(response);
        });
    }

    function getSubCatByCategory() {
        var parentId = $("#subCategoryId").val();
        $.post("backendFilesFolders/getBlogCatbyID",{parent_id:parentId},function (response) {
            var data = response.split('^');
            $("#subcategory").html(response);
        });
    }

    function create_cat(parent_id) {
        var categoryTitle = $('#categoryTitle').val();
        $.post("backendFilesFolders/createBlogCatbyID",{parent_id:parent_id, categoryTitle: categoryTitle},function (response) {
            // var data = response.split('^');
            getPrimarycategory();
            $('#create_category_modal').modal('hide');
        });
    }

    function create_subcat(parent_id) {
        var subtitle = $('#categorysubTitle').val();
        $.post("backendFilesFolders/createBlogCatbyID",{parent_id:parent_id, categoryTitle: subtitle},function (response) {
            // var data = response.split('^');
            getCatByCategory();
            $('#create_subDept_modal').modal('hide');
        });
    }

    function create_blogcat(parent_id) {
        var subtitle = $('#categoryblogTitle').val();
        $.post("backendFilesFolders/createBlogCatbyID",{parent_id:parent_id, categoryTitle: subtitle},function (response) {
            // getCatByCategory();
            $('#create_finalcategory_modal').modal('hide');
        });
    }
    
    function getid(){
        var id = $('#primary_id').val();
        $('#subcategoryTitle_btn').attr('onclick', 'create_subcat(' + id + ')');
    }
    function getcat2id(){
        // var id = $('#cat1').val();
        var id = $('#cat2').val();
        $('#blogcategoryTitle_btn').attr('onclick', 'create_blogcat(' + id + ')');
    }
</script>
<?php
}
?>














