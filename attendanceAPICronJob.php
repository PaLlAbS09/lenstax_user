<?php
    include 'base/databaseConnection.php';
    // ==== CONFIG ====
    $corpId = "Lenstax01";        // Corporate ID
    $user   = "Lenstaxuser";      // Username
    $pass   = "Lenstax@123";      // Password
    $active = "true";             // Always 'true' per docs

    // Employee code and date range
    $empCode  = "ALL"; // or specific employee code

    // Current date in Y-m-d format
    $currentDate = date("Y-m-d"); // 2025-09-25

    // Convert to d/m/Y
    $formattedDate = date("d/m/Y", strtotime($currentDate));

    $fromDate = $formattedDate; // dd/MM/yyyy_HH:mm format
    $toDate   = $formattedDate; // dd/MM/yyyy_HH:mm format

    // ==== BUILD URL ====
    $apiUrl = "https://api.etimeoffice.com/api/DownloadInOutPunchData?" . http_build_query([
        "Empcode"  => $empCode,
        "FromDate" => $fromDate,
        "ToDate"   => $toDate
    ]);

    // ==== BASIC AUTH TOKEN ====
    $basicToken = base64_encode("$corpId:$user:$pass:$active");

    // ==== INIT CURL ====
    $ch = curl_init($apiUrl);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 60,
        CURLOPT_HTTPHEADER => [
            "Authorization: Basic $basicToken",
            "Accept: application/json"
        ]
    ]);

    // ==== EXECUTE REQUEST ====
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error    = curl_error($ch);
    curl_close($ch);

    // ==== CHECK RESULTS ====
    if ($error) 
    {
        die("cURL Error: $error\n");
    }
    if ($httpCode !== 200) 
    {
        die("HTTP Error $httpCode: " . substr((string)$response, 0, 500) . "\n");
    }

    // ==== DECODE JSON ====
    $data = json_decode($response, true);
    if (!$data) 
    {
        die("Invalid JSON response: $response\n");
    }

    // ==== PRINT/PROCESS ====
    // echo "✅ API call successful\n";

    // Example: loop over punch data
    if (!empty($data["InOutPunchData"])) 
    {
        foreach ($data["InOutPunchData"] as $row) 
        {
            if ($row['Empcode'] != '0001' && substr($row['Empcode'], 0, 1) != '0' && substr($row['Empcode'], 0, 1) != '3') 
            {
                $empId   = $row['Empcode'];
                $dateStr = $row['DateString'];  // keep ONE date consistently
                $inTime  = $row['INTime'];      // "HH:MM" or "--:--"
                $outTime = $row['OUTTime'];     // "HH:MM" or "--:--"

                // fetch existing
                $selectAttendenceDetails = mysqli_query($conn,"SELECT * FROM master_attendance_punch_details WHERE employee_id='{$empId}' AND fetched_date='{$dateStr}'");
                $rowAttendenceDetails        = mysqli_fetch_array($selectAttendenceDetails);
                $numRowsAttendenceDetails    = mysqli_num_rows($selectAttendenceDetails);

                if ($numRowsAttendenceDetails == 0) 
                {
                    // INSERT first time we see a record
                    if ($inTime != '--:--' && ($inTime >= '08:45' && $inTime < '12:00' || $inTime >= '13:30')) 
                    {
                        // echo $inTime;
                        $fields = [
                            "employee_id='{$empId}'",
                            "in_time='{$inTime}'",
                            "fetched_date='{$dateStr}'",
                            "created_date_time='".date('Y-m-d H:i:s')."'"
                        ];

                        // If OUT also arrives now & meets condition, compute and store
                        if ($outTime != '--:--' && $outTime >= '17:30') {
                            list($diff, $standard, $inMin) = compute_work_and_standard($inTime, $outTime);
                            $workHM = minutes_to_hm($diff);
                            $otHM   = minutes_to_hm(max(0, $diff - $standard));

                            $fields[] = "out_time='{$outTime}'";
                            $fields[] = "work_time='{$workHM}'";
                            $fields[] = "over_time='{$otHM}'";
                            $fields[] = "update_date_time='".date('Y-m-d H:i:s')."'";
                        }

                        $insertSql = "INSERT INTO master_attendance_punch_details SET ".implode(',', $fields);
                        mysqli_query($conn, $insertSql);
                    } 
                    else 
                    {
                        // No IN yet; if you want to insert a shell row on OUT, you can:
                        if ($outTime != '--:--' && $outTime >= '18:00') {
                            $fields = [
                                "employee_id='{$empId}'",
                                "out_time='{$outTime}'",
                                "fetched_date='{$dateStr}'",
                                "created_date_time='".date('Y-m-d H:i:s')."'",
                                "update_date_time='".date('Y-m-d H:i:s')."'"
                            ];
                            mysqli_query($conn, "INSERT INTO master_attendance_punch_details SET ".implode(',', $fields));
                            // Work/OT will be computed later when IN is known
                        }
                    }
                } 
                else 
                {
                    // Row exists — set IN if not set
                    if ($inTime != '--:--' && empty($rowAttendenceDetails['in_time'])) 
                    {
                        mysqli_query($conn,"UPDATE master_attendance_punch_details SET in_time='{$inTime}', update_date_time='".date('Y-m-d H:i:s')."' WHERE employee_id='{$empId}' AND fetched_date='{$dateStr}'");
                        // refresh
                        $select2 = mysqli_query($conn,"SELECT * FROM master_attendance_punch_details WHERE employee_id='{$empId}' AND fetched_date='{$dateStr}'");
                        $rowAttendenceDetails = mysqli_fetch_array($select2);
                    }

                    // OUT update: only reflect out_time if standard is fulfilled
                    // OUT update: only reflect out_time if standard is fulfilled
                    if ($row['OUTTime'] != '--:--' && empty($rowAttendenceDetails['out_time'])) 
                    {
                        $inForCalc = $rowAttendenceDetails['in_time'] ?? null;

                        if (!empty($inForCalc) && $inForCalc != '--:--') 
                        {

                            list($diff, $standard, $inMin) = compute_work_and_standard($inForCalc, $row['OUTTime']);

                            // Debug: see computed values
                            // error_log("EMP {$empId} {$dateStr} in=$inForCalc out={$row['OUTTime']} diff=$diff std=$standard");

                            // if ($diff !== null && $diff >= $standard) {
                            $workHM = minutes_to_hm($diff);
                            $otHM   = minutes_to_hm(max(0, $diff - $standard));
                            // if(($rowAttendenceDetails['in_time'] < '11:00' && $workHM >= '08:00') || (($rowAttendenceDetails['in_time'] >= '11:00' && $rowAttendenceDetails['in_time'] <= '12:00') && $workHM >= '09:00') || ($rowAttendenceDetails['in_time'] >= '13:30' && $rowAttendenceDetails['in_time'] <= '15:00' && $workHM >= '08:00'))
                            // {
                                $update = mysqli_query($conn,"UPDATE master_attendance_punch_details SET out_time='{$row['OUTTime']}', work_time='{$workHM}', over_time='{$otHM}', taken_over_time='0:00', rest_over_time='{$otHM}', update_date_time='".date('Y-m-d H:i:s')."' WHERE employee_id='{$row['Empcode']}' AND fetched_date='{$row['DateString']}'");
                            // }                                
                        }
                    }
                }
            }
        }
    }

    function hm_to_minutes($t) 
    {
        if (!$t || $t === '--:--') return null;
        $p = explode(':', trim($t));
        return ((int)($p[0] ?? 0)) * 60 + ((int)($p[1] ?? 0));
    }
    function minutes_to_hm($mins) 
    {
        $mins = max(0, (int)$mins);
        $h = str_pad(intdiv($mins, 60), 2, '0', STR_PAD_LEFT);
        $m = str_pad($mins % 60,        2, '0', STR_PAD_LEFT);
        return "{$h}:{$m}";
    }
    /** Returns [workedMinutes, standardMinutes, inMinutes] */
    function compute_work_and_standard($inTime, $outTime) 
    {
        $inMin  = hm_to_minutes($inTime);
        $outMin = hm_to_minutes($outTime);
        if ($inMin === null || $outMin === null) return [null, null, null];

        $diff = $outMin - $inMin;
        if ($diff < 0) $diff += 24*60;

        $tenAM    = 10*60; // 10:00
        $elevenAM = 11*60; // 11:00
        $twelvePM = 12*60; // 12:00
        $twoPM    = 14*60; // 14:00
        $threePM  = 15*60; // 15:00

        // overlap with 14:00–15:00 (any overlap)
        $presentDuring2to3 = ($outMin >= $twoPM) && ($inMin <= $threePM);

        // Your current policy:
        // 8h if in <= 11:00 AND present 2–3pm; 9h if 11–12; else 9h
        if ($inMin <= $elevenAM) {
            $standard = 8*60;
        } elseif ($inMin >= $elevenAM && $inMin <= $twelvePM) {
            $standard = 9*60;
        } else {
            $standard = 8*60;
        }

        return [$diff, $standard, $inMin];
    }
?>