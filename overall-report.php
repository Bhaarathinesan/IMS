<?php
require_once("include/header.php");
if(isset($_GET['type'])){
    
    $type = $_GET['type'];
    
    if($type=='1'){
        $typename = 'All Material Request';
    }elseif($type=='2'){
        $typename = 'Material Issue';
    }elseif($type=='3'){
        $typename = 'Material Pending';   
    }else{
        $typename = 'Material Cancelled';   
    }
    
}else{
    ?>
    <script>
        history.back();
    </script>
    <?php
}
?>
 <!-- MAIN-CONTENT -->
    <div class="content">
        <div class="main-content">
            
             <!-- Page Header -->
                <div class="block justify-between page-header md:flex">
                    <div>
                        <h3 class="!text-defaulttextcolor dark:!text-defaulttextcolor/70 dark:text-white dark:hover:text-white text-[1.125rem] font-semibold">Report</h3>
                    </div>
                    <ol class="flex items-center whitespace-nowrap min-w-0">
                        <li class="text-[0.813rem] ps-[0.5rem]">
                          <a class="flex items-center text-primary hover:text-primary dark:text-primary truncate" href="javascript:void(0);">
                            Report
                            <i class="ti ti-chevrons-right flex-shrink-0 text-[#8c9097] dark:text-white/50 px-[0.5rem] overflow-visible rtl:rotate-180"></i>
                          </a>
                        </li>
                        <li class="text-[0.813rem] text-defaulttextcolor font-semibold hover:text-primary dark:text-[#8c9097] dark:text-white/50 " aria-current="page">
                            <?php echo $typename ?>
                        </li>
                    </ol>
                </div>
                <!-- Page Header Close -->
                
                <div class="grid grid-cols-12 gap-6">
                    <div class="xl:col-span-12 col-span-12">
                        <div class="box">
                             
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                         <?php echo $typename ?>
                                    </div>
                                    <!--<div class="prism-toggle">-->
                                        <!--<a href="export/export-customer.php" target="_blank" class="ti-btn ti-btn-warning-full">Export Excel</a> &nbsp; &nbsp;-->
                                    <!--</div>-->
                                </div>
                                <div class="box-body">
                                    <div class="card-body table-responsive scrollbar">
                                    <table id="example1" class="ti-custom-table ti-striped-table ti-custom-table-hover tabulator">
                                <thead>
                                    <tr>
                                        <th>Sno</th>
                                        <th>Req_No</th>
                                        <th>Req_Date</th>
                                        <th>Req_By</th>
                                        <th>Project</th>
                                        <th>Location</th>
                                        <th>Warehose</th>
                                        <th>Store</th>
                                        
                                        <th>Aprroved_By</th>
                                        <th>Approved_Date</th>
                                        <th>Remarks</th>
                                        <th>Approval_Remarks</th>
                                        

                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    
                                   if($type=='1'){
                                        
                                            $res = mysqli_query($con, "SELECT MaterialRequestIDPK, RequestNo, RequestDate, B.UserName RequestUser, ProjectName, LocationName,
                                                                        WarehouseName, StoreName, G.UserName ApprovedBy, ApprovedDate, Remarks, ApprovalRemarks
                                                                        FROM tbl_materialrequest A
                                                                        LEFT OUTER JOIN tbl_user B ON B.UserIDPK = A.RequestBy
                                                                        LEFT OUTER JOIN tbl_project C ON C.ProjectIDPK = A.ProjectID
                                                                        LEFT OUTER JOIN tbl_location D ON D.LocationIDPK = A.LocationID
                                                                        LEFT OUTER JOIN tbl_warehouse E ON E.WarehouseIDPK = A.WarehouseID
                                                                        LEFT OUTER JOIN tbl_store F ON F.StoreIDPK = A.StoreID
                                                                        LEFT OUTER JOIN tbl_user G ON G.UserIDPK = A.ApprovedBy order by  MaterialRequestIDPK desc ");
                                                                
                                   }elseif($type=='2'){
                                        
                                        $res = mysqli_query($con, "SELECT MaterialRequestIDPK, RequestNo, RequestDate, B.UserName RequestUser, ProjectName, LocationName, WarehouseName,
                                                                StoreName, G.UserName ApprovedBy, ApprovedDate, Remarks, ApprovalRemarks
                                                                FROM tbl_materialrequest A
                                                                LEFT OUTER JOIN tbl_user B ON B.UserIDPK = A.RequestBy
                                                                LEFT OUTER JOIN tbl_project C ON C.ProjectIDPK = A.ProjectID
                                                                LEFT OUTER JOIN tbl_location D ON D.LocationIDPK = A.LocationID
                                                                LEFT OUTER JOIN tbl_warehouse E ON E.WarehouseIDPK = A.WarehouseID
                                                                LEFT OUTER JOIN tbl_store F ON F.StoreIDPK = A.StoreID
                                                                LEFT OUTER JOIN tbl_user G ON G.UserIDPK = A.ApprovedBy
                                                                WHERE IsApprove = 1 order by  MaterialRequestIDPK desc");
                                        
                                        
                                    }elseif($type=='3'){
                                        
                                        $res = mysqli_query($con, "SELECT MaterialRequestIDPK, RequestNo, RequestDate, B.UserName RequestUser, ProjectName, LocationName, WarehouseName, StoreName, 
                                                                    G.UserName ApprovedBy, ApprovedDate, Remarks, ApprovalRemarks
                                                                    FROM tbl_materialrequest A
                                                                    LEFT OUTER JOIN tbl_user B ON B.UserIDPK = A.RequestBy
                                                                    LEFT OUTER JOIN tbl_project C ON C.ProjectIDPK = A.ProjectID
                                                                    LEFT OUTER JOIN tbl_location D ON D.LocationIDPK = A.LocationID
                                                                    LEFT OUTER JOIN tbl_warehouse E ON E.WarehouseIDPK = A.WarehouseID
                                                                    LEFT OUTER JOIN tbl_store F ON F.StoreIDPK = A.StoreID
                                                                    LEFT OUTER JOIN tbl_user G ON G.UserIDPK = A.ApprovedBy
                                                                    WHERE (IsApprove = 0 || IsApprove IS NULL) && IsCancel IS NULL order by  MaterialRequestIDPK desc");
                                        
                                        
                                        
                                    }else{
                                        
                                        
                                        $res = mysqli_query($con, "SELECT MaterialRequestIDPK, RequestNo, RequestDate, B.UserName RequestUser, ProjectName, LocationName, WarehouseName, StoreName, 
                                                                    G.UserName ApprovedBy, ApprovedDate, Remarks, ApprovalRemarks
                                                                    FROM tbl_materialrequest A
                                                                    LEFT OUTER JOIN tbl_user B ON B.UserIDPK = A.RequestBy
                                                                    LEFT OUTER JOIN tbl_project C ON C.ProjectIDPK = A.ProjectID
                                                                    LEFT OUTER JOIN tbl_location D ON D.LocationIDPK = A.LocationID
                                                                    LEFT OUTER JOIN tbl_warehouse E ON E.WarehouseIDPK = A.WarehouseID
                                                                    LEFT OUTER JOIN tbl_store F ON F.StoreIDPK = A.StoreID
                                                                    LEFT OUTER JOIN tbl_user G ON G.UserIDPK = A.ApprovedBy
                                                                    WHERE IsCancel = 1 order by  MaterialRequestIDPK desc");
                                        
                                        
                                        
                                        
                                    }
                                    
                                    
                                    $x = 1;
                                    while ($row = mysqli_fetch_assoc($res)) { 
                                       
                                        ?>
                                    <tr>
                                        <td><?php echo $x ?></td>
                                        <td><a href="javascript:void(0)" data-hs-overlay="#viewRequest" onclick="viewRequest('<?php echo $row['MaterialRequestIDPK'] ?>')"><?php echo strtoupper($row['RequestNo']) ?></a></td>
                                        <td><?php echo date("d-m-Y",strtotime($row['RequestDate'])) ?></td>
                                        <td><?php echo $row['RequestUser']; ?></td>
                                        <td><?php echo $row['ProjectName']; ?></td>
                                        <td><?php echo $row['LocationName']; ?></td>
                                        <td><?php echo $row['WarehouseName']; ?></td>
                                        <td><?php echo $row['StoreName']; ?></td>
                                        <td><?php echo $row['ApprovedBy']; ?></td>
                                        <td><?php if($row['ApprovedDate']!==null) { echo date("d-m-Y",strtotime($row['ApprovedDate'])); } ?></td>
                                        <td><?php echo $row['Remarks'] ?></td>
                                        <td><?php echo $row['ApprovalRemarks'] ?></td>
                                        
                                        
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

    <div id="viewRequest" class="hs-overlay hidden ti-modal  [--overlay-backdrop:static]">
        <div class="hs-overlay-open:mt-7 ti-modal-box mt-0 ease-out" style="max-width: 85%;" >
            <div class="ti-modal-content">
                <div class="ti-modal-header">
                    <h6 class="modal-title text-[1rem] font-semibold">View Request</h6>
                    <button type="button" class="hs-dropdown-toggle !text-[1rem] !font-semibold !text-defaulttextcolor" data-hs-overlay="#viewRequest">
                        <span class="sr-only">Close</span>
                        <i class="ri-close-line"></i>
                    </button>
                </div>
                <div class="ti-modal-body px-4">
                    <div class="modal-body" id="fetchData">
                        
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
require_once("include/footer.php");
?>