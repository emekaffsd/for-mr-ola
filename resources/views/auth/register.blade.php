@include("includes/head", ['title'=> 'Registration Page']);
<link rel="stylesheet" href="{{asset('assets/css/auth.css')}}">
</head>
<body>

<!-- End of head -->
<!-- Nav Starts Here -->
<header>
    @include('includes/nav')
</header>
<!-- Nav Ends Here -->

  <section id="auth">
     <article>
      <p class="header">Your Personal Credentials</p>
      @if ($errors->any())
        <div class="bg-red-100 text-green-800 px-4 py-2 rounded mb-4 alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
      @endif
      <form action="{{ route('register') }}" method="POST">
        @csrf
        <div>
          <input type="email" name="email" placeholder="E-MAIL">
        </div>
        <div>
          <input type="password" name="password" placeholder="PASSWORD">
        </div>
        <div>
          <input type="password" name="password_confirmation" placeholder="CONFIRM PASSWORD">
        </div>
        <div>
          <input type="text" name="name" placeholder="NAME">
        </div>
        <button type="submit">SIGN UP</button>
      </form>
     </article>
     <p class="header">Already have an account? <a href="{{ route('login.form') }}">LOGIN</a></p>
  </section>


@include('includes/script')
</body>
</html>