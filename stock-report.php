<?php
require_once("include/header.php");

if(isset($_GET['get_record'])){
    
    
    $fromdate = $_GET['fromdate'];
    $todate = $_GET['todate'];
    $protype = $_GET['procurmentType'];
    
}else{
    
    $fromdate = $todate = date('Y-m-d');
    $protype = 0;
    
}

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
                             <form method="get" class="box-header justify-between" style="width:fit-content">
                                 <div>
                                    Fromdate: <input type="date" class="form-control" name="fromdate" value="<?php echo $fromdate ?>">
                                </div>&nbsp;&nbsp;
                                <div>
                                    Todate:<input type="date" class="form-control" name="todate" value="<?php echo $todate ?>">
                                </div>&nbsp;&nbsp;
                                <div>
                                    Procurment type:
                                            <select class="js-example-basic-single" data-allow-clear="true" id="procurmentType" name="procurmentType">
                                                <option value="0">--Select--</option>
                                                <option value="1">CASH</option>
                                                <option value="2">PO/PR</option>
                                            </select>
                                </div>
                                <div>
                                    <button type="submit" name="get_record" style="margin-top: 20px" class="ti-btn ti-btn-warning-full">Submit</button>
                                </div>
                            </form>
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
                                        

                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    
                                    if($protype!=='0'){
                                        
                                            $res = mysqli_query($con, "SELECT AddStockIDPK, DocNo, DocDate, ProcurementType, PONo, WarehouseName, StoreName, VendorName
                                            FROM tbl_addstock A INNER JOIN tbl_warehouse B ON B.WarehouseIDPK = A.WarehouseID
                                            INNER JOIN tbl_store C ON C.StoreIDPK = A.StoreID  INNER JOIN tbl_vendor D ON D.VendorIDPK = A.VendorID
                                            WHERE A.ProcurementType = '$protype' AND (DATE(A.CreDate) BETWEEN '$fromdate' AND '$todate') ");
                                                                
                                    }else{
                                        
                                        $res = mysqli_query($con, "SELECT AddStockIDPK, DocNo, DocDate, ProcurementType, PONo, WarehouseName, StoreName, VendorName
                                            FROM tbl_addstock A INNER JOIN tbl_warehouse B ON B.WarehouseIDPK = A.WarehouseID
                                            INNER JOIN tbl_store C ON C.StoreIDPK = A.StoreID  INNER JOIN tbl_vendor D ON D.VendorIDPK = A.VendorID
                                            WHERE DATE(A.CreDate) BETWEEN '$fromdate' AND '$todate' ");
                                        
                                        
                                    }
                                    
                                    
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
                                        <td><?php echo $row['WarehouseName']; ?></td>
                                        <td><?php echo $row['StoreName']; ?></td>
                                        <td><?php echo $row['VendorName']; ?></td>
                                        <td><?php echo $ProcurementType ?></td>
                                        <td><?php echo $row['PONo'] ?></td>
                                        
                                        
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
   <script>
       $("#procurmentType").val('<?php echo $protype ?>').trigger('change');
   </script>

<?php
require_once("include/footer.php");
?>