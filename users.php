<?php
require_once("include/header.php");

?>
 <!-- MAIN-CONTENT -->
    <div class="content">
        <div class="main-content">
            
             <!-- Page Header -->
                <div class="block justify-between page-header md:flex">
                    <div>
                        <h3 class="!text-defaulttextcolor dark:!text-defaulttextcolor/70 dark:text-white dark:hover:text-white text-[1.125rem] font-semibold">Users</h3>
                    </div>
                    <ol class="flex items-center whitespace-nowrap min-w-0">
                        <li class="text-[0.813rem] ps-[0.5rem]">
                          <a class="flex items-center text-primary hover:text-primary dark:text-primary truncate" href="javascript:void(0);">
                            Admin
                            <i class="ti ti-chevrons-right flex-shrink-0 text-[#8c9097] dark:text-white/50 px-[0.5rem] overflow-visible rtl:rotate-180"></i>
                          </a>
                        </li>
                        <li class="text-[0.813rem] text-defaulttextcolor font-semibold hover:text-primary dark:text-[#8c9097] dark:text-white/50 " aria-current="page">
                            Users
                        </li>
                    </ol>
                </div>
                <!-- Page Header Close -->
                
                <div class="grid grid-cols-12 gap-6">
                    <div class="xl:col-span-12 col-span-12">
                        <form class="box InsertData" autocomplete="off">
                                <div class="box-header justify-between">
                                    <div class="box-title">
                                        Add Users
                                    </div>
                                    <div class="prism-toggle">
                                        <button type="submit" class="ti-btn ti-btn-primary-full">Save</button>
                                    </div>
                                </div>
                                <div class="box-body">
                                    <div class="grid grid-cols-12 sm:gap-x-6 sm:gap-y-4">
                                        
                                         
                                            <div class="md:col-span-3 col-span-12 mb-2">
                                                <label for="UserName" class="form-label">User Name</label>
                                                <input type="text" id="UserName" autocomplete="off" name="UserName" class="form-control" placeholder="User Name" />
                                                <span id=" checkDuplicate" style="color:red"></span>
                                            </div>

                                            <div class="md:col-span-3 col-span-12 mb-2">
                                                <label for="Password" class="form-label">Password</label>
                                                <input type="password" id="Password" autocomplete="off" name="Password" class="form-control" placeholder="Password" />
                                            </div>

                                         
                                            <div class="md:col-span-2 col-span-12 mb-2 mt-4">
                                                <div class="flex px-3">
                                                    <input class="form-check-input mx-2" type="checkbox" value="1" id="IsAdmin" name="IsAdmin">
                                                    <label class="font-semibold hover:cursor-pointer" for="IsAdmin">
                                                        Admin
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="md:col-span-2 col-span-12 mb-2 mt-4">
                                                <div class="flex px-3">
                                                    <input class="form-check-input mx-2" type="checkbox" value="1" id="IsOrg" name="IsOrg">
                                                    <label class="font-semibold hover:cursor-pointer" for="IsOrg">
                                                        Requestor
                                                    </label>
                                                    </div>
                                            </div>
                                            
                                            <div class="md:col-span-2 col-span-12 mb-2 mt-4">
                                                <div class="flex px-3">
                                                    <input class="form-check-input mx-2" type="checkbox" value="1" id="IsMaterial" name="IsMaterial">
                                                    <label class="font-semibold hover:cursor-pointer" for="IsMaterial">
                                                        Supervisor
                                                    </label>
                                                    </div>
                                            </div>


                                        <input type="hidden" id="addUser" name="addUser" value="">
                                       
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
                                    User List
                                </div>
                                <!--<div class="prism-toggle">-->
                                <!--    <a href="export/export-users.php" target="_blank" class="ti-btn ti-btn-warning-full">Export Excel</a>-->
                                <!--</div>-->
                            </div>
                            <div class="box-body">
                                <div class="card-body table-responsive scrollbar">
                                    <table id="example1" class="ti-custom-table ti-striped-table ti-custom-table-hover tabulator">
                                <thead>
                                    <tr>
                                        <th>Sno</th>
                                        <th>User Code</th>
                                        <th>User Name</th>
                                       
                                        <th>Edit</th>
                                        <th>Status</th>

                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $res = mysqli_query($con, "SELECT * FROM tbl_user");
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
                                            <td><?php echo $row['UserCode'] ?></td>
                                            <td><?php echo $row['UserName'] ?></td>
                                            <td><a href="#" onclick="EditUser('<?php echo $row['UserIDPK'] ?>')" 
                                            data-hs-overlay="#staticBackdrop"><i class='bx bx-edit'></i> Edit</a></td>

                                            <td>
                                                <div class="flex items-center">
                                                    <input type="checkbox"  onclick="deleteMaster('tbl_user','UserIDPK','<?php echo $row['UserIDPK'] ?>','<?php echo $row['UserName'] ?>','IsActive')" class="ti-switch" <?php echo $status ?> >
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
          <form class="UpdateData hs-overlay-open:mt-7 ti-modal-box mt-0 ease-out lg:!max-w-4xl lg:w-full m-3 lg:!mx-auto">
              <div class="ti-modal-content">
              <div class="ti-modal-header">
                  <h6 class="modal-title text-[1rem] font-semibold">Edit User</h6>
                      <button type="button" class="hs-dropdown-toggle !text-[1rem] !font-semibold !text-defaulttextcolor" data-hs-overlay="#staticBackdrop">
                      <span class="sr-only">Close</span>
                      <i class="ri-close-line"></i>
                      </button>
              </div>
            <div class="ti-modal-body px-4">
                <div class="modal-body">
                    <div class="box-body">
                        <div class="grid grid-cols-12 sm:gap-x-6 sm:gap-y-4">
                            
                            
                            <div class="md:col-span-3 col-span-12 mb-2">
                                <label for="uUserName" class="form-label">User Name</label>
                                <input type="text" id="uUserName" autocomplete="off" name="UserName" class="form-control" placeholder="User Name" />
                                <span id=" checkDuplicate" style="color:red"></span>
                            </div>
        
                            <div class="md:col-span-3 col-span-12 mb-2">
                                <label for="uPassword" class="form-label">Password</label>
                                <input type="password" id="uPassword" autocomplete="off" name="Password" class="form-control" placeholder="Password" />
                            </div>
        
                           
        
                            <div class="md:col-span-2 col-span-12 mb-2 mt-4">
                                <div class="flex px-3">
                                    <input class="form-check-input mx-2" type="checkbox" value="1" id="uIsAdmin" name="IsAdmin">
                                    <label class="font-semibold hover:cursor-pointer" for="uIsAdmin">
                                        Admin
                                    </label>
                                </div>
                            </div>
        
                            <div class="md:col-span-2 col-span-12 mb-2 mt-4">
                                <div class="flex px-3">
                                    <input class="form-check-input mx-2" type="checkbox" value="1" id="uIsStock" name="IsStock">
                                    <label class="font-semibold hover:cursor-pointer" for="uIsStock">
                                        Requestor
                                    </label>
                                    </div>
                            </div>
        
        
                            <div class="md:col-span-2 col-span-12 mb-2 mt-4">
                                <div class="flex px-3">
                                    <input class="form-check-input mx-2" type="checkbox" value="1" id="uIsMaterial" name="IsMaterial">
                                    <label class="font-semibold hover:cursor-pointer" for="uIsMaterial">
                                        Supervisor
                                    </label>
                                    </div>
                            </div>
        
                       
        
                        <input type="hidden" id="updateUser" name="updateUser" value="">
                        </div>
                    </div>
                </div>
            </div>
              
              <div class="ti-modal-footer">
                  <button type="button"class="hs-dropdown-toggle ti-btn  ti-btn-secondary-full align-middle" data-hs-overlay="#staticBackdrop">Close</button>
                  
                  <button type="submit" class="ti-btn bg-primary text-white !font-medium">Update</button>
              </div>
              </div>
          </form>
      </div>

<?php
require_once("include/footer.php");
?>