<!DOCTYPE html>
<html>

<head>
  <title>ヘッダーつきフルスクリーン</title>
  <meta charset="UTF-8" />
  <link rel="stylesheet" href="css/vendor/sanitize.css">
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <div class="app">
    <div class="container">

      <!-- サイドバー部分(のちにsidebar.phpへ移行する) -->
      <div class="sidebar">
        <h2>生産可視化アプリ</h2>

        <h3 class="sub-header">見る</h3>

        <div class="select-item show-graph">
          <img class="item-icon" src="images/bar-icon.png" alt="">
          <p>グラフで見る</p>
        </div>

        <h3 class="sub-header">検索</h3>

        <div class="select-item search">
          <img class="item-icon" src="images/setting-icon.png" alt="">
          <p>条件の変更</p>
        </div>

      </div>

      <div class="main">
        <div class="header">ヘッダー</div>
        <div class="content">グラフ表示・設定エリア</div>
      </div>
    </div>
  </div>
</body>

</html>