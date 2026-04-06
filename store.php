<?php
require_once("include/header.php");

$res = mysqli_query($con,"select StoreCode from tbl_store order by StoreIDPK desc");
if(mysqli_num_rows($res)>0){
    
    $row = mysqli_fetch_assoc($res);
    
    $invNo = str_pad($row['StoreCode']+1, 4, '0', STR_PAD_LEFT);
    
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
                        <h3 class="!text-defaulttextcolor dark:!text-defaulttextcolor/70 dark:text-white dark:hover:text-white text-[1.125rem] font-semibold">Store</h3>
                    </div>
                    <ol class="flex items-center whitespace-nowrap min-w-0">
                        <li class="text-[0.813rem] ps-[0.5rem]">
                          <a class="flex items-center text-primary hover:text-primary dark:text-primary truncate" href="javascript:void(0);">
                            Masters
                            <i class="ti ti-chevrons-right flex-shrink-0 text-[#8c9097] dark:text-white/50 px-[0.5rem] overflow-visible rtl:rotate-180"></i>
                          </a>
                        </li>
                        <li class="text-[0.813rem] text-defaulttextcolor font-semibold hover:text-primary dark:text-[#8c9097] dark:text-white/50 " aria-current="page">
                            Store
                        </li>
                    </ol>
                </div>
                <!-- Page Header Close -->
                
                <div class="grid grid-cols-12 gap-6">
                    <div class="xl:col-span-12 col-span-12">
                        <form class="box InsertData" autocomplete="off" >
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Add Store
                                    </div>
                                    <div class="prism-toggle">
                                        <input type="hidden" name="addStore" id="addStore" value="">
                                        <button type="submit" class="ti-btn ti-btn-primary-full">Save</button>
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="grid grid-cols-12 sm:gap-6">
                                        <div class="xl:col-span-4 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                            <label for="vcode" class="form-label">Store Code</label>
                                            <input type="text" class="form-control" id="" value="<?php echo $invNo ?>" readonly name="code" placeholder="Store code">
                                        </div>
                                        <div class="xl:col-span-4 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                            <label for="vname" class="form-label">Store Name</label>
                                            <input type="text" class="form-control" id="" name="name" placeholder="Store name">
                                        </div>
                                        <div class="xl:col-span-4 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                            <label class="form-label" for="vtype">Warehouse</label>
                                            <select class="js-example-basic-single form-control" required data-allow-clear="true" id="" name="warehouse">
                                                <option value="0">--Select--</option>
                                                <?php echo selectData($con, 'tbl_warehouse', 'WarehouseName', 'WarehouseIDPK', 'Active') ?>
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
                                    Stores List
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
                                        <th>Store Name</th>
                                        <th>Store Code</th>
                                        <th>Warehouse</th>
                                        <th>Edit</th>
                                        <th>Status</th>

                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $res = mysqli_query($con, "SELECT ts.*, tw.WarehouseName FROM tbl_store ts INNER JOIN tbl_warehouse tw ON ts.WarehouseID = tw.WarehouseIDPK  ");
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
                                            <td><?php echo $row['StoreName'] ?></td>
                                            <td><?php echo $row['StoreCode'] ?></td>
                                            <td><?php echo $row['WarehouseName'] ?></td>
                                            <td><a href="#" onclick="EditStore('<?php echo safe($con,$row['StoreCode']) ?>','<?php echo safe($con,$row['StoreName']) ?>','<?php echo safe($con,$row['WarehouseID']) ?>','<?php echo $row['StoreIDPK'] ?>')" 
                                            data-hs-overlay="#staticBackdrop"><i class='bx bx-edit'></i> Edit</a></td>
                                            <td>
                                                <div class="flex items-center">
                                                    <input type="checkbox"  onchange="deleteMaster('tbl_store','StoreIDPK','<?php echo $row['StoreIDPK'] ?>','<?php echo $row['StoreName'] ?>','Active')" class="ti-switch" <?php echo $status ?> >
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
                  <h6 class="modal-title text-[1rem] font-semibold">Edit Store</h6>
                      <button type="button" class="hs-dropdown-toggle !text-[1rem] !font-semibold !text-defaulttextcolor" data-hs-overlay="#staticBackdrop">
                      <span class="sr-only">Close</span>
                      <i class="ri-close-line"></i>
                      </button>
              </div>
                <div class="ti-modal-body px-4">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="vcode" class="form-label">Store Code</label>
                            <input type="text" class="form-control" id="code" value="" readonly name="code" placeholder="Store code">
                        <div class="mb-3">
                            <label for="uCountryName" class="form-label">Store Name</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Vendor Name" autocomplete="off" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="vtype">Warehouse</label>
                            <select class="form-control select2 form-select" data-allow-clear="true" id="warehouse" name="warehouse">
                                <option value="0">--Select--</option>
                                <?php echo selectData($con, 'tbl_warehouse', 'WarehouseName', 'WarehouseIDPK', 'Active') ?>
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
                  <input type="hidden" name="EditStore" id="EditStore" value="">
                  <button type="submit" class="ti-btn bg-primary text-white !font-medium">Update</button>
              </div>
              </div>
          </form>
      </div>

<?php
require_once("include/footer.php");
?>