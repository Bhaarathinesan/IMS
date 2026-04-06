<?php
require_once("include/header.php");

$res = mysqli_query($con,"select BuildingCode from tbl_building order by BuildingIDPK desc");
if(mysqli_num_rows($res)>0){
    
    $row = mysqli_fetch_assoc($res);
    
    $invNo = str_pad($row['BuildingCode']+1, 4, '0', STR_PAD_LEFT);
    
}else{
    
    $invNo = "0001";
    
}


?>
 <!-- MAIN-CONTENT -->
    <div class="content">
        <div class="main-content">
            
             <!-- Page Header -->
                <div class="block justify-between page-header md:flex">
                    <div>
                        <h3 class="!text-defaulttextcolor dark:!text-defaulttextcolor/70 dark:text-white dark:hover:text-white text-[1.125rem] font-semibold">Building</h3>
                    </div>
                    <ol class="flex items-center whitespace-nowrap min-w-0">
                        <li class="text-[0.813rem] ps-[0.5rem]">
                          <a class="flex items-center text-primary hover:text-primary dark:text-primary truncate" href="javascript:void(0);">
                            Project
                            <i class="ti ti-chevrons-right flex-shrink-0 text-[#8c9097] dark:text-white/50 px-[0.5rem] overflow-visible rtl:rotate-180"></i>
                          </a>
                        </li>
                        <li class="text-[0.813rem] text-defaulttextcolor font-semibold hover:text-primary dark:text-[#8c9097] dark:text-white/50 " aria-current="page">
                            Building
                        </li>
                    </ol>
                </div>
                <!-- Page Header Close -->
                
                <div class="grid grid-cols-12 gap-6">
                    <div class="xl:col-span-12 col-span-12">
                        <form class="box InsertData" autocomplete="off" >
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Add Building
                                    </div>
                                    <div class="prism-toggle">
                                        <input type="hidden" name="addBuilding" id="addBuilding" value="">
                                        <button type="submit" class="ti-btn ti-btn-primary-full">Save</button>
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="grid grid-cols-12 sm:gap-x-6 sm:gap-y-4">
                                        <div class="md:col-span-4 col-span-12 mb-2">
                                            <label for="" class="sm:col-span-2 col-span-12 col-form-label">Building Code</label>
                                            <input type="text" class="form-control" value="<?php echo $invNo ?>" readonly placeholder="Building Code" id="" name="code">
                                        </div>
                                        <div class="md:col-span-4 col-span-12 mb-2">
                                            <label for="" class="sm:col-span-2 col-span-12 col-form-label">Building Name</label>
                                            <input type="text" class="form-control"  value=""  placeholder="Building Name" id="" name="name">
                                        </div>
                                        <div class="md:col-span-4 col-span-12 mb-2">
                                            <label for="" class="sm:col-span-2 col-span-12 col-form-label">Location</label>
                                            <select class="js-example-basic-single form-control" required data-allow-clear="true" id="location" name="location">
                                                <option value="0">--Select--</option>
                                                <?php echo selectData($con, 'tbl_location', 'LocationName', 'LocationIDPK', 'Active') ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                        </form>
                    </div>    
                </div>
                
                <!-- Start:: row-7 -->
                <div class="grid grid-cols-12 gap-6">
                    <div class="xl:col-span-12 col-span-12">
                        <div class="box custom-box">
                            <div class="box-header">
                                <div class="box-title">
                                    Building List
                                </div>
                                <!--<div class="prism-toggle">-->
                                <!--    <a href="export/export-contract-type.php" target="_blank" class="ti-btn ti-btn-warning-full">Export Excel</a>-->
                                <!--</div>-->
                            </div>
                            <div class="box-body">
                                <div class="card-body table-responsive scrollbar">
                                    <table id="example1" class="ti-custom-table ti-striped-table ti-custom-table-hover tabulator">
                                <thead>
                                    <tr>
                                        <th>Sno</th>
                                        <th>Building Name</th>
                                        <th>Building Code</th>
                                        <th>Edit</th>
                                        <th>Status</th>

                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $res = mysqli_query($con, "SELECT * FROM tbl_building ");
                                    $x = 1;
                                    while ($row = mysqli_fetch_assoc($res)) { 

                                        if($row['Active']=='1'){
                                            $status = "checked";
                                        }else{
                                            $status = "";
                                        }
                                        
                                        ?>

                                        <tr>
                                            <td><?php echo $x ?></td>
                                            <td><?php echo $row['BuildingName'] ?></td>
                                            <td><?php echo $row['BuildingCode'] ?></td>
                                            <td><a href="#" onclick="EditStore('<?php echo safe($con,$row['BuildingCode']) ?>','<?php echo safe($con,$row['BuildingName']) ?>','<?php echo safe($con,$row['LocationID']) ?>','<?php echo $row['BuildingIDPK'] ?>')" 
                                            data-hs-overlay="#staticBackdrop"><i class='bx bx-edit'></i> Edit</a></td>
                                            <td>
                                                <div class="flex items-center">
                                                    <input type="checkbox"  onchange="deleteMaster('tbl_building','BuildingIDPK','<?php echo $row['BuildingIDPK'] ?>','<?php echo $row['BuildingName'] ?>','Active')" class="ti-switch" <?php echo $status ?> >
                                                </div>
                                            </td>

                                        </tr>

                                    <?php $x++;
                                    }   ?>

                                </tbody>
                            </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End:: row-7 -->
        </div>    
    </div>
    
    <div id="staticBackdrop" class="hs-overlay hidden ti-modal  [--overlay-backdrop:static]">
          <form class="UpdateData hs-overlay-open:mt-7 ti-modal-box mt-0 ease-out" autocomplete="off" >
              <div class="ti-modal-content">
              <div class="ti-modal-header">
                  <h6 class="modal-title text-[1rem] font-semibold">Edit Building</h6>
                  <button type="button" class="hs-dropdown-toggle !text-[1rem] !font-semibold !text-defaulttextcolor" data-hs-overlay="#staticBackdrop">
                      <span class="sr-only">Close</span>
                      <i class="ri-close-line"></i>
                  </button>
              </div>
            <div class="ti-modal-body px-4">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="uCountryCode" class="form-label">Building Code</label>
                        <input type="text" class="form-control" id="code" name="code" readonly placeholder="Building Code" autocomplete="off">
                        <input type="hidden" name="EditBuilding" id="EditStore" value="">
                    </div>
                    <div class="mb-3">
                        <label for="uCountryName" class="form-label">Building Name</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Building Name" autocomplete="off" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="" class="sm:col-span-2 col-span-12 col-form-label">Location</label>
                        <select class="form-control" id="warehouse" name="location">
                            <option value="0">--Select--</option>
                            <?php echo selectData($con, 'tbl_location', 'LocationName', 'LocationIDPK', 'Active') ?>
                        </select>
                    </div>
                    
                </div>
            </div>
              
              <div class="ti-modal-footer">
                  <button type="button"
                  class="hs-dropdown-toggle ti-btn  ti-btn-secondary-full align-middle"
                  data-hs-overlay="#staticBackdrop
                  ">
                  Close
                  </button>
                  
                  <button type="submit" class="ti-btn bg-primary text-white !font-medium">Update</button>
              </div>
              </div>
          </form>
      </div>

<?php
require_once("include/footer.php");
?>