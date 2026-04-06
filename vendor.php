<?php
require_once("include/header.php");

$res = mysqli_query($con,"select VendorCode from tbl_vendor order by VendorIDPK   desc");
if(mysqli_num_rows($res)>0){
    
    $row = mysqli_fetch_assoc($res);
    
    $invNo = str_pad($row['VendorCode']+1, 4, '0', STR_PAD_LEFT);
    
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
                        <h3 class="!text-defaulttextcolor dark:!text-defaulttextcolor/70 dark:text-white dark:hover:text-white text-[1.125rem] font-semibold">Vendor</h3>
                    </div>
                    <ol class="flex items-center whitespace-nowrap min-w-0">
                        <li class="text-[0.813rem] ps-[0.5rem]">
                          <a class="flex items-center text-primary hover:text-primary dark:text-primary truncate" href="javascript:void(0);">
                            Masters
                            <i class="ti ti-chevrons-right flex-shrink-0 text-[#8c9097] dark:text-white/50 px-[0.5rem] overflow-visible rtl:rotate-180"></i>
                          </a>
                        </li>
                        <li class="text-[0.813rem] text-defaulttextcolor font-semibold hover:text-primary dark:text-[#8c9097] dark:text-white/50 " aria-current="page">
                            Vendor
                        </li>
                    </ol>
                </div>
                <!-- Page Header Close -->
                
                <div class="grid grid-cols-12 gap-6">
                    <div class="xl:col-span-12 col-span-12">
                        <form class="box InsertData" autocomplete="off" >
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Add Vendor
                                    </div>
                                    <div class="prism-toggle">
                                        <input type="hidden" name="addVendor" id="addVendor" value="">
                                        <button type="submit" class="ti-btn ti-btn-primary-full">Save</button>
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="grid grid-cols-12 sm:gap-6">
                                        <div class="xl:col-span-4 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                            <label for="vcode" class="form-label">Vendor Code</label>
                                            <input type="text" class="form-control" id="" value="<?php echo $invNo ?>" readonly name="vcode" placeholder="Vendor code">
                                        </div>
                                        <div class="xl:col-span-4 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                            <label for="vname" class="form-label">Vendor Name</label>
                                            <input type="text" class="form-control" id="" name="vname" placeholder="Vendor name">
                                        </div>
                                        <div class="xl:col-span-4 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                            <label for="mnumber" class="form-label">Mobile Number</label>
                                            <input type="text" class="form-control" id="" name="mnumber" placeholder="0123456789">
                                        </div>
                                        <div class="xl:col-span-4 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                            <label for="vemailid" class="form-label">Email Id</label>
                                            <input type="email" class="form-control" id="" name="vemailid" placeholder="Email@xyz.com">
                                        </div>
                                        <div class="xl:col-span-4 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                            <label class="form-label" for="vcperson">Contact Person</label>
                                            <input type="text" class="form-control" id="" name="contactperson" placeholder="Contact person">
                                        </div>
                                        <div class="xl:col-span-4 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                            <label class="form-label" for="vtype">Vendor Type</label>
                                            <select class="js-example-basic-single form-control" required data-allow-clear="true" id="" name="vendorType">
                                                <option value="0">--Select--</option>
                                                <?php echo selectData($con, 'tbl_vendortype', 'VendorTypeName', 'VendorTypeIDPK', 'Active') ?>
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
                                    Vendor Type List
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
                                        <th>Vendor Name</th>
                                        <th>Vendor Code</th>
                                        <th>Email Id</th>
                                        <th>Mobile No</th>
                                        <th>Contact Person</th>
                                        <th>Edit</th>
                                        <th>Status</th>

                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $res = mysqli_query($con, "SELECT * FROM tbl_vendor ");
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
                                            <td><?php echo $row['VendorName'] ?></td>
                                            <td><?php echo $row['VendorCode'] ?></td>
                                            <td><?php echo $row['MobileNo'] ?></td>
                                            <td><?php echo $row['EMailID'] ?></td>
                                            <td><?php echo $row['ContactPerson'] ?></td>
                                            <td><a href="#" onclick="EditVendor('<?php echo safe($con,$row['VendorCode']) ?>','<?php echo safe($con,$row['VendorName']) ?>','<?php echo safe($con,$row['MobileNo']) ?>'
                                            ,'<?php echo safe($con,$row['EMailID']) ?>','<?php echo safe($con,$row['ContactPerson']) ?>','<?php echo safe($con,$row['VendorTypeID']) ?>','<?php echo $row['VendorIDPK'] ?>')" 
                                            data-hs-overlay="#staticBackdrop"><i class='bx bx-edit'></i> Edit</a></td>
                                            <td>
                                                <div class="flex items-center">
                                                    <input type="checkbox"  onchange="deleteMaster('tbl_vendor','VendorIDPK','<?php echo $row['VendorIDPK'] ?>','<?php echo $row['VendorName'] ?>','Active')" class="ti-switch" <?php echo $status ?> >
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
                  <h6 class="modal-title text-[1rem] font-semibold">Edit Vendor</h6>
                      <button type="button" class="hs-dropdown-toggle !text-[1rem] !font-semibold !text-defaulttextcolor" data-hs-overlay="#staticBackdrop">
                      <span class="sr-only">Close</span>
                      <i class="ri-close-line"></i>
                      </button>
              </div>
                <div class="ti-modal-body px-4">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="uCountryCode" class="form-label">Vendor Code</label>
                            <input type="text" class="form-control" id="vcode" readonly name="vcode" placeholder="Vendor Code" autocomplete="off">
                        </div>
                        <div class="mb-3">
                            <label for="uCountryName" class="form-label">Vendor Name</label>
                            <input type="text" class="form-control" id="vname" name="vname" placeholder="Vendor Name" autocomplete="off" required>
                            <span id="checkDuplicate" style="color:red"></span>
                        </div>
                        
                        <div class="mb-3">
                            <label for="mnumber" class="form-label">Mobile Number</label>
                            <input type="text" class="form-control" id="mnumber" name="mnumber" placeholder="0123456789">
                        </div>
                        <div class="mb-3">
                            <label for="vemailid" class="form-label">Email Id</label>
                            <input type="email" class="form-control" id="vemailid" name="vemailid" placeholder="Email@xyz.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="vcperson">Contact Person</label>
                            <input type="text" class="form-control" id="contactperson" name="contactperson" placeholder="Contact person">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="vtype">Vendor Type</label>
                            <select class="form-control select2 form-select" data-allow-clear="true" id="vendorType" name="vendorType">
                                <option value="0">--Select--</option>
                                <?php echo selectData($con, 'tbl_vendortype', 'VendorTypeName', 'VendorTypeIDPK', 'Active') ?>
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
                  <input type="hidden" name="EditVendor" id="EditVendor" value="">
                  <button type="submit" class="ti-btn bg-primary text-white !font-medium">Update</button>
              </div>
              </div>
          </form>
      </div>

<?php
require_once("include/footer.php");
?>