<?php
include("include/config.php");

session_start();
if (!isset($_SESSION['admin_id'])) {
  header("location: admin/index.php");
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
  <script src="auth/tailwind.js"></script>
  <title>Chat</title>

</head>
<?php
$chat_id = mysqli_real_escape_string($conn, $_GET['group']);
$sql = mysqli_query($conn, "SELECT * FROM users WHERE user_id = {$chat_id}");
if (mysqli_num_rows($sql) > 0) {
  $row = mysqli_fetch_assoc($sql);

}

?>

<?php
include_once "include/config.php";
$user_id = mysqli_real_escape_string($conn, $_SESSION['admin_id']);
$sql2 = mysqli_query($conn, "SELECT * FROM admin_hub WHERE admin_id = {$user_id}");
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
        <div class="ms-3 text-sm font-normal">Welcome back <b><?php echo $row2['password']; ?></b></div>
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
          <li class="active">
            <a href="#" data-title="Chats"><i class="ri-chat-3-line"></i></a>
          </li>

          <li>
            <a href="post.php" data-title="Home"><i class="ri-home-8-line"></i></a>
          </li>
          <li>
            <a href="#" data-title="Settings"><i class="ri-settings-line"></i></a>
          </li>
          <li>
            <a href="auth/logout_admin.php?logout_id=<?php echo $row2['admin_id'] ?>"
              onclick="return confirm('Are you sure you want to logout from you accouont?')" data-title="Logout"><i
                class="ri-shut-down-line"></i></a>
          </li>
          <li class="chat-sidebar-profile">
            <button type="button" class="chat-sidebar-profile-toggle">
              <img src="<?php echo $row2['img']; ?>" alt="" />
            </button>
            <ul class="chat-sidebar-profile-dropdown">
              <li>
                <a href="settings.php"><i class="ri-user-line"></i> Profile</a>
              </li>
              <li>
                <a href="auth/logout_admin.php?logout_id=<?php echo $row2['admin_id'] ?>"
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
          <div class="conversation-top">
            <button type="button" class="conversation-back">
              <i class="ri-arrow-left-line"></i>
            </button>
            <div class="conversation-user">
              <img class="conversation-user-image" src=" auth/assets/images/<?php echo $row['img']; ?>" alt="" />
              <div>
                <div class="conversation-user-name"> <?php echo $row['name']; ?></div>
                <div class="conversation-user-status online"><?php echo $row['status']; ?></div>
              </div>
            </div>
            <div class="conversation-buttons">
              <button type="button" class="b1" title="join this group"><i class="ri-user-add-fill">
                  <span class="text-sm">join</span>
                </i></button>
              <button type="button"><i class="ri-vidicon-line"></i></button>
              <button type="button">
                <i class="ri-user-community-line"></i>
              </button>
            </div>
          </div>
          <div class="conversation-main">
            <ul class="conversation-wrapper chat-box">
              <div class="coversation-divider"><span>Today</span></div>


            </ul>
          </div>
          <?php
          $user_id = mysqli_real_escape_string($conn, $_GET['group']);

          ?>
          <form action="" method="post" class="conversation-form typing-area">
            <input type="text" name="outgoing_id" value="<?php echo $_SESSION['admin_id']; ?>" hidden>

            <input type="text" name="incoming_id" value="<?php echo $user_id; ?>" hidden>

            <button type="button" class="conversation-form-button">
              <i class="ri-emotion-line"></i>
            </button>
            <div class="conversation-form-group">
              <textarea id="conversation-form-input" class="conversation-form-input input-field" required rows="1"
                placeholder="Type here..." name="message"></textarea>
              <button type="button" class="conversation-form-record">
                <i class="ri-mic-line"></i>
              </button>
            </div>
            <button type="submit " class="conversation-form-button conversation-form-submit button">
              <i class="ri-send-plane-2-line"></i>
            </button>
          </form>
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
  <script src="include/admin_user.js"></script>

  <script type="text/javascript">
    $(document).ready(function () {
      $("#conversation-form-input").emojioneArea({
        pickerPosition: "top",
        tonesStyle: "bullet",
      });
    });


  </script>
  <script src="include/admin_chat.js"></script>

</body>

</html>