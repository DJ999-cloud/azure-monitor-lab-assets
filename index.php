<!doctype html>
<html>
<head>
  <title>App Insights Lab</title>
  <?php
    $cs = getenv('APPLICATIONINSIGHTS_CONNECTION_STRING'); // set by App Service settings
    if ($cs) {
      echo "<script>
        var cs = " . json_encode($cs) . ";
        var s = document.createElement('script');
        s.src = 'https://js.monitor.azure.com/scripts/b/ai.2.min.js';
        s.onload = function () {
          var appInsights = new Microsoft.ApplicationInsights.ApplicationInsights({
            config: { connectionString: cs }
          });
          appInsights.loadAppInsights();
          appInsights.trackPageView();
          window.appInsights = appInsights;
        };
        document.head.appendChild(s);
      </script>";
    } else {
      echo '<!-- APPLICATIONINSIGHTS_CONNECTION_STRING not found in App Settings -->';
    }
  ?>
</head>
<body>
  <h1>Hello World from MfS</h1>
  <button onclick="window.appInsights && window.appInsights.trackEvent({name:'TestButtonClicked'})">
    Click me
  </button>
</body>
</html>
