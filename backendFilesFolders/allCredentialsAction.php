<?php
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../logout'>";
	}
	else
	{
		include '../base/databaseConnection.php';

		// Auto-create the all_credentials table if it does not exist
		$createTable = "CREATE TABLE IF NOT EXISTS `all_credentials` (
			`credential_id`       INT(11)       NOT NULL AUTO_INCREMENT,
			`platform_name`       VARCHAR(255)  NOT NULL,
			`credential_id_val`   VARCHAR(500)  DEFAULT NULL,
			`credential_password` VARCHAR(500)  DEFAULT NULL,
			`credential_url`      VARCHAR(1000) DEFAULT NULL,
			`notes`               TEXT          DEFAULT NULL,
			`category`            VARCHAR(100)  DEFAULT 'General',
			`created_by`          VARCHAR(100)  DEFAULT NULL,
			`created_at`          DATETIME      DEFAULT CURRENT_TIMESTAMP,
			`updated_at`          DATETIME      DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY (`credential_id`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
		mysqli_query($conn, $createTable);

		$action = $_POST['action'] ?? '';

		// ─── LIST ────────────────────────────────────────────────────────
		if($action == 'list')
		{
			$search   = mysqli_real_escape_string($conn, strip_tags($_POST['search']   ?? ''));
			$category = mysqli_real_escape_string($conn, strip_tags($_POST['category'] ?? ''));

			$where = "WHERE 1=1";
			if($search != '')
			{
				$where .= " AND (platform_name LIKE '%$search%' OR credential_id_val LIKE '%$search%' OR notes LIKE '%$search%')";
			}
			if($category != '' && $category != 'All')
			{
				$where .= " AND category = '$category'";
			}

			$result = mysqli_query($conn, "SELECT * FROM all_credentials $where ORDER BY platform_name ASC");
			$rows = array();
			while($row = mysqli_fetch_assoc($result))
			{
				$rows[] = $row;
			}

			$catResult  = mysqli_query($conn, "SELECT DISTINCT category FROM all_credentials ORDER BY category ASC");
			$categories = array();
			while($r = mysqli_fetch_assoc($catResult))
			{
				$categories[] = $r['category'];
			}

			http_response_code(200);
			echo json_encode(array('resp_code' => 200, 'data' => $rows, 'categories' => $categories, 'success' => true));
		}

		// ─── ADD ─────────────────────────────────────────────────────────
		elseif($action == 'add')
		{
			$platform  = mysqli_real_escape_string($conn, strip_tags($_POST['platform_name']       ?? ''));
			$credId    = mysqli_real_escape_string($conn, strip_tags($_POST['credential_id_val']   ?? ''));
			$password  = mysqli_real_escape_string($conn, strip_tags($_POST['credential_password'] ?? ''));
			$url       = mysqli_real_escape_string($conn, strip_tags($_POST['credential_url']      ?? ''));
			$notes     = mysqli_real_escape_string($conn, strip_tags($_POST['notes']               ?? ''));
			$category  = mysqli_real_escape_string($conn, strip_tags($_POST['category']            ?? 'General'));
			$createdBy = mysqli_real_escape_string($conn, strip_tags($_SESSION['userDataLenstaxCrm']['user_full_name'] ?? 'Admin'));

			if($platform != '')
			{
				$sql = "INSERT INTO all_credentials (platform_name, credential_id_val, credential_password, credential_url, notes, category, created_by)
						VALUES ('$platform', '$credId', '$password', '$url', '$notes', '$category', '$createdBy')";
				if(mysqli_query($conn, $sql))
				{
					http_response_code(200);
					echo json_encode(array('resp_code' => 200, 'success' => true, 'message' => 'Credential added successfully.'));
				}
				else
				{
					http_response_code(200);
					echo json_encode(array('resp_code' => 400, 'success' => false, 'message' => 'DB Error: ' . mysqli_error($conn)));
				}
			}
			else
			{
				http_response_code(200);
				echo json_encode(array('resp_code' => 400, 'success' => false, 'message' => 'Platform name cannot be empty.'));
			}
		}

		// ─── GET SINGLE (for Edit) ────────────────────────────────────────
		elseif($action == 'get_single')
		{
			$id = (int)($_POST['credential_id'] ?? 0);
			$result = mysqli_query($conn, "SELECT * FROM all_credentials WHERE credential_id = $id LIMIT 1");
			if($row = mysqli_fetch_assoc($result))
			{
				http_response_code(200);
				echo json_encode(array('resp_code' => 200, 'success' => true, 'data' => $row));
			}
			else
			{
				http_response_code(200);
				echo json_encode(array('resp_code' => 400, 'success' => false, 'message' => 'Record not found.'));
			}
		}

		// ─── UPDATE ───────────────────────────────────────────────────────
		elseif($action == 'update')
		{
			$id        = (int)($_POST['credential_id'] ?? 0);
			$platform  = mysqli_real_escape_string($conn, strip_tags($_POST['platform_name']       ?? ''));
			$credId    = mysqli_real_escape_string($conn, strip_tags($_POST['credential_id_val']   ?? ''));
			$password  = mysqli_real_escape_string($conn, strip_tags($_POST['credential_password'] ?? ''));
			$url       = mysqli_real_escape_string($conn, strip_tags($_POST['credential_url']      ?? ''));
			$notes     = mysqli_real_escape_string($conn, strip_tags($_POST['notes']               ?? ''));
			$category  = mysqli_real_escape_string($conn, strip_tags($_POST['category']            ?? 'General'));

			if($platform != '' && $id > 0)
			{
				$sql = "UPDATE all_credentials SET
							platform_name       = '$platform',
							credential_id_val   = '$credId',
							credential_password = '$password',
							credential_url      = '$url',
							notes               = '$notes',
							category            = '$category'
						WHERE credential_id = $id";
				if(mysqli_query($conn, $sql))
				{
					http_response_code(200);
					echo json_encode(array('resp_code' => 200, 'success' => true, 'message' => 'Credential updated successfully.'));
				}
				else
				{
					http_response_code(200);
					echo json_encode(array('resp_code' => 400, 'success' => false, 'message' => 'DB Error: ' . mysqli_error($conn)));
				}
			}
			else
			{
				http_response_code(200);
				echo json_encode(array('resp_code' => 400, 'success' => false, 'message' => 'Platform name and valid ID are required.'));
			}
		}

		// ─── DELETE ───────────────────────────────────────────────────────
		elseif($action == 'delete')
		{
			$id = (int)($_POST['credential_id'] ?? 0);
			if($id > 0)
			{
				if(mysqli_query($conn, "DELETE FROM all_credentials WHERE credential_id = $id"))
				{
					http_response_code(200);
					echo json_encode(array('resp_code' => 200, 'success' => true, 'message' => 'Credential deleted successfully.'));
				}
				else
				{
					http_response_code(200);
					echo json_encode(array('resp_code' => 400, 'success' => false, 'message' => 'DB Error: ' . mysqli_error($conn)));
				}
			}
			else
			{
				http_response_code(200);
				echo json_encode(array('resp_code' => 400, 'success' => false, 'message' => 'Invalid ID.'));
			}
		}

		// ─── CSV IMPORT ───────────────────────────────────────────────────
		elseif($action == 'csv_import')
		{
			if(!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK)
			{
				http_response_code(200);
				echo json_encode(array('resp_code' => 400, 'success' => false, 'message' => 'No valid CSV file uploaded.'));
			}
			else
			{
				$file   = $_FILES['csv_file']['tmp_name'];
				$handle = fopen($file, 'r');

				if(!$handle)
				{
					http_response_code(200);
					echo json_encode(array('resp_code' => 400, 'success' => false, 'message' => 'Could not open uploaded file.'));
				}
				else
				{
					// Read & normalise header row
					$header = fgetcsv($handle);
					$header = array_map(function($h){ return strtolower(trim($h)); }, $header);

					// Flexible column name aliases
					$colMap = array(
						'platform_name'       => array('platform_name', 'platform', 'name', 'site', 'service'),
						'credential_id_val'   => array('credential_id_val', 'credential_id', 'id', 'username', 'email', 'login_id', 'user_id'),
						'credential_password' => array('credential_password', 'password', 'pass', 'pwd'),
						'credential_url'      => array('credential_url', 'url', 'link', 'website'),
						'notes'               => array('notes', 'note', 'remarks', 'description'),
						'category'            => array('category', 'type', 'tag'),
					);

					// Build index map: field => column index
					$idxMap = array();
					foreach($colMap as $field => $aliases)
					{
						foreach($aliases as $alias)
						{
							$pos = array_search($alias, $header);
							if($pos !== false)
							{
								$idxMap[$field] = $pos;
								break;
							}
						}
					}

					if(!isset($idxMap['platform_name']))
					{
						fclose($handle);
						http_response_code(200);
						echo json_encode(array('resp_code' => 400, 'success' => false, 'message' => 'CSV must have a "platform_name" (or "platform") column.'));
					}
					else
					{
						$createdBy = mysqli_real_escape_string($conn, strip_tags($_SESSION['userDataLenstaxCrm']['user_full_name'] ?? 'CSV Import'));
						$imported  = 0;
						$skipped   = 0;

						while(($row = fgetcsv($handle)) !== false)
						{
							$platform = mysqli_real_escape_string($conn, strip_tags($row[$idxMap['platform_name']] ?? ''));
							if($platform == '') { $skipped++; continue; }

							$credId   = mysqli_real_escape_string($conn, strip_tags($row[$idxMap['credential_id_val']   ?? -1] ?? ''));
							$password = mysqli_real_escape_string($conn, strip_tags($row[$idxMap['credential_password'] ?? -1] ?? ''));
							$url      = mysqli_real_escape_string($conn, strip_tags($row[$idxMap['credential_url']      ?? -1] ?? ''));
							$notes    = mysqli_real_escape_string($conn, strip_tags($row[$idxMap['notes']               ?? -1] ?? ''));
							$category = mysqli_real_escape_string($conn, strip_tags($row[$idxMap['category']            ?? -1] ?? 'General'));
							if($category == '') $category = 'General';

							$sql = "INSERT INTO all_credentials (platform_name, credential_id_val, credential_password, credential_url, notes, category, created_by)
									VALUES ('$platform', '$credId', '$password', '$url', '$notes', '$category', '$createdBy')";
							if(mysqli_query($conn, $sql))
							{
								$imported++;
							}
							else
							{
								$skipped++;
							}
						}
						fclose($handle);

						http_response_code(200);
						echo json_encode(array(
							'resp_code' => 200,
							'success'   => true,
							'message'   => "$imported credential(s) imported, $skipped skipped.",
							'imported'  => $imported,
							'skipped'   => $skipped,
						));
					}
				}
			}
		}

		// ─── UNKNOWN ACTION ───────────────────────────────────────────────
		else
		{
			http_response_code(200);
			echo json_encode(array('resp_code' => 400, 'success' => false, 'message' => 'Unknown action.'));
		}
	}
?>
