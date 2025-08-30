# PHP + MySQL Docker 最小スターター

このプロジェクトは、`docker compose up -d --build` だけで **PHP + MySQL** が動き、
初期サンプルデータが自動投入され、`index.php` でブラウザ表示できる最小構成です。

## 前提
- Docker Desktop をインストールして起動しておく（Windows / macOS）
- Linux の場合も Docker と docker compose プラグインが使える状態

## 使い方（超入門）
1. このフォルダを任意の場所に展開する（例: デスクトップ）
2. ターミナル（または PowerShell）を開く
3. フォルダに移動  
   - Windows: `cd "C:\Users\あなた\Desktop\my-docker-php-mysql-starter"`  
   - macOS/Linux: `cd ~/Desktop/my-docker-php-mysql-starter`
4. ビルド＆起動  
   ```bash
   docker compose up -d --build
   ```
5. ブラウザで開く → <http://localhost:8080>  
   「ユーザー一覧」にサンプルデータが表示されます。

## 仕組み
- `db/init.sql` は **初回** のみ自動実行され、`users` テーブルとサンプルデータを作成します。
- MySQL はホストの `3307` 番ポートで公開（ローカルに MySQL がいても衝突しにくい）。
- PHP コンテナは `http://localhost:8080` で Apache が待ち受け。

## よく使うコマンド
- 状態確認: `docker compose ps`
- ログを見る: `docker compose logs -f`
- DB のログを見る: `docker compose logs -f db`
- DB に入る（MySQL クライアント）:
  ```bash
  docker exec -it my-mysql mysql -usampleuser -psamplepass sampledb
  ```
- 停止: `docker compose down`
- **DB を初期化し直す（init.sql を再実行したい）**:
  ```bash
  docker compose down -v   # <- ボリュームも削除（データ消えます）
  docker compose up -d --build
  ```

## つまづきポイントと対処
- **ポートが使用中**: `3307` を別の番号に変える（例: `3308:3306`）。`docker-compose.yml` を編集。
- **PHP から接続できない**: 起動直後は MySQL が初期化中のことがあります。数十秒待つか、ページをリロードしてください。
- **ユーザー/パスワード変更**: `docker-compose.yml` の `environment` を揃えて変更してください。

## 構成
```
my-docker-php-mysql-starter/
├─ docker-compose.yml
├─ php/
│  ├─ Dockerfile
│  └─ index.php
├─ db/
│  └─ init.sql
└─ .dockerignore
```
