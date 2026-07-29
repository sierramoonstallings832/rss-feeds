<?php
date_default_timezone_set('America/Denver');
header('Content-Type: application/rss+xml; charset=UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<rss version="2.0">
  <channel>
    <title>Current Time</title>
    <link>https://YOUR-DOMAIN/time.php</link>
    <description>Current local time</description>
    <item>
      <title><?php echo date('h:i A'); ?></title>
      <description><?php echo date('h:i A'); ?></description>
      <pubDate><?php echo date(DATE_RSS); ?></pubDate>
    </item>
  </channel>
</rss>
