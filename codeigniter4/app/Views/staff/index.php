<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <title>Document</title>
</head>
<body class="p-5">
            <?php 
            if(session()->getFlashdata("status"))
            {
                echo "<h4 class='alert alert-success text-center'>".session()->getFLashdata("status")."</h4>";
            }
        ?>
    <h1 class="mb-4">STAFF PAGE</h1>
<a class="btn btn-primary btn-small" href="<?= base_url('add-staff') ?>">Add staff 📁</a>
    <div class="container">
    <table class="table">
        <tr>
            <th>#</th>
            <th>NAME</th>
            <th>EMAIL</th>
            <th>PASSWORD</th>
            <th>ACTION</th>
        </tr>
        <?php foreach($staff as $row) : ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['password'] ?></td>
                <td>
                    <a class="btn btn-success btn-small" href="<?= base_url('staff/edit/'.$row['id']) ?>">Edit 🖊</a>
                    <a class="btn btn-danger btn-small" href="<?= base_url('staff/delete/'.$row['id']) ?>">Delete 🗑</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>  
</div>

<style>
    a{
        text-decoration: none;
    }
</style>
</body>
</html>
