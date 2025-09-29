<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <title>Add Staff</title>
</head>
<body class="">
    <div class="container">
        <?php 
            if(session()->getFlashdata("status"))
            {
                echo "<h4 class='alert alert-success text-center'>".session()->getFLashdata("status")."</h4>";
            }
        ?>
        <h1 class="mb-4">ADD STAFF</h1> <a href="<?= base_url('staff') ?>">Back ⏮</a>
        <form action="<?= base_url('staff/update/'.$staff['id']) ?>" method="post">
            <div class="form-group">
                <div class="input-group">
                    <input name="name" type="text" value="<?= $staff['name']; ?>" placeholder="Hassan Dev" class="form-control m-2 p-3 mb-3">
                    <input name="email" type="text" value="<?= $staff['email']; ?>" placeholder="mail@mail.mail" class="form-control m-2 p-3 mb-3">
                </div>
            </div>
                        <div class="form-group">
                <div class="input-group">
                    <input name="password" type="text" value="<?= $staff['password']; ?>" placeholder="*****************" class="form-control m-2 p-3 mb-3">
                    <button class="btn btn-success">UPDATE STAFF</button>
                </div>
            </div>
        </form>
    </div>
</body>
</html>