<?php
while ($row = mysqli_fetch_assoc($sql)) {
  $sql2 = "SELECT * FROM groups";
  $query2 = mysqli_query($conn, $sql2);
  $row2 = mysqli_fetch_assoc($query2);
  if (mysqli_num_rows($query2) > 0) {
    $result = $row2['groupName'];
  } else {
    $result = "No message available";
  }

  (strlen($result) > 28) ? $msg = substr($result, 0, 28) : $msg = $result;



  $output .= '
   <li style="margin-bottom:10px;">
                <a href="home.php?group=' . $row['id'] . '" data-conversation="#conversation-1" class="text-slate-800 flex w-full items-center rounded-md p-3 transition-all hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                  <img style="margin-right:10px;" class=" relative inline-block h-12 w-12 !rounded-full  object-cover object-center " src="assets/groupImg/' . $row['icon'] . '" alt="" />
                  <span class="content-message-info">
                    <span class=" text-slate-800 font-medium">' . $row['groupName'] . '</span>
                    <span class="content-message-text">Lorem ipsum dolor sit amet consectetur.</span>
                  </span>
                  <span class="content-message-more">
                    <span class="content-message-unread">5</span>
                    <span class="content-message-time">12:30</span>
                  </span>
                </a>
              </li>
   ';
  // <a href="chat.php?user_id='.$row['id'].'"  style=" border: 1px solid #666; border-radius: 8px; background:rgba(255, 255, 255, 0.69); ">
  //            <div class="content">
  //            <div class="details">

  //               <span>'. $row['email'] .'</span>

  //            </div>
  //            </div>
  //            </a>           

}
?>