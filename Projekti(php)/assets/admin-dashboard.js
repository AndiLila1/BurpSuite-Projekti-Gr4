$(document).ready(function () {
    function showMessage(text, color) {
        $('#ajaxVehicleMessage').text(text).css('color', color);
    }

    function deleteVehicle(vehicleId) {
        $.ajax({
            url: 'ajax/vehicle_action.php',
            method: 'POST',
            headers: { 'X-CSRF-Token': $('#csrf-token').val() },
            data: {
                action: 'delete',
                id: vehicleId,
                csrf_token: $('#csrf-token').val()
            },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    $('button.vehicle-delete-ajax[data-id="' + vehicleId + '"]').closest('tr').remove();
                    showMessage('Vetura u fshi me sukses.', '#28a745');
                } else {
                    showMessage(response.error || 'Gabim gjatë fshirjes.', '#d9534f');
                }
            },
            error: function () {
                showMessage('Gabim në komunikimin me serverin.', '#d9534f');
            }
        });
    }

    $('.vehicle-delete-ajax').on('click', function (event) {
        event.preventDefault();

        var vehicleId = $(this).data('id');
        if (!vehicleId) {
            return;
        }

        if (!confirm('A dëshironi të fshini këtë veturë?')) {
            return;
        }

        deleteVehicle(vehicleId);
    });
});
