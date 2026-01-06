<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Register - SB Admin</title>
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="bg-primary">

    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>

                <div class="container">

                    <!-- ⭐ TOP HEADING (Yahi tainu chahida si) -->
                    <h1 class="text-center text-white mt-5 mb-4 fw-light">
                        Create Account
                    </h1>

                    <div class="row justify-content-center">
                        <div class="col-lg-7">

                            <div class="card shadow-lg border-0 rounded-lg">
                                <div class="card-body">

                                    <form action="" method="POST">

                                    

                                        <!-- Name Row -->
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3 mb-md-0">
                                                    <input class="form-control" name="first_name" type="text" placeholder="Enter your first name" />
                                                    <label>First name</label>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <input class="form-control" name="last_name" type="text" placeholder="Enter your last name" />
                                                    <label>Last name</label>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Email -->
                                        <div class="form-floating mb-3">
                                            <input class="form-control" name="email" type="email" placeholder="name@example.com" />
                                            <label>Email address</label>
                                        </div>

                                        <!-- Password Row -->
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3 mb-md-0">
                                                    <input class="form-control" name="password" type="password" placeholder="Create a password" />
                                                    <label>Password</label>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-floating mb-3 mb-md-0">
                                                    <input class="form-control" name="confirm_password" type="password" placeholder="Confirm password" />
                                                    <label>Confirm Password</label>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- User Type -->
                                        <div class="form-floating mb-3">
                                            <select class="form-control" name="user_type" id="userType">
                                                <option value="">Select User Type</option>
                                                <option value="admin">Admin</option>
                                                <option value="teacher">Teacher</option>
                                            </select>
                                            <label for="userType">User Type</label>
                                        </div>

                                        <div class="mt-4 mb-0">
                                            <div class="d-grid">
                                                <button type="submit" class="btn btn-primary btn-block">
                                                    Create Account
                                                </button>
                                            </div>
                                        </div>

                                    </form>

                                </div>

                                <div class="card-footer text-center py-3">
                                    <div class="small">
                                        <a href="">Have an account? Go to login</a>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>

                </div>

            </main>
        </div>
    </div>

</body>
</html>
