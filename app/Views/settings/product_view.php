<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Selection</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <form>
        <label for="product_type">Model/Series:</label>
        <select id="product_type">
            <option value="">Select Model</option>
            <option value="">Select Model</option>
																<option value="V50">V50</option>
																<option value="V125">V125</option>
																<option value="V200">V200</option>
																<option value="X300">X300</option>
																<option value="G350">G350</option>
            <?php foreach ($models as $model): ?>
                <option value="<?= $model['id']; ?>"><?= $model['name']; ?></option>
            <?php endforeach; ?>
        </select>

        <label for="color">Color:</label>
        <select id="color">
            <option value="">Select Color</option>
            <option value="Red">Red</option>
													<option value="White ">White</option>
        </select>

        <div id="model_image">
            <!-- Image will appear here based on selected color -->
        </div>
    </form>

    <script>
        $(document).ready(function() {
            $('#product_type').change(function() {
                const model_id = $(this).val();
                if (model_id) {
                    // Get color options based on selected model
                    $.ajax({
                        url: '/productcontroller/getColors/' + model_id,
                        type: 'GET',
                        dataType: 'json',
                        success: function(colors) {
                            $('#color').empty().append('<option value="">Select Color</option>');
                            colors.forEach(function(color) {
                                $('#color').append('<option value="' + color.id + '">' + color.name + '</option>');
                            });
                        }
                    });
                } else {
                    $('#color').empty().append('<option value="">Select Color</option>');
                    $('#model_image').empty();
                }
            });

            $('#color').change(function() {
                const color_id = $(this).val();
                if (color_id) {
                    // Get image based on selected color
                    $.ajax({
                        url: '/productcontroller/getImage/' + color_id,
                        type: 'GET',
                        dataType: 'json',
                        success: function(image) {
                            if (image) {
                                $('#model_image').html('<img src="' + image.image_path + '" alt="Model Image" style="width: 300px; height: auto;">');
                            } else {
                                $('#model_image').empty();
                            }
                        }
                    });
                } else {
                    $('#model_image').empty();
                }
            });
        });
    </script>
</body>
</html>
