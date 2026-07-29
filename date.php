<?php
date_default_timezone_set('America/Denver');
header('Content-Type: application/rss+xml; charset=UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<rss version="2.0">
  <channel>
    <title>Current Date</title>
    <link>https://YOUR-DOMAIN/date.php</link>
    <description>Current local date</description>
    <item>
      <title><?php echo date('l, F j, Y'); ?></title>
      <description><?php echo date('l, F j, Y'); ?></description>
      <pubDate><?php echo date(DATE_RSS); ?></pubDate>
    </item>
  </channel>
</rss>
