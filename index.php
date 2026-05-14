<?php
// Developer by Naveen Kumar
?>
<!DOCTYPE html>
<html>
<head>
<title>Universal UGC Scraper</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
  <h1>Universal UGC Scraper</h1>
  <p>Developer by Naveen Kumar</p>
</div>

<div class="panel">
  <select id="platform">
    <option>YouTube</option>
    <option>Dailymotion</option>
    <option>Moj</option>
    <option>Snapchat</option>
    <option>ShareChat</option>
    <option>OK.ru</option>
    <option>TikTok</option>
    <option>Febspot</option>
    <option>Facebook</option>
    <option>Threads</option>
    <option>Instagram</option>
    <option>Telegram</option>
    <option>Multiple Source Extractor</option>
    <option>Domain Redirector</option>
  </select>

  <textarea placeholder="Paste URLs here"></textarea>

  <div class="buttons">
    <button>Extract</button>
    <button>Copy</button>
    <button>Clear</button>
    <button>CSV</button>
    <button>Excel</button>
  </div>

  <div class="progress">
    <div class="bar">0%</div>
  </div>

  <div class="limits">
    Platform Limits: YouTube 50 | TikTok 100 | Telegram 100 | Multiple Source Extractor 400
  </div>
</div>

<div class="tablebox">
  <table>
    <tr>
      <th>URL</th>
      <th>Title</th>
      <th>Views</th>
      <th>Duration</th>
      <th>Username</th>
    </tr>
  </table>
</div>

<script src="app.js"></script>
</body>
</html>
