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
    <!-- <button 
        class="bg-red-500 text-white px-4 py-2 rounded" 
        @click="showCreate = true"
    >
        Create New Project
    </button> -->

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

    <div class="max-w-md mx-auto bg-white rounded-2xl shadow-lg p-6 space-y-4">
        <div>
            <h2 class="text-gray-700 font-semibold">Title</h2>
            <p class="text-gray-900">{{ $project->title }}</p>
        </div>

        <div>
            <h2 class="text-gray-700 font-semibold">Description</h2>
            <p class="text-gray-900">{{ $project->description }}</p>
        </div>

        <div>
            <h2 class="text-gray-700 font-semibold">User Assigned</h2>
            <p class="text-gray-900">{{ $project->assigned_user_id }}</p>
        </div>

        <div>
            <h2 class="text-gray-700 font-semibold">Task</h2>
            <p class="text-gray-900">{{ $project->task }}</p>
        </div>
    </div>

    <div class="max-w-md mx-auto bg-white rounded-2xl shadow-lg p-6 mt-6">
    <h2 class="text-xl font-semibold text-gray-800 mb-4">Add Comment</h2>
    
    <form action="{{ route('add-comment') }}" method="POST">
        @csrf
        
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1" for="comment">Comment</label>
            <input 
                type="text" 
                name="comment" 
                id="comment" 
                class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                placeholder="Enter your comment..." 
                required
            >
        </div>

        <input type="hidden" name="commented_by" value="{{ auth()->user()->id }}">
        <input type="hidden" name="project_id" value="{{ $project->id }}">

        <div class="flex justify-end">
            <button 
                type="submit" 
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg transition duration-200"
            >
                Submit
            </button>
        </div>
    </form>
</div>

    <div class="max-w-md mx-auto bg-white rounded-2xl shadow-lg p-6 space-y-4">
        <p class="text-gray-700 font-semibold">comments</p>
        @foreach ($project->comments as $comment)

            <div>
                <p>{{ $comment->comment }}</p>
                @if (auth()->user()->id === $comment->commented_by)
                    <div x-data="{ showEdit: false, showDelete: false }">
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
                                <p class="mb-4">Are you sure you want to delete this comment?</p>

                                <form method="POST" action="{{ route('comment.delete', $comment->id) }}">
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
                                <h2 class="text-lg font-semibold mb-4">Edit Comment</h2>

                                <form action="{{ route('comment.update', $comment->id)}}" method="POST">
                                    @csrf
                                    <div class="mb-4">
                                        <label class="block text-sm">comment</label>
                                        <input type="text" name="comment" value="{{ $comment->comment }}" class="w-full border px-3 py-2 rounded" required>
                                    </div>
                                    <div class="flex justify-end gap-2">
                                        <button type="button" @click="showEdit = false" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        
        @endforeach
    </div>
 
    <!-- Pagination Links -->
    

<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
@include('includes/script')
</body>
</html>