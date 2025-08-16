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

  <title>Sign Up</title>

</head>

<body>
  <?php include('include/header.php'); ?>

  <form action="#" method="post">
    <?php include('auth/notification.php'); ?>
    <div class="flex items-center justify-center min-h-screen bg-white">

      <!-- left side -->
      <div class="flex flex-col justify-center p-8 md:p-14">
        <h1 class="text-3xl font-semibold mb-6 text-black text-center">
          Sign Up
        </h1>
        <h1 class="text-sm font-semibold mb-6 text-gray-500 text-center px-8">
          Join Our Community with all time access and for free
        </h1>

        <div>
          <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
          <input required type="text" id="username" name="username"
            class="mt-1 p-2 w-full border rounded-md focus:border-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-300 transition-colors duration-300" />
        </div>
        <div>
          <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
          <input required type="text" id="email" name="email"
            class="mt-1 p-2 w-full border rounded-md focus:border-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-300 transition-colors duration-300" />
        </div>
        <div>
          <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
          <input required type="password" id="password" name="password"
            class="mt-1 p-2 w-full border rounded-md focus:border-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-300 transition-colors duration-300" />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700" for=" file_input">Upload
            file</label>
          <input type="file" name="image" required
            class="block w-full text-sm text-grey-700 border border-gray-300 rounded-lg cursor-pointer  focus:outline-none p-3"
            aria-describedby="file_input_help" id="file_input">
          <p class="mt-1 text-sm text-gray-500 " id="file_input_help">SVG, PNG, JPG or GIF (MAX. 800x400px).</p>
        </div>
        <button type="submit"
          class="button mt-4 w-full bg-black text-white p-2 rounded-lg mb-6  hover:border-gray-300 cursor-pointer">
          Sign Up
        </button>
        <a href="<?= $url ?>"
          class="w-full border text-center border-gray-300 text-md p-2 rounded-lg mb-6 cursor-pointer">
          <img src="auth/google.svg" alt="img" class="w-6 h-6 inline mr-2" />
          Sign Up with Google
        </a>
        <div class="mt-4 text-sm text-gray-600 text-center">
          <p>
            Already have an account?
            <a href="index.php" class="text-black hover:underline">Login here</a>
          </p>
        </div>
      </div>
      <!-- {/* right side */} -->
    </div>
    </div>
  </form>
  <script src="auth/assets/signup.js"></script>
</body>

</html>