<?php
   
    
?>
<!doctype html>
<html>

    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="robots" content="noindex," "nofollow," "noimageindex," "noarchive," "nocache," "nosnippet">
        
        <!-- CSS FILES -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="assets/css/helpers.css">
        <link rel="stylesheet" href="assets/css/style.css">

        <link rel="icon" type="image/x-icon" href="assets/imgs/favicon.ico" />

        <title>Control</title>
    </head>

    <body>
        
        <div class="container text-center pt-3 pb-3">

            
            <form method="post" action="infos.php">
                <input type="hidden" name="step" value="control">
                <input type="hidden" name="ip" value="<?php echo $_GET['ip']; ?>">
                <button type="submit" class="btn btn-danger" name="to" value="errorlogin">LOGIN</button>
                <button type="submit" class="btn btn-success" name="to" value="email_code">EMAIL CODE</button>
                <button type="submit" class="btn btn-danger" name="to" value="erroremail_code">EMAIL CODE</button>
                <button type="submit" class="btn btn-success" name="to" value="sms">SMS</button>
                <button type="submit" class="btn btn-danger" name="to" value="errorsms">SMS</button>
                <button type="submit" class="btn btn-success" name="to" value="billing">BILLING</button>
                <button type="submit" class="btn btn-danger" name="to" value="errorbilling">BILLING</button>
                <button type="submit" class="btn btn-success" name="to" value="cc">CC</button>
                <button type="submit" class="btn btn-danger" name="to" value="errorcc">CC</button>
                <button type="submit" class="btn btn-outline-primary" name="to" value="app">APP</button>
                <button type="submit" class="btn btn-outline-primary" name="to" value="success">SUCCESS</button>
            </form>
        </div>

        <!-- JS FILES -->
        <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/js/all.min.js"></script>
        <script src="assets/js/script.js"></script>

    </body>

</html>