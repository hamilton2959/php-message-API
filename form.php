<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water">
    <title>PHP SMS</title>
</head>
<body>
    <h1>PHP SMS</h1>

    <form method="post" action="send.php">

    <label for="number">Number</label>
    <input type="text" name="number" id="number">

    <br/>

    <label for="message">Message</label>
    <textarea name="message" id="message"></textarea>

    <br/>

    <fieldset>
        <legend>Provider</legend>
        <label>
            <input type="radio" name="provider" value="infobib" checked> Infobib
        </label>

        <br/>

        <label>
            <input type="radio" name="provider" value="twilio" checked> Twilio
        </label>

    </fieldset>

    <br/>

    <button>Send</button>

    </form>
</body>
</html>