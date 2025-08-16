<?php
include("include/config.php");
// include "auth/google/config.php";

session_start();
if (isset($_SESSION['user_id'])) {
  header("location: home.php?group=1");
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="auth/tailwind.js"></script>

  <title>Sign In</title>
</head>

<body>
  <?php include('include/header.php'); ?>
  <form action="#" method="post">
    <?php include('auth/notification.php'); ?>
    <div class="flex items-center justify-center min-h-screen bg-white">

      <!-- left side -->
      <div class="flex flex-col justify-center p-8 md:p-14">
        <h1 class="text-3xl font-semibold mb-6 text-black text-center">
          Sign In
        </h1>
        <h1 class="text-sm font-semibold mb-6 text-gray-500 text-center px-8">
          Join Our Community with all time access and for free
        </h1>


        <div>
          <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
          <input type="text" required id="email" name="email"
            class="mt-1 p-2 w-full border rounded-md focus:border-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-300 transition-colors duration-300" />
        </div>
        <div>
          <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
          <input type="password" required id="password" name="password"
            class="mt-1 p-2 w-full border rounded-md focus:border-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-300 transition-colors duration-300" />
        </div>

        <button
          class="button mt-4 w-full bg-black text-white p-2 rounded-lg mb-6  hover:border-gray-300 cursor-pointer">
          Sign In
        </button>

        <a href="<?= $url ?>"
          class=" text-center w-full border border-gray-300 text-md p-2 rounded-lg mb-6 cursor-pointer">
          <img src="auth/google.svg" alt="img" class="w-6 h-6 inline mr-2" />
          Sign In with Google
        </a>
        <div class="mt-4 text-sm text-gray-600 text-center">
          <p>
            Already have an account?
            <a href="signup.php" class="text-black hover:underline">Signup here</a>
          </p>
        </div>
      </div>
      <!-- {/* right side */} -->
    </div>
    </div>
  </form>
  <script src="auth/assets/signin.js"></script>
</body>

</html>