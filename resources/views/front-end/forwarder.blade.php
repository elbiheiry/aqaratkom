<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <script>
        function iOS() {
            return [
                    'iPad Simulator',
                    'iPhone Simulator',
                    'iPod Simulator',
                    'iPad',
                    'iPhone',
                    'iPod'
                ].includes(navigator.platform)
                // iPad on iOS 13 detection
                ||
                (navigator.userAgent.includes("Mac") && "ontouchend" in document)
        }

        function isAndroid() {
            var userAgent = navigator.userAgent.toLowerCase();
            return userAgent.indexOf("android") > -1;
        }
        if (isAndroid()) {
            window.location.href = "{{ $settings['app']['google_play']['value'] }}";
        }
        if (iOS()) {
            window.location.href = "{{ $settings['app']['app_store']['value'] }}";
        }
    </script>
</body>

</html>
