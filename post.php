<?php
include("include/config.php");

session_start();
if (!isset($_SESSION['user_id'])) {
  header("location: index.php");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="RemixIcon_Fonts_v4.6.0/fonts/remixicon.css" rel="stylesheet" />
  <link rel="stylesheet" href="tailwindcss-colors.css" />
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="assets/style.css" />
  <link rel="stylesheet" href="juery/style.css" />
  <script src="auth/tailwind.js"></script>
  <title>Chat</title>

</head>


<?php
include_once "include/config.php";
$user_id = mysqli_real_escape_string($conn, $_SESSION['user_id']);
$sql2 = mysqli_query($conn, "SELECT * FROM users WHERE user_id = {$user_id}");
if (mysqli_num_rows($sql2) > 0) {
  $row2 = mysqli_fetch_assoc($sql2);
}

?>


<body>
  <!-- start: Chat -->

  <section class="chat-section">
    <div class="notification absolute " style=" right: 10px; bottom: 80px; z-index: 100;">


      <div id="toast-success "
        class="success-box flex hidden  items-center w-full max-w-xs p-4 mb-4 text-gray-500 bg-white rounded-lg shadow-sm dark:text-gray-400 dark:bg-gray-800"
        role="alert">
        <div
          class="inline-flex items-center justify-center shrink-0 w-8 h-8 text-green-500 bg-green-100 rounded-lg dark:bg-green-800 dark:text-green-200">
          <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
            viewBox="0 0 20 20">
            <path
              d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z" />
          </svg>
          <span class="sr-only">Check icon</span>
        </div>
        <div class="ms-3 text-sm font-normal">Welcome back <b><?php echo $row2['name']; ?></b></div>
        <button type="button"
          class="ms-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex items-center justify-center h-8 w-8 dark:text-gray-500 dark:hover:text-white dark:bg-gray-800 dark:hover:bg-gray-700"
          data-dismiss-target="#toast-success" aria-label="Close">
          <span class="sr-only">Close</span>
          <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
          </svg>
        </button>
      </div>
    </div>

    <div class="chat-container">
      <!-- start: Sidebar -->
      <aside class="chat-sidebar">
        <a href="#" class="chat-sidebar-logo">
          <i class="ri-chat-1-fill"></i>
        </a>
        <ul class="chat-sidebar-menu">
          <li>
            <a href="home.php?group=1" data-title="Chats"><i class="ri-chat-3-line"></i></a>
          </li>

          <li class="active">
            <a href="#" data-title="Home"><i class="ri-home-8-line"></i></a>
          </li>
          <li>
            <a href="settings.php" data-title="Settings"><i class="ri-settings-line"></i></a>
          </li>
          <li>
            <a href="auth/logout.php?logout_id=<?php echo $row2['user_id'] ?>"
              onclick="return confirm('Are you sure you want to logout from you accouont?')" data-title="Logout"><i
                class="ri-shut-down-line"></i></a>
          </li>
          <li class="chat-sidebar-profile">
            <button type="button" class="chat-sidebar-profile-toggle">
              <img src="auth/assets/images/<?php echo $row2['img']; ?>" alt="" />
            </button>
            <ul class="chat-sidebar-profile-dropdown">
              <li>
                <a href="settings.php"><i class="ri-user-line"></i> Profile</a>
              </li>
              <li>
                <a href="auth/logout.php?logout_id=<?php echo $row2['user_id'] ?>"
                  onclick="return confirm('Are you sure you want to logout from you accouont?')"><i
                    class="ri-logout-box-line"></i> Logout</a>
              </li>
            </ul>
          </li>
        </ul>
      </aside>
      <!-- end: Sidebar -->
      <!-- start: Content -->
      <div class="chat-content">
        <!-- start: Content side -->
        <div class="content-sidebar">
          <div class="content-sidebar-title">GCE SPECO</div>
          <form action="" class="content-sidebar-form">
            <input type="search" class="content-sidebar-input searchInput searchButton" placeholder="Search..." />
            <button type="button" class="content-sidebar-submit ">
              <i class="ri-search-line"></i>
            </button>
          </form>
          <div class="content-messages">
            <ul class="content-messages-list">

              <li>
                <a href="#" data-conversation="#conversation-1">
                  <img class="content-message-image" src="./" alt="" />
                  <span class="content-message-info">
                    <span class="content-message-name">A LEVEL</span>
                    <span class="content-message-text">Lorem ipsum dolor sit amet consectetur.</span>
                  </span>
                  <span class="content-message-more">
                    <span class="content-message-unread">5</span>
                    <span class="content-message-time">12:30</span>
                  </span>
                </a>
              </li>




            </ul>
          </div>
        </div>
        <!-- end: Content side -->
        <!-- start: Conversation -->
        <div class="conversation conversation-default">
          <i class="ri-chat-3-line"></i>
          <p>Select chat and view conversation!</p>
        </div>
        <div class="conversation active" id="conversation-1">
          <header>
            <nav style="padding: 10px 20px;" class="bg-white border-gray-200 px-4 lg:px-6 py-2.5 dark:bg-teal-900 ">
              <div class="flex flex-wrap justify-between items-center mx-auto max-w-screen-xl">
                <a href="" class="flex items-center">
                  <img src="auth/assets/images/<?php echo $row2['img']; ?>"
                    class="mr-3 h-9 w-8 sm:h-9 chat-sidebar-profile-toggle rounded-full" style="margin-right: 10px;"
                    alt="photo" />
                  <span
                    class="self-center text-xl font-semibold whitespace-nowrap dark:text-white capitalize "><?php echo $row2['name']; ?></span>
                </a>
                <div class="flex items-center lg:order-2">


                  <button data-collapse-toggle="mobile-menu-2" type="button"
                    class="inline-flex items-center p-2 ml-1 text-sm text-gray-500 rounded-lg lg:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600"
                    aria-controls="mobile-menu-2" aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                      <path fill-rule="evenodd"
                        d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                        clip-rule="evenodd"></path>
                    </svg>
                    <svg class="hidden w-6 h-6" fill="currentColor" viewBox="0 0 20 20"
                      xmlns="http://www.w3.org/2000/svg">
                      <path fill-rule="evenodd"
                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                        clip-rule="evenodd"></path>
                    </svg>
                  </button>
                </div>

              </div>
            </nav>
          </header>
          <div class="section overflow-x-scroll flex-1 flex content-center "
            style="flex-direction: column; padding: 0 5px; ">
            <div class="post-container " style="margin-top: 10px;">

              <div class="header">
                <div class="logo">IAF</div>
                <div class="account-info">
                  <div class="account-name">
                    Indian Air Force
                    <div class="verified-badge">✓</div>
                  </div>
                  <div class="official-text">Official Account</div>
                </div>
              </div>

              <div class="image-container">
                <img class="main-image" src="mr.jpg" alt="Indian Air Force formation">
                <div class="image-overlay">
                  <div class="image-title">Fly to the sky...</div>
                  <div class="image-subtitle">Excellence. Strength. Precision.</div>
                </div>
              </div>

              <div class="post-content">

                <div class="caption">
                  The Indian Air Force proudly presents its elite squadron of fighter aircraft and brave personnel in
                  formation. This display of strength and precision represents our commitment to safeguarding Indian
                  airspace.
                </div>

                <div class="hashtags">
                  #IndianAirForce #TouchTheSky #DefendersOfIndia #IAFPride
                </div>

                <div class="post-meta">
                  <div class="engagement">
                    <div class="engagement-item">
                      <span class="engagement-icon">👍</span> 6,969
                    </div>
                    <div class="engagement-item">
                      <span class="engagement-icon">💬</span> 69
                    </div>
                  </div>
                  <div class="timestamp">4 hours ago</div>
                </div>
              </div>








            </div>
            <div class="post-container" style="margin-top: 10px;">
              <div class="header">
                <div class="logo">IAF</div>
                <div class="account-info">
                  <div class="account-name">
                    Indian Air Force
                    <div class="verified-badge">✓</div>
                  </div>
                  <div class="official-text">Official Account</div>
                </div>
              </div>

              <div class="image-container">
                <img class="main-image" src="mr.jpg" alt="Indian Air Force formation">
                <div class="image-overlay">
                  <div class="image-title">Fly to the sky...</div>
                  <div class="image-subtitle">Excellence. Strength. Precision.</div>
                </div>
              </div>

              <div class="post-content">
                <div class="caption">
                  The Indian Air Force proudly presents its elite squadron of fighter aircraft and brave personnel in
                  formation. This display of strength and precision represents our commitment to safeguarding Indian
                  airspace.
                </div>

                <div class="hashtags">
                  #IndianAirForce #TouchTheSky #DefendersOfIndia #IAFPride
                </div>

                <div class="post-meta">
                  <div class="engagement">
                    <div class="engagement-item">
                      <span class="engagement-icon">👍</span> 6,969
                    </div>
                    <div class="engagement-item">
                      <span class="engagement-icon">💬</span> 69
                    </div>
                  </div>
                  <div class="timestamp">4 hours ago</div>
                </div>
              </div>
            </div>
            <div class="post-container" style="margin-top: 10px;">
              <div class="header">
                <div class="logo">IAF</div>
                <div class="account-info">
                  <div class="account-name">
                    Indian Air Force
                    <div class="verified-badge">✓</div>
                  </div>
                  <div class="official-text">Official Account</div>
                </div>
              </div>

              <div class="image-container">
                <img class="main-image" src="mr.jpg" alt="Indian Air Force formation">
                <div class="image-overlay">
                  <div class="image-title">Fly to the sky...</div>
                  <div class="image-subtitle">Excellence. Strength. Precision.</div>
                </div>
              </div>

              <div class="post-content">
                <div class="caption">
                  The Indian Air Force proudly presents its elite squadron of fighter aircraft and brave personnel in
                  formation. This display of strength and precision represents our commitment to safeguarding Indian
                  airspace.
                </div>

                <div class="hashtags">
                  #IndianAirForce #TouchTheSky #DefendersOfIndia #IAFPride
                </div>

                <div class="post-meta">
                  <div class="engagement">
                    <div class="engagement-item">
                      <span class="engagement-icon">👍</span> 6,969
                    </div>
                    <div class="engagement-item">
                      <span class="engagement-icon">💬</span> 69
                    </div>
                  </div>
                  <div class="timestamp">4 hours ago</div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
      <!-- end: Conversation -->
    </div>
    <!-- end: Content -->
    </div>
  </section>
  <script>
    const successBox = document.querySelector('.success-box');


    function setToast() {
      successBox.style.display = 'flex';

      setTimeout(() => {
        // errorText.textContent = data
        successBox.style.display = "none";
      }, 1500);
    }
    window.addEventListener('load', () => {
      setToast();
    })

  </script>
  <!-- end: Chat -->

  <script src="script.js"></script>
  <script src="include/user.js"></script>
  <script src="include/chat.js"></script>
</body>

</html>