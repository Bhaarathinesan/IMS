<?php
require_once("include/header.php");
?>
 <!-- MAIN-CONTENT -->
    <div class="content">
        <div class="main-content">
            
             <!-- Page Header -->
                <div class="block justify-between page-header md:flex">
                    <div>
                        <h3 class="!text-defaulttextcolor dark:!text-defaulttextcolor/70 dark:text-white dark:hover:text-white text-[1.125rem] font-semibold">Stock List</h3>
                    </div>
                    <ol class="flex items-center whitespace-nowrap min-w-0">
                        <li class="text-[0.813rem] ps-[0.5rem]">
                          <a class="flex items-center text-primary hover:text-primary dark:text-primary truncate" href="javascript:void(0);">
                            Stock
                            <i class="ti ti-chevrons-right flex-shrink-0 text-[#8c9097] dark:text-white/50 px-[0.5rem] overflow-visible rtl:rotate-180"></i>
                          </a>
                        </li>
                        <li class="text-[0.813rem] text-defaulttextcolor font-semibold hover:text-primary dark:text-[#8c9097] dark:text-white/50 " aria-current="page">
                            Stock List
                        </li>
                    </ol>
                </div>
                <!-- Page Header Close -->
                
                <div class="grid grid-cols-12 gap-6">
                    <div class="xl:col-span-12 col-span-12">
                        <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Stock List
                                    </div>
                                    <div class="prism-toggle">
                                        <!--<a href="export/export-customer.php" target="_blank" class="ti-btn ti-btn-warning-full">Export Excel</a> &nbsp; &nbsp;-->
                                        <a href="add-stock.php" class="ti-btn ti-btn-primary-full">Add Stock</a>
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="card-body table-responsive scrollbar">
                                    <table id="example1" class="ti-custom-table ti-striped-table ti-custom-table-hover tabulator">
                                <thead>
                                    <tr>
                                        <th>Sno</th>
                                        <th>Doc No</th>
                                        <th>Doc Date</th>
                                        <th>Warehouse</th>
                                        <th>Store</th>
                                        <th>Vendor</th>
                                        <th>Type</th>
                                        <th>PONo</th>
                                        <th>Qty</th>
                                        <!--<th>Edit</th>-->

                                    </tr>
                                </thead>

                                <tbody>
                            <?php
                                    $res = mysqli_query($con, "SELECT ta.DocNo, ta.DocDate, ta.WarehouseID, ta.StoreID, ta.VendorID, ta.ProcurementType, ta.PONo, ta.AddStockIDPK, SUM(tad.Qty) Qty FROM tbl_addstock ta 
                                    INNER JOIN tbl_addstockdetail tad ON ta.AddStockIDPK = tad.AddStockID group by ta.AddStockIDPK");
                                    $x = 1;
                                    while ($row = mysqli_fetch_assoc($res)) { 
                                        
                                        if($row['ProcurementType']=='1'){
                                            $ProcurementType = "CASH";
                                        }else{
                                            $ProcurementType = "PO/PR";
                                        }
                                        
                                        ?>
                                    <tr>
                                        <td><?php echo $x ?></td>
                                        <td><?php echo strtoupper($row['DocNo']) ?></td>
                                        <td><?php echo date("d-m-Y",strtotime($row['DocDate'])) ?></td>
                                        <td><?php echo singleData($con, 'tbl_warehouse', 'WarehouseName', 'WarehouseIDPK', $row['WarehouseID'], 'Active'); ?></td>
                                        <td><?php echo singleData($con, 'tbl_store', 'StoreName', 'StoreIDPK', $row['StoreID'], 'Active'); ?></td>
                                        <td><?php echo singleData($con, 'tbl_vendor', 'VendorName', 'VendorIDPK', $row['VendorID'], 'Active'); ?></td>
                                        <td><?php echo $ProcurementType ?></td>
                                        <td><?php echo $row['PONo'] ?></td>
                                        <td><?php echo number_format($row['Qty'],2) ?></td>
                                        <!--<td><a href="javascript:void(0)" ><i class='bx bx-edit'></i> Edit</a></td>-->
                                        
                                        
                                        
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