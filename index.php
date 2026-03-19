<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">

        <form class="contact-form" method="post" action="auth.php">
            <h1>Create user</h1>
            <div>
                <div class="name-inputs">
                    <input type="text" placeholder="Name" name="name">
                    <input type="text" placeholder="Surname" name="surname">
                </div>
            </div>

            <div class="contact-input email-input">
                <label for="age">Age</label>
                <input type="number" placeholder="15" name="age">
            </div>

            <div class="contact-input email-input">
                <label for="email">Email address</label>
                <input type="text" placeholder="example@gmail.com" name="email">
            </div>

            <div class="contact-input email-input">
                <label for="username">Username</label>
                <input type="text" placeholder="exampleusername" name="username">
            </div>

            <div class="contact-input phone-input">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="***********">
            </div>

            <div class="contact-input phone-input">
                <label for="status">Status</label>
                <select name="status">
                    <option value="1">Active</option>
                    <option value="0">Passive</option>
                </select>
            </div>

            <div class="submit-button">
                <button>Submit</button>
            </div>
        </form>
    </div>
</body>

</html>