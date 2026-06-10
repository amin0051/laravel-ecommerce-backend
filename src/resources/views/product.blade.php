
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
            <th>Product Name</th>
            <th>Sort order</th>
         </tr>
        </thead>

        <tbody>
            <?php
                if(isset($results)){
                    $html = "";
                    foreach($results as $key => $value){
                    $html .= "<tr class='tableRow' 
                                data-id='$value->id'
                                data-product_name='$value->product_name'
                                data-sort='$value->sort_order'>";
                    $html .= "<td>$value->product_name</td>";
                    $html .= "<td>$value->sort_order</td>";
                    $html .= "</tr>";
                }
                    
                    echo $html;
                }
            ?>
            </tbody>


      </table>
        <!--  -->

     @if(isset($results))
    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
        <div class="paginationRecordsInfo small text-muted">
            Showing <strong>{{ $results->firstItem() }}</strong> to <strong>{{ $results->lastItem() }}</strong> of <strong>{{ $results->total() }}</strong> records
        </div>

        <nav>
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item {{ $results->onFirstPage() ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ $results->previousPageUrl() ?? '#' }}">Previous</a>
                </li>

                @foreach ($results->getUrlRange(1, $results->lastPage()) as $page => $url)
                    <li class="page-item {{ $results->currentPage() == $page ? 'active' : '' }}">
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    </li>
                @endforeach

                <li class="page-item {{ $results->hasMorePages() ? '' : 'disabled' }}">
                    <a class="page-link" href="{{ $results->nextPageUrl() ?? '#' }}">Next</a>
                </li>
            </ul>
        </nav>
    </div>
    @endif 
      
    </div>     
    
    <!-- Right Drawer  old from -->
     <div class="right-drawer" id="drawer">
        <!-- aita sob jaigai din start -->
        <div class="d-flex justify-content-between align-items-center mb-3">
         <h5 id="formTitle" class="mb-0">Add new Product</h5>
          <span id="drawerClose" style="cursor:pointer; font-size:20px;">✖</span>
        </div>
         <!-- aita sob jaigai din end -->
        <form action="#" method="post" id="registerForm" autocomplete="off">
            @csrf

            <input type="hidden" id="hiddenId" value="" name="hiddenId">

            <div class="mb-3">
                <div class="outlined-group">  
                    <input type="text" name="product_name" class="form-control outlined-input product_name" id="product_name" placeholder="">
                    <label for="product_name" class="outlined-label">Product Name*</label>
                </div>
            </div>

            <div class="mb-3">
                <div class="outlined-group">  
                    <input type="text" name="generic_name" class="form-control outlined-input generic_name" id="generic_name" placeholder="">
                    <label for="generic_name" class="outlined-label">Generic Name*</label>
                </div>
            </div>

            <div class="mb-3">
                <div class="outlined-group">  
                   <select name="category_id" id="category_id" class="form-control outlined-input category_id">

                     <option value="">Select Category</option>
                     @foreach($categories as $category)
                     <option value="{{ $category->id}}">{{ $category->category_name }}</option>
                     @endforeach
                   </select>
                </div>
            </div>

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

             <!-- Purchase Price -->
            <div class="mb-3">
                <div class="outlined-group">
                    <input type="number"  name="purchase_price" class="form-control outlined-input purchase_price " id="purchase_price" placeholder="">
                    <label for="purchase_price" class="outlined-label">Purchase Price *</label>
                </div>
            </div>

              <!-- Selling Price -->
            <div class="mb-3">
                <div class="outlined-group">
                    <input type="number"  name="selling_price" class="form-control outlined-input selling_price" id="selling_price" placeholder="">
                    <label for="selling_price" class="outlined-label">Selling Price *</label>
                </div>
            </div>

             <!-- Expiry Date -->
            <div class="mb-3">
                <div class="outlined-group">
                    <input type="date" name="expiry_date" class="form-control outlined-input expiry_date" id="expiry_date">
                    <label class="outlined-label">Expiry Date *</label>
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


let selectedId = null;

$(document).ready(function(){

    // Open Drawer
    $('#openDrawer').click(function(e){
        e.stopPropagation();
        resetForm();
        $('#drawer').addClass('open');
        $('#drawerOverlay').show();
    });

    // Click row
    $(document).on('click','.tableRow', function(){

        resetForm();

        $("#formTitle").text("product changes");
        selectedId = $(this).data('id');

        let product_name = $(this).data('product_name');
        let generic_name  = $(this).data('generic_name');
        let sort = $(this).data('sort');
        $("#hiddenId").val(selectedId);

        // Fill form
        $('.product_name').val(product_name);
        $('.generic_name').val(generic_name);
        $('.sort_order').val(sort);

        // Show update section
        $('#updateSection').show();
        $('button[onclick="register()"]').hide();

        // Open drawer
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

    $('.product_name').val('');
    $('.generic').val('');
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

window.myIndexRoute = "{{ route('product.index') }}";
window.myRegisterRoute = "{{ route('product.store') }}";
window.myUpdateRoute = "{{ route('product.update') }}";
window.myDestroyRoute = "{{ route('product.destroy') }}";
window.myErrorHandlerFields = [
        {
            type: "text",
            name: "product_name",
            selector: ".product_name",
            label: "Product Name"
        },
         {
            type:"text",
            name:"generic_name",
            selector:".generic_name",
            label:"Generic Name"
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

