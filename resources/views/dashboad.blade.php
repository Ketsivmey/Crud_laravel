<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <title>Employee Management Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <style>
        .modal {
            transition: opacity 0.25s ease;
        }
        .modal-enter {
            opacity: 0;
        }
        .modal-enter-active {
            opacity: 1;
        }
        .toast {
            animation: slideIn 0.3s ease-out, slideOut 0.3s ease-in 2.7s forwards;
        }
        @keyframes slideIn {
            from { transform: translateX(100%); }
            to { transform: translateX(0); }
        }
        @keyframes slideOut {
            from { transform: translateX(0); }
            to { transform: translateX(100%); }
        }
        .btn-warning{
            background-color: rgb(252, 252, 7);
            padding: 8px 15px;
            border-radius: 10px;
        }
           .btn-danger{
            background-color:red;
            padding: 8px 10px;
             color: wheat;
            border-radius: 10px;
        }
        i{
            padding-right: 10px;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold text-gray-900">Employee Dashboard</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-500" id="employeeCount">0 employees</span>
                    <button id="addEmployee" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                        Add Employee
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Search and Filters -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
             <form action="{{ route('search') }}" method="post">
                @csrf
            <div class="flex flex-col sm:flex-row gap-4">
                <div class="flex-1">
                    <input type="text" name="search" id="searchInput" placeholder="Search employees..."
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <select id="departmentFilter" name="position" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="All Position">All Position</option>

                                <option value="Manager">Manager</option>
                                <option value="Assistant Manager">Assistant Manager</option>
                                <option value="Team Leader">Team Leader</option>
                                <option value="Software Engineer">Software Engineer</option>
                                <option value="Web Developer">Web Developer</option>
                                <option value="UI/UX Designer">UI/UX Designer</option>
                                <option value="Database Administrator">Database Administrator</option>
                                <option value="Network Engineer">Network Engineer</option>
                                <option value="HR Officer">HR Officer</option>
                                <option value="Intern">Intern</option>
                                <option value="Project Manager">Project Manager</option>
                                <option value="Mobile App Developer">Mobile App Developer</option>
                                <option value="System Analyst">System Analyst</option>
                                <option value="Cybersecurity Specialist">Cybersecurity Specialist</option>
                                <option value="Data Scientist">Data Scientist</option>
                </select>
                <select id="statusFilter" name="Status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">All Status</option>
                    <option value="1">In work</option>
                    <option value="0">Stop work</option>
                </select>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">Filter</button>
            </div>
            </form>
        </div>

        <!-- Employee Table -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Employee</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gender</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Address</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Position</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Salary</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telephone</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hire Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3  text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="employeeTableBody" class="bg-white divide-y divide-gray-200">
                        <!-- Employee rows will be dynamically inserted here -->
                        @foreach ( $employees as $emp)
                        <tr>
                           <td class="px-6 py-3 text-left text-xs font-medium text-gray-500  tracking-wider">{{$emp->id}}</td>
                           <td class="px-6 py-3 text-left text-xs font-medium text-gray-500  tracking-wider">{{ $emp->name }}</td>
                           <td class="px-6 py-3 text-left text-xs font-medium text-gray-500  tracking-wider">{{ $emp->gender }}</td>
                           <td class="px-6 py-3 text-left text-xs font-medium text-gray-500  tracking-wider">{{ $emp->address }}</td>
                           <td class="px-6 py-3 text-left text-xs font-medium text-gray-500  tracking-wider">{{ $emp->position}}</td>
                           <td class="px-6 py-3 text-left text-xs font-medium text-gray-500  tracking-wider">${{ $emp->salary}}</td>
                           <td class="px-6 py-3 text-left text-xs font-medium text-gray-500  tracking-wider">{{ $emp->telephone}}</td>
                           <td class="px-6 py-3 text-left text-xs font-medium text-gray-500  tracking-wider">{{ $emp->hire_date}}</td>
                           <td class="px-6 py-3 text-left text-xs font-medium text-gray-500  tracking-wider">@if ($emp->status==1) <span class="text-green-500 text-lg"><i class="bi bi-check-circle-fill"></i></span> @else <span><i class="bi bi-x-circle-fill"></i></span> @endif</td>
                           <td >
                            <button type="button" class="btn btn-warning btnedit">
                                <i class="bi bi-pencil-square"></i> Edit
                            </button>
                            <button type="submit" class="btn btn-danger ms-3 btndelete" data-bs-toggle="modal" data-bs-target="#exampleModal"><i class="bi bi-trash3-fill"></i>Delete</button>
                           </td>
                        </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
                   <div id="noResults" class="hidden text-center py-8 text-gray-500">
                No employees found matching your criteria.
            </div>
        </div>
        {{ $employees ->links() }}
    </main>


    <!-- Employee Modal -->
    <div id="employeeModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50 modal">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="bg-white rounded-lg shadow-xl max-w-lg w-full">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 id="modalTitle" class="text-lg font-semibold text-gray-900">Add Employee</h3>
                </div>
                <form id="employeeForm" class="px-6 py-4" method="post" action="{{ route("addEmployee") }}">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <input type="text" name="hi_id" id="hidden_id">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                            <input type="text" name="name" id="name"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
                             <select id="gender" name="gender"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="" disabled selected>Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                            <input type="text" id="address" name="address"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Position</label>
                                          <select id="position" name="position"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="" disabled selected>Select Position</option>
                                <option value="Manager">Manager</option>
                                <option value="Assistant Manager">Assistant Manager</option>
                                <option value="Team Leader">Team Leader</option>
                                <option value="Software Engineer">Software Engineer</option>
                                <option value="Web Developer">Web Developer</option>
                                <option value="UI/UX Designer">UI/UX Designer</option>
                                <option value="Database Administrator">Database Administrator</option>
                                <option value="Network Engineer">Network Engineer</option>
                                <option value="HR Officer">HR Officer</option>
                                <option value="Intern">Intern</option>
                                <option value="Project Manager">Project Manager</option>
                                <option value="Mobile App Developer">Mobile App Developer</option>
                                <option value="System Analyst">System Analyst</option>
                                <option value="Cybersecurity Specialist">Cybersecurity Specialist</option>
                                <option value="Data Scientist">Data Scientist</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Salary</label>
                            <input type="text" id="salary" name="salary"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Telephone</label>
                            <input type="text" id="telePhone" name="telephone"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Hire Date</label>
                                            <input type="text" id="hire_date" name="hire_date"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>
                    <div class=" py-4  flex justify-end space-x-3 rounded-b-lg">
                    <button type="button" id="cancelModal"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium">
                        Cancel
                    </button>
                    <button type="submit" id="submitBtn"
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium">
                        Add Employee
                    </button>
                     <button type="submit" id="btnedit"
                            class="px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg font-medium">
                        Edit Employee
                    </button>
                </div>
                </form>

            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    {{-- <div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50 modal">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="bg-white rounded-lg shadow-xl max-w-sm w-full">
                <div class="px-6 py-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Delete Employee</h3>
                    <p class="text-gray-600">Are you sure you want to delete this employee? This action cannot be undone.</p>
                </div>
                <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3 rounded-b-lg">
                    <button type="button" onclick="closeDeleteModal()"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium">
                        Cancel
                    </button>
                    <button type="button" onclick="confirmDelete()"
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    </div> --}}
    @if (session('success'))
    <div id="toast"
         class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-opacity duration-500">
        <span id="toastMessage">{{ session('success') }}</span>
    </div>

    <!-- Toast Notification -->
    {{-- <div id="toast" class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg hidden z-50 toast">
        <span id="toastMessage">Action completed successfully!</span> --}}

    @endif

    <!-- Toast Notification -->


<!-- Modal Delete-->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
         <form action="{{ route('deleteEmp') }}" method="post">
            @csrf
        <input type="text" name="em_id" id="emp_id">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Yes delete it</button>
         </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    $(document).ready(function(){
        $('#addEmployee').click(function(){
            $('#employeeModal').show(500)
             $('#btnedit').hide();
             $('#submitBtn').show();
        })
        $('#cancelModal').click(function(){
            $('#employeeModal').hide(500)
        })
        $(document).on('click','.btndelete',function(){
           const em_id = $(this).closest('tr').find('td:nth-child(1)').text();
            $('#emp_id').val(em_id);
              updateEmployeeCount();
        })
        $(document).on('click','.btnedit',function(){
             $('#employeeModal').show(500)
             $('#btnedit').show();
             $('#submitBtn').hide();
             const hi_id = $(this).closest('tr').find('td:nth-child(1)').text();
             const edit_name = $(this).closest('tr').find('td:nth-child(2)').text();
             const edit_gender = $(this).closest('tr').find('td:nth-child(3)').text();
             const edit_address = $(this).closest('tr').find('td:nth-child(4)').text();
             const edit_position = $(this).closest('tr').find('td:nth-child(5)').text();
             const edit_salary= $(this).closest('tr').find('td:nth-child(6)').text();
             const edit_telephone = $(this).closest('tr').find('td:nth-child(7)').text();
             const edit_hire_date = $(this).closest('tr').find('td:nth-child(8)').text();
             $('#hidden_id').val(hi_id);
             $('#name').val(edit_name);
             $('#gender').val(edit_gender);
             $('#address').val(edit_address);
             $('#position').val(edit_position);
             $('#salary').val(edit_salary);
             $('#telePhone').val(edit_telephone);
             $('#hire_date').val(edit_hire_date);
             $('#employeeForm').attr('action', '{{ route("employee.update") }}');
        })
           function updateEmployeeCount(){
        const count = $('#employeeTableBody tr').length;
        $('#employeeCount').text(`${count} employee${count !== 1 ? 's' : ''}`);
    }
    updateEmployeeCount();
    })

</script>
