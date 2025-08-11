@include("includes/head", ['title'=> 'Login Page'])
  <link rel="stylesheet" href="{{asset('assets/css/auth.css')}}">
  </head>
  <!-- End of head -->

  <body>

    <!-- Nav Starts Here -->
    <header>
        @include('includes/nav')
    </header>
    <!-- Nav Ends Here -->

    <section id="auth">
        <article>
          <p class="header">LOG IN TO YOUR ACCOUNT</p>
          @if (session('success'))
              <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4 alert">
                  {{ session('success') }}
              </div>
          @endif

          @if ($errors->any())
            <div class="bg-red-100 text-green-800 px-4 py-2 rounded mb-4 alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
          @endif
          <form action="{{ route('login') }}" method="post">
            @csrf
            <div>
              <input type="email" name="email" placeholder="E-MAIL">
            </div>
            <div>
              <input type="password" name="password" placeholder="PASSWORD">
            </div>
            <button>LOG IN</button>
          </form>
          <p class="info">Have you forgotten your password?</p>
        </article>
        <p class="header">NEED AN ACCOUNT?  <a href="{{ route('register.form') }}">REGISTER</a></p>
    </section>


    @include('includes/script')
  </body>
</html>