@include("includes/head", ['title'=> 'User List'])
<link rel="stylesheet" href="{{asset('assets/css/profile.css')}}">

<style>
    [x-cloak] { display: none !important; }
</style>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body>

<!-- End of head -->
<!-- Nav Starts Here -->
<header>
    @include('includes/nav')
</header>
<!-- Nav Ends Here -->

<section class="profile" x-data="{ open: false, selectedUser: null }">
  <div class="profile-view banner"></div>
    <div class="salutation">
       <p>Hello, {{ auth()->user()->name }}</p>
    </div>
    <h1 class="text-xl font-bold mb-4">User List</h1>
    @if ($errors->any())
          <div class="bg-red-100 text-green-800 px-4 py-2 rounded mb-4 alert">
              <ul>
                  @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                  @endforeach
              </ul>
          </div>
      @endif
        @if (session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4 alert">
                {{ session('success') }}
            </div>
        @endif
    <a href="{{ route('dashboard') }}">Back to Dashboard</a>

    <form method="GET" action="{{ route('all-users') }}" class="mb-4">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search by name or email"
            class="border p-2 rounded"
        >
        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded">
            Filter
        </button>
    </form>
    <div class="overflow-x-auto">
    <table class="min-w-full m-auto bg-white border rounded">
        <thead>
            <tr>
                <th class="px-4 py-2 text-left">Name</th>
                <th class="px-4 py-2 text-left">Email</th>
                <th class="px-4 py-2 text-left">Role</th>
                <th class="px-4 py-2 text-left">Status</th>
                <th class="px-4 py-2 text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <!-- Some Logic -->
            @php
                if($user->status === 'active'){
                    $status = 'inactive';
                    $message = 'Deactivate';
                }else{
                    $status = 'active';
                    $message = 'Activate';
                }
            @endphp
                <tr x-data="{ showEdit: false, showDeactivate: false }">
                    <td class="px-4 py-2">{{ $user->name }}</td>
                    <td class="px-4 py-2">{{ $user->email }}</td>
                    <td class="px-4 py-2">{{ $user->role }}</td>
                    <td class="px-4 py-2">{{ $user->status }}</td>
                    <td class="px-4 py-2 flex gap-2">
                        <button class="bg-red-500 text-white px-4 py-2 rounded" class="bg-black text-white px-4 py-2 rounded" 
                            @click="showDeactivate = true">{{ $message }}</button>
                        
                        <!-- Edit button opens modal -->
                        <button 
                            class="bg-black text-white px-4 py-2 rounded" 
                            @click="showEdit = true"
                        >
                            Edit
                        </button>

                            <!-- Deactivate Modal -->
                        <div 
                            x-show="showDeactivate" 
                            x-cloak
                            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
                            x-transition
                        >
                            <div class="bg-white p-6 rounded shadow-md w-96 relative">
                                <button 
                                    @click="showDeactivate = false" 
                                    class="absolute top-2 right-2 text-gray-500 hover:text-black"
                                >
                                    &times;
                                </button>
                                <h2 class="text-lg font-semibold mb-4 text-red-600">Confirm {{ $message }}</h2>
                                <p class="mb-4">Are you sure you want to deactivate <strong>{{ $user->name }}</strong>?</p>

                                <form method="POST" action="{{ route('users.toggle.status', $user->id) }}">
                                    @csrf
                                    @method('PUT')
                                    <div class="mb-4">
                                        <input type="hidden" name="status" value="{{ $status }}" class="w-full border px-3 py-2 rounded" required>
                                    </div>
                                    <div class="flex justify-end gap-2">
                                        <button type="button" @click="showDeactivate = false" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded">{{ $message }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Edit Modal -->
                        <div 
                            x-show="showEdit"
                            x-cloak
                            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
                            x-transition
                        >
                            <div class="bg-white p-6 rounded shadow-md w-96 relative">
                                <button 
                                    @click="showEdit = false" 
                                    class="absolute top-2 right-2 text-gray-500 hover:text-black"
                                >
                                    &times;
                                </button>
                                <h2 class="text-lg font-semibold mb-4">Edit {{ $user->name }}</h2>

                                <form action="{{ route('users.update', $user->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="mb-4">
                                        <label class="block text-sm">Name</label>
                                        <input type="text" name="name" value="{{ $user->name }}" class="w-full border px-3 py-2 rounded" required>
                                    </div>
                                    <div class="mb-4">
                                        <label class="block text-sm">Email</label>
                                        <input type="email" name="email" value="{{ $user->email }}" class="w-full border px-3 py-2 rounded" required>
                                    </div>
                                    <div class="mb-4">
                                        <label class="block text-sm">Role</label>
                                        <select name="role" class="w-full border px-3 py-2 rounded">  
                                            <option value="user" @if (isset($user) && $user->role === 'user') selected @endif>User</option>                                  
                                            <option value="admin" @if (isset($user) && $user->role === 'admin') selected @endif>Admin</option>               
                                        </select>
                                    </div>
                                    <div class="flex justify-end gap-2">
                                        <button type="button" @click="showEdit = false" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-2 text-center text-gray-500">No users found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <!-- Pagination Links -->
    <div class="mt-4">
        {{ $users->links('pagination::tailwind') }}
    </div>

<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
@include('includes/script')
</body>
</html>