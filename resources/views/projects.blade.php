@include("includes/head", ['title'=> 'Project List'])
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
    <h1 class="text-xl font-bold mb-4">Project List</h1>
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

    <div x-data="{ showCreate: false }">
    <!-- Trigger Button -->
    <button 
        class="bg-red-500 text-white px-4 py-2 rounded" 
        @click="showCreate = true"
    >
        Create New Project
    </button>

    <!-- Modal -->
    <div 
        x-show="showCreate"
        x-cloak
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
        x-transition
    >
            <div class="bg-white p-6 rounded shadow-md w-96 relative">
                <button 
                    @click="showCreate = false" 
                    class="absolute top-2 right-2 text-gray-500 hover:text-black"
                >
                    &times;
                </button>
                <h2 class="text-lg font-semibold mb-4">Create Project</h2>

                <form action="{{ route('project.create') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm">Title</label>
                        <input type="text" name="title" class="w-full border px-3 py-2 rounded" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm">Description</label>
                        <input type="text" name="description" class="w-full border px-3 py-2 rounded" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm">Assigned User</label>
                        <select name="assigned_user_id" class="w-full border px-3 py-2 rounded">
                            <option value="">Choose User</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm">Task</label>
                        <input type="text" name="task" class="w-full border px-3 py-2 rounded">
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="showCreate = false" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
    <table class="min-w-full m-auto bg-white border rounded">
        <thead>
            <tr>
                <th class="px-4 py-2 text-left">Title</th>
                <th class="px-4 py-2 text-left">Description</th>
                <th class="px-4 py-2 text-left">Assigned User</th>
                <th class="px-4 py-2 text-left">Task</th>
                <th class="px-4 py-2 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($projects as $project)
                <tr x-data="{ showEdit: false, showDelete: false }">
                    <td class="px-4 py-2">{{ $project->title }}</td>
                    <td class="px-4 py-2">{{ $project->description }}</td>
                    <td class="px-4 py-2">{{ $project->assignedUser->name }}</td>
                    <td class="px-4 py-2">{{ $project->task }}</td>
                    <td class="px-4 py-2 flex gap-2">
                        <button class="bg-red-500 text-white px-4 py-2 rounded" class="bg-black text-white px-4 py-2 rounded" 
                            @click="showDelete = true">Delete</button>
                        
                        <!-- Edit button opens modal -->
                        <button 
                            class="bg-black text-white px-4 py-2 rounded" 
                            @click="showEdit = true"
                        >
                            Edit
                        </button>

                            <!-- Delete Modal -->
                        <div 
                            x-show="showDelete" 
                            x-cloak
                            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
                            x-transition
                        >
                            <div class="bg-white p-6 rounded shadow-md w-96 relative">
                                <button 
                                    @click="showDelete = false" 
                                    class="absolute top-2 right-2 text-gray-500 hover:text-black"
                                >
                                    &times;
                                </button>
                                <h2 class="text-lg font-semibold mb-4 text-red-600">Confirm Delete</h2>
                                <p class="mb-4">Are you sure you want to delete this project? <strong>{{ $project->title }}</strong>?</p>

                                <form method="POST" action="{{ route('project.delete', $project->id) }}">
                                    @csrf
                                    <div class="flex justify-end gap-2">
                                        <button type="button" @click="showDeactivate = false" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded">Delete</button>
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
                                <h2 class="text-lg font-semibold mb-4">Edit {{ $project->title }}</h2>

                                <form action="{{ route('project.update', $project->id) }}" method="POST">
                                    @csrf
                                    <div class="mb-4">
                                        <label class="block text-sm">Title</label>
                                        <input type="text" name="title" value="{{ $project->title }}" class="w-full border px-3 py-2 rounded" required>
                                    </div>
                                    <div class="mb-4">
                                        <label class="block text-sm">Description</label>
                                        <input type="text" name="description" value="{{ $project->description }}" class="w-full border px-3 py-2 rounded" required>
                                    </div>
                                    <div class="mb-4">
                                        <label class="block text-sm">Assigned User</label>
                                        <select name="assigned_user_id" class="w-full border px-3 py-2 rounded">
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}" 
                                                    @if (isset($project) && $project->assignedUser?->id === $user->id) selected @endif>
                                                    {{ $user->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-4">
                                        <label class="block text-sm">Task</label>
                                        <input type="text" name="task" value="{{ $project->task }}" class="w-full border px-3 py-2 rounded">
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
        {{ $projects->links('pagination::tailwind') }}
    </div>

<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
@include('includes/script')
</body>
</html>