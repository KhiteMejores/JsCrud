<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form id="userForm" method="post">
  <input type="text" id="name" placeholder="Name" required>
  <input type="email" id="email" placeholder="Email" required>
  <button type="submit">Submit</button>
</form>

<script>
  document.getElementById("userForm").addEventListener("submit", function (e) {
    e.preventDefault();

    fetch("my.json", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        name: document.getElementById("name").value,
        email: document.getElementById("email").value
      })
    })
    .then(res => res.json())
    .then(data => console.log("Inserted:", data))
    .catch(err => console.error(err));
  });


</script>

</body>
</html>