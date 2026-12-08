<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Account Login | Civic Circle</title>
        @vite('resources/css/app.css')
    </head>
    <body>
        <main class="min-h-screen grid grid-cols-[40%_60%]">

            <section class="login-banner flex items-center justify-center px-[50px] bg-blue-900 ">

            <div class="banner-container w-full max-h-full mt-[200px]">

                <h1 class="font-sans font-medium text-[40px] text-white leading-none tracking-normal">Report and track<br>community<br> concerns</h1>

                <p class="pt-4 text-sm text-white tracking-normal">One place for Fernandinos to send reports,<br> follow their status and stay connected with the barangay</p>

            </div>

            </section>

            <section class="login-form-section flex items-center justify-center px-4">

                <form action="#" method="POST">

                <div class="login-form-container w-full max-w-[350px]">

                    <div class="form-header mb-5 flex flex-col items-center justify-center">

                        <h3 class="font-bold text-gray-800 text-2xl">Welcome Back!</h3>

                        <p class="text-gray-800 text-sm mt-1">Login to your Civic Circle account</p>

                    </div>

                    <div class="form-fields">
                        
                      <div class="form-group">
                        <label for="email" class="font-bold text-sm block mb-1">Email</label>
                        <input 
                        type="email" 
                        name="email" id="email" 
                        placeholder="You@gmail.com" 
                        class="w-[350px] h-[40px] px-4 border border-gray-300 font-sans text-ms rounded-lg placeholder:text-[14px] placeholder:font-light placeholder:text-gray-400">
                      </div>    

                      <div class="form-group mt-3">
                        <label for="password" class="block mb-1 font-bold text-sm">Password</label>
                        <input 
                        type="password" 
                        name="password" 
                        id="password" 
                        placeholder="********" 
                        class="w-[350px] h-[40px] px-4 border border-gray-300 rounded-lg font-sans text-ms placeholder:text-[14px] placeholder:font-light placeholder:text-gray-400">
                      </div>

                    </div>

                    <div class="container flex items-center justify-between mt-4">
                     <div class="remember-group flex items-center gap-1">
                        <input type="checkbox">
                        <label for="remember_me" class="">Remember me</label>
                     </div>

                     <div class="forget-password">
                        <a href="#">Forgot password</a>
                     </div>
                    </div>

                    <div class="submit-group mt-4">
                        <button type="submit" class="w-full h-[40px] text-white rounded-lg font-normal bg-blue-600">Login</button>
                    </div>

                    <div class="signup-text flex items-center justify-center mt-4">
                        <p>Don't have an account?<span style="color: blue;"><a herf="#">Sign up</a></span></p>
                    </div>

                </div>

                </form>  

            </section>

        </main>

        <footer>

        </footer>
    </body>
</html>