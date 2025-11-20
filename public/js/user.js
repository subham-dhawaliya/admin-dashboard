// $(document).on("click", ".pagination a", function (e) {
//     e.preventDefault();

//     let page = $(this).attr("href").split("page=")[1];

//     loadPage(page);
// });

// function loadPage(page) {
//     $.ajax({
//         url: "/dashboard/fetch?page=" + page,
//         type: "GET",
//         success: function (data) {
//             $("#userTable").html(data);
//         },
//         error: function () {
//             alert("Something went wrong!");
//         }
//     });
// }
