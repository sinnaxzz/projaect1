<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styleemail.css">
    
    <title>Document</title>
</head>
<body>
<span class="close" onclick="closeModal('modal0')">×</span>
    <form method="post" action="sendemail.php" class="card">
        <h2>Contact us</h2>
        <div class="form-control">
            <p>Name</p>
            <input type="text" name="name" class="txt" placeholder="insert name" required>
        </div>
        <div class="form-control">
            <p>Email</p>
            <input type="text" name="email" class="txt" placeholder="insert email" required>
        </div>
        <div class="form-control">
            <p>Header</p>
            <input type="text" name="header" class="txt" placeholder="insert header" required>
        </div>
        <div class="form-control">
            <p>Detail</p>
            <textarea name="message" class="txt txtarea" placeholder="insert detail" required></textarea>
        </div>

        <button type="submit" class="btn-submit">send</button>
   </form>

   <script>
  function closeModal(id) {
    document.getElementById(id).style.display = "none";
  };
</script>
</body>
</html> 