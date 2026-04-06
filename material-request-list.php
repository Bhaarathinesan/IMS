<?php
require_once("include/header.php");
?>
 <!-- MAIN-CONTENT -->
    <div class="content">
        <div class="main-content">
            
             <!-- Page Header -->
                <div class="block justify-between page-header md:flex">
                    <div>
                        <h3 class="!text-defaulttextcolor dark:!text-defaulttextcolor/70 dark:text-white dark:hover:text-white text-[1.125rem] font-semibold">Material Request List</h3>
                    </div>
                    <ol class="flex items-center whitespace-nowrap min-w-0">
                        <li class="text-[0.813rem] ps-[0.5rem]">
                          <a class="flex items-center text-primary hover:text-primary dark:text-primary truncate" href="javascript:void(0);">
                            Stock
                            <i class="ti ti-chevrons-right flex-shrink-0 text-[#8c9097] dark:text-white/50 px-[0.5rem] overflow-visible rtl:rotate-180"></i>
                          </a>
                        </li>
                        <li class="text-[0.813rem] text-defaulttextcolor font-semibold hover:text-primary dark:text-[#8c9097] dark:text-white/50 " aria-current="page">
                            Material Request List
                        </li>
                    </ol>
                </div>
                <!-- Page Header Close -->
                
                <div class="grid grid-cols-12 gap-6">
                    <div class="xl:col-span-12 col-span-12">
                        <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Material Request List
                                    </div>
                                    <div class="prism-toggle">
                                        <!--<a href="export/export-customer.php" target="_blank" class="ti-btn ti-btn-warning-full">Export Excel</a> &nbsp; &nbsp;-->
                                        <a href="material-request.php" class="ti-btn ti-btn-primary-full">Add Material Request</a>
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="card-body table-responsive scrollbar">
                                    <table id="example1" class="ti-custom-table ti-striped-table ti-custom-table-hover tabulator">
                                <thead>
                                    <tr>
                                        <th>Sno</th>
                                        <th>Request No</th>
                                        <th>Request Date</th>
                                        <th>Request By</th>
                                        <th>Project</th>
                                        <th>Location</th>
                                        <th>Warehouse</th>
                                        <th>Store</th>
                                        <th>Approve</th>

                                    </tr>
                                </thead>

                                <tbody>
                                <?php
                                    if($rights_Isadmin=='1'){
                                        $res = mysqli_query($con, "SELECT RequestNo, RequestDate, RequestBy, ProjectID, LocationID, WarehouseID, 
                                        StoreID, IsApprove, MaterialRequestIDPK, IsApprove, IsCancel FROM tbl_materialrequest");
                                    }else{
                                        $res = mysqli_query($con, "SELECT RequestNo, RequestDate, RequestBy, ProjectID, LocationID, WarehouseID, 
                                        StoreID, IsApprove, MaterialRequestIDPK, IsApprove, IsCancel FROM tbl_materialrequest where CreUser = '".$_SESSION['USER_INV_ID']."'  ");
                                    }
                                    $x = 1;
                                    while ($row = mysqli_fetch_assoc($res)) { 
                                        ?>
                                    <tr>
                                        <td><?php echo $x ?></td>
                                        <td><?php echo strtoupper($row['RequestNo']) ?></td>
                                        <td><?php echo date("d-m-Y",strtotime($row['RequestDate'])) ?></td>
                                        <td><?php echo singleData($con, 'tbl_user', 'UserName', 'UserIDPK', $row['RequestBy'], 'Active'); ?></td>
                                        <td><?php echo singleData($con, 'tbl_project', 'ProjectName', 'ProjectIDPK', $row['ProjectID'], 'Active'); ?></td>
                                        <td><?php echo singleData($con, 'tbl_location', 'LocationName', 'LocationIDPK', $row['LocationID'], 'Active'); ?></td>
                                        <td><?php echo singleData($con, 'tbl_warehouse', 'WarehouseName', 'WarehouseIDPK', $row['WarehouseID'], 'Active'); ?></td>
                                        <td><?php echo singleData($con, 'tbl_store', 'StoreName', 'StoreIDPK', $row['StoreID'], 'Active'); ?></td>
                                        <td>
                                        <?php if($row['IsApprove']=='1'){ ?>
                                            -
                                        <?php }else{ ?>
                                        
                                            <?php if($row['IsCancel']=='1'){ ?>
                                            
                                                Cancelled
                                            
                                            <?php }else{ ?>
                                            
                                                <a href="edit-material-request.php?matId=<?php echo base64_encode($row['MaterialRequestIDPK']) ?>" ><i class='bx bx-edit'></i> Edit</a>
                                                
                                            <?php } ?>
                                            
                                        <?php } ?>
                                        </td>
                                        
                                        
                                        
                                    </tr>
                            <?php $x++;
                            }   ?>
                                </tbody>
                            </table>



                        </div> <!-- end card-body -->
                                </div>
                        </div>
                    </div>    
                </div>
                
        
        </div>    
    </div>
   

<?php
require_once("include/footer.php");
?>