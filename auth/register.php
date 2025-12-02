<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
    <div style="height: 100vh;" class="container w-100 d-flex justify-content-center align-items-center">
        <form action="" class="form w-25 form-control d-flex flex-column gap-4">
            <h1>REGISTER</h1>
            <label for="">Name</label>
            <input type="text" name="name" id="name" class="form-control">
            <label for="">Gender</label>
            <select name="gender" id="" class="form-control">
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
            <label for="">Email</label>
            <input type="email" name="email" class="form-control">
            <label for="">Password</label>
            <input type="password" name="psw" class="form-control">
            <button type="submit" class="btn btn-primary">Register</button>
        </form>
    </div>
</body>
</html>