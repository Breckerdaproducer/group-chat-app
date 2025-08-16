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
  <title>Settings</title>
  <link rel="stylesheet" href="settings.css">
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

          <li>
            <a href="post.php" data-title="Home"><i class="ri-home-8-line"></i></a>
          </li>
          <li class="active">
            <a href="" data-title="Settings"><i class="ri-settings-line"></i></a>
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
          <div class="container">
            <h1>Account Settings</h1>

            <div class="card">
              <div class="tabs-container">
                <!-- Sidebar -->
                <div class="tab-sidebar">
                  <nav class="tab-nav">
                    <a class="tab-nav-item active" data-tab-target="account-general">
                      General
                    </a>
                    <a class="tab-nav-item" data-tab-target="account-change-password">
                      Change Password
                    </a>
                    <a class="tab-nav-item" data-tab-target="account-info"> Info </a>
                  </nav>
                </div>

                <!-- Content -->
                <div class="tab-content">
                  <!-- General Tab -->
                  <div id="account-general" class="tab-panel active">
                    <div class="form-section">
                      <div class="profile-container">
                        <img src="auth/assets/images/<?php echo $row2['img']; ?>" alt="Profile" class="profile-image" />
                        <div class="profile-actions">
                          <label class="btn btn-outline">
                            Upload new photo
                            <input type="file" class="file-upload" />
                          </label>
                          <button class="btn btn-secondary">Reset</button>
                          <div class="form-text">
                            Allowed JPG, GIF or PNG. Max size of 800K
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="form-section">
                      <div class="form-group">
                        <label class="form-label">Username</label>
                        <input type="text" value="<?php echo $row2['user_id']; ?>" readonly class="form-control" />
                      </div>

                      <div class="form-group">
                        <label class="form-label">Name</label>
                        <input type="text" value="<?php echo $row2['name']; ?>" class="form-control" />
                      </div>

                      <div class="form-group">
                        <label class="form-label">E-mail</label>
                        <input type="email" value="<?php echo $row2['email']; ?>" class="form-control" />
                      </div>
                    </div>
                  </div>

                  <!-- Change Password Tab -->
                  <div id="account-change-password" class="tab-panel">
                    <div class="form-section">
                      <div class="form-group">
                        <label class="form-label">Current password</label>
                        <input type="password" class="form-control" />
                      </div>

                      <div class="form-group">
                        <label class="form-label">New password</label>
                        <input type="password" class="form-control" />
                      </div>

                      <div class="form-group">
                        <label class="form-label">Repeat new password</label>
                        <input type="password" class="form-control" />
                      </div>
                    </div>
                  </div>

                  <!-- Info Tab -->
                  <div id="account-info" class="tab-panel">
                    <div class="form-section">
                      <h2>Contacts</h2>

                      <div class="form-group">
                        <label class="form-label">Phone</label>
                        <input type="text" value="+0 (123) 456 7891" class="form-control" />
                      </div>

                      <div class="form-group">
                        <label class="form-label">Level of Examination</label>
                        <input type="text" class="form-control" />
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Action Buttons -->
            <div class="button-container">
              <button type="button" class="btn btn-secondary">Cancel</button>
              <button type="button" class="btn btn-primary">Save changes</button>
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
    document.addEventListener("DOMContentLoaded", function () {
      const tabLinks = document.querySelectorAll(".tab-nav-item");

      tabLinks.forEach((tab) => {
        tab.addEventListener("click", () => {
          // Hide all panels
          const panels = document.querySelectorAll(".tab-panel");
          panels.forEach((panel) => {
            panel.classList.remove("active");
          });

          // Deactivate all tabs
          tabLinks.forEach((t) => {
            t.classList.remove("active");
          });

          // Activate clicked tab
          tab.classList.add("active");

          // Show corresponding panel
          const targetId = tab.getAttribute("data-tab-target");
          const targetPanel = document.getElementById(targetId);
          targetPanel.classList.add("active");
        });
      });
    });
  </script>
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