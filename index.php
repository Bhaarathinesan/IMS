<?php
include("include/header.php");

$res = mysqli_query($con,"SELECT COUNT(MaterialRequestIDPK) Nos from tbl_materialrequest ");
$row = mysqli_fetch_assoc($res);

$totalReq = $row['Nos'];

$res = mysqli_query($con,"SELECT COUNT(MaterialRequestIDPK) Nos from tbl_materialrequest WHERE IsApprove = 1 ");
$row = mysqli_fetch_assoc($res);

$totalIss = $row['Nos'];

$res = mysqli_query($con,"SELECT COUNT(MaterialRequestIDPK) Nos from tbl_materialrequest WHERE (IsApprove = 0 || IsApprove IS NULL ) && IsCancel IS NULL ");
$row = mysqli_fetch_assoc($res);

$totalPen = $row['Nos'];

$res = mysqli_query($con,"SELECT COUNT(MaterialRequestIDPK) Nos from tbl_materialrequest WHERE IsCancel = 1 ");
$row = mysqli_fetch_assoc($res);

$totalCan = $row['Nos'];

?>
<!-- MAIN-CONTENT -->
<div class="content">
  <div class="main-content">


    <!-- Start::page-header -->
    <div class="md:flex block items-center justify-between my-[1.5rem] page-header-breadcrumb">
      <div>
        <p class="font-semibold text-[1.125rem] text-defaulttextcolor dark:text-defaulttextcolor/70 !mb-0 ">Welcome
          back, <?php echo strtoupper($username) ?> !</p>
        <p class="font-normal text-[#8c9097] dark:text-white/50 text-[0.813rem]">Track your sales activity, leads and
          deals here.</p>
      </div>
      <!--<div class="btn-list md:mt-0 mt-2">-->
      <!--  <button type="button"-->
      <!--    class="ti-btn bg-primary text-white btn-wave !font-medium !me-[0.375rem] !ms-0 !text-[0.85rem] !rounded-[0.35rem] !py-[0.51rem] !px-[0.86rem] shadow-none">-->
      <!--    <i class="ri-filter-3-fill  inline-block"></i>Filters-->
      <!--  </button>-->
      <!--  <button type="button"-->
      <!--    class="ti-btn ti-btn-outline-secondary btn-wave !font-medium  !me-[0.375rem]  !ms-0 !text-[0.85rem] !rounded-[0.35rem] !py-[0.51rem] !px-[0.86rem] shadow-none">-->
      <!--    <i class="ri-upload-cloud-line  inline-block"></i>Export-->
      <!--  </button>-->
      <!--</div>-->
    </div>
    <!-- End::page-header -->

    <div class="grid grid-cols-12 gap-x-6">
      <div class="xxl:col-span-12 xl:col-span-12  col-span-12">
        <div class="grid grid-cols-12 gap-x-6">
          
              <div class="xxl:col-span-3 xl:col-span-3 col-span-12">
                <div class="box overflow-hidden">
                  <div class="box-body">
                    <div class="flex items-top justify-between">
                      <div>
                        <span
                          class="!text-[0.8rem]  !w-[2.5rem] !h-[2.5rem] !leading-[2.5rem] !rounded-full inline-flex items-center justify-center bg-primary">
                          <i class="ti ti-users text-[1rem] text-white"></i>
                        </span>
                      </div>
                      <div class="flex-grow ms-4">
                        <div class="flex items-center justify-between flex-wrap">
                          <div>
                            <p class="text-[#8c9097] dark:text-white/50 text-[0.813rem] mb-0">All Material Request</p>
                            <h4 class="font-semibold  text-[1.5rem] !mb-2 "><?php echo $totalReq ?></h4>
                          </div>
                          <div id="crm-total-customers"></div>
                        </div>
                        <div class="flex items-center justify-between !mt-1">
                          <div>
                            <a class="text-primary text-[0.813rem]" href="overall-report.php?type=1">View All<i
                                class="ti ti-arrow-narrow-right ms-2 font-semibold inline-block"></i></a>
                          </div>
                          <div class="text-end">
                            <p class="mb-0 text-success text-[0.813rem] font-semibold">+40%</p>
                            <p class="text-[#8c9097] dark:text-white/50 opacity-[0.7] text-[0.6875rem]">this month</p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              
              <div class="xxl:col-span-3 xl:col-span-3 col-span-12">
                <div class="box overflow-hidden">
                  <div class="box-body">
                    <div class="flex items-top justify-between">
                      <div>
                        <span
                          class="!text-[0.8rem]  !w-[2.5rem] !h-[2.5rem] !leading-[2.5rem] !rounded-full inline-flex items-center justify-center bg-secondary">
                          <i class="ti ti-wallet text-[1rem] text-white"></i>
                        </span>
                      </div>
                      <div class="flex-grow ms-4">
                        <div class="flex items-center justify-between flex-wrap">
                          <div>
                            <p class="text-[#8c9097] dark:text-white/50 text-[0.813rem] mb-0">Material Issue</p>
                            <h4 class="font-semibold text-[1.5rem] !mb-2 "><?php echo $totalIss ?></h4>
                          </div>
                          <div id="crm-total-revenue"></div>
                        </div>
                        <div class="flex items-center justify-between mt-1">
                          <div>
                            <a class="text-secondary text-[0.813rem]" href="overall-report.php?type=2">View All<i
                                class="ti ti-arrow-narrow-right ms-2 font-semibold inline-block"></i></a>
                          </div>
                          <div class="text-end">
                            <p class="mb-0 text-success text-[0.813rem] font-semibold">+25%</p>
                            <p class="text-[#8c9097] dark:text-white/50 opacity-[0.7] text-[0.6875rem]">this month</p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              
              <div class="xxl:col-span-3 xl:col-span-3 col-span-12">
                <div class="box overflow-hidden">
                  <div class="box-body">
                    <div class="flex items-top justify-between">
                      <div>
                        <span
                          class="!text-[0.8rem]  !w-[2.5rem] !h-[2.5rem] !leading-[2.5rem] !rounded-full inline-flex items-center justify-center bg-success">
                          <i class="ti ti-wave-square text-[1rem] text-white"></i>
                        </span>
                      </div>
                      <div class="flex-grow ms-4">
                        <div class="flex items-center justify-between flex-wrap">
                          <div>
                            <p class="text-[#8c9097] dark:text-white/50 text-[0.813rem] mb-0">Material Pending</p>
                            <h4 class="font-semibold text-[1.5rem] !mb-2 "><?php echo $totalPen ?></h4>
                          </div>
                          <div id="crm-conversion-ratio"></div>
                        </div>
                        <div class="flex items-center justify-between mt-1">
                          <div>
                            <a class="text-success text-[0.813rem]" href="overall-report.php?type=3">View All<i
                                class="ti ti-arrow-narrow-right ms-2 font-semibold inline-block"></i></a>
                          </div>
                          <div class="text-end">
                            <p class="mb-0 text-danger text-[0.813rem] font-semibold">-12%</p>
                            <p class="text-[#8c9097] dark:text-white/50 opacity-[0.7] text-[0.6875rem]">this month</p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              
              <div class="xxl:col-span-3 xl:col-span-3 col-span-12">
                <div class="box overflow-hidden">
                  <div class="box-body">
                    <div class="flex items-top justify-between">
                      <div>
                        <span
                          class="!text-[0.8rem]  !w-[2.5rem] !h-[2.5rem] !leading-[2.5rem] !rounded-full inline-flex items-center justify-center bg-warning">
                          <i class="ti ti-briefcase text-[1rem] text-white"></i>
                        </span>
                      </div>
                      <div class="flex-grow ms-4">
                        <div class="flex items-center justify-between flex-wrap">
                          <div>
                            <p class="text-[#8c9097] dark:text-white/50 text-[0.813rem] mb-0">Material Cancelled</p>
                            <h4 class="font-semibold text-[1.5rem] !mb-2 "><?php echo $totalCan ?></h4>
                          </div>
                          <div id="crm-conversion-ratio"></div>
                        </div>
                        <div class="flex items-center justify-between mt-1">
                          <div>
                            <a class="text-warning text-[0.813rem]" href="overall-report.php?type=4">View All<i
                                class="ti ti-arrow-narrow-right ms-2 font-semibold inline-block"></i></a>
                          </div>
                          <div class="text-end">
                            <p class="mb-0 text-danger text-[0.813rem] font-semibold">-18%</p>
                            <p class="text-[#8c9097] dark:text-white/50 opacity-[0.7] text-[0.6875rem]">this month</p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            
          
         
        </div>
      </div>
     
    </div>


  </div>
</div>


<?php
include("include/footer.php")
?>