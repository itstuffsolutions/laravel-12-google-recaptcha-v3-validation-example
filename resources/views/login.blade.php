<!DOCTYPE html>
<html>
<head>
    <title>Laravel 12 Google Recaptcha V3 Validation Example - ItStuffSolutiotions.io</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
 <script src="https://www.google.com/recaptcha/api.js"></script>
</head>
<body>
       
<div class="container">
    <div class="card mt-5">
        <h3 class="card-header p-3">Laravel 12 Google Recaptcha V3 Validation Example - ItStuffSolutiotions.io</h3>
        <div class="card-body">

            @session('error')
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                </div>
            @endsession


            
            <form action="{{route('store')}}" method="POST" enctype="multipart/form-data" class="mt-2" id="loginForm">
                @csrf
                <div class="mb-3">
                     <label for="email" class="form-label">Email:</label>
                    <input class="form-control  @error('email') is-invalida @enderror"  name="email" type="email" />
                    @error('email')
                        <span class="text-danger">{{ $message }}</span>
                    @endif
                </div>

                <div class="mb-3">
                     <label for="password" class="form-label">Password:</label>
                    <input class="form-control @error('password') is-invalida @enderror"  name="password" type="password" />
                    @error('password')
                        <span class="text-danger">{{ $message }}</span>
                    @endif
                </div>

                
                    @error('g-recaptcha-response')
                        <span class="text-danger">{{ $message }}</span>
                    @endif
        
                <div class="mb-3">
                 
                <button class=" g-recaptcha btn btn-primary" 
                    data-sitekey="{{env('GOOGLE_RECAPTCHA_KEY')}}" 
                    data-callback='onSubmit' 
                    data-action='submit'>Submit</button>

                </div>
                 
             
            </form>
        </div>
    </div>  
      
</div>
 
 <script>
   function onSubmit(token) {
     document.getElementById("loginForm").submit();
   }
 </script>
       
</body>
</html>