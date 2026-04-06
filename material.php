<?php
require_once("include/header.php");

$res = mysqli_query($con,"select MaterialCode from tbl_material order by MaterialIDPK desc");
if(mysqli_num_rows($res)>0){
    
    $row = mysqli_fetch_assoc($res);
    
    $invNo = str_pad($row['MaterialCode']+1, 4, '0', STR_PAD_LEFT);
    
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
                        <h3 class="!text-defaulttextcolor dark:!text-defaulttextcolor/70 dark:text-white dark:hover:text-white text-[1.125rem] font-semibold">Add Material</h3>
                    </div>
                    <ol class="flex items-center whitespace-nowrap min-w-0">
                        <li class="text-[0.813rem] ps-[0.5rem]">
                          <a class="flex items-center text-primary hover:text-primary dark:text-primary truncate" href="javascript:void(0);">
                            Material
                            <i class="ti ti-chevrons-right flex-shrink-0 text-[#8c9097] dark:text-white/50 px-[0.5rem] overflow-visible rtl:rotate-180"></i>
                          </a>
                        </li>
                        <li class="text-[0.813rem] text-defaulttextcolor font-semibold hover:text-primary dark:text-[#8c9097] dark:text-white/50 " aria-current="page">
                            Add Material
                        </li>
                    </ol>
                </div>
                <!-- Page Header Close -->
                
                <div class="grid grid-cols-12 gap-6">
                    <div class="xl:col-span-12 col-span-12">
                        <form class="box InsertData" autocomplete="off" >
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Add Material
                                    </div>
                                    <div class="prism-toggle">
                                        <input type="hidden" name="addMaterial" id="addMaterial" value="">
                                        <a href="material-list.php" class="ti-btn ti-btn-danger-full">Back</a>
                                        <button type="submit" class="ti-btn ti-btn-primary-full">Save</button>
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="grid grid-cols-12 sm:gap-x-6 sm:gap-y-4">
                                        <div class="md:col-span-4 col-span-12 mb-2">
                                            <label for="" class="sm:col-span-2 col-span-12 col-form-label">Material Code</label>
                                            <input type="text" class="form-control" value="<?php echo $invNo ?>" readonly placeholder="Material Code" id="" name="code">
                                        </div>
                                         <div class="md:col-span-4 col-span-12 mb-2">
                                            <label for="" class="sm:col-span-2 col-span-12 col-form-label">Material Name</label>
                                            <input type="text" class="form-control"  value="" required  placeholder="Material Name" id="" name="name">
                                        </div>
                                        <div class="xl:col-span-4 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                            <label for="group" class="form-label">Group</label>
                                            <select class="js-example-basic-single form-control" required onchange="getGroup(this)" data-allow-clear="true" id="" name="group">
                                                <option value="0">--Select--</option>
                                                <?php echo selectData($con, 'tbl_group', 'GroupName', 'GroupIDPK', 'Active') ?>
                                            </select>
                                        </div>
                                        <div class="xl:col-span-4 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                            <label for="subgroup" class="form-label">Sub Group</label>
                                            <select class="js-example-basic-single form-control" required data-allow-clear="true" id="subgroup" name="subgroup">
                                                <option value="0">--Select--</option>
                                                
                                            </select>
                                        </div>
                                        <div class="xl:col-span-4 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                            <label for="mtype" class="form-label">Material Type</label>
                                            <select class="js-example-basic-single form-control" required data-allow-clear="true" id="" name="materialType">
                                                <option value="0">--Select--</option>
                                                <?php echo selectData($con, 'tbl_materialtype', 'MaterialTypeName', 'MaterialTypeIDPK', 'Active') ?>
                                            </select>
                                        </div>
                                        <div class="xl:col-span-4 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                            <label for="uom" class="form-label">UOM</label>
                                            <select class="js-example-basic-single form-control" required data-allow-clear="true" id="" name="uom">
                                                <option value="0">--Select--</option>
                                                <?php echo selectData($con, 'tbl_uom', 'UOMName', 'UOMIDPK', 'Active') ?>
                                            </select>
                                        </div>
                                        <div class="xl:col-span-4 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                            <label for="make" class="form-label">Make</label>
                                            <select class="js-example-basic-single form-control" required data-allow-clear="true" id="" name="make">
                                                <option value="0">--Select--</option>
                                                <?php echo selectData($con, 'tbl_make', 'MakeName', 'MakeIDPK', 'Active') ?>
                                            </select>
                                        </div>
                                        <div class="xl:col-span-4 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                            <label for="model" class="form-label">Model</label>
                                            <select class="js-example-basic-single form-control" required data-allow-clear="true" id="" name="model">
                                                <option value="0">--Select--</option>
                                                <?php echo selectData($con, 'tbl_model', 'ModelName', 'ModelIDPK', 'Active') ?>
                                            </select>
                                        </div>
                                        <div class="xl:col-span-4 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                            <label for="currentstock" class="form-label">Current Stock</label>
                                            <input type="number" class="form-control" id="currentstock" name="currentstock"placeholder="0.00" required>
                                        </div>
                                        
                                        <div class="xl:col-span-4 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                            <label for="reorderLevel" class="form-label">Reorder level</label>
                                            <input type="number" class="form-control" id="reorderLevel" name="reorderLevel"placeholder="0.00" required>
                                        </div>
                                        
                                        <div class="xl:col-span-4 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                            <label for="minimumLevel" class="form-label">Minimum level</label>
                                            <input type="number" class="form-control" id="minimumLevel" name="minimumLevel"placeholder="0.00" required>
                                        </div>
                                        
                                        <div class="xl:col-span-4 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                            <label for="maximumLevel" class="form-label">Maximum level</label>
                                            <input type="number" class="form-control" id="maximumLevel" name="maximumLevel"placeholder="0.00" required>
                                        </div>
                                        
                                        <div class="xl:col-span-4 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                            <label for="expriydate1" class="form-label"><input type="checkbox" value="1" id="expriydate1" name="expriydate1">&nbsp; Expiry date(if any)</label>
                                        </div>
                                        
                                        <div class="xl:col-span-4 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                            <label for="input-month" class="form-label">Expiry date</label>
                                            <input type="date" class="form-control" id="expriydate2" name="expriydate2" required>
                                        </div>
                                        <div class="xl:col-span-4 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                            <label for="minprice" class="form-label">Min Price</label>
                                            <input type="number" class="form-control" id="minprice" name="minprice" placeholder="0.00" required>
                                        </div>
                                        <div class="xl:col-span-4 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                            <label for="maxprice" class="form-label">Max Price</label>
                                            <input type="number" class="form-control" id="maxprice" name="maxprice" placeholder="0.00" required>
                                        </div>
                                       
                                        
                                    </div>
                                </div>
                        </form>
                    </div>    
                </div>
                
                
        </div>    
    </div>
    
    

<?php
require_once("include/footer.php");
?>