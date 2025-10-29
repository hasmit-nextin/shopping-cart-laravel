$(document).ready(function () {
    console.log("Create.js loaded");

    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    // ========== ADD CATEGORY ==========
    $(document).on("submit", "#Category-Form", function (e) {
        e.preventDefault();

        let formData = $(this).serialize();

        $.ajax({
            url: "/Admin/Categories/Store",
            type: "POST",
            data: formData,
            dataType: "json",
            success: function (res) {
                if (res.status === 200) {
                    Swal.fire({
                        icon: "success",
                        title: "Success",
                        text: res.msg,
                    }).then(() => {
                        window.location.href = "/Admin/Categories";
                    });
                } else {
                    Swal.fire("Error", res.msg, "error");
                }
            },
            error: function (xhr) {
                Swal.fire("Error", xhr.responseJSON?.message || "Something went wrong", "error");
            },
        });
    });

    // ========== UPDATE CATEGORY ==========
    $(document).on("submit", "#Category-Edit-Form", function (e) {
        e.preventDefault();

        let id = $(this).data("id");
        let formData = $(this).serialize();

        $.ajax({
            url: "/Admin/Categories/Update/" + id,
            type: "POST",
            data: formData,
            dataType: "json",
            success: function (res) {
                if (res.status === 200) {
                    Swal.fire({
                        icon: "success",
                        title: "Updated",
                        text: res.msg,
                    }).then(() => {
                        window.location.href = "/Admin/Categories";
                    });
                } else {
                    Swal.fire("Error", res.msg, "error");
                }
            },
            error: function (xhr) {
                Swal.fire("Error", xhr.responseJSON?.message || "Something went wrong", "error");
            },
        });
    });

    // ========== DELETE CATEGORY ==========
    $(document).on("click", ".delete-category", function () {
        let id = $(this).data("id");

        Swal.fire({
            title: "Are you sure?",
            text: "This will delete the category permanently.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!",
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "/Admin/Categories/Delete/" + id,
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
                    error: function (xhr) {
                        Swal.fire("Error", xhr.responseJSON?.message || "Something went wrong", "error");
                    },
                });
            }
        });
    });
});
