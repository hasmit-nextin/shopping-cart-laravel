$(document).ready(function () {
    $.ajaxSetup({
        headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
    });

    // ADD
    $(document).on("submit", "#Subcategory-Form", function (e) {
        e.preventDefault();
        let formData = $(this).serialize();

        $.ajax({
            url: "/Admin/Subcategories/Store",
            type: "POST",
            data: formData,
            success: function (res) {
                if (res.status === 200) {
                    Swal.fire("Success", res.msg, "success").then(() => {
                        window.location.href = "/Admin/Subcategories";
                    });
                } else {
                    Swal.fire("Error", res.msg, "error");
                }
            },
        });
    });

    // UPDATE
    $(document).on("submit", "#Subcategory-Edit-Form", function (e) {
        e.preventDefault();
        let id = $(this).data("id");
        let formData = $(this).serialize();

        $.ajax({
            url: "/Admin/Subcategories/Update/" + id,
            type: "POST",
            data: formData,
            success: function (res) {
                if (res.status === 200) {
                    Swal.fire("Updated", res.msg, "success").then(() => {
                        window.location.href = "/Admin/Subcategories";
                    });
                } else {
                    Swal.fire("Error", res.msg, "error");
                }
            },
        });
    });

    // DELETE
    $(document).on("click", ".delete-subcategory", function () {
        let id = $(this).data("id");
        Swal.fire({
            title: "Are you sure?",
            text: "This will delete the subcategory.",
            icon: "warning",
            showCancelButton: true,
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "/Admin/Subcategories/Delete/" + id,
                    type: "GET",
                    success: function (res) {
                        if (res.status === 200) {
                            Swal.fire("Deleted!", res.msg, "success").then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire("Error", res.msg, "error");
                        }
                    },
                });
            }
        });
    });
});
