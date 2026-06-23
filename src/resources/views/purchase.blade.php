
@extends('dashboard')

@section('content')



<style>
/* my style code */


#configTable tbody tr {
    cursor: pointer;
}

#configTable tbody tr:hover {
    background: #f1f1f1;
}

/* Horizontal submenu */
.config-menu {
    list-style: none;
    padding: 0;
    margin: 15px 0;
    display: flex;
    gap: 2px;
}

.config-menu li a {
    text-decoration: none;
    color: #333;
    font-weight: 500;
    font-size: 11px;
    padding: 5px 12px;
    border-radius: 4px;
    transition: background 0.2s;
}

.config-menu li a:hover,
.config-menu li a.active {
    background: #e8f0fe;
    color: #000;
}

/* Right drawer */
.right-drawer {
    position: fixed;
    top: 0;
    right: -350px;              /* hidden অবস্থায় */
    left: auto;                 /* left cancel */
    width: 350px;
    height: 100vh;

    background: #f8f9fa;
    border-left: 1px solid #ddd;
    box-shadow: -3px 0 10px rgba(0,0,0,0.1);

    padding: 15px;
    overflow-y: auto;

    transition: right 0.3s ease;
    z-index: 2000;
}
.right-drawer.open {
    right: 0;
}

.drawer-overlay {
    display: none;
    position: fixed;
    top: 60px;
    left: 0;
    width: 100%;
    height: calc(100% - 60px);
    background: rgba(0,0,0,0.3);
    z-index: 1040;
}

#drawerClose {
    color: #888;
    transition: 0.2s;
}

#drawerClose:hover {
    color: red;
}
</style>



<span id="successAlert" style="color:green;"></span>
<!-- Page content layout -->
<div class="d-flex" style="gap: 20px;">
    <!-- Left Content -->
    <div class="flex-grow-1">
        <button class="btn btn-primary mb-3" id="openDrawer">+ Add</button>

        <!-- my code -->
      <table class="table table-bordered" id="configTable">
        <thead>
         <tr>
            <th>Supplier Name</th>
            <th>Sort order</th>
         </tr>
        </thead>

        <tbody>

            @foreach($results as $purchase)
            <tr class="tableRow"
                data-id="{{ $purchase->id }}"
                data-supplier_id="{{ $purchase->supplier_id }}"
                data-purchase_date="{{ $purchase->purchase_date }}"
                data-paid_amount="{{ $purchase->paid_amount }}"
            >
                <td>{{ $purchase->id }}</td>
                <td>{{ $purchase->supplier->supplier_name ?? '' }}</td>
                <td>{{ $purchase->purchase_no }}</td>
                <td>{{ $purchase->purchase_date }}</td>
                <td>{{ $purchase->paid_amount }}</td>
            </tr>
            @endforeach
          
            </tbody>


      </table>
        <!--  -->

 
      
    </div>     
    
    <!-- Right Drawer  old from -->
     <div class="right-drawer" id="drawer">
        <!-- aita sob jaigai din start -->
        <div class="d-flex justify-content-between align-items-center mb-3">
         <h5 id="formTitle" class="mb-0">Add new Purchase </h5>
          <span id="drawerClose" style="cursor:pointer; font-size:20px;">✖</span>
        </div>
         <!-- aita sob jaigai din end -->
        <form action="#" method="post" id="registerForm" autocomplete="off">
            @csrf
            <input type="hidden" id="hiddenId" value="" name="hiddenId">
               <!-- Supplier -->
           <div class="mb-3">
                <div class="outlined-group">  
                   <select name="supplier_id" id="supplier_id" class="form-control outlined-input supplier_id">
                     <option value="">Select Supplier</option>
                     @foreach($suppliers as $supplier)
                     <option value="{{ $supplier->id}}">{{ $supplier->supplier_name }}</option>
                     @endforeach
                   </select>
                </div>
           </div>

           <!-- ================= PRODUCT START ================= -->
<div class="mb-3">
    <h6>Products</h6>

    <div id="productWrapper">

        <div class="product-row border p-2 mb-2">

            <select name="products[0][product_id]" class="form-control mb-1">
                <option value="">Select Product</option>
                @foreach(\App\Models\Product::all() as $p)
                    <option value="{{ $p->id }}">{{ $p->product_name }}</option>
                @endforeach
            </select>

            <input type="number" name="products[0][quantity]" class="form-control mb-1" placeholder="Quantity">

            <input type="number" name="products[0][purchase_price]" class="form-control mb-1" placeholder="Price">

            <input type="text" name="products[0][batch_no]" class="form-control mb-1" placeholder="Batch No">

            <input type="date" name="products[0][expiry_date]" class="form-control mb-1">

        </div>

    </div>

    <button type="button" class="btn btn-secondary btn-sm" onclick="addRow()">
        + Add More Product
    </button>
</div>
<!-- ================= PRODUCT END ================= -->

            <!-- Purchase Date -->
            <div class="mb-3">
                <div class="outlined-group">
                    <input type="date" name="purchase_date" class="form-control outlined-input purchase_date" id="purchase_date">
                    <label for="purchase_date" class="outlined-label">Purchase Date*</label>
                </div>
            </div>

            <!-- Paid Amount -->
            <div class="mb-3">
                <div class="outlined-group">
                    <input type="number" step="0.01" name="paid_amount" class="form-control outlined-input paid_amount" id="paid_amount">
                    <label class="outlined-label">Paid Amount</label>
                </div>
            </div>

             <!-- Hidden Calculated Fields -->
            <input type="hidden" name="total_amount" id="total_amount">
            <input type="hidden" name="due_amount" id="due_amount">

             <!-- Purchase No (AUTO SHOW ONLY) -->
            <div class="mb-3">
                <div class="outlined-group">
                    <input type="text" name="purchase_no" class="form-control outlined-input purchase_no" id="purchase_no" readonly>
                    <label class="outlined-label">Purchase No</label>
                </div>
            </div>

            <div class="mb-3">
                 <div class="outlined-group">  
                    <input type="text" name="sort_order" class="form-control outlined-input sort_order" id="sort_order" placeholder="">
                    <label for="sort_order" class="outlined-label">Sort order no</label>
                </div>
            </div>

            <button type="button" class="btn btn-success w-100" onclick="register()">Save</button>
       <div id="updateSection" style="display:none;">

    <button type="button" class="btn btn-warning w-100 mt-2" onclick="update()">Update</button>

   <button type="button" class="btn btn-danger w-100 mt-2" onclick="showDeleteConfirm()">Delete</button>
   

    <!-- Delete start Confirm Section -->
<div id="deleteConfirmSection" style="display:none;">
   
    <div class="alert alert-danger mt-1 text-center small">
        Are you sure you want to delete this floor?
    </div>

    <button type="button" class="btn btn-secondary w-100 mt-1" onclick="cancelDelete()">Cancel</button>

    <button type="button" class="btn btn-danger w-100 mt-1" onclick="confirmDelete()">Confirm Delete</button>

</div>
     <!-- Delete end Confirm Section -->


    

</div>

        </form>
     </div> 
    <!--  old form end-->

    <!-- Overlay -->
    <div class="drawer-overlay" id="drawerOverlay"></div>
</div>

<!-- Scripts -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>

let index = 1;
function addRow() {

    let html = `
    <div class="product-row border p-2 mb-2">

        <select name="products[${index}][product_id]" class="form-control mb-1">
            <option value="">Select Product</option>
            @foreach(\App\Models\Product::all() as $p)
                <option value="{{ $p->id }}">{{ $p->product_name }}</option>
            @endforeach
        </select>

        <input type="number" name="products[${index}][quantity]" class="form-control mb-1" placeholder="Quantity">

        <input type="number" name="products[${index}][purchase_price]" class="form-control mb-1" placeholder="Price">

        <input type="text" name="products[${index}][batch_no]" class="form-control mb-1" placeholder="Batch No">

        <input type="date" name="products[${index}][expiry_date]" class="form-control mb-1">

    </div>`;

    $('#productWrapper').append(html);
    index++;
}
// ami add koreci uprer ta
let selectedId = null;

function loadPurchase(id) {

    $.get('/purchases/' + id, function (res) {

        $('#productWrapper').html('');
        index = 0;

        res.details.forEach(function (item) {

            let html = `
            <div class="product-row border p-2 mb-2">

                <select name="products[${index}][product_id]" class="form-control">
                    @foreach(\App\Models\Product::all() as $p)
                        <option value="{{ $p->id }}" ${item.product_id == {{ $p->id }} ? 'selected' : ''}>
                            {{ $p->product_name }}
                        </option>
                    @endforeach
                </select>

                <input type="number" name="products[${index}][quantity]" value="${item.quantity}">
                <input type="number" name="products[${index}][purchase_price]" value="${item.purchase_price}">
                <input type="text" name="products[${index}][batch_no]" value="${item.batch_no ?? ''}">
                <input type="date" name="products[${index}][expiry_date]" value="${item.expiry_date ?? ''}">

            </div>`;

            $('#productWrapper').append(html);
            index++;
        });
    });
}

$(document).ready(function(){

    // Open Drawer
    $('#openDrawer').click(function(e){
        e.stopPropagation();
        resetForm();
        $('#drawer').addClass('open');
        $('#drawerOverlay').show();
    });

    // Click row
   $(document).on('click', '.tableRow', function () {

    selectedId = $(this).data('id');

    $('#formTitle').text("Update Purchase");
    $('#hiddenId').val(selectedId);

    $('#supplier_id').val($(this).data('supplier_id'));
    $('#purchase_date').val($(this).data('purchase_date'));
    $('#paid_amount').val($(this).data('paid_amount'));

    $('#updateSection').show();
    $('button[onclick="register()"]').hide();

    loadPurchase(selectedId);

    $('#drawer').addClass('open');
    $('#drawerOverlay').show();
});

    // Close drawer
    $('#drawerOverlay').click(function(){
        closeDrawer();
    });

    $('#drawer').click(function(e){
        e.stopPropagation();
    });

    // Close drawer on clicking close icon
    $('#drawerClose').click(function(){
    closeDrawer();
    });
    

});


// delete confirm start

// Show confirm section
function showDeleteConfirm(){
    $('#deleteConfirmSection').slideDown();
}

// Show Confirm Section
function confirmDelete(){
    $('#deleteConfirmSection').slideDown();  // Show Confirm UI
}

// Cancel Delete
function cancelDelete(){
    $('#deleteConfirmSection').slideUp();    // Hide Confirm UI
}

// delete confirm end



function resetForm(){
    selectedId = null;

    $('.supplier_name').val('');
    $('.phone').val('');
    $('.sort_order').val('');

    resetError();  // 🔥 Important

    $('#updateSection').hide();
    $('#deleteConfirmSection').hide(); 
    $('button[onclick="register()"]').show();
}

// CLOSE
function closeDrawer(){
    $('#drawer').removeClass('open');
    $('#drawerOverlay').hide();
    resetForm();
}




</script>

@endsection


@push('scripts')


<script>

window.myIndexRoute = "{{ route('purchase.index') }}";
window.myRegisterRoute = "{{ route('purchase.store') }}";
window.myUpdateRoute   = "{{ route('purchase.update') }}";

window.myErrorHandlerFields = [
        {
            type: "text",
            name: "supplier_name",
            selector: ".supplier_name",
            label: "Supplier Name"
        },
         {
            type:"text",
            name:"phone",
            selector:".phone",
            label:"Supplier Name"
         },
        {
            type: "text",
            name: "sort_order",
            selector: ".sort_order",
            label: "Sort Order"
        }
    ];

</script>



@endpush

