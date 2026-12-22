<?php
set_time_limit(3600); 
ini_set("display_errors",0);

function getBody($uid, $imap, $force_text=false){
    if ($force_text) {
        $body = get_part($imap, $uid, "TEXT/PLAIN");
    }else{
		$body = get_part($imap, $uid, "TEXT/HTML");
		// if HTML body is empty, try getting text body
		if($body == ""){
			$body = get_part($imap, $uid, "TEXT/PLAIN");
		}
	}
    return $body;
}

function get_part($imap, $uid, $mimetype, $structure = false, $partNumber = false){
    if (!$structure){
        $structure = imap_fetchstructure($imap, $uid, FT_UID);
    }
    if ($structure){
        if ($mimetype == get_mime_type($structure)) {
            if (!$partNumber) {
                $partNumber = 1;
            }
            $text = imap_fetchbody($imap, $uid, $partNumber, FT_UID);
            switch ($structure->encoding) {
                case 3:
                    return imap_base64($text);
                case 4:
                    return imap_qprint($text);
                default:
                    return $text;
            }
        }

        // multipart
        if ($structure->type == 1) {
            foreach ($structure->parts as $index => $subStruct) {
                $prefix = "";
                if ($partNumber) {
                    $prefix = $partNumber . ".";
                }
                $data = get_part($imap, $uid, $mimetype, $subStruct, $prefix . ($index + 1));
                if ($data) {
                    return $data;
                }
            }
        }
    }
    return false;
}

function get_mime_type($structure){
    $primaryMimetype = ["TEXT", "MULTIPART", "MESSAGE", "APPLICATION", "AUDIO", "IMAGE", "VIDEO", "OTHER"];

    if($structure->subtype){
        return $primaryMimetype[(int)$structure->type] . "/" . $structure->subtype;
    }
    return "TEXT/PLAIN";
}
//$emails = false;
// $hostname = '{imap.gmail.com:993/imap/ssl}INBOX';
$hostname = '{imap.gmail.com:993/imap/ssl/novalidate-cert}INBOX';
if(sizeof($_POST)>0 && !empty($_POST['folder'])){
// 	$hostname = '{imap.gmail.com:993/imap/ssl}'.$_POST['folder'];
	$hostname = '{imap.gmail.com:993/imap/ssl/novalidate-cert}'.$_POST['folder'];
}
/* connect to gmail with your credentials */
$username = 'lenstax006@gmail.com'; 
$password = 'Azim*1234';
// $username = 'akash.dsr@gmail.com'; 
// $password = 'Aakash@123';

/* try to connect */
$inbox = imap_open($hostname,$username,$password) or die('Cannot connect to Mail Server: ' . imap_last_error());
$emails = imap_search($inbox, 'ALL');
/*$folders = imap_list($inbox, "{imap.gmail.com:993/imap/ssl}", "*");
echo "<ul>";
foreach ($folders as $folder) {
    $folder = str_replace("{imap.gmail.com:993/imap/ssl}", "", imap_utf7_decode($folder));
    echo '<li>' . $folder . '</li>';
}
echo "</ul>";*/
?>