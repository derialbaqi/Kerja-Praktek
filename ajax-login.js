$(document).ready(function() {
    $('#loginForm').submit(function(event) {
        event.preventDefault(); // Mencegah form submit secara default

        var username = $('#username').val();
        var password = $('#password').val();

        $.ajax({
            url: 'login.php',
            type: 'POST',
            data: {
                username: username,
                password: password
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    window.location.href = 'index.php';
                } else {
                    $('#loginMessage').text(response.message).css('color', 'red');
                }
            }
        });
    });
});
