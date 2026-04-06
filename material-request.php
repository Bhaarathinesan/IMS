<?php
require_once("include/header.php");

$res = mysqli_query($con,"select RequestNo from tbl_materialrequest order by MaterialRequestIDPK desc limit 1 ");
if(mysqli_num_rows($res)>0){
    $row = mysqli_fetch_assoc($res);
    $RefNo = str_pad($row['RequestNo']+1, 6, '0', STR_PAD_LEFT);

}else{
    $RefNo = '000001';
}


?>

<div class="content">
    <div class=" main-content">
        
        <!-- Page Header -->
        <div class="block justify-between page-header md:flex">
            
        </div>
        <!-- Page Header Close -->
        
        <form method="post" autocomplete="off" class="box InsertData">
            
            <div class="box-header justify-between">
                <div class="box-title">
                   Add Material Request
                </div>
                <div class="prism-toggle">
                    <input type="hidden" name="addMaterialRequest" id="addMaterialRequest" value="">
                    <a href="material-request-list.php" class="ti-btn ti-btn-danger-full">Back</a>
                    <button type="submit" class="ti-btn ti-btn-primary-full">Submit</button>
                </div>
            </div>
            
            <div class="box-body">
                <div class="grid grid-cols-12 sm:gap-x-6 sm:gap-y-4">
                        <div class="md:col-span-4 col-span-12 mb-2">
                            <label for="refno">Request No</label>
                            <input type="text" class="form-control" value="<?php echo $RefNo ?>" readonly placeholder="000001">
                        </div>
                        <div class="md:col-span-4 col-span-12 mb-2">
                            <label for="refno">Request Date</label>
                            <input type="text" class="form-control" value="<?php echo date("d-m-Y") ?>" readonly placeholder="000001">
                        </div>
                        <div class="md:col-span-4 col-span-12 mb-2">
                            <label for="refno">Request By</label>
                            <input type="text" class="form-control" value="<?php echo singleData($con, 'tbl_user', 'UserName', 'UserIDPK', $_SESSION['USER_INV_ID'], 'Active'); ?>" readonly >
                        </div>
                        <div class="md:col-span-4 col-span-12 mb-2">
                            <label for="">Project</label>
                            <select class="js-example-basic-single form-control" required data-allow-clear="true" onchange="getProlocation(this)" id="" name="project">
                                <option value="0">--Select--</option>
                                <?php echo location($con, 'tbl_project', 'ProjectName', 'LocationID', 'ProjectIDPK', 'Active') ?>
                            </select>
                        </div>
                        <div class="md:col-span-4 col-span-12 mb-2">
                            <label for="refno">Location</label>
                            <input type="text" class="form-control" value="" id="location" placeholder="Location" readonly >
                        </div>
                       
                        <div class="md:col-span-4 col-span-12 mb-2">
                            <label for="">Store</label>
                            <select class="js-example-basic-single form-control" required data-allow-clear="true" onchange="getWarehouse(this)" id="store" name="store">
                                <option value="0">--Select--</option>
                                <?php echo store($con, 'tbl_store', 'StoreName', 'WarehouseID','StoreIDPK', 'Active') ?>
                            </select>
                        </div>
                        
                        <div class="md:col-span-4 col-span-12 mb-2">
                            <label for="">Warehouse</label>
                            <input type="text" class="form-control" value="" id="warehouse" placeholder="Warehouse" readonly >
                        </div>
                        
                        
                        <div class="md:col-span-8 col-span-12 mb-2">
                            <label for="">Remarks</label>
                            <textarea class="form-control" value="" id="remarks" placeholder="Remarks" name="remarks" ></textarea>
                        </div>
                        
                        
                     
                        <div class="md:col-span-12 col-span-12 mb-2">
                             <div class="box-title">Material Request Details</div><br>
                           <div class="table-responsive">
                                <table class="table whitespace-nowrap table-bordered table-bordered-warning min-w-full">
                                    <thead class="table-dark" style="vertical-align: middle;">
                                        <tr class="">
                                            <th style="width:200px">Material</th>
                                            <th style="width:200px">Group</th>
                                            <th style="width:100px">Sub Group</th>
                                            <th style="width:100px">Make</th>
                                            <th style="width:100px">Model</th>
                                            <th style="width:100px">Available Qty</th>
                                            <th style="width:100px">Qty</th>
                                            <th style="width:100px"><button class="ti-btn ti-btn-warning-full" type="button" id="addRow">+</button></th>
                                        </tr>
                                    </thead>
                                    <tbody class="appenddata">
                                       
                                        <tr>
                                            <td>
                                                <select class="js-example-basic-single form-control" required data-allow-clear="true" id="material_1" onchange="materialData(1)" name="material[]">
                                                    <option value="0">--Select--</option>
                                                    <?php echo selectData($con, 'tbl_material', 'MaterialName', 'MaterialIDPK', 'Active') ?>
                                                </select>
                                            </td>
                                           
                                            <td><input type="text" class="form-control" id="group_1" readonly placeholder="" value="" /></td>
                                            <td><input type="text" class="form-control" id="subgroup_1" readonly placeholder="" value="" /></td>
                                            <td><input type="text" class="form-control" id="make_1" readonly placeholder="" value="" /></td>
                                            <td><input type="text" class="form-control" id="model_1" readonly placeholder="" value="" /></td>
                                            <td><input type="text" class="form-control" id="stock_1" name="stock[]" readonly placeholder="" value="" /></td>
                                            <td><input type="number" class="form-control" name="qty[]" onkeyup="checkStock(1)" id="qty_1" placeholder="0.00" value="" required  /></td>
                                            
                                            <td class=""><button class="ti-btn ti-btn-danger-full ti-btn-wave remove" type="button" >-</button></td>
                                            
                                        </tr>                          
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
            </div>
        </form>
    </div>
    
</div>

<script>    
    var count = 1 ; 
    $(document).on('click', '#addRow', function(){
            
            count= count+1;

            var html_code = "";

            html_code+='<tr><td><select class="select3 form-control" required data-allow-clear="true" id="material_'+count+'" onchange="materialData('+count+')" name="material[]">';
            
            html_code+='<option value="0">--Select--</option><?php echo selectData($con, 'tbl_material', 'MaterialName', 'MaterialIDPK', 'Active') ?></select></td>';
            
            html_code+='<td><input type="text" class="form-control" id="group_'+count+'" readonly placeholder="" value="" /></td>';
            
            html_code+='<td><input type="text" class="form-control" id="subgroup_'+count+'" readonly placeholder="" value="" /></td>';
            
            html_code+='<td><input type="text" class="form-control" id="make_'+count+'" readonly placeholder="" value="" /></td>';
            
            html_code+='<td><input type="text" class="form-control" id="model_'+count+'" readonly placeholder="" value="" /></td>';
            
            html_code+='<td><input type="text" class="form-control" id="stock_'+count+'" name="stock[]" readonly placeholder="" value="" /></td>';
            
            html_code+='<td><input type="number" class="form-control" name="qty[]" onkeyup="checkStock('+count+')" id="qty_'+count+'" placeholder="0.00" value=""  /></td>';
            
            html_code+='<td class=""><button class="ti-btn ti-btn-danger-full ti-btn-wave remove" type="button" >-</button></td> </tr>';
            

            $('.appenddata').append(html_code);
            
            $('.select3').select2();
            
    });

    $(document).on('click','.remove',function(){
        Swal.fire({
            title: "Are you sure?",
            text: "Want to Delete ",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "Cancel",
        }).then((result) => {
            if (result.isConfirmed) {                
                // Swal.fire("Row Removed!", {
                //     icon: "success",
                // });
                $(this).closest("tr").remove();
            } else {
                // Swal.fire("Row Cancelled");
            }
            
        });
    });

    function materialData(a){
    
        var id = $("#material_"+a).val();
        var store = $("#store").val();
      
        if(store!=='0'){
    
            $.ajax({
            type: "POST",
            dataType: "json",
            url: "action/select.php",
            data: {
                id: id,
                store: store,
                get_material_new_data : "1",
            },
            success: function (data) {
              
            //   console.log(data.data);
        
                $("#group_"+a).val(data.group);      
                $("#subgroup_"+a).val(data.subgroup);      
                $("#make_"+a).val(data.make);      
                $("#model_"+a).val(data.model);      
                $("#stock_"+a).val(data.stock);      
                $("#qty_"+a).val("");      
        
            },
            error: function () {
                Swal.fire(
                "Error!",
                "Please try again.",
                "error"
                );
            },
            });
          
        }else{
          
          Swal.fire(
              "Oops!",
              "Please select stores first",
              "warning"
              );
          
      }
    
    }
    
    function getProlocation(a){
        
        var loc = $('option:selected', a).attr("data-location");        
        $("#location").val(loc);
    }
   
    function getWarehouse(a){
        
        var wh = $('option:selected', a).attr("data-warehouse");        
        $("#warehouse").val(wh);
    }
    
    function checkStock(a){
        
        var stock = $("#stock_"+a).val();
        var qty = $("#qty_"+a).val();
         
        if(parseInt(stock)<parseInt(qty)){
            $("#qty_"+a).val("");
        }
        
    }

   

</script>

<?php
require_once("include/footer.php");
?>