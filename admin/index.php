<?php
include("../include/config.php");
// include "auth/google/config.php";

session_start();
if (isset($_SESSION['admin_id'])) {
  header("location: ../home.php?group=1");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="../auth/tailwind.js"></script>

  <title>Sign In</title>
</head>

<body>
  <?php include('header.php'); ?>
  <form action="#" method="post">
    <?php include('../auth/notification.php'); ?>
    <div class="flex items-center justify-center min-h-screen bg-white">

      <!-- left side -->
      <div class="flex flex-col justify-center p-8 md:p-14">
        <h1 class="text-3xl font-semibold mb-6 text-black text-center">
          ADMIN AUTH
        </h1>
        <h1 class="text-sm font-semibold mb-6 text-gray-500 text-center px-8">
          enter your admin authentification to access the admin page
        </h1>


        <div>
          <label for="email" class="block text-sm font-medium text-gray-700">Admin ID</label>
          <input type="text" required id="email" name="email"
            class="mt-1 p-2 w-full border rounded-md focus:border-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-300 transition-colors duration-300" />
        </div>
        <div>
          <label for="password" class="block text-sm font-medium text-gray-700">Admin Password</label>
          <input type="password" required id="password" name="password"
            class="mt-1 p-2 w-full border rounded-md focus:border-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-300 transition-colors duration-300" />
        </div>

        <button
          class="button mt-4 w-full bg-black text-white p-2 rounded-lg mb-6  hover:border-gray-300 cursor-pointer">
          Sign In
        </button>



      </div>
      <!-- {/* right side */} -->
    </div>
    </div>
  </form>
  <script src="assets/signin.js"></script>
</body>

</html>