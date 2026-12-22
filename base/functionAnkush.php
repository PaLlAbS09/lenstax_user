<?php
	class commonFunctionAnkush
	{	
		/* CONNECTION CLASS START */ 
		function connectionDatabase()  
		{
			$connection = mysqli_connect("localhost","lenstaxuser_testcrm_user","DF%^&*&^%$dfg75QWE","lenstaxuser_testcrm_db");    
			return $connection; 
		}
		/* CONNECTION CLASS END */ 
			
		/* PASSWORD ENCRYPTION FUNCTION START */
		function dataEncryption($value)
		{
			$plaintext = base64_encode($value);
			$firstEncode = urlencode($plaintext);
			$secondEncode = base64_encode($firstEncode);
			 
			return $secondEncode;
		}
		/* PASSWORD ENCRYPTION FUNCTION END */
		
		/* PASSWORD DECRYPTION FUNCTION START */
		function dataDecryption($value)
		{
			$firstDecode = base64_decode($value);
			$secondDecode = urldecode($firstDecode);
			$decode = base64_decode($secondDecode);
			
			return $decode;
		}
		/* PASSWORD DECRYPTION FUNCTION END */

		/* IMAGE RESIZE FUNCTION START */
		function img_resize($target, $newcopy, $w, $h, $ext)
		{
			list($w_orig, $h_orig) = getimagesize($target);
			$scale_ratio = $w_orig / $h_orig;
			$img = "";
			$ext = strtolower($ext);
			if ($ext == "gif")
			{ 
			  $img = imagecreatefromgif($target);
			}
			else if($ext =="png")
			{ 
			  $img = imagecreatefrompng($target);
			}
			else
			{ 
			  $img = imagecreatefromjpeg($target);
			}
			$tci = imagecreatetruecolor($w, $h);
			imagecopyresampled($tci, $img, 0, 0, 0, 0, $w, $h, $w_orig, $h_orig);
			imagejpeg($tci, $newcopy, 90);
		}
		/* IMAGE RESIZE FUNCTION END */

		/* SELECT QUERY USING WHERE CLAUSE CLASS START */
		function selectWhereQuery($column,$tableName,$whereClause)
		{
			$connection = $this->connectionDatabase(); 
			$myArray = array();
			$query = mysqli_query($connection,"select ".$column." from ".$tableName." where ".$whereClause);
			while($result = mysqli_fetch_assoc($query))
			{
				$myArray[] = $result;
			}
			return $myArray;
		}
		/* SELECT QUERY USING WHERE CLAUSE CLASS END */

		/* SELECT QUERY USING WHERE CLAUSE FOR NUM ROWS CLASS START */
		function selectWhereQueryNumRows($column,$tableName,$whereClause) 
		{
			$connection = $this->connectionDatabase();
			$query = mysqli_query($connection,"select ".$column." from ".$tableName." where ".$whereClause);
			$return = mysqli_num_rows($query);
			return $return;
		}
		/* SELECT QUERY USING WHERE CLAUSE FOR NUM ROWS CLASS END */

		/* SELECT QUERY WITHOUT WHERE CLAUSE FOR NUM ROWS CLASS START */
		function selectQuery($column,$tableName)
		{
			$connection = $this->connectionDatabase();
			$myArray = array();
			$query = mysqli_query($connection,"select ".$column." from ".$tableName); 
			while($result = mysqli_fetch_assoc($query))
			{
				$myArray[] = $result;
			}
			return $myArray;
		}
		/* SELECT QUERY WITHOUT WHERE CLAUSE FOR NUM ROWS CLASS END */

		/* INSERT QUERY CLASS START */
		function insertQuery($tableName,$value)
		{
			$connection = $this->connectionDatabase();
			$query = mysqli_query($connection,"insert into ".$tableName." set ".$value); 
			return $query;
		}
		/* INSERT QUERY CLASS END */ 
		
		/* UPDATE QUERY CLASS START */
		function updateQuery($column,$tableName,$whereClause)
		{
			$connection = $this->connectionDatabase();
			$query = mysqli_query($connection,"update ".$tableName." set ".$column." where ".$whereClause);
			return $query;
		}
		/* UPDATE QUERY CLASS END */
		 
		/* DELETE QUERY CLASS START */
		function deleteQuery($tableName,$whereClause) 
		{
			$connection = $this->connectionDatabase();
			$query = mysqli_query($connection,"delete from ".$tableName." where ".$whereClause);
			return $query;
		}
		/* DELETE QUERY CLASS END */

		/* Fetch IP START*/
		function get_client_ip() 
		{
		    $ipaddress = '';
		    if (getenv('HTTP_CLIENT_IP'))
		    {
		        $ipaddress = getenv('HTTP_CLIENT_IP');
		    }
		    else if(getenv('HTTP_X_FORWARDED_FOR'))
		    {
		        $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
		    }
		    else if(getenv('HTTP_X_FORWARDED'))
		    {
		        $ipaddress = getenv('HTTP_X_FORWARDED');
		    }
		    else if(getenv('HTTP_FORWARDED_FOR'))
		    {
		        $ipaddress = getenv('HTTP_FORWARDED_FOR'); 
		    }
		    else if(getenv('HTTP_FORWARDED'))
		    {
		       $ipaddress = getenv('HTTP_FORWARDED');
		    }
		    else if(getenv('REMOTE_ADDR'))
		    {
		        $ipaddress = getenv('REMOTE_ADDR'); 
		    }
		    else
		    {
		        $ipaddress = 'UNKNOWN';
		    }
		    return $ipaddress;
		}
		/* Fetch IP END*/

		/* INSERT LOG DETAILS CLASS START */
		function insertLogDetails($userId,$logType,$logDetails) 
		{
			$connection = $this->connectionDatabase();
			// $query = mysqli_query($connection,"insert into crm_log_table set user_id='".$userId."',log_type='".$logType."',log_details='".$logDetails."',ip='".$ip."',operation_date_time='".$operationDateTime."'"); 

			$operationDateTime = date('Y-m-d H:i:s');
			$ip = $this->get_client_ip();
			$insert = $this->insertQuery("crm_log_table","user_id='".$userId."',log_type='".$logType."',log_details='".$logDetails."',ip='".$ip."',operation_date_time='".$operationDateTime."'");

			if ($insert)
			{
				return 1;
			}
			else
			{
				return 0;
			}
		}
		/* INSERT LOG DETAILS CLASS END */
	}
?> 