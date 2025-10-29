$(document).ready(function () {
    $.ajaxSetup({
        headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
    });

    // CREATE
    $(document).on("submit", "#Product-Form", function (e) {
        e.preventDefault();
        let form = $(this)[0];
        let fd = new FormData(form);

        $.ajax({
            url: "/Admin/Products/Store",
            type: "POST",
            data: fd,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (res) {
                if (res.status === 200) {
                    Swal.fire("Success", res.msg, "success").then(() => {
                        window.location.href = "/Admin/Products";
                    });
                } else {
                    Swal.fire("Error", res.msg || "Something went wrong", "error");
                }
            },
            error: function (xhr) {
                let msg = xhr.responseJSON?.message || "Something went wrong";
                Swal.fire("Error", msg, "error");
            },
        });
    });

    // UPDATE
    $(document).on("submit", "#Product-Edit-Form", function (e) {
        e.preventDefault();
        let id = $(this).data("id");
        let form = $(this)[0];
        let fd = new FormData(form);

        $.ajax({
            url: "/Admin/Products/Update/" + id,
            type: "POST",
            data: fd,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (res) {
                if (res.status === 200) {
                    Swal.fire("Updated", res.msg, "success").then(() => {
                        window.location.href = "/Admin/Products";
                    });
                } else {
                    Swal.fire("Error", res.msg || "Something went wrong", "error");
                }
            },
            error: function (xhr) {
                let msg = xhr.responseJSON?.message || "Something went wrong";
                Swal.fire("Error", msg, "error");
            },
        });
    });

    // DELETE
    $(document).on("click", ".delete-product", function () {
        let id = $(this).data("id");
        Swal.fire({
            title: "Are you sure?",
            text: "This will delete the product.",
            icon: "warning",
            showCancelButton: true,
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "/Admin/Products/Delete/" + id,
                    type: "GET",
                    dataType: "json",
                    success: function (res) {
                        if (res.status === 200) {
                            Swal.fire("Deleted!", res.msg, "success").then(() => location.reload());
                        } else {
                            Swal.fire("Error", res.msg || "Something went wrong", "error");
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
