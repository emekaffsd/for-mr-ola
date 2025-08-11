@include("includes/head", ['title'=> 'Dashboard'])
<link rel="stylesheet" href="{{asset('assets/css/profile.css')}}">
</head>
<body>

<!-- End of head -->
<!-- Nav Starts Here -->
<header>
    @include('includes/nav')
</header>
<!-- Nav Ends Here -->

 <section class="profile">
  <div class="profile-view banner"></div>
    <div class="salutation">
       <p>Hello, {{ auth()->user()->name }}</p>
    </div>
        @if (session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4 alert">
                {{ session('success') }}
            </div>
        @endif
    <div class="account-details">
         <ul class="main-ul">
             <li class="details-menu">
               <ul>
                    <li><p>Profile details</p></li>
                    @if (auth()->user()->role === 'admin')
                        <li><a href="#" class="menuBtn px-4 py-2 bg-blue-600 text-white rounded">Admin Functions</a></li>
                    @endif
                    <li><form action="{{ route('logout') }}" method="post">
                            @csrf
                            <button class="px-4 py-2 bg-red-600 text-white rounded">Logout</button>
                        </form>
                    </li>
               </ul>
             </li>
             <li class="sub-li">
               <ul>
                   <li>Name</li>
                   <li>Email</li>
                   <li>Password</li>
               </ul>
               <ul>
                   <li>{{ auth()->user()->name }}</li>
                   <li>{{ auth()->user()->email }}</li>
                   <li>*******</li>
               </ul>
             </li>
         </ul>
         <hr>

        @if (auth()->user()->role === 'admin')
            @include('includes/offcanvas')
        @endif
         
    </div>
</section>


@include('includes/script')
</body>
</html>