@extends('admin/include.layout')

@section('content')

    <div class="container-fluid px-4">
    <ol class="breadcrumb mb-4 mt-3">
        {{-- <li class="breadcrumb-item"><a href="{{ route('admin') }}">Home</a></li> --}}
        <li class="breadcrumb-item active">All New Enquiry User</li>
    </ol>
    <!-- <button type="button" class="card-header text-end" onclick="downloadExcel()">
        <img src="https://freeiconshop.com/wp-content/uploads/edd/download-flat.png" 
             alt="Icon" 
             style="width: 16px; height: 16px; margin-right: 5px;">
        Export
    </button> -->

    <div class="row">
        <div class="col d-flex justify-content-end me-2">
            <button type="button" class="btn btn-download" onclick="downloadExcel()"> 
                <i class="fa-solid fa-download"></i> Download
            </button>
        </div>
    </div>
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card-body table-scroll">
        <table id="datatablesSimple" class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>ShopName</th>
               <th>City</th>
                    <th>State</th>
                    <th>PinCode</th>
                    <th>Enquiry For</th>
                    <th>Activate</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>ShopName</th>
                    <th>City</th>
                    <th>State</th>
                    <th>PinCode</th>
                    
                    <th>Enquiry For</th>
                    <th>Activate</th>
                    <th>Delete</th>

                </tr>
            </tfoot>
            <tbody>
                @foreach ($customers as $customer)
                <tr>
                    <td>{{$loop->iteration}}</td>
                       <td>{{ $customer->created_at }}</td>
                    <td>{{ $customer->name }}</td>
                    
                 
                    <td>{{ $customer->email }}</td>
                    <td>{{ $customer->phone }}</td>
             
                    <td>{{ $customer->owner }}</td>
                    <td>{{ $customer->city }}</td>
                    <td>{{ $customer->state }}</td>
                    <td>{{ $customer->pincode }}</td>
                    <td>{{ $customer->kycRemark }}</td>
                   
                    {{-- <td>
    ₹{{ number_format($customer->balance, 2) }}
    <button class="btn btn-add btn-sm rounded" data-bs-toggle="modal" data-bs-target="#transactionModal{{ $customer->id }}"><i class="fa-solid fa-plus"></i></button>
</td> --}}
  

                   
                    <td>
                       
                        <form action="{{ route('user.active', $customer->id) }}" method="post" onsubmit="return confirmAction(event, '{{ $customer->status }}')">
                            @csrf 
                            @method('POST')
                            
                            @if ($customer->status === "active")
                                {{-- Active  --}}
                                {{-- <button type="submit" class="btn btn-danger btn-sm" title="Deactivate">Deactivate</button> --}}
                                <button type="submit" class="btn btn-success btn-sm" title="Activate">Activate</button>

                            @else
                                {{-- Deactive --}}
                                <button type="submit" class="btn btn-success btn-sm" title="Activate">Activate</button>
                                {{-- <button type="submit" class="btn btn-danger btn-sm" title="Deactivate">Deactivate</button> --}}

                            @endif
                        </form>
                        <script>
                            function confirmAction(event, status) {
                                let message = status === "active" 
                                    ? "Are you sure you want to deactivate this user?" 
                                    : "Are you sure you want to activate this user?";
                                
                                const confirmation = confirm(message);
                                if (!confirmation) {
                                    event.preventDefault(); // Prevent the form from submitting if user clicks "Cancel"
                                }
                                return confirmation; // Return true if confirmed, false otherwise
                            }
                        </script>
                       
                        
                        
                    </td>
                     <td>
                       
                        <form action="{{ route('user.active.destroy', $customer->id) }}" method="post" onsubmit="return confirmAction1(event, '{{ $customer->status }}')">
                            @csrf 
                            @method('POST')
                            
                            
                                <button type="submit" class="btn btn-danger btn-sm" title="Deactivate">Delete</button>

                        </form>
                        <script>
                            function confirmAction1(event, status) {
                                let message = status === "active" 
                                    ? "Are you sure you want to Delete" 
                                    : "Are you sure you want to Delete?";
                                
                                const confirmation = confirm(message);
                                if (!confirmation) {
                                    event.preventDefault(); // Prevent the form from submitting if user clicks "Cancel"
                                }
                                return confirmation; // Return true if confirmed, false otherwise
                            }
                        </script>
                       
                        
                        
                    </td>
                </tr>


             
                <!-- Modal -->

<!-- Modal -->
<div class="modal fade" id="activeUser{{ $customer->id }}" tabindex="-1" aria-labelledby="activeUser{{ $customer->id }}" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('customer.updatePackage', $customer->id) }}">
        @csrf
        @method('PUT')
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editPackageLabel{{ $customer->id }}">Select Package</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <label for="packageId" class="form-label">Package</label>
                    <select name="packageId" class="form-select" required>
                        <option value="">-- Select Package --</option>
                       
                    </select>
                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Update Package</button>
            </div>
        </div>
    </form>
  </div>
</div>

                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    function downloadExcel() {
        // Get table data
        const table = document.getElementById('datatablesSimple');
        const rows = Array.from(table.rows).map(row => 
            Array.from(row.cells).map(cell => cell.innerText)
        );

        // Create a new workbook and worksheet
        const workbook = XLSX.utils.book_new();
        const worksheet = XLSX.utils.aoa_to_sheet(rows);

        // Add the worksheet to the workbook
        XLSX.utils.book_append_sheet(workbook, worksheet, "Retailer List");

        // Export the workbook as an Excel file
        XLSX.writeFile(workbook, "Retailer_List.xlsx");
    }
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

@endsection