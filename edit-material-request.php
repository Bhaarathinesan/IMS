<?php
require_once("include/header.php");

$materialId = safe($con,base64_decode($_GET['matId']));

$res = mysqli_query($con,"select * from tbl_materialrequest where MaterialRequestIDPK = '$materialId' ");
if(mysqli_num_rows($res)>0){
    $row = mysqli_fetch_assoc($res);
    $ReqNo = $row['RequestNo'];
    $ReqDate = $row['RequestDate'];
    $ReqBy = $row['RequestBy'];
    $ProjectID = $row['ProjectID'];
    $LocationID = $row['LocationID'];
    $WarehouseID = $row['WarehouseID'];
    $StoreID = $row['StoreID'];
    $Remarks = $row['Remarks'];

}else{
    ?>
   <script>
       history.back();
   </script>
   <?php
}

?>

<div class="content">
    <div class=" main-content">
        
        <!-- Page Header -->
        <div class="block justify-between page-header md:flex">
            
        </div>
        <!-- Page Header Close -->
        
        <form method="post" autocomplete="off" class="box UpdateData">
            
            <div class="box-header justify-between">
                <div class="box-title">
                   Edit Material Request
                </div>
                <div class="prism-toggle">
                    <input type="hidden" name="editMaterialRequest" id="editMaterialRequest" value="<?php echo $materialId ?>">
                    <a href="javascript:void(0)" data-hs-overlay="#staticBackdrop" class="ti-btn ti-btn-warning-full">Cancel Request</a>
                    <a href="material-request-list.php" class="ti-btn ti-btn-danger-full">Back</a>
                    <button type="submit" class="ti-btn ti-btn-primary-full">Update</button>
                </div>
            </div>
            
            <div class="box-body">
                <div class="grid grid-cols-12 sm:gap-x-6 sm:gap-y-4">
                        <div class="md:col-span-4 col-span-12 mb-2">
                            <label for="refno">Request No</label>
                            <input type="text" class="form-control" value="<?php echo $ReqNo ?>" readonly placeholder="000001">
                        </div>
                        <div class="md:col-span-4 col-span-12 mb-2">
                            <label for="refno">Request Date</label>
                            <input type="text" class="form-control" value="<?php echo date("d-m-Y",strtotime($ReqDate)) ?>" readonly >
                        </div>
                        <div class="md:col-span-4 col-span-12 mb-2">
                            <label for="refno">Request By</label>
                            <input type="text" class="form-control" value="<?php echo singleData($con, 'tbl_user', 'UserName', 'UserIDPK', $ReqBy, 'Active'); ?>" readonly >
                        </div>
                        <div class="md:col-span-4 col-span-12 mb-2">
                            <label for="">Project</label>
                            <input type="text" class="form-control" value="<?php echo singleData($con, 'tbl_project', 'ProjectName', 'ProjectIDPK', $ProjectID, 'Active'); ?>" readonly >
                        </div>
                        <div class="md:col-span-4 col-span-12 mb-2">
                            <label for="refno">Location</label>
                            <input type="text" class="form-control" value="<?php echo singleData($con, 'tbl_location', 'LocationName', 'LocationIDPK', $LocationID, 'Active'); ?>" readonly >
                        </div>
                       
                        <div class="md:col-span-4 col-span-12 mb-2">
                            <label for="">Store</label>
                            <input type="text" class="form-control" value="<?php echo singleData($con, 'tbl_store', 'StoreName', 'StoreIDPK', $StoreID, 'Active'); ?>" readonly >
                            <input type="hidden" class="form-control" value="<?php echo $StoreID ?>" name="store" >
                        </div>
                        
                        <div class="md:col-span-4 col-span-12 mb-2">
                            <label for="">Warehouse</label>
                            <input type="text" class="form-control" value="<?php echo singleData($con, 'tbl_warehouse', 'WarehouseName', 'WarehouseIDPK', $WarehouseID, 'Active'); ?>" readonly >
                            <input type="hidden" class="form-control" value="<?php echo $WarehouseID ?>" name="warehouse" >
                        </div>
                        
                        
                        <div class="md:col-span-8 col-span-12 mb-2">
                            <label for="">Remarks</label>
                            <textarea class="form-control" value="" id="remarks" placeholder="Remarks" name="remarks" ><?php echo $Remarks ?></textarea>
                        </div>
                        
                        
                     
                        <div class="md:col-span-12 col-span-12 mb-2">
                             <div class="box-title">Material Request Details</div><br>
                           <div class="table-responsive">
                                <table class="table whitespace-nowrap table-bordered table-bordered-warning min-w-full">
                                    <thead class="table-dark" style="vertical-align: middle;">
                                        <tr class="">
                                            <th style="width:200px">Material</th>
                                            <th style="width:100px">Available Qty</th>
                                            <th style="width:100px">Qty</th>
                                            <th style="width:100px">Approval Qty</th>
                                        </tr>
                                    </thead>
                                    <tbody class="appenddata">
                                       
                                        <?php
                                        $x=1;
                                        $sql = mysqli_query($con,"SELECT MaterialRequestDetIDPK, MaterialID, AvailableQty, RequiredQty FROM tbl_materialrequestdetail where MaterialRequestID = '$materialId'  ");
                                        while($list = mysqli_fetch_assoc($sql)){ ?>
                                        <tr>
                                            <input type="hidden" name="checkval[]" value="<?php echo $list['MaterialRequestDetIDPK'] ?>" />
                                            <input type="hidden" name="material[]" value="<?php echo $list['MaterialID'] ?>" />
                                            <td><input type="text" class="form-control" id="group_<?php echo $x ?>" readonly placeholder="" value="<?php echo singleData($con, 'tbl_material', 'MaterialName', 'MaterialIDPK', $list['MaterialID'],'Active') ?>" /></td>
                                            <td><input type="text" class="form-control" id="stock_<?php echo $x ?>" name="stock[]" readonly placeholder="" value="<?php echo $list['AvailableQty'] ?>" /></td>
                                            <td><input type="number" class="form-control" id="qty_<?php echo $x ?>" placeholder="0.00" readonly value="<?php echo $list['RequiredQty'] ?>"  /></td>
                                            <td><input type="number" class="form-control" id="approve_<?php echo $x ?>" name="qty[]" onkeyup="checkStock(<?php echo $x ?>)" placeholder="0.00"  value="<?php echo $list['RequiredQty'] ?>" required /></td>
                                        </tr>                          
                                        <?php $x++; } ?>
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    
</div>

<div id="staticBackdrop" class="hs-overlay hidden ti-modal  [--overlay-backdrop:static]">
  <div class="hs-overlay-open:mt-7 ti-modal-box mt-0 ease-out">
      <div class="ti-modal-content">
      <div class="ti-modal-header">
          <h6 class="modal-title text-[1rem] font-semibold">Cancel Request confirmation</h6>
              <button type="button" class="hs-dropdown-toggle !text-[1rem] !font-semibold !text-defaulttextcolor" data-hs-overlay="#staticBackdrop">
              <span class="sr-only">Close</span>
              <i class="ri-close-line"></i>
              </button>
      </div>
    <div class="ti-modal-body px-4">
        <div class="modal-body">
            <div class="mb-3">
                <h6>Do you want to cancel this request?</h6>
            </div>
        </div>
    </div>
      
      <div class="ti-modal-footer">
          <button type="button" onclick="cancelRequest('<?php echo $materialId ?>')" class="ti-btn bg-primary text-white !font-medium">Yes</button>
          <button type="button"
          class="hs-dropdown-toggle ti-btn  ti-btn-secondary-full align-middle"
          data-hs-overlay="#staticBackdrop
          ">
          No
          </button>
          
          
      </div>
      </div>
  </div>
</div>

<script>    
   
    function checkStock(a){
        
        var stock = $("#approve_"+a).val();
        var qty = $("#qty_"+a).val();
         
        if(parseInt(stock)>parseInt(qty)){
            $("#approve_"+a).val("");
        }
        
    }
    
    function cancelRequest(a){
        $.ajax({
          type: "POST",
          dataType: "text",
          url: "action/update.php",
          data: {id: a,cancel_request : "1",},
          success: function (data) {
            window.location.href="material-request-list.php";
          }    
            
        });
    }

   

</script>

<?php
require_once("include/footer.php");
?>