<?php
require_once("include/header.php");
?>
 <!-- MAIN-CONTENT -->
    <div class="content">
        <div class="main-content">
            
             <!-- Page Header -->
                <div class="block justify-between page-header md:flex">
                    <div>
                        <h3 class="!text-defaulttextcolor dark:!text-defaulttextcolor/70 dark:text-white dark:hover:text-white text-[1.125rem] font-semibold">Material List</h3>
                    </div>
                    <ol class="flex items-center whitespace-nowrap min-w-0">
                        <li class="text-[0.813rem] ps-[0.5rem]">
                          <a class="flex items-center text-primary hover:text-primary dark:text-primary truncate" href="javascript:void(0);">
                            Material
                            <i class="ti ti-chevrons-right flex-shrink-0 text-[#8c9097] dark:text-white/50 px-[0.5rem] overflow-visible rtl:rotate-180"></i>
                          </a>
                        </li>
                        <li class="text-[0.813rem] text-defaulttextcolor font-semibold hover:text-primary dark:text-[#8c9097] dark:text-white/50 " aria-current="page">
                            Material List
                        </li>
                    </ol>
                </div>
                <!-- Page Header Close -->
                
                <div class="grid grid-cols-12 gap-6">
                    <div class="xl:col-span-12 col-span-12">
                        <div class="box">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Material List
                                    </div>
                                    <div class="prism-toggle">
                                        <!--<a href="export/export-customer.php" target="_blank" class="ti-btn ti-btn-warning-full">Export Excel</a> &nbsp; &nbsp;-->
                                        <a href="material.php" class="ti-btn ti-btn-primary-full">Add material</a>
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="card-body table-responsive scrollbar">
                                    <table id="example1" class="ti-custom-table ti-striped-table ti-custom-table-hover tabulator">
                                <thead>
                                    <tr>
                                        <th>Sno</th>
                                        <th>code</th>
                                        <th>name</th>
                                        <th>Group</th>
                                        <th>Sub Group</th>
                                        <th>UOM</th>
                                        <th>Make</th>
                                        <th>Stock</th>
                                        <th>Edit</th>

                                    </tr>
                                </thead>

                                <tbody>
                            <?php
                                    $res = mysqli_query($con, "SELECT tm.MaterialCode, tm.MaterialName, tm.MaterialTypeID, tm.MaterialIDPK, 
                                    SUM(tc.Qty) CurrentStock, tbm.MakeName, tg.GroupName, tsg.SubGroupName, tu.UOMName  FROM tbl_material tm 
                                    LEFT OUTER JOIN tbl_currentstockdetail tc ON tm.MaterialIDPK = tc.MaterialID
                                    LEFT OUTER JOIN tbl_make tbm ON tm.MakeID = tbm.MakeIDPK 
                                    LEFT OUTER JOIN tbl_group tg ON tm.GroupID = tg.GroupIDPK 
                                    LEFT OUTER JOIN tbl_subgroup tsg ON tm.SubGroupID = tsg.SubGroupIDPK 
                                    LEFT OUTER JOIN tbl_uom tu ON tm.UOMID = tu.UOMIDPK 
                                    
                                    group by tm.MaterialIDPK  ");
                                    $x = 1;
                                    while ($row = mysqli_fetch_assoc($res)) { 
                                        ?>
                                    <tr>
                                        <td><?php echo $x ?></td>
                                        <td><?php echo strtoupper($row['MaterialCode']) ?></td>
                                        <td><?php echo strtoupper($row['MaterialName']) ?></td>
                                        <td><?php echo strtoupper($row['GroupName']) ?></td>
                                        <td><?php echo strtoupper($row['SubGroupName']) ?></td>
                                        <td><?php echo strtoupper($row['UOMName']) ?></td>
                                        <td><?php echo strtoupper($row['MakeName']) ?></td>
                                        <td><?php echo $row['CurrentStock'] ?></td>
                                        <td><a href="edit-material.php?matId=<?php echo base64_encode($row['MaterialIDPK']) ?>" ><i class='bx bx-edit'></i> Edit</a></td>
                                        
                                        
                                        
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