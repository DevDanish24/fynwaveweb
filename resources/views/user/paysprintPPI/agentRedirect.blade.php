<!DOCTYPE html>
<html>
<head>
    <title>Redirecting...</title>
</head>
<body onload="document.forms[0].submit()">
    <p>Redirecting to payment gateway, please wait...</p>
    <form method="POST" action="{{ $url }}">
        <input type="hidden" name="encdata" value="{{ $encdata }}">
        <noscript>
            <button type="submit">Click here if not redirected</button>
        </noscript>
    </form>
</body>
</html>
