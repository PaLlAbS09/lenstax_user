<?php
session_start();

// Ensure you replace this with the script that connects your database
// and provides the `$conn` object in your CRM.
include_once("../base/databaseConnection.php"); 

if (!isset($_SESSION['userDataLenstaxCrm']['user_id'])) {
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

$action = $_POST['action'] ?? '';
$current_user_id = $_SESSION['userDataLenstaxCrm']['user_id'];

if ($action == 'get_contacts') {
    // 1. Get Group Chat Info
    $group_read_q = mysqli_query($conn, "SELECT last_read_at FROM group_chat_reads WHERE user_id = '$current_user_id'");
    $last_read_at = '1970-01-01 00:00:00';
    if ($group_read_q && $row_read = mysqli_fetch_assoc($group_read_q)) {
        $last_read_at = $row_read['last_read_at'];
    }
    
    $group_stats_q = mysqli_query($conn, "SELECT 
        (SELECT COUNT(*) FROM chat_messages WHERE receiver_id = 'group_chat' AND created_at > '$last_read_at' AND sender_id != '$current_user_id') as unread,
        (SELECT MAX(created_at) FROM chat_messages WHERE receiver_id = 'group_chat') as last_message_time,
        (SELECT message FROM chat_messages WHERE receiver_id = 'group_chat' ORDER BY created_at DESC LIMIT 1) as last_message,
        (SELECT message_type FROM chat_messages WHERE receiver_id = 'group_chat' ORDER BY created_at DESC LIMIT 1) as last_message_type
    ");
    
    $contacts = [];
    if ($group_stats_q && $group_stats = mysqli_fetch_assoc($group_stats_q)) {
        $contacts[] = [
            'user_id' => 'group_chat',
            'first_name' => 'LENSTAX',
            'last_name' => 'FAMILY (Group)',
            'image_file' => '',
            'unread' => $group_stats['unread'] ?? 0,
            'last_message_time' => $group_stats['last_message_time'],
            'last_message' => $group_stats['last_message'],
            'last_message_type' => $group_stats['last_message_type']
        ];
    }
    
    // 2. Get User Contacts
    $query = "
        SELECT u.user_id, u.first_name, u.last_name, u.image_file,u.gender, 
               (SELECT COUNT(*) FROM chat_messages c WHERE c.sender_id = u.user_id AND c.receiver_id = '$current_user_id' AND c.is_read = 0) as unread,
               (SELECT MAX(created_at) FROM chat_messages c WHERE (c.sender_id = u.user_id AND c.receiver_id = '$current_user_id') OR (c.sender_id = '$current_user_id' AND c.receiver_id = u.user_id)) as last_message_time,
               (SELECT message FROM chat_messages c WHERE (c.sender_id = u.user_id AND c.receiver_id = '$current_user_id') OR (c.sender_id = '$current_user_id' AND c.receiver_id = u.user_id) ORDER BY created_at DESC LIMIT 1) as last_message,
               (SELECT message_type FROM chat_messages c WHERE (c.sender_id = u.user_id AND c.receiver_id = '$current_user_id') OR (c.sender_id = '$current_user_id' AND c.receiver_id = u.user_id) ORDER BY created_at DESC LIMIT 1) as last_message_type
        FROM user_table u 
        WHERE u.status='ACTIVE' AND u.user_id != '$current_user_id'
        ORDER BY last_message_time DESC, u.first_name ASC
    ";
    $result = mysqli_query($conn, $query);
    while($row = mysqli_fetch_assoc($result)) {
        $contacts[] = $row;
    }
    echo json_encode($contacts);
    exit;
}

if ($action == 'get_messages') {
    $receiver_id = mysqli_real_escape_string($conn, $_POST['receiver_id']);
    
    if ($receiver_id === 'group_chat') {
        // Mark group chat as read for this user
        $check_read = mysqli_query($conn, "SELECT user_id FROM group_chat_reads WHERE user_id='$current_user_id'");
        if(mysqli_num_rows($check_read) > 0) {
            mysqli_query($conn, "UPDATE group_chat_reads SET last_read_at=CURRENT_TIMESTAMP WHERE user_id='$current_user_id'");
        } else {
            mysqli_query($conn, "INSERT INTO group_chat_reads (user_id, last_read_at) VALUES ('$current_user_id', CURRENT_TIMESTAMP)");
        }
        
        $query = "SELECT c.*, u.first_name, u.last_name FROM chat_messages c LEFT JOIN user_table u ON c.sender_id = u.user_id WHERE c.receiver_id='group_chat' ORDER BY c.created_at ASC";
        $result = mysqli_query($conn, $query);
        $messages = [];
        while($row = mysqli_fetch_assoc($result)) {
            $messages[] = $row;
        }
    } else {
        // Mark messages as read
        mysqli_query($conn, "UPDATE chat_messages SET is_read=1, read_at=CURRENT_TIMESTAMP WHERE sender_id='$receiver_id' AND receiver_id='$current_user_id' AND is_read=0");
    
        $query = "SELECT * FROM chat_messages WHERE (sender_id='$current_user_id' AND receiver_id='$receiver_id') OR (sender_id='$receiver_id' AND receiver_id='$current_user_id') ORDER BY created_at ASC";
        $result = mysqli_query($conn, $query);
        $messages = [];
        while($row = mysqli_fetch_assoc($result)) {
            $messages[] = $row;
        }
    }
    echo json_encode($messages);
    exit;
}

if ($action == 'send_message') {
    $receiver_id = mysqli_real_escape_string($conn, $_POST['receiver_id']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    
    $query = "INSERT INTO chat_messages (sender_id, receiver_id, message_type, message) VALUES ('$current_user_id', '$receiver_id', 'text', '$message')";
    mysqli_query($conn, $query);
    echo "success";
    exit;
}

if ($action == 'upload_file') {
    $receiver_id = mysqli_real_escape_string($conn, $_POST['receiver_id']);
    $type = mysqli_real_escape_string($conn, $_POST['type']); // 'image', 'file', 'voice'
    
    if(isset($_FILES['file'])) {
        $file_name = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "", basename($_FILES['file']['name']));
        if($type == 'voice') {
            $file_name = time() . '_voice.webm';
        }
        $target_path = "../chat_uploads/" . $file_name;
        
        if (!file_exists('../chat_uploads')) {
            mkdir('../chat_uploads', 0777, true);
        }

        if(move_uploaded_file($_FILES['file']['tmp_name'], $target_path)) {
            $query = "INSERT INTO chat_messages (sender_id, receiver_id, message_type, file_path) VALUES ('$current_user_id', '$receiver_id', '$type', 'chat_uploads/$file_name')";
            mysqli_query($conn, $query);
        }
    }
    exit;
}
?>