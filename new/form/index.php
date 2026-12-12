<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="utf-8">
    <?php include_once('../assets/includes/includes.htm')?>
    <title>Test</title>
</head>

<body>
<?php include_once('../assets/includes/navigation.htm')?>

    <div class="container">
        <h1>Subscribe to our news letter!</h1>
        <form action="#" class="was-validated">
            <div class="mb-3">
                <label for="name">Name:</label>
                <input data-bs-toggle="tooltip" data-bs-placement="bottom" title="Insert your name here...or else..."
                    type="text" class="form-control" id="name" required pattern="^[a-zA-Z ,.'-]+$">
                <div class="valid-feedback">Valid.</div>
                <div class="invalid-feedback">Please fill out this field.</div>
            </div>
            <div class="mb-3">
                <label for="address">Address:</label>
                <input data-bs-toggle="tooltip" data-bs-placement="bottom" title="Insert your address here...or else..."
                    type="text" class="form-control" id="address" required pattern="^[a-zA-Z]+ ?[a-zA-Z]+ [0-9]+$">
                <div class="valid-feedback">Valid.</div>
                <div class="invalid-feedback">Please fill out this field.</div>
            </div>
            <button data-bs-toggle="modal" data-bs-target="#modal" type="button" class="btn btn-primary"
                id="submit">Submit</button>
            <br><br>
            <div id="invalid" class="alert alert-danger" style="display: none"><strong>Invalid</strong> please fill out
                everything with the appropriate characters</div>
            <div id="valid" class="alert alert-success" style="display: none"><strong>valid!</strong></div>
            <div id="submit-sent" class="alert alert-success" style="display: none"><strong>Thank you for your
                    submission!<br>You will recieve our news letter as soon as possible!</strong></div>
        </form>
    </div>


    <!-- The Modal -->
    <div class="modal fade" id="modal">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Are you sure you want to submit?</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    Have you entered your credentials correctly?
                </div>

                <!-- Modal footer -->
                <div class="modal-footer">
                    <button id="submitted" type="submit" class="btn btn-danger" data-bs-dismiss="modal">Submit</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Go back</button>
                </div>

            </div>
        </div>
    </div>


</body>
<script src="./form.js" charset="utf-8"></script>

</html>