<?php
    ob_start();
    session_start();
    include '../base/databaseConnection.php';

    $roles = $_POST['roles'];
    $branch = isset($_POST['branch']) ? $_POST['branch'] : '';

    $branchSql = "";
    if($branch != "") {
        $branchSql = " AND branch_id = '$branch'";
    }

    if($roles != "")
    {
        $roleArray = explode(',', $roles);
        $rolesStr = implode("','", $roleArray);
        
        if($roleArray[0] > 1000)
        {
            $selectUser = mysqli_query($conn, "select * from user_table where status='ACTIVE' $branchSql and user_id in ('".$rolesStr."') ORDER BY first_name ASC");
        }
        else
        {
            $selectUser = mysqli_query($conn, "select * from user_table where status='ACTIVE' $branchSql and user_id not in ('1000001','1000029') and user_roll in ('".$rolesStr."') ORDER BY first_name ASC");
        }
    }
    else
    {
        $selectUser = mysqli_query($conn, "select * from user_table where status='ACTIVE' $branchSql and user_id not in ('1000001','1000029') ORDER BY first_name ASC");
    }

    while($rowUser = mysqli_fetch_array($selectUser))
    {
        $selectDesignation = mysqli_query($conn,"SELECT * from role_master where id='".$rowUser['user_roll']."'");
        $rowDesignation = mysqli_fetch_array($selectDesignation);
        $name = strtoupper($rowUser['first_name'])." ".strtoupper($rowUser['last_name']);
        $role = strtoupper($rowDesignation['role']);
        echo '<option value="'.$rowUser['user_id'].'" data-name="'.$name.'" data-role="'.$role.'">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$name." (".$role.")".'</option>';
    }
?>