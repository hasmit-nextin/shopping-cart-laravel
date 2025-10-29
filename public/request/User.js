$(document).ready(function () {


    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // Create User
    $('#User-Create-Form').on('submit', function (e) {
        e.preventDefault();
        $('.text-danger').text('');

        let formData = $(this).serialize();

        $.ajax({
            url: '/Admin/Users/Store',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function (res) {
                if (res.status === 200) {
                    Swal.fire('Success', res.msg, 'success').then(() => {
                        window.location.href = "/Admin/Users";
                    });
                } else if (res.error) {
                    $.each(res.error, function (key, value) {
                        $('#' + key + '_error').text(value[0]);
                    });
                }
            },
            error: function (xhr) {
                console.error(xhr.responseText);
            }
        });
    });

    // Edit User
    $('#User-Edit-Form').on('submit', function (e) {
        e.preventDefault();
        $('.text-danger').text('');

        let formData = $(this).serialize();

        $.ajax({
            url: '/Admin/Users/Update',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function (res) {
                if (res.status === 200) {
                    Swal.fire('Success', res.msg, 'success').then(() => {
                        window.location.href = "/Admin/Users";
                    });
                } else if (res.error) {
                    $.each(res.error, function (key, value) {
                        $('#' + key + '_error').text(value[0]);
                    });
                }
            },
            error: function (xhr) {
                console.error(xhr.responseText);
            }
        });
    });

    // Delete user
    $(document).on('click', '.delete-user', function () {
        let userId = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('/Admin/Users/Delete', { id: userId }, function (res) {
                    if (res.status === 200) {
                        $('#user-row-' + userId).remove();
                        Swal.fire('Deleted!', res.msg, 'success');
                    } else {
                        Swal.fire('Error', res.msg, 'error');
                    }
                }, 'json').fail(function (xhr) {
                    console.error(xhr.responseText);
                });
            }
        });
    });

});



$(document).on('change', '.toggle-status-switch', function() {
    let checkbox = $(this);
    let userId = checkbox.data('id');
    
    
    let newStatus = checkbox.prop('checked') ? 1 : 0;

    Swal.fire({
        title: newStatus ? 'Activate this user?' : 'Deactivate this user?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes',
        cancelButtonText: 'No'
    }).then((result) => {
        if(result.isConfirmed){
            $.post('/Admin/Users/ToggleStatus', { id: userId, status: newStatus }, function(res){
                if(res.status === 200){
                    Swal.fire('Success', res.msg, 'success');
                    checkbox.prop('checked', newStatus);
                } else {
                    Swal.fire('Error', res.msg, 'error');
                    checkbox.prop('checked', !newStatus);
                }
            }, 'json').fail(function(xhr){
                console.error(xhr.responseText);
                checkbox.prop('checked', !newStatus);
            });
        } else {
         
            checkbox.prop('checked', !newStatus);
        }
    });
});


