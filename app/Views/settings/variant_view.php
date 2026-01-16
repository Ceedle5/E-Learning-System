<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Motorcycle Selector</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Motorcycle Selector</h1>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#motorcycleModal">Choose Motorcycle</button>

        <!-- Modal -->
        <div class="modal fade" id="motorcycleModal" tabindex="-1" aria-labelledby="motorcycleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="motorcycleModalLabel">Select Motorcycle</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="motorcycleForm">
                            <div class="mb-3">
                                <label for="product" class="form-label">Product</label>
                                <select id="product" name="product" class="form-select">
                                    <option value="">-- Select Product --</option>
                                    <?php foreach ($products as $product): ?>
                                        <option value="<?= $product['product_name']; ?>"><?= $product['product_name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="brand" class="form-label">Brand</label>
                                <select id="brand" name="brand" class="form-select">
                                    <option value="">-- Select Brand --</option>
                                    <?php foreach ($brands as $brand): ?>
                                        <option value="<?= $brand['brand']; ?>"><?= $brand['brand']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="model" class="form-label">Model</label>
                                <select id="model" name="model" class="form-select">
                                    <option value="">-- Select Model --</option>
                                    <?php foreach ($models as $model): ?>
                                        <option value="<?= $model['model']; ?>"><?= $model['model']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="color" class="form-label">Color</label>
                                <select id="color" name="color" class="form-select">
                                    <option value="">-- Select Color --</option>
                                    <?php foreach ($colors as $color): ?>
                                        <option value="<?= $color['color']; ?>"><?= $color['color']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </form>
                        <div id="productImage" class="text-center mt-3"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="viewImage">View Image</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            $('#viewImage').on('click', function () {
                const formData = $('#motorcycleForm').serialize();
                $.post('<?= base_url('motorcycle/fetchProductImage'); ?>', formData, function (data) {
                    if (data && data.image_url) {
                        $('#productImage').html(`<img src="${data.image_url}" alt="Motorcycle" class="img-fluid">`);
                    } else {
                        $('#productImage').html('<p class="text-danger">No image found for the selected options.</p>');
                    }
                });
            });
        });
    </script>
</body>
</html>