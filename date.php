<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <title>ตัวอย่างวันเกิด</title>
</head>
<style>
    /* General Styles */
    body {
        background-color: #f8f9fa;
        color: #343a40;
        font-family: Arial, sans-serif;
    }

    .container {
        margin-top: 50px;
    }

    /* Form Styles */
    .form-group {
        margin-bottom: 20px;
    }

    .form-control {
        width: 100%;
        padding: 10px;
        font-size: 16px;
        border-radius: 5px;
        height: 40px;
        /* ลดความสูงลงเพื่อลดขนาดของ inputs */
    }

    select.form-control {
        appearance: none;
        background-image: url('data:image/svg+xml;utf8,<svg fill="%23434A5B" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><path d="M7 10l5 5 5-5z"/><path d="M0 0h24v24H0z" fill="none"/></svg>');
        background-repeat: no-repeat;
        background-position-x: 95%;
        background-position-y: center;
        padding-right: 40px;
        height: 40px;
        /* ลดความสูงลงเพื่อลดขนาดของ inputs ของเลือก */
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
        padding: 8px 20px;
        /* ปรับขนาดของปุ่ม */
        font-size: 18px;
        /* ปรับขนาดตัวอักษร */
        border-radius: 20px;
        /* ลดขนาดของมุมของปุ่ม */
    }

    .btn-lg {
        padding: 12px 24px;
        /* ปรับขนาดของปุ่มลุ่ม */
        font-size: 18px;
        /* ปรับขนาดตัวอักษร */
    }

    /* Main Content Styles */
    main {
        flex: 1;
        margin: 0 auto;
        max-width: 800px;
        text-align: center;
        background-image: url('ICON/predict.png');
        padding: 20px;
        border-radius: 10px;
        height: 100vh;
    }

    /* Footer Styles */
    footer {
        text-align: center;
        padding: 20px;
        position: absolute;
        bottom: 0;
        width: 100%;
    }
</style>

<body style="padding-top: 0px;background-color: #111;color: white;">
    <?php
    session_start();
    if (!isset($_SESSION['userid'])) {
        include ('navmenu.php');

    } else {
        include ('newnav.php');

    } ?>

    <main style=" background-size: cover; background-repeat: no-repeat; background-attachment: fixed;">
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <div class="container bg-dark bg-gradient rounded ">
            <form method="get" onsubmit="return checkBirthdate()" action="date_search.php">
                <div class="form-group pt-5">
                    <label for="day" class="display-6">วันที่:</label>
                    <input type="number" class="form-control" id="day" placeholder="วัน" required>
                </div>
                <div class="form-group">
                    <label for="month " class="display-6">เดือน:</label>
                    <select class="form-control" id="month" required>
                        <option value="1">มกราคม</option>
                        <option value="2">กุมภาพันธ์</option>
                        <option value="3">มีนาคม</option>
                        <option value="4">เมษายน</option>
                        <option value="5">พฤษภาคม</option>
                        <option value="6">มิถุนายน</option>
                        <option value="7">กรกฎาคม</option>
                        <option value="8">สิงหาคม</option>
                        <option value="9">กันยายน</option>
                        <option value="10">ตุลาคม</option>
                        <option value="11">พฤศจิกายน</option>
                        <option value="12">ธันวาคม</option>
                    </select>
                </div>
                <div class="form-group ">
                    <label for="year" class="display-6">ปี (พ.ศ.):</label>
                    <select class="form-control" id="year" onchange="updateThaiBirthdate()" required>
                        <?php
                        $currentYear = date('Y');
                        $yearsToShow = 100;
                        for ($i = $currentYear; $i >= $currentYear - $yearsToShow; $i--) {
                            echo "<option value=\"$i\">" . ($i + 543) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group pb-5">
                    <button type="submit" class="btn btn-primary">ตรวจสอบ</button>
                </div>
                <input type="hidden" id="dayOfWeekDisplay" name="dayOfWeekDisplay" readonly>
            </form>
            <div id="result"></div>
            <script>
                function checkBirthdate() {
                    var day = document.getElementById('day').value;
                    var month = document.getElementById('month').value;
                    var year = document.getElementById('year').value;
                    var selectedDate = new Date(year, month - 1, day);
                    if (selectedDate.getDate() != day || selectedDate.getMonth() != month - 1 || selectedDate.getFullYear() != year) {
                        alert('โปรดกรอกข้อมูลวันที่เกิดให้ถูกต้อง');
                        return false;
                    }
                    var dayOfWeek = selectedDate.getDay();
                    var thaiDayNames = ["อาทิตย์",
                        "จันทร์",
                        "อังคาร",
                        "พุธ",
                        "พฤหัสบดี",
                        "ศุกร์",
                        "เสาร์"];
                    var resultContainer = document.getElementById('result');
                    resultContainer.innerHTML = 'ข้อมูลถูกต้อง: ' + thaiDayNames[dayOfWeek];
                    document.getElementById('dayOfWeekDisplay').value = thaiDayNames[dayOfWeek];
                    return true;
                }

            </script>
    </main>

</html>