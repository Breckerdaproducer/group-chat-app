<?php
session_start();
if (isset($_SESSION['user_id'])) {
  include_once "config.php";
  $outgoing_id = mysqli_real_escape_string($conn, $_POST['outgoing_id']);
  $incoming_id = mysqli_real_escape_string($conn, $_POST['incoming_id']);
  $output = "";

  $sql2 = "SELECT * FROM admin_hub where admin_id = $incoming_id";
  $result2 = mysqli_query($conn, $sql2);
  $row2 = mysqli_fetch_array($result2);




  $sql = "SELECT * FROM messages
            LEFT JOIN users ON users.user_id = messages.outgoing_msg_id
            WHERE (outgoing_msg_id = {$outgoing_id} AND incoming_msg_id = {$incoming_id})
            OR (outgoing_msg_id = {$incoming_id} AND incoming_msg_id = {$outgoing_id}) ORDER BY msg_id";
  $query = mysqli_query($conn, $sql);


  if (mysqli_num_rows($query) > 0) {
    while ($row = mysqli_fetch_assoc($query)) {
      if ($row['incoming_msg_id'] === $incoming_id) {
        $output .= '<li class="conversation-item">

                <div class="conversation-item-content">

                  <div class="conversation-item-wrapper">
                    <div class="conversation-item-box">
                      <div class="conversation-item-text">
                        <p>
                          ' . $row['msg'] . '
                        </p>
                        <div class="conversation-item-time">12:30</div>
                      </div>
                      <div class="conversation-item-dropdown">
                        <button type="button" class="conversation-item-dropdown-toggle">
                          <i class="ri-more-2-line"></i>
                        </button>
                        <ul class="conversation-item-dropdown-list">
                          <li>
                            <a href="#"><i class="ri-share-forward-line"></i>
                              Forward</a>
                          </li>
                          <li>
                            <a href="#"><i class="ri-delete-bin-line"></i> Delete</a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </li>';
      } else {
        $output .= '<li class="conversation-item me">
                <div class="conversation-item-side">
                  <img class="conversation-item-image" src="' . $row2['img'] . '" alt="" />
                </div>
                <div class="conversation-item-content">
                  <div class="conversation-item-wrapper">
                    <div class="conversation-item-box">
                      <div class="conversation-item-text">
                        <p>
                          ' . $row['msg'] . '
                        </p>
                        <div class="conversation-item-time">12:30</div>
                      </div>
                      <div class="conversation-item-dropdown">
                        <button type="button" class="conversation-item-dropdown-toggle">
                          <i class="ri-more-2-line"></i>
                        </button>
                        <ul class="conversation-item-dropdown-list">
                          <li>
                            <a href="#"><i class="ri-share-forward-line"></i>
                              Forward</a>
                          </li>
                          <li>
                            <a href="#"><i class="ri-delete-bin-line"></i> Delete</a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>


                </div>
              </li>';
      }
    }
    echo $output;
  }
} else {
  header("../login.php");
}

?>