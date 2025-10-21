// permission_check.js
$(document).ready(function () {
  var url = window.location.pathname;
  var filename1 = url.match(/.*\/(.*)$/)[1];
  $.ajax({
    type: "GET",
    url: "permission_check.php",
    data: { filename: filename1 },
    success: function (response) {
      if (response == "แกไม่มีสิทธิ์มาเรียกชั้นว่าพ่อ!") {
        Swal.fire({
          icon: "error",
          title: "ผิดพลาด",
          text: "คุณไม่มีสิทธิเข้าหน้านี้",
          confirmButtonText: "ตกลง",
        }).then((result) => {
          if (result.isConfirmed) {
            window.location.href = "logout.php";
          }
        });
      }
    },
  });
});
